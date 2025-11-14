<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\Disposition;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    // Data Laporan per Divisi untuk Staff
    public function dataLaporanDivisi()
    {
        $user = Auth::user();
        
        if (!$user->isStaff()) {
            abort(403, 'Akses ditolak. Hanya staff yang dapat mengakses halaman ini.');
        }

        // Statistik surat untuk divisi staff
        $division = $user->division;
        
        $letterStats = Letter::where('division', $division)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN `letter_type` = "incoming" THEN 1 ELSE 0 END) as incoming,
                SUM(CASE WHEN `letter_type` = "outgoing" THEN 1 ELSE 0 END) as outgoing,
                SUM(CASE WHEN `status` = "pending" THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN `status` = "completed" THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN `status` = "draft" THEN 1 ELSE 0 END) as draft
            ')->first();

        // Statistik disposisi untuk divisi staff
        $dispositionStats = Disposition::whereHas('toUser', function($q) use ($division) {
                $q->where('division', $division);
            })
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN `status` = "pending" THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN `status` = "completed" THEN 1 ELSE 0 END) as completed
            ')->first();

        // Statistik surat per bulan untuk divisi (12 bulan terakhir)
        $monthlyLetters = Letter::where('division', $division)
            ->selectRaw('
                DATE_FORMAT(`created_at`, "%Y-%m") as month,
                COUNT(*) as count,
                SUM(CASE WHEN `letter_type` = "incoming" THEN 1 ELSE 0 END) as incoming,
                SUM(CASE WHEN `letter_type` = "outgoing" THEN 1 ELSE 0 END) as outgoing
            ')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top 5 staff di divisi dengan surat terbanyak
        $topStaff = User::where('division', $division)
            ->where('role', 'staff')
            ->get()
            ->map(function($user) use ($division) {
                $letterCount = Letter::where('division', $division)
                    ->where(function($q) use ($user) {
                        $q->where('created_by', $user->id)
                          ->orWhere('assigned_to', $user->id);
                    })
                    ->count();
                
                return (object)[
                    'id' => $user->id,
                    'name' => $user->name,
                    'position' => $user->position,
                    'letter_count' => $letterCount
                ];
            })
            ->sortByDesc('letter_count')
            ->take(5)
            ->values();

        return view('staff.data-laporan-divisi', compact(
            'division',
            'letterStats',
            'dispositionStats',
            'monthlyLetters',
            'topStaff'
        ));
    }

    // Arsip Surat per Bulan untuk Staff
    public function arsipSurat(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isStaff()) {
            abort(403, 'Akses ditolak. Hanya staff yang dapat mengakses halaman ini.');
        }

        // Get selected month from request
        $selectedMonth = $request->get('month', '');
        
        // Get all available months for this staff
        $availableMonths = Letter::where(function($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id)
                  ->orWhere('division', $user->division);
            })
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month')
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
                ->where(function($q) use ($user) {
                    $q->where('created_by', $user->id)
                      ->orWhere('assigned_to', $user->id)
                      ->orWhere('division', $user->division);
                })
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
        
        return view('staff.arsip-surat', compact('monthlyLetters', 'availableMonths', 'selectedMonth'));
    }
}

