<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\Disposition;
use App\Models\User;
use App\Models\Company;
use App\Models\Division;
use App\Models\Position;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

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

    // Pengaturan Tanda Tangan & Cap Perusahaan
    public function signatureStamp()
    {
        $company = Company::first(); // Ambil perusahaan pertama, atau bisa juga dari user->company
        if (!$company) {
            $company = Company::create([
                'name' => 'Default Company',
                'is_active' => true
            ]);
        }
        return view('admin.signature-stamp', compact('company'));
    }

    // Update Tanda Tangan & Cap Perusahaan
    public function updateSignatureStamp(Request $request)
    {
        $company = Company::first();
        if (!$company) {
            return redirect()->back()->withErrors(['error' => 'Data perusahaan tidak ditemukan']);
        }

        $request->validate([
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'stamp' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'signature.image' => 'File tanda tangan harus berupa gambar.',
            'signature.mimes' => 'Format tanda tangan yang diizinkan: JPEG, PNG, JPG, GIF, WEBP.',
            'signature.max' => 'Ukuran tanda tangan maksimal 2MB.',
            'stamp.image' => 'File cap perusahaan harus berupa gambar.',
            'stamp.mimes' => 'Format cap perusahaan yang diizinkan: JPEG, PNG, JPG, GIF, WEBP.',
            'stamp.max' => 'Ukuran cap perusahaan maksimal 2MB.',
        ]);

        $data = [];

        if ($request->hasFile('signature')) {
            $file = $request->file('signature');

            // Validasi tambahan
            if (!$file->isValid()) {
                return back()->withErrors(['signature' => 'File tanda tangan yang diupload tidak valid.'])->withInput();
            }

            // Hapus tanda tangan lama jika ada
            if ($company->signature_path && Storage::disk('public')->exists($company->signature_path)) {
                Storage::disk('public')->delete($company->signature_path);
            }

            // Simpan tanda tangan baru
            $signaturePath = $file->store('company_signatures', 'public');
            $data['signature_path'] = $signaturePath;
        }

        if ($request->hasFile('stamp')) {
            $file = $request->file('stamp');

            // Validasi tambahan
            if (!$file->isValid()) {
                return back()->withErrors(['stamp' => 'File cap perusahaan yang diupload tidak valid.'])->withInput();
            }

            // Hapus cap lama jika ada
            if ($company->stamp_path && Storage::disk('public')->exists($company->stamp_path)) {
                Storage::disk('public')->delete($company->stamp_path);
            }

            // Simpan cap baru
            $stampPath = $file->store('company_stamps', 'public');
            $data['stamp_path'] = $stampPath;
        }

        $company->update($data);

        return redirect()->route('admin.signature-stamp')->with('success', 'Tanda tangan dan cap perusahaan berhasil diupdate');
    }


    // Update Perusahaan
    public function updateCompany(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'address' => 'nullable|string',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:20',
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
                'address' => $request->address,
                'email' => $request->email,
                'phone' => $request->phone,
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
        // Get all unique divisions from users table
        $userDivisions = User::selectRaw('DISTINCT division as name')
            ->whereNotNull('division')
            ->where('division', '!=', '')
            ->orderBy('division')
            ->pluck('name');
        
        // Get divisions from divisions table
        $divisionsFromTable = collect();
        try {
            $divisionsFromTable = Division::orderBy('name')->get()->keyBy('name');
        } catch (\Exception $e) {
            // If divisions table doesn't exist, create empty collection
            $divisionsFromTable = collect();
        }
        
        // Merge: Create divisions in table if they don't exist
        $allDivisions = collect();
        foreach ($userDivisions as $divName) {
            if ($divisionsFromTable->has($divName)) {
                // Division exists in table
                $allDivisions->push($divisionsFromTable[$divName]);
            } else {
                // Division doesn't exist in table, create it
                try {
                    $newDivision = Division::create([
                        'name' => $divName,
                        'description' => null,
                        'is_active' => true,
                    ]);
                    $allDivisions->push($newDivision);
                } catch (\Exception $e) {
                    // If can't create, add as object without id
                    $allDivisions->push((object)['name' => $divName, 'division' => $divName, 'id' => null]);
                }
            }
        }
        
        // Also add divisions from table that might not be in users
        foreach ($divisionsFromTable as $div) {
            if (!$allDivisions->contains(function($item) use ($div) {
                return ($item->name ?? $item->division ?? null) === $div->name;
            })) {
                $allDivisions->push($div);
            }
        }
        
        // Sort by name
        $allDivisions = $allDivisions->sortBy(function($div) {
            return $div->name ?? $div->division ?? '';
        })->values();
        
        $divisionUsers = [];
        foreach ($allDivisions as $div) {
            $divisionName = $div->name ?? $div->division ?? null;
            if ($divisionName) {
                $divisionUsers[$divisionName] = User::where('division', $divisionName)
                    ->select('id', 'name', 'email', 'role', 'position', 'is_active')
                    ->orderBy('name')
                    ->get();
            }
        }
        
        return view('admin.data-master.data-divisi', compact('allDivisions', 'divisionUsers'));
    }

    // Create Division
    public function createDivision()
    {
        return view('admin.data-master.create-divisi');
    }

    // Store Division
    public function storeDivision(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            // Check if divisions table exists
            Division::create([
                'name' => $request->name,
                'description' => $request->description,
                'is_active' => true,
            ]);
            return redirect()->route('admin.data-master.data-divisi')->with('success', 'Divisi berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('admin.data-master.data-divisi')->with('error', 'Gagal menambahkan divisi. Pastikan tabel divisions sudah dibuat dengan menjalankan: php artisan migrate');
        }
    }

    // Edit Division
    public function editDivision($id)
    {
        try {
            $division = Division::findOrFail($id);
            return view('admin.data-master.edit-divisi', compact('division'));
        } catch (\Exception $e) {
            return redirect()->route('admin.data-master.data-divisi')->with('error', 'Divisi tidak ditemukan');
        }
    }

    // Update Division
    public function updateDivision(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $division = Division::findOrFail($id);
            $oldName = $division->name;
            
            // Update division
            $division->update([
                'name' => $request->name,
                'description' => $request->description,
            ]);
            
            // If name changed, update all users with old division name
            if ($oldName !== $request->name) {
                User::where('division', $oldName)->update(['division' => $request->name]);
            }
            
            return redirect()->route('admin.data-master.data-divisi')->with('success', 'Divisi berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->route('admin.data-master.data-divisi')->with('error', 'Gagal mengupdate divisi: ' . $e->getMessage());
        }
    }

    // Delete Division
    public function deleteDivision($id)
    {
        try {
            $division = Division::findOrFail($id);
            $divisionName = $division->name;
            
            // Check if division is used by users
            $userCount = User::where('division', $divisionName)->count();
            if ($userCount > 0) {
                // Option: Allow deletion but warn, or prevent deletion
                // For now, we'll prevent deletion if users exist
                return redirect()->route('admin.data-master.data-divisi')->with('error', 'Divisi tidak dapat dihapus karena masih digunakan oleh ' . $userCount . ' user. Silakan pindahkan user terlebih dahulu.');
            }
            
            $division->delete();
            
            return redirect()->route('admin.data-master.data-divisi')->with('success', 'Divisi berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.data-master.data-divisi')->with('error', 'Gagal menghapus divisi: ' . $e->getMessage());
        }
    }

    // Data Jabatan
    public function dataJabatan()
    {
        // Check if positions table exists
        try {
            $positions = Position::orderBy('name')->get();
        } catch (\Exception $e) {
            // If positions table doesn't exist, return empty collection
            $positions = collect([]);
        }
        return view('admin.data-master.data-jabatan', compact('positions'));
    }

    // Create Position
    public function createPosition()
    {
        return view('admin.data-master.create-jabatan');
    }

    // Store Position
    public function storePosition(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            Position::create([
                'name' => $request->name,
                'description' => $request->description,
                'is_active' => true,
            ]);
            return redirect()->route('admin.data-master.data-jabatan')->with('success', 'Jabatan berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('admin.data-master.data-jabatan')->with('error', 'Gagal menambahkan jabatan. Pastikan tabel positions sudah dibuat dengan menjalankan: php artisan migrate');
        }
    }

    // Delete Position
    public function deletePosition($id)
    {
        try {
            $position = Position::findOrFail($id);
            
            // Check if position is used by users
            $userCount = User::where('position', $position->name)->count();
            if ($userCount > 0) {
                return redirect()->route('admin.data-master.data-jabatan')->with('error', 'Jabatan tidak dapat dihapus karena masih digunakan oleh ' . $userCount . ' user.');
            }
            
            $position->delete();
            
            return redirect()->route('admin.data-master.data-jabatan')->with('success', 'Jabatan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.data-master.data-jabatan')->with('error', 'Gagal menghapus jabatan: ' . $e->getMessage());
        }
    }

    // Data Surat - Letters Management with Monthly Archive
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

        // Monthly archive filter
        if ($request->has('month') && $request->month) {
            $query->whereMonth('created_at', date('m', strtotime($request->month . '-01')))
                  ->whereYear('created_at', date('Y', strtotime($request->month . '-01')));
        }

        if ($request->has('year') && $request->year) {
            $query->whereYear('created_at', $request->year);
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
        
        return view('admin.data-surat', compact('letters', 'availableMonths', 'availableYears'));
    }

    // Arsip Surat Perbulan - Monthly Letter Archive
    public function arsipSurat(Request $request)
    {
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
        
        return view('admin.arsip-surat', compact('monthlyLetters', 'availableMonths', 'selectedMonth'));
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

    // Data User - User Management
    public function dataUser()
    {
        $users = User::with('company:id,name')
            ->select('id', 'name', 'email', 'role', 'division', 'position', 'phone', 'is_active', 'company_id', 'created_at', 'email_notifications')
            ->where('is_superadmin', false) // Exclude superadmin
            ->paginate(10);
        
        return view('admin.data-user', compact('users'));
    }

    // Create User
    public function createUser()
    {
        $companies = Company::select('id', 'name')->orderBy('name')->get();
        $divisions = User::selectRaw('DISTINCT division')
            ->whereNotNull('division')
            ->where('division', '!=', '')
            ->orderBy('division')
            ->pluck('division');
        
        // Get positions from positions table
        try {
            $positions = Position::where('is_active', true)->orderBy('name')->pluck('name');
        } catch (\Exception $e) {
            // If positions table doesn't exist, get from users
            $positions = User::selectRaw('DISTINCT position')
                ->whereNotNull('position')
                ->where('position', '!=', '')
                ->orderBy('position')
                ->pluck('position');
        }
        
        return view('admin.users.create', compact('companies', 'divisions', 'positions'));
    }

    // Store User
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,pimpinan,staff',
            'division' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'company_id' => 'nullable|exists:companies,id',
            'is_active' => 'boolean',
            'email_notifications' => 'boolean'
        ]);

        $data = $request->only(['name', 'email', 'role', 'division', 'position', 'phone', 'company_id']);
        $data['password'] = Hash::make($request->password);
        $data['is_active'] = $request->has('is_active');
        $data['email_notifications'] = $request->has('email_notifications');
        $data['is_superadmin'] = false; // Admin biasa tidak bisa membuat superadmin

        User::create($data);

        return redirect()->route('admin.data-user')->with('success', 'User berhasil ditambahkan');
    }

    // Edit User
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $companies = Company::select('id', 'name')->orderBy('name')->get();
        $divisions = User::selectRaw('DISTINCT division')
            ->whereNotNull('division')
            ->where('division', '!=', '')
            ->orderBy('division')
            ->pluck('division');
        
        // Get positions from positions table
        try {
            $positions = Position::where('is_active', true)->orderBy('name')->pluck('name');
        } catch (\Exception $e) {
            // If positions table doesn't exist, get from users
            $positions = User::selectRaw('DISTINCT position')
                ->whereNotNull('position')
                ->where('position', '!=', '')
                ->orderBy('position')
                ->pluck('position');
        }
        
        // Admin biasa tidak bisa edit superadmin
        if ($user->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit Super Admin.');
        }
        
        return view('admin.users.edit', compact('user', 'companies', 'divisions', 'positions'));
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

    // Delete User
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Admin biasa tidak bisa hapus superadmin
        if ($user->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus Super Admin.');
        }
        
        // Tidak bisa hapus diri sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.data-user')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.data-user')->with('success', 'User berhasil dihapus');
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

    // Backup & Restore Database
    public function backupRestore()
    {
        $backupPath = storage_path('app/backups');
        $backups = [];
        
        if (is_dir($backupPath)) {
            $files = glob($backupPath . '/*.sql');
            foreach ($files as $file) {
                $backups[] = [
                    'filename' => basename($file),
                    'size' => filesize($file),
                    'created_at' => date('Y-m-d H:i:s', filemtime($file)),
                ];
            }
            usort($backups, function($a, $b) {
                return strcmp($b['created_at'], $a['created_at']);
            });
        }
        
        return view('admin.backup-restore', compact('backups'));
    }

    // Create Backup
    public function createBackup()
    {
        try {
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');

            // Check if PDO is available
            if (!extension_loaded('pdo')) {
                return redirect()->route('admin.backup-restore')->with('error', 'PDO extension required for backup functionality.');
            }

            $backupPath = storage_path('app/backups');
            if (!is_dir($backupPath)) {
                mkdir($backupPath, 0755, true);
            }

            $filename = 'backup_' . date('Y-m-d_His') . '.sql';
            $filepath = $backupPath . '/' . $filename;

            // Use PDO to connect and create the backup
            $pdo = new \PDO("mysql:host=$host;dbname=$database", $username, $password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true
            ]);

            $backupContent = "-- Database Backup for $database\n";
            $backupContent .= "-- Generated on " . date('Y-m-d H:i:s') . "\n\n";

            // Get all table names
            $tables = $pdo->query("SHOW TABLES")->fetchAll(\PDO::FETCH_COLUMN);

            foreach ($tables as $table) {
                // Get table structure
                $createTableResult = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(\PDO::FETCH_NUM);
                $backupContent .= $createTableResult[1] . ";\n\n";

                // Get table data
                $result = $pdo->query("SELECT * FROM `$table`");
                while ($row = $result->fetch(\PDO::FETCH_ASSOC)) {
                    $backupContent .= "INSERT INTO `$table` VALUES (";
                    $values = [];
                    foreach ($row as $value) {
                        if (is_null($value)) {
                            $values[] = "NULL";
                        } else {
                            $values[] = $pdo->quote($value);
                        }
                    }
                    $backupContent .= implode(", ", $values) . ");\n";
                }
                $backupContent .= "\n";
            }

            // Write backup to file
            file_put_contents($filepath, $backupContent);

            if (file_exists($filepath)) {
                return redirect()->route('admin.backup-restore')->with('success', 'Backup database berhasil dibuat: ' . $filename);
            } else {
                return redirect()->route('admin.backup-restore')->with('error', 'Gagal membuat backup database.');
            }
        } catch (\Exception $e) {
            \Log::error('Backup error: ' . $e->getMessage());
            return redirect()->route('admin.backup-restore')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Restore Backup
    public function restoreBackup(Request $request)
    {
        $request->validate([
            'filename' => 'required|string',
        ]);

        try {
            $backupPath = storage_path('app/backups');
            $filepath = $backupPath . '/' . $request->filename;

            if (!file_exists($filepath)) {
                return redirect()->route('admin.backup-restore')->with('error', 'File backup tidak ditemukan.');
            }

            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');

            // Check if PDO is available
            if (!extension_loaded('pdo')) {
                return redirect()->route('admin.backup-restore')->with('error', 'PDO extension required for restore functionality.');
            }

            // Use PDO to connect and restore the backup
            $pdo = new \PDO("mysql:host=$host;dbname=$database", $username, $password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true
            ]);

            // Read the SQL file
            $sql = file_get_contents($filepath);

            if ($sql === false) {
                return redirect()->route('admin.backup-restore')->with('error', 'Gagal membaca file backup.');
            }

            // Split the SQL file into statements
            $statements = array_filter(array_map('trim', explode(";\n", $sql)));

            // Execute each statement
            foreach ($statements as $statement) {
                if (!empty($statement)) {
                    $pdo->exec($statement);
                }
            }

            return redirect()->route('admin.backup-restore')->with('success', 'Database berhasil direstore dari: ' . $request->filename);
        } catch (\Exception $e) {
            \Log::error('Restore error: ' . $e->getMessage());
            return redirect()->route('admin.backup-restore')->with('error', 'Terjadi kesalahan saat restore: ' . $e->getMessage());
        }
    }

    // Download Backup
    public function downloadBackup($filename)
    {
        $backupPath = storage_path('app/backups');
        $filepath = $backupPath . '/' . $filename;
        
        if (!file_exists($filepath)) {
            abort(404, 'File backup tidak ditemukan');
        }
        
        return response()->download($filepath);
    }

    // Delete Backup
    public function deleteBackup($filename)
    {
        $backupPath = storage_path('app/backups');
        $filepath = $backupPath . '/' . $filename;
        
        if (file_exists($filepath)) {
            unlink($filepath);
            return redirect()->route('admin.backup-restore')->with('success', 'Backup berhasil dihapus');
        }
        
        return redirect()->route('admin.backup-restore')->with('error', 'File backup tidak ditemukan');
    }
}
