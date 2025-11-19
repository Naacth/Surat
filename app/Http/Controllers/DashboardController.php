<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\Disposition;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Redirect pimpinan ke dashboard khusus
        if ($user->isPimpinan()) {
            return redirect()->route('leader.dashboard');
        }
        
        // Redirect admin biasa ke dashboard admin
        if ($user->isRegularAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        // Redirect superadmin ke dashboard superadmin
        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        }
       // dd($user);
        // Cache statistics untuk 5 menit untuk mengurangi beban database
        $cacheKey = "dashboard_stats_user_{$user->id}";
        $this->getStatistics($user);
        $stats = Cache::remember($cacheKey, 300, function() use ($user) {
            return $this->getStatistics($user);
        });
        
        // Cache recent letters untuk 2 menit
        $recentCacheKey = "recent_letters_user_{$user->id}";
        $recent_letters = Cache::remember($recentCacheKey, 120, function() use ($user) {
            return $this->getRecentLetters($user);
        });
        
        return view('dashboard', compact('stats', 'recent_letters'));
    }

    private function getStatistics($user)
    {
        // Optimisasi: Gunakan satu query dengan conditional aggregation
        $letterQuery = Letter::query();


        // Filter based on user role
        if ($user->isStaff()) {
            $letterQuery->where(function($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id);
            });
        } elseif ($user->isPimpinan()) {
            // Pimpinan bisa melihat semua surat dan disposisi dari semua staff
            // Tidak ada filter khusus, bisa akses semua
        }

        // Gunakan conditional aggregation untuk menghitung semua statistik dalam satu query
        // Dari perspektif pengguna: incoming = ditugaskan ke pengguna, outgoing = dibuat oleh pengguna
     // SIMPAN user id
$userId = $user->id;

// HAPUS kondisi WHERE sebelumnya
$letterQuery->getQuery()->wheres = [];
$letterQuery->getQuery()->bindings['where'] = [];

// SET kondisi baru
$letterQuery->where(function ($q) use ($userId) {
    $q->where('created_by', $userId)
      ->orWhere(function ($q2) use ($userId) {
          $q2->where('assigned_to', $userId)
             ->whereNotIn('status', ['draft']);
      });
});

// SIMPAN QUERY sebelum ->first()
$query = $letterQuery->selectRaw('
            COUNT(*) as total_letters,
            SUM(CASE WHEN assigned_to = ? THEN 1 ELSE 0 END) as incoming_letters,
            SUM(CASE WHEN created_by = ? THEN 1 ELSE 0 END) as outgoing_letters
        ', [$userId, $userId]);

// DEBUG SQL
$sql = vsprintf(
    str_replace('?', '%s', $query->toSql()),
    $query->getBindings()
);



// JALANKAN QUERY
$letterStats = $query->first();



        // Optimisasi: Query dispositions dengan kondisi yang sama
        $dispositionQuery = Disposition::query();
        if ($user->isStaff()) {
            $dispositionQuery->where('to_user_id', $user->id);
        } elseif ($user->isPimpinan()) {
            // Pimpinan bisa melihat semua disposisi dari semua staff
            // Tidak ada filter khusus, bisa akses semua
        }

        $pending_dispositions = $dispositionQuery->where('status', 'pending')->count();

        return [
            'total_letters' => $letterStats->total_letters ?? 0,
            'incoming_letters' => $letterStats->incoming_letters ?? 0,
            'outgoing_letters' => $letterStats->outgoing_letters ?? 0,
            'pending_dispositions' => $pending_dispositions
        ];
    }

    private function getRecentLetters($user)
    {
        $query = Letter::with(['creator:id,name', 'assignee:id,name'])
            ->orderBy('created_at', 'desc')
            ->limit(5);

        // Filter based on user role
        if ($user->isStaff()) {
            $query->where(function($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhere('assigned_to', $user->id);
            });
        } elseif ($user->isPimpinan()) {
            // Pimpinan bisa melihat semua surat dari semua staff
            // Tidak ada filter khusus, bisa akses semua
        }

        return $query->get();
    }
}