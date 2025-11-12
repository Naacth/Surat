<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\Disposition;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            // Hanya admin biasa (bukan superadmin) yang bisa akses
            if (!$user->isRegularAdmin()) {
                abort(403, 'Akses ditolak. Hanya Admin yang dapat mengakses halaman ini.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        // Cache statistics untuk 5 menit
        $cacheKey = "admin_dashboard_stats";
        $stats = Cache::remember($cacheKey, 300, function() {
            return $this->getAdminStatistics();
        });
        
        return view('admin.dashboard', compact('stats'));
    }

    private function getAdminStatistics()
    {
        // Statistik untuk admin biasa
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
        
        $userStats = User::selectRaw('
            COUNT(*) as total_users,
            SUM(CASE WHEN role = "staff" THEN 1 ELSE 0 END) as staff_count,
            SUM(CASE WHEN role = "pimpinan" THEN 1 ELSE 0 END) as pimpinan_count,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_users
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
            'total_users' => $userStats->total_users ?? 0,
            'staff_count' => $userStats->staff_count ?? 0,
            'pimpinan_count' => $userStats->pimpinan_count ?? 0,
            'active_users' => $userStats->active_users ?? 0,
        ];
    }

    // Data Aplikasi - Settings/Configuration
    public function dataAplikasi()
    {
        return view('admin.data-aplikasi');
    }

    // Data Master - Master Data
    public function dataMaster()
    {
        return view('admin.data-master');
    }

    // Jenis Surat - Menampilkan Surat Masuk, Surat Keluar, dan Disposisi
    public function jenisSurat(Request $request)
    {
        $type = $request->get('type', 'all'); // all, incoming, outgoing, disposition
        
        $data = [];
        
        if ($type === 'all' || $type === 'incoming') {
            $data['incoming'] = Letter::where('letter_type', 'incoming')
                ->with(['creator:id,name,division'])
                ->orderBy('created_at', 'desc')
                ->paginate(10, ['*'], 'incoming_page');
        }
        
        if ($type === 'all' || $type === 'outgoing') {
            $data['outgoing'] = Letter::where('letter_type', 'outgoing')
                ->with(['creator:id,name,division'])
                ->orderBy('created_at', 'desc')
                ->paginate(10, ['*'], 'outgoing_page');
        }
        
        if ($type === 'all' || $type === 'disposition') {
            $data['dispositions'] = Disposition::with([
                    'letter:id,letter_number,subject,letter_type',
                    'fromUser:id,name,division',
                    'toUser:id,name,division'
                ])
                ->orderBy('created_at', 'desc')
                ->paginate(10, ['*'], 'disposition_page');
        }
        
        return view('admin.data-master.jenis-surat', compact('data', 'type'));
    }

    // Data Perusahaan
    public function dataPerusahaan()
    {
        $companies = Company::orderBy('name')->paginate(10);
        return view('admin.data-master.data-perusahaan', compact('companies'));
    }

    // Edit Perusahaan
    public function editCompany($id)
    {
        $company = Company::findOrFail($id);
        return view('admin.data-master.edit-perusahaan', compact('company'));
    }

    // Update Perusahaan
    public function updateCompany(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ], [
                'name.required' => 'Nama perusahaan wajib diisi.',
                'name.max' => 'Nama perusahaan maksimal 255 karakter.',
                'logo.image' => 'File yang diupload harus berupa gambar.',
                'logo.mimes' => 'Format gambar yang diizinkan: JPEG, PNG, JPG, GIF, WEBP.',
                'logo.max' => 'Ukuran gambar maksimal 2MB.',
            ]);

            $data = [
                'name' => $request->name,
            ];

            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                
                // Validasi tambahan
                if (!$file->isValid()) {
                    return back()->withErrors(['logo' => 'File yang diupload tidak valid.'])->withInput();
                }

                // Hapus logo lama jika ada
                if ($company->logo_path && Storage::disk('public')->exists($company->logo_path)) {
                    Storage::disk('public')->delete($company->logo_path);
                }
                
                // Simpan logo baru
                $logoPath = $file->store('company-logos', 'public');
                $data['logo_path'] = $logoPath;
            }

            $company->update($data);

            return redirect()->route('admin.data-master.data-perusahaan')->with('success', 'Perusahaan berhasil diupdate');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Error updating company: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengupdate perusahaan: ' . $e->getMessage()])->withInput();
        }
    }

    // Data Divisi
    public function dataDivisi()
    {
        $divisions = User::selectRaw('division, COUNT(*) as user_count')
            ->whereNotNull('division')
            ->where('division', '!=', '')
            ->groupBy('division')
            ->orderBy('division')
            ->get();
        
        // Get users per division
        $divisionUsers = [];
        foreach ($divisions as $div) {
            $divisionUsers[$div->division] = User::where('division', $div->division)
                ->select('id', 'name', 'email', 'role', 'position', 'is_active')
                ->orderBy('name')
                ->get();
        }
        
        return view('admin.data-master.data-divisi', compact('divisions', 'divisionUsers'));
    }

    // Data Surat - Letters Management
    public function dataSurat(Request $request)
    {
        $query = Letter::with(['creator:id,name,division', 'assignee:id,name,division'])
            ->orderBy('created_at', 'desc');

        if ($request->has('type') && $request->type !== 'all') {
            $query->where('letter_type', $request->type);
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $letters = $query->paginate(20);
        return view('admin.data-surat', compact('letters'));
    }

    // Data File - File Management
    public function dataFile()
    {
        $letters = Letter::whereNotNull('file_path')
            ->orWhereNotNull('attachment_link')
            ->with(['creator:id,name'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.data-file', compact('letters'));
    }

    // Data Laporan - Reports dengan statistik lengkap
    public function dataLaporan()
    {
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

        // Statistik Surat per Bulan (6 bulan terakhir)
        $monthlyLetters = Letter::selectRaw('
            DATE_FORMAT(`created_at`, "%Y-%m") as month,
            COUNT(*) as count,
            SUM(CASE WHEN `letter_type` = "incoming" THEN 1 ELSE 0 END) as incoming,
            SUM(CASE WHEN `letter_type` = "outgoing" THEN 1 ELSE 0 END) as outgoing
        ')
        ->where('created_at', '>=', now()->subMonths(6))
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
            (
                SELECT COUNT(*) FROM letters 
                WHERE letters.created_by = users.id OR letters.assigned_to = users.id
            ) as letter_count
        ')
        ->orderBy('letter_count', 'desc')
        ->limit(5)
        ->get();

        return view('admin.data-laporan', compact(
            'letterStats',
            'dispositionStats',
            'userActivity',
            'monthlyLetters',
            'lettersByDivision',
            'topUsers'
        ));
    }

    // Data User - User Management (Admin biasa bisa lihat dan edit user, tapi tidak bisa hapus)
    public function dataUser()
    {
        $users = User::with('company:id,name')
            ->select('id', 'name', 'email', 'role', 'division', 'position', 'phone', 'is_active', 'company_id', 'created_at', 'email_notifications')
            ->paginate(10);
        
        return view('admin.data-user', compact('users'));
    }

    // Edit User
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $companies = Company::select('id', 'name')->orderBy('name')->get();
        
        // Admin biasa tidak bisa edit superadmin
        if ($user->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit Super Admin.');
        }
        
        return view('admin.users.edit', compact('user', 'companies'));
    }

    // Update User
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Admin biasa tidak bisa edit superadmin
        if ($user->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit Super Admin.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:admin,pimpinan,staff',
            'division' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'company_id' => 'nullable|exists:companies,id',
            'is_active' => 'boolean',
            'email_notifications' => 'boolean'
        ]);

        $data = $request->only(['name', 'email', 'role', 'division', 'position', 'phone', 'company_id']);
        
        // Admin biasa tidak bisa mengubah is_superadmin
        // Tetap pertahankan nilai is_superadmin yang ada
        
        $data['is_active'] = $request->has('is_active');
        $data['email_notifications'] = $request->has('email_notifications');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.data-user')->with('success', 'User berhasil diupdate');
    }

    // Kelompok Akses User - User Access Groups
    public function kelompokAksesUser()
    {
        $usersByRole = User::selectRaw('role, COUNT(*) as count')
            ->groupBy('role')
            ->get();
        
        $usersByDivision = User::selectRaw('division, COUNT(*) as count')
            ->whereNotNull('division')
            ->groupBy('division')
            ->orderBy('division')
            ->get();
        
        return view('admin.kelompok-akses-user', compact('usersByRole', 'usersByDivision'));
    }
}
