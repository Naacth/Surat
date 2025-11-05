<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\Disposition;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class LeaderDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Pastikan hanya pimpinan yang bisa akses
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak. Hanya pimpinan yang dapat mengakses dashboard ini.');
        }
        
        // Cache statistics untuk 5 menit
        $cacheKey = "leader_dashboard_stats";
        $stats = Cache::remember($cacheKey, 300, function() {
            return $this->getLeaderStatistics();
        });
        
        // Cache recent letters untuk 2 menit
        $recentCacheKey = "leader_recent_letters";
        $recent_letters = Cache::remember($recentCacheKey, 120, function() {
            return $this->getRecentLetters();
        });
        
        // Cache staff statistics
        $staffCacheKey = "leader_staff_stats";
        $staff_stats = Cache::remember($staffCacheKey, 300, function() {
            return $this->getStaffStatistics();
        });
        
        return view('leader-dashboard', compact('stats', 'recent_letters', 'staff_stats'));
    }

    private function getLeaderStatistics()
    {
        // Pimpinan bisa melihat semua surat dan disposisi
        $letterStats = Letter::selectRaw('
            COUNT(*) as total_letters,
            SUM(CASE WHEN letter_type = "incoming" THEN 1 ELSE 0 END) as incoming_letters,
            SUM(CASE WHEN letter_type = "outgoing" THEN 1 ELSE 0 END) as outgoing_letters,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_letters,
            SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_letters
        ')->first();
        
        $dispositionStats = Disposition::selectRaw('
            COUNT(*) as total_dispositions,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_dispositions,
            SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_dispositions
        ')->first();
        
        return [
            'total_letters' => $letterStats->total_letters ?? 0,
            'incoming_letters' => $letterStats->incoming_letters ?? 0,
            'outgoing_letters' => $letterStats->outgoing_letters ?? 0,
            'pending_letters' => $letterStats->pending_letters ?? 0,
            'completed_letters' => $letterStats->completed_letters ?? 0,
            'total_dispositions' => $dispositionStats->total_dispositions ?? 0,
            'pending_dispositions' => $dispositionStats->pending_dispositions ?? 0,
            'completed_dispositions' => $dispositionStats->completed_dispositions ?? 0,
        ];
    }

    private function getRecentLetters()
    {
        return Letter::with(['creator:id,name,division', 'assignee:id,name,division'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    private function getStaffStatistics()
    {
        // Ambil semua divisi yang memiliki staff aktif
        $divisions = User::where('role', 'staff')
            ->where('is_active', true)
            ->whereNotNull('division')
            ->distinct()
            ->pluck('division')
            ->sort()
            ->values();

        $divisionStats = [];

        foreach ($divisions as $division) {
            // Hitung jumlah staff di divisi ini
            $staffCount = User::where('role', 'staff')
                ->where('is_active', true)
                ->where('division', $division)
                ->count();

            // Hitung statistik surat untuk divisi ini
            $letterStats = Letter::whereHas('creator', function($q) use ($division) {
                    $q->where('division', $division);
                })
                ->selectRaw('
                    COUNT(*) as total_letters,
                    SUM(CASE WHEN `letter_type` = "incoming" THEN 1 ELSE 0 END) as incoming_letters,
                    SUM(CASE WHEN `letter_type` = "outgoing" THEN 1 ELSE 0 END) as outgoing_letters
                ')
                ->first();

            // Hitung statistik disposisi untuk divisi ini
            $dispositionStats = Disposition::whereHas('toUser', function($q) use ($division) {
                    $q->where('division', $division);
                })
                ->selectRaw('
                    COUNT(*) as total_dispositions,
                    SUM(CASE WHEN `status` = "pending" THEN 1 ELSE 0 END) as pending_dispositions
                ')
                ->first();

            $divisionStats[] = [
                'division' => $division,
                'staff_count' => $staffCount,
                'total_letters' => $letterStats->total_letters ?? 0,
                'incoming_letters' => $letterStats->incoming_letters ?? 0,
                'outgoing_letters' => $letterStats->outgoing_letters ?? 0,
                'total_dispositions' => $dispositionStats->total_dispositions ?? 0,
                'pending_dispositions' => $dispositionStats->pending_dispositions ?? 0,
            ];
        }

        return [
            'division_list' => $divisionStats
        ];
    }

    public function getAllLetters(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Letter::with(['creator:id,name,division', 'assignee:id,name,division'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan divisi jika dipilih
        if ($request->has('division') && $request->division !== 'all') {
            $query->whereHas('creator', function($q) use ($request) {
                $q->where('division', $request->division);
            });
        }

        // Filter berdasarkan tipe surat
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('letter_type', $request->type);
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $letters = $query->paginate(20);

        return view('leader.letters', compact('letters'));
    }

    public function getAllDispositions(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Disposition::with([
            'letter:id,subject,letter_type',
            'fromUser:id,name,division',
            'toUser:id,name,division'
        ])->orderBy('created_at', 'desc');

        // Filter berdasarkan divisi
        if ($request->has('division') && $request->division !== 'all') {
            $query->whereHas('toUser', function($q) use ($request) {
                $q->where('division', $request->division);
            });
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $dispositions = $query->paginate(20);

        return view('leader.dispositions', compact('dispositions'));
    }

    public function getStaffLetters($staffId)
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        $staff = User::where('role', 'staff')->findOrFail($staffId);
        
        $letters = Letter::with(['creator:id,name', 'assignee:id,name'])
            ->where(function($q) use ($staffId) {
                $q->where('created_by', $staffId)
                  ->orWhere('assigned_to', $staffId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('leader.staff-letters', compact('staff', 'letters'));
    }

    public function getStaffDispositions($staffId)
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        $staff = User::where('role', 'staff')->findOrFail($staffId);
        
        $dispositions = Disposition::with([
            'letter:id,subject,letter_type',
            'fromUser:id,name,division',
            'toUser:id,name,division'
        ])
        ->where(function($q) use ($staffId) {
            $q->where('from_user_id', $staffId)
              ->orWhere('to_user_id', $staffId);
        })
        ->orderBy('created_at', 'desc')
        ->paginate(20);

        return view('leader.staff-dispositions', compact('staff', 'dispositions'));
    }
}
