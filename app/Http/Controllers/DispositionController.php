<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposition;
use App\Models\Letter;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Cache;

class DispositionController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Optimisasi: Gunakan eager loading dengan field spesifik
        $query = Disposition::with([
            'letter:id,subject,letter_number,letter_type',
            'fromUser:id,name',
            'toUser:id,name'
        ]);

        // Filter based on user role
        if ($user->isStaff()) {
            $query->where('to_user_id', $user->id);
        } elseif ($user->isPimpinan()) {
            $query->where(function($q) use ($user) {
                $q->where('from_user_id', $user->id)
                  ->orWhere('to_user_id', $user->id);
            });
        }

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('note', 'like', "%{$search}%")
                  ->orWhereHas('letter', function($letterQuery) use ($search) {
                      $letterQuery->where('subject', 'like', "%{$search}%")
                                 ->orWhere('letter_number', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->get('priority'));
        }

        if ($request->filled('due_date_from')) {
            $query->whereDate('due_date', '>=', $request->get('due_date_from'));
        }

        if ($request->filled('due_date_to')) {
            $query->whereDate('due_date', '<=', $request->get('due_date_to'));
        }

        $dispositions = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('dispositions.index', compact('dispositions'));
    }

    public function create()
    {
        // Cache letters dan users untuk mengurangi query
        $letters = Cache::remember('user_letters_' . auth()->id(), 300, function() {
            return Letter::where('status', '!=', 'completed')
                ->where('created_by', auth()->id())
                ->select('id', 'subject', 'letter_number')
                ->get();
        });
            
        $users = Cache::remember('active_users_for_disposition', 600, function() {
            return User::where('is_active', true)
                ->where('id', '!=', auth()->id())
                ->select('id', 'name', 'division')
                ->get();
        });

        return view('dispositions.create', compact('letters', 'users'));
    }

    public function store(Request $request)
    {
        // Clean the input before validation
        $cleanInput = $request->all();

        // Only validate subject and content if we're creating a new letter
        $rules = [
            'letter_id' => 'nullable|exists:letters,id',
            'to_user_id' => 'required|exists:users,id',
            'note' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date|after:today',
        ];

        // Add validation for subject and content only if letter_id is not provided
        if (!$request->filled('letter_id')) {
            $rules['subject'] = 'required|string|max:255';
            $rules['content'] = 'required|string';
        }

        $request->validate($rules);

        $data = $request->only(['note', 'priority', 'due_date', 'to_user_id']);
        $data['from_user_id'] = auth()->id();
        $data['status'] = 'pending';

        // Jika tidak ada letter_id, buat surat otomatis
        if ($request->filled('letter_id')) {
            $data['letter_id'] = $request->letter_id;
        } else {
            $letter = Letter::create([
                'subject' => trim($request->subject),
                'content' => trim($request->content),
                'letter_type' => 'outgoing',
                'letter_number' => $this->generateLetterNumber('outgoing', auth()->user()->division),
                'created_by' => auth()->id(),
                'assigned_to' => $request->to_user_id,
                'status' => 'pending',
                'priority' => $request->priority,
                'division' => auth()->user()->division,
                'company_id' => auth()->user()->company_id,
                'date_sent' => now()
            ]);

            $data['letter_id'] = $letter->id;
        }

        $disposition = Disposition::create($data);

        // Update letter status after creating disposition
        if (isset($data['letter_id'])) {
            $letter = Letter::find($data['letter_id']);
            if ($letter) {
                $this->updateLetterStatusBasedOnDispositions($letter);
            }
        }

        // Send notification to assigned user
        NotificationService::sendDispositionNotification($disposition);

        return redirect()->route('dispositions.show', $disposition)
            ->with('success', 'Disposisi berhasil dibuat!');
    }

    public function show(Disposition $disposition)
    {
        $this->authorize('view', $disposition);
        
        $disposition->load(['letter', 'fromUser', 'toUser']);
        
        return view('dispositions.show', compact('disposition'));
    }

    public function edit(Disposition $disposition)
    {
        $this->authorize('update', $disposition);
        
        $users = User::where('is_active', true)->get();
        
        return view('dispositions.edit', compact('disposition', 'users'));
    }

    public function update(Request $request, Disposition $disposition)
    {
        $this->authorize('update', $disposition);

        $request->validate([
            'note' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date|after:today'
        ]);

        $disposition->update($request->all());

        // Update letter status when disposition is updated
        $this->updateLetterStatusBasedOnDispositions($disposition->letter);

        return redirect()->route('dispositions.show', $disposition)
            ->with('success', 'Disposisi berhasil diperbarui!');
    }

    

    public function destroy(Disposition $disposition)
    {
        $this->authorize('delete', $disposition);

        $letter = $disposition->letter; // Store reference before deletion
        $disposition->delete();

        // Update letter status after deleting disposition
        if ($letter) {
            $this->updateLetterStatusBasedOnDispositions($letter);
        }

        return redirect()->route('dispositions.index')
            ->with('success', 'Disposisi berhasil dihapus!');
    }

    public function updateStatus(Request $request, Disposition $disposition)
    {
        $this->authorize('update', $disposition);

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,rejected'
        ]);

        $oldStatus = $disposition->status;
        $disposition->update([
            'status' => $request->status,
            'completed_at' => $request->status === 'completed' ? now() : null
        ]);

        // Update letter status when disposition status is changed
        $this->updateLetterStatusBasedOnDispositions($disposition->letter);

        if ($oldStatus !== $request->status) {
            \App\Services\NotificationService::send(
                $disposition->from_user_id,
                'disposition',
                'Status Disposisi Diperbarui',
                "Disposisi untuk surat '{$disposition->letter->subject}' telah diubah menjadi {$request->status}",
                [
                    'disposition_id' => $disposition->id,
                    'letter_id' => $disposition->letter_id,
                    'new_status' => $request->status
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Status disposisi berhasil diperbarui'
        ]);
    }

    private function updateLetterStatusBasedOnDispositions($letter)
    {
        if (!$letter) {
            return;
        }

        // Get disposition status counts directly from database for efficiency
        $totalDispositions = $letter->dispositions()->count();

        if ($totalDispositions > 0) {
            $completedCount = $letter->dispositions()->where('status', 'completed')->count();
            $rejectedCount = $letter->dispositions()->where('status', 'rejected')->count();

            // Count all completed and rejected as "done"
            $doneCount = $completedCount + $rejectedCount;

            if ($completedCount > 0 && $doneCount === $totalDispositions) {
                // All dispositions are either completed or rejected (none still pending/in_progress)
                $letter->update(['status' => 'completed']);
            } elseif ($doneCount > 0 && $doneCount < $totalDispositions) {
                // Some dispositions are done but some are still pending
                $letter->update(['status' => 'in_progress']);
            } else {
                // No dispositions are completed or rejected - all still pending
                $letter->update(['status' => 'pending']);
            }
        } else {
            // If no dispositions, set letter status to pending
            $letter->update(['status' => 'pending']);
        }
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
        
        return sprintf('%s/%s/%s/%s/%04d', strtoupper($division ?? 'GEN'), $prefix, $year, $month, $count);
    }
}
