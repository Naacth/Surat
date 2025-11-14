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
        $type = $request->get('type', 'incoming');
        $user = auth()->user();
        
        // Optimisasi: Gunakan eager loading dan index yang tepat
        $query = Letter::with(['creator:id,name', 'assignee:id,name'])
            ->where('letter_type', $type);

        // Scope by company if present
        if ($user->company_id) {
            $query->where('company_id', $user->company_id);
        }

        // Filter based on user role - optimisasi dengan index
        if ($user->isAdmin() || $user->isDirektur()) {
            // can view all of selected type
        } elseif ($user->isStaff()) {
            $query->where(function($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id);
            });
        } elseif ($user->isPimpinan()) {
            $query->where(function($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id)
                  ->orWhere('division', $user->division);
            });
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
        return view('letters.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'letter_type' => 'required|in:incoming,outgoing',
            'letter_number' => 'nullable|required_if:letter_type,incoming|string|max:255|unique:letters,letter_number',
            'sender' => 'nullable|required_if:letter_type,incoming|string|max:255',
            'recipient' => 'nullable|required_if:letter_type,outgoing|string|max:255',
            'date_received' => 'nullable|required_if:letter_type,incoming|date',
            'date_sent' => 'nullable|required_if:letter_type,outgoing|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|exists:users,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'attachment_link' => 'nullable|url|max:2048'
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();
        $data['status'] = 'draft';
        $data['division'] = auth()->user()->division;
        $data['company_id'] = auth()->user()->company_id;

        // Letter number: manual for incoming, auto for outgoing per division
        if ($data['letter_type'] === 'incoming') {
            // use provided letter_number (validated above)
        } else {
            $data['letter_number'] = $this->generateLetterNumber($data['letter_type'], $data['division']);
        }

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('letters', $filename, 'public');
            $data['file_path'] = 'letters/' . $filename;
        }

        $letter = Letter::create($data);

        // Send notification if assigned to someone
        if ($letter->assigned_to && $letter->assigned_to !== $letter->created_by) {
            NotificationService::sendLetterNotification($letter, 'dibuat');
            
            // Also send email notification if enabled
            $emailService = new \App\Services\EmailNotificationService();
            $emailService->sendLetterNotification($letter, 'created');
        }

        return redirect()->route('letters.show', $letter)
            ->with('success', 'Surat berhasil dibuat!');
    }

    public function show(Letter $letter)
    {
        $this->authorize('view', $letter);
        
        $letter->load(['creator', 'assignee', 'dispositions.fromUser', 'dispositions.toUser']);
        
        return view('letters.show', compact('letter'));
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

        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'sender' => 'nullable|required_if:letter_type,incoming|string|max:255',
            'recipient' => 'nullable|required_if:letter_type,outgoing|string|max:255',
            'date_received' => 'nullable|required_if:letter_type,incoming|date',
            'date_sent' => 'nullable|required_if:letter_type,outgoing|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:draft,pending,approved,rejected,completed',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'attachment_link' => 'nullable|url|max:2048'
        ]);

        // For incoming letters, allow editing letter_number but keep unique, ignoring current record
        if ($request->get('letter_type', $letter->letter_type) === 'incoming') {
            $request->validate([
                'letter_number' => 'required|string|max:255|unique:letters,letter_number,' . $letter->id,
            ]);
        }

        $data = $request->all();

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('letters', $filename, 'public');
            $data['file_path'] = 'letters/' . $filename;
        }

        $letter->update($data);

        // Send notification if status changed
        if ($data['status'] !== $letter->getOriginal('status')) {
            NotificationService::sendLetterNotification($letter, $data['status']);
            
            // Also send email notification if enabled
            $emailService = new \App\Services\EmailNotificationService();
            $emailService->sendLetterNotification($letter, $data['status']);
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
