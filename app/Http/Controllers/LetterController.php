<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Cache;

class LetterController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
       $type = $request->route('type') ?? $request->get('type', 'incoming');

        $user = auth()->user();

        // Optimisasi: Gunakan eager loading dan index yang tepat
        $query = Letter::with(['creator:id,name', 'assignee:id,name']);

        // Atur akses berdasarkan permintaan baru:
        // - Surat "masuk" = surat yang ditujukan ke user saat ini (assigned_to)
        // - Surat "keluar" = surat yang dibuat oleh user saat ini (created_by)
        if ($type === 'incoming') {
            $query->where('assigned_to', $user->id);
        } else { // outgoing
            $query->where('created_by', $user->id);
        }

        // Scope by company if present
        if ($user->company_id) {
            $query->where('company_id', $user->company_id);
        }

        // Filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search, $type) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('letter_number', 'like', "%{$search}%");
                if ($type === 'incoming') {
                    $q->orWhere('sender', 'like', "%{$search}%");
                } else {
                    $q->orWhere('recipient', 'like', "%{$search}%");
                }
              });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->get('priority'));
        }

        if ($request->filled('date_from')) {
            $column = $type === 'incoming' ? 'date_received' : 'date_sent';
            $query->whereDate($column, '>=', $request->get('date_from'));
        }

        if ($request->filled('date_to')) {
            $column = $type === 'incoming' ? 'date_received' : 'date_sent';
            $query->whereDate($column, '<=', $request->get('date_to'));
        }

        // Filter berdasarkan bulan (arsip per bulan)
        if ($request->filled('month')) {
            $query->whereMonth('created_at', date('m', strtotime($request->get('month') . '-01')))
                  ->whereYear('created_at', date('Y', strtotime($request->get('month') . '-01')));
        }

        // Filter berdasarkan tahun
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->get('year'));
        }

        $letters = $query->orderBy('created_at', 'desc')->paginate(15)->appends($request->query());

        // Get available months and years for filter
        $availableMonths = Letter::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month');

        $availableYears = Letter::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('letters.index', compact('letters', 'type', 'availableMonths', 'availableYears'));
    }

    public function create()
    {
        // Cache user list untuk 10 menit
        $users = Cache::remember('active_users', 600, function() {
            return User::where('is_active', true)->select('id', 'name', 'division')->get();
        });
        // Mengembalikan tipe surat 'outgoing' secara default karena hanya surat keluar yang bisa dibuat
        return view('letters.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'date_sent' => 'nullable|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'required|exists:users,id', // Surat keluar harus ditugaskan ke seseorang
            'status' => 'sometimes|in:draft,pending,approved,rejected,completed',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'attachment_link' => 'nullable|url|max:2048'
        ]);

        // Get the user that the letter is assigned to for the recipient field
        $assignedUser = \App\Models\User::find($request->assigned_to);
        $recipientName = $assignedUser ? $assignedUser->name : 'Unknown';

        $isDraft = $request->input('submit_type') === 'draft';
        $status = $isDraft ? 'draft' : $request->input('status', 'pending');

        $data = [
            'subject' => $request->subject,
            'content' => $request->content,
            'letter_type' => 'outgoing', // Selalu outgoing
            'recipient' => $recipientName, // Automatically set from assigned user
            'date_sent' => $request->date_sent,
            'priority' => $request->priority,
            'assigned_to' => $request->assigned_to,
            'created_by' => auth()->id(),
            'status' => $status,
            'division' => auth()->user()->division,
            'company_id' => auth()->user()->company_id,
            'file_path' => null,
            'attachment_link' => $request->attachment_link
        ];

        // Generate letter number secara otomatis (only for non-draft letters)
        if (!$isDraft) {
            $data['letter_number'] = $this->generateLetterNumber('outgoing', $data['division']);
        } else {
            // For drafts, we can create a temporary draft number if needed
            $data['letter_number'] = 'DRAFT-' . time() . '-' . auth()->id();
        }

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('letters', $filename, 'public');
            $data['file_path'] = 'letters/' . $filename;
        }

        $letter = Letter::create($data);

        // Only send notifications if the letter is NOT a draft
        if ($letter->status !== 'draft' && $letter->assigned_to && $letter->assigned_to !== $letter->created_by) {
            NotificationService::sendLetterNotification($letter, 'dibuat');

            // Also send email notification if enabled
            $emailService = new \App\Services\EmailNotificationService();
            $emailService->sendLetterNotification($letter, 'created');
        }

        // Redirect to the outgoing letters page since we just created an outgoing letter
        return redirect()->route('letters.type', ['type' => 'outgoing'])
            ->with('success', 'Surat keluar ' . ($isDraft ? 'berhasil disimpan sebagai draft' : 'berhasil dikirim'));
    }

    public function sendDraft(Request $request, Letter $letter)
    {
        $this->authorize('update', $letter);
dd('test');
        // Validate that the letter is currently a draft
        if ($letter->status !== 'draft') {
            return redirect()->back()->with('error', 'Hanya surat dengan status draft yang bisa dikirim');
        }

        // Update the status to 'pending' and generate letter number if needed
        $letterData = ['status' => 'pending'];

        // Generate proper letter number if it's still a draft number
        if (str_starts_with($letter->letter_number, 'DRAFT-')) {
            $letterData['letter_number'] = $this->generateLetterNumber($letter->letter_type, $letter->division);
        }

        $letter->update($letterData);

        // Send notification to the assigned user
        if ($letter->assigned_to && $letter->assigned_to !== $letter->created_by) {
            \App\Services\NotificationService::sendLetterNotification($letter, 'sent');

            // Also send email notification if enabled
            $emailService = new \App\Services\EmailNotificationService();
            $emailService->sendLetterNotification($letter, 'sent');
        }

        return redirect()->route('letters.show', $letter)
            ->with('success', 'Surat berhasil dikirim dan masuk ke kotak masuk penerima');
    }

    public function show(Letter $letter)
    {
        $this->authorize('view', $letter);

        $letter->load(['creator', 'assignee', 'dispositions.fromUser', 'dispositions.toUser']);

        // Tentukan apakah ini surat masuk atau surat keluar untuk pengguna saat ini
        $currentUser = auth()->user();
        $isIncoming = $letter->assigned_to == $currentUser->id;  // Surat ditugaskan ke user saat ini
        $isOutgoing = $letter->created_by == $currentUser->id;   // Surat dibuat oleh user saat ini

        return view('letters.show', compact('letter', 'isIncoming', 'isOutgoing'));
    }

    public function edit(Letter $letter)
    {
        $this->authorize('update', $letter);

        $users = User::where('is_active', true)->get();
        return view('letters.edit', compact('letter', 'users'));
    }

    public function update(Request $request, Letter $letter)
    {
        $this->authorize('update', $letter);

        // Determine what fields the user is allowed to update based on their role
        $user = auth()->user();
        $isCreator = $letter->created_by === $user->id;
        $isAssigned = $letter->assigned_to === $user->id;

        // Validation rules based on user's role and letter status
        if ($isCreator && $letter->status === 'draft') {
            // Creator can edit all fields if letter is still a draft
            $request->validate([
                'subject' => 'required|string|max:255',
                'content' => 'required|string',
                'date_sent' => 'nullable|date',
                'priority' => 'required|in:low,medium,high,urgent',
                'assigned_to' => 'required|exists:users,id',
                'status' => 'required|in:draft,pending,approved,rejected,completed',
                'file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
                'attachment_link' => 'nullable|url|max:2048'
            ]);

            // Get the updated assigned user to set the recipient
            $assignedUser = \App\Models\User::find($request->assigned_to);
            $recipientName = $assignedUser ? $assignedUser->name : 'Unknown';

            $data = $request->all();
            $data['recipient'] = $recipientName; // Automatically set recipient from assigned user
        } else {
            // If user is not the creator or letter is not draft, restrict editable fields
            // Only allow updating status and other non-content related fields
            $request->validate([
                'status' => 'required|in:draft,pending,approved,rejected,completed',
                'priority' => 'in:low,medium,high,urgent',
                'file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
                'attachment_link' => 'nullable|url|max:2048'
            ]);

            // Only allow specific fields to be updated
            $data = $request->only(['status', 'priority', 'file', 'attachment_link']);
        }

        // Handle file upload if applicable
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('letters', $filename, 'public');
            $data['file_path'] = 'letters/' . $filename;
        }

        // If this is a draft being sent, generate proper letter number
        $wasDraft = $letter->status === 'draft';
        $willBeSent = $request->input('status') !== 'draft' && $request->has('status');

        if ($wasDraft && $willBeSent && empty($letter->letter_number) && isset($data['status'])) {
            $data['letter_number'] = $this->generateLetterNumber($letter->letter_type, $letter->division);
        }

        $letter->update($data);

        // Send notification if status changed to a non-draft status
        if (isset($data['status']) && $data['status'] !== $letter->getOriginal('status')) {
            if ($data['status'] !== 'draft') {
                NotificationService::sendLetterNotification($letter, $data['status']);

                // Also send email notification if enabled
                $emailService = new \App\Services\EmailNotificationService();
                $emailService->sendLetterNotification($letter, $data['status']);
            }
        }

        return redirect()->route('letters.show', $letter)
            ->with('success', 'Surat berhasil diperbarui!');
    }

    public function destroy(Letter $letter)
    {
        $this->authorize('delete', $letter);
        
        $letter->delete();
        
        return redirect()->route('letters.index')
            ->with('success', 'Surat berhasil dihapus!');
    }

    public function download(Letter $letter)
    {
        $this->authorize('view', $letter);
        
        if (!$letter->file_path) {
            return back()->with('error', 'File lampiran tidak ditemukan!');
        }

        $filePath = storage_path('app/public/' . $letter->file_path);
        
        if (!file_exists($filePath)) {
            return back()->with('error', 'File tidak ditemukan di server!');
        }

        return response()->download($filePath);
    }

    private function generateLetterNumber($type, $division)
    {
        $prefix = $type === 'incoming' ? 'SM' : 'SK';
        $year = date('Y');
        $month = date('m');
        
        $count = Letter::where('letter_type', $type)
            ->where('division', $division)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count() + 1;
        
        // Include division to reflect numbering per division
        return sprintf('%s/%s/%s/%s/%04d', strtoupper($division ?? 'GEN'), $prefix, $year, $month, $count);
    }
}
