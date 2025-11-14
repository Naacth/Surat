<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\Disposition;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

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

        // Filter berdasarkan bulan (arsip per bulan)
        if ($request->has('month') && $request->month) {
            $query->whereMonth('created_at', date('m', strtotime($request->month . '-01')))
                  ->whereYear('created_at', date('Y', strtotime($request->month . '-01')));
        }

        // Filter berdasarkan tahun
        if ($request->has('year') && $request->year) {
            $query->whereYear('created_at', $request->year);
        }

        // Filter berdasarkan jenis file
        if ($request->has('file_type') && $request->file_type !== 'all') {
            if ($request->file_type === 'word') {
                $query->where(function($q) {
                    $q->where('file_path', 'like', '%.doc')
                      ->orWhere('file_path', 'like', '%.docx');
                });
            } elseif ($request->file_type === 'excel') {
                $query->where(function($q) {
                    $q->where('file_path', 'like', '%.xls')
                      ->orWhere('file_path', 'like', '%.xlsx');
                });
            } elseif ($request->file_type === 'pdf') {
                $query->where('file_path', 'like', '%.pdf');
            } elseif ($request->file_type === 'image') {
                $query->where(function($q) {
                    $q->where('file_path', 'like', '%.jpg')
                      ->orWhere('file_path', 'like', '%.jpeg')
                      ->orWhere('file_path', 'like', '%.png')
                      ->orWhere('file_path', 'like', '%.gif');
                });
            } elseif ($request->file_type === 'link') {
                $query->whereNotNull('attachment_link');
            }
        }

        $letters = $query->paginate(20)->appends($request->query());
        
        // Get available months and years for filter
        $availableMonths = Letter::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month');
        
        $availableYears = Letter::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        
        // Get divisions for filter
        $divisions = User::selectRaw('DISTINCT division')
            ->whereNotNull('division')
            ->where('division', '!=', '')
            ->orderBy('division')
            ->pluck('division');

        return view('leader.letters', compact('letters', 'availableMonths', 'availableYears', 'divisions'));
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

    // Data File - File Management dengan klasifikasi jenis file
    public function dataFile(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Letter::where(function($q) {
                $q->whereNotNull('file_path')
                  ->orWhereNotNull('attachment_link');
            })
            ->with(['creator:id,name,division'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan jenis file
        if ($request->has('file_type') && $request->file_type !== 'all') {
            if ($request->file_type === 'word') {
                $query->where(function($q) {
                    $q->where('file_path', 'like', '%.doc')
                      ->orWhere('file_path', 'like', '%.docx');
                });
            } elseif ($request->file_type === 'excel') {
                $query->where(function($q) {
                    $q->where('file_path', 'like', '%.xls')
                      ->orWhere('file_path', 'like', '%.xlsx');
                });
            } elseif ($request->file_type === 'pdf') {
                $query->where('file_path', 'like', '%.pdf');
            } elseif ($request->file_type === 'image') {
                $query->where(function($q) {
                    $q->where('file_path', 'like', '%.jpg')
                      ->orWhere('file_path', 'like', '%.jpeg')
                      ->orWhere('file_path', 'like', '%.png')
                      ->orWhere('file_path', 'like', '%.gif');
                });
            } elseif ($request->file_type === 'link') {
                $query->whereNotNull('attachment_link');
            }
        }

        $letters = $query->paginate(20)->appends($request->query());

        return view('leader.data-file', compact('letters'));
    }

    // Data Laporan - Reports dengan statistik lengkap
    public function dataLaporan()
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        // Statistik Surat
        $letterStats = Letter::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN `letter_type` = "incoming" THEN 1 ELSE 0 END) as incoming,
            SUM(CASE WHEN `letter_type` = "outgoing" THEN 1 ELSE 0 END) as outgoing,
            SUM(CASE WHEN `status` = "pending" THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN `status` = "completed" THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN `status` = "draft" THEN 1 ELSE 0 END) as draft,
            SUM(CASE WHEN `priority` = "urgent" THEN 1 ELSE 0 END) as urgent,
            SUM(CASE WHEN `priority` = "high" THEN 1 ELSE 0 END) as high_priority_count
        ')->first();

        // Statistik Disposisi
        $dispositionStats = Disposition::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN `status` = "pending" THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN `status` = "completed" THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN `priority` = "urgent" THEN 1 ELSE 0 END) as urgent,
            SUM(CASE WHEN `priority` = "high" THEN 1 ELSE 0 END) as high_priority_count
        ')->first();

        // Statistik User Activity
        $userActivity = User::selectRaw('
            COUNT(*) as total_users,
            SUM(CASE WHEN `role` = "admin" THEN 1 ELSE 0 END) as admin_count,
            SUM(CASE WHEN `role` = "pimpinan" THEN 1 ELSE 0 END) as pimpinan_count,
            SUM(CASE WHEN `role` = "staff" THEN 1 ELSE 0 END) as staff_count,
            SUM(CASE WHEN `is_active` = 1 THEN 1 ELSE 0 END) as active_users,
            SUM(CASE WHEN `email_notifications` = 1 THEN 1 ELSE 0 END) as email_enabled_users
        ')->first();

        // Statistik Surat per Bulan (12 bulan terakhir)
        $monthlyLetters = Letter::selectRaw('
            DATE_FORMAT(`created_at`, "%Y-%m") as month,
            COUNT(*) as count,
            SUM(CASE WHEN `letter_type` = "incoming" THEN 1 ELSE 0 END) as incoming,
            SUM(CASE WHEN `letter_type` = "outgoing" THEN 1 ELSE 0 END) as outgoing
        ')
        ->where('created_at', '>=', now()->subMonths(12))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Statistik Surat per Divisi
        $lettersByDivision = Letter::selectRaw('
            `division`,
            COUNT(*) as count,
            SUM(CASE WHEN `letter_type` = "incoming" THEN 1 ELSE 0 END) as incoming,
            SUM(CASE WHEN `letter_type` = "outgoing" THEN 1 ELSE 0 END) as outgoing
        ')
        ->whereNotNull('division')
        ->groupBy('division')
        ->orderBy('count', 'desc')
        ->get();

        // Top 5 Users dengan surat terbanyak
        $topUsers = User::selectRaw('
            users.id,
            users.name,
            users.division,
            users.position,
            (
                SELECT COUNT(*) FROM letters 
                WHERE letters.created_by = users.id OR letters.assigned_to = users.id
            ) as letter_count
        ')
        ->orderBy('letter_count', 'desc')
        ->limit(5)
        ->get();

        return view('leader.data-laporan', compact(
            'letterStats',
            'dispositionStats',
            'userActivity',
            'monthlyLetters',
            'lettersByDivision',
            'topUsers'
        ));
    }

    // Data User - Read Only
    public function dataUser()
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        $users = User::with('company:id,name')
            ->select('id', 'name', 'email', 'role', 'division', 'position', 'phone', 'is_active', 'company_id', 'created_at', 'email_notifications')
            ->where('is_superadmin', false) // Exclude superadmin
            ->paginate(10);
        
        return view('leader.data-user', compact('users'));
    }

    // Data Perusahaan - View Only
    public function dataPerusahaan()
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        $companies = Company::orderBy('name')->paginate(10);
        return view('leader.data-perusahaan', compact('companies'));
    }

    // Arsip Surat Perbulan - Monthly Letter Archive
    public function arsipSurat(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isPimpinan()) {
            abort(403, 'Akses ditolak.');
        }

        // Get selected month from request
        $selectedMonth = $request->get('month', '');
        
        // Get all available months
        $availableMonths = Letter::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
            ->distinct()
            ->orderBy('month', 'desc')
            ->pluck('month');
        
        // Get letters grouped by month
        $monthlyLetters = [];
        foreach ($availableMonths as $month) {
            $year = date('Y', strtotime($month . '-01'));
            $monthNum = date('m', strtotime($month . '-01'));
            $monthName = date('F Y', strtotime($month . '-01'));
            
            $letters = Letter::with(['creator:id,name,division', 'assignee:id,name,division'])
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $monthNum)
                ->orderBy('created_at', 'desc')
                ->get();
            
            if ($letters->count() > 0) {
                $monthlyLetters[$month] = [
                    'month' => $month,
                    'month_name' => $monthName,
                    'year' => $year,
                    'month_num' => $monthNum,
                    'letters' => $letters,
                    'total' => $letters->count(),
                    'incoming' => $letters->where('letter_type', 'incoming')->count(),
                    'outgoing' => $letters->where('letter_type', 'outgoing')->count(),
                    'completed' => $letters->where('status', 'completed')->count(),
                    'pending' => $letters->where('status', 'pending')->count(),
                ];
            }
        }
        
        return view('leader.arsip-surat', compact('monthlyLetters', 'availableMonths', 'selectedMonth'));
    }
}
