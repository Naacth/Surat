<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
                abort(403, 'Akses ditolak. Hanya Super Admin yang dapat mengakses.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        // Cache statistics untuk 5 menit
        $stats = Cache::remember('superadmin_stats', 300, function() {
            return [
                'total_users' => User::count(),
                'total_companies' => Company::count(),
                'site_name' => Setting::get('site_name', 'Sistem Manajemen Surat'),
                'email_notifications_enabled' => Setting::get('email_notifications_enabled', true),
                'mail_config_status' => $this->checkMailConfiguration()
            ];
        });

        return view('superadmin.dashboard', compact('stats'));
    }

    // Management akun
    public function users()
    {
        // Optimisasi: Gunakan select spesifik dan eager loading
        $users = User::with('company:id,name')
            ->select('id', 'name', 'email', 'role', 'division', 'is_active', 'company_id', 'created_at')
            ->paginate(10);
        return view('superadmin.users.index', compact('users'));
    }

    public function createUser()
    {
        // Cache companies untuk 30 menit
        $companies = Cache::remember('all_companies', 1800, function() {
            return Company::select('id', 'name')->get();
        });
        return view('superadmin.users.create', compact('companies'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,pimpinan,staff',
            'is_superadmin' => 'boolean',
            'division' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'company_id' => 'nullable|exists:companies,id',
            'is_active' => 'boolean',
            'email_notifications' => 'boolean'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_superadmin' => $request->role === 'admin' && $request->has('is_superadmin') ? true : false,
            'division' => $request->division,
            'position' => $request->position,
            'phone' => $request->phone,
            'company_id' => $request->company_id,
            'is_active' => $request->has('is_active'),
            'email_notifications' => $request->has('email_notifications', true)
        ]);

        return redirect()->route('superadmin.users')->with('success', 'User berhasil ditambahkan');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $companies = Company::all();
        return view('superadmin.users.edit', compact('user', 'companies'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:admin,pimpinan,staff',
            'is_superadmin' => 'boolean',
            'division' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'company_id' => 'nullable|exists:companies,id',
            'is_active' => 'boolean',
            'email_notifications' => 'boolean'
        ]);

        $data = $request->only(['name', 'email', 'role', 'division', 'position', 'phone', 'company_id']);
        $data['is_superadmin'] = $request->role === 'admin' && $request->has('is_superadmin') ? true : false;
        $data['is_active'] = $request->has('is_active');
        $data['email_notifications'] = $request->has('email_notifications');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('superadmin.users')->with('success', 'User berhasil diupdate');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user_name = $user->name;
        
        // Hapus avatar jika ada
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }
        
        $user->delete();

        return redirect()->route('superadmin.users')->with('success', 'User ' . $user_name . ' berhasil dihapus');
    }

    // Management perusahaan
    public function companies()
    {
        // Get the single company profile (or create if not exists)
        $company = Company::first();
        if (!$company) {
            // Create a default company if none exists
            $company = Company::create([
                'name' => 'Perusahaan Default',
                'address' => 'Alamat Perusahaan',
                'email' => 'info@perusahaan.com',
                'phone' => '000-000-0000',
                'is_active' => true,
            ]);
        }

        $companies = collect([$company]); // Collection with single company for the view
        return view('superadmin.companies.index', compact('companies'));
    }

    public function createCompany()
    {
        // Always redirect to edit the single company since we only have one
        $company = Company::first();
        if (!$company) {
            $company = Company::create([
                'name' => 'Perusahaan Default',
                'address' => 'Alamat Perusahaan',
                'email' => 'info@perusahaan.com',
                'phone' => '000-000-0000',
                'is_active' => true,
            ]);
        }

        return redirect()->route('superadmin.companies.edit', $company->id);
    }

    public function storeCompany(Request $request)
    {
        // Redirect to update if trying to create a new one since we only need one company
        return $this->updateCompany($request, 1); // Use first company
    }

    public function editCompany($id)
    {
        // Get the single company (or create if not exists)
        $company = Company::first();
        if (!$company) {
            $company = Company::create([
                'name' => 'Perusahaan Default',
                'address' => 'Alamat Perusahaan',
                'email' => 'info@perusahaan.com',
                'phone' => '000-000-0000',
                'is_active' => true,
            ]);
        }
        // Use the existing company regardless of $id parameter
        return view('superadmin.companies.edit', compact('company'));
    }

    public function updateCompany(Request $request, $id)
    {
        // Always update the first company since we only manage one
        $company = Company::first();
        if (!$company) {
            $company = Company::create([
                'name' => 'Perusahaan Default',
                'address' => 'Alamat Perusahaan',
                'email' => 'info@perusahaan.com',
                'phone' => '000-000-0000',
                'is_active' => true,
            ]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stamp' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'header_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);


        $data = $request->only(['name', 'address', 'phone', 'email', 'header_image_path', 'letterhead_layout', 'formal_letter_layout', 'footer_info']);
        $data['is_active'] = $request->has('is_active');

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('company-logos', 'public');
        }

        // Handle stamp upload
        if ($request->hasFile('stamp')) {
            // Hapus stamp lama jika ada
            if ($company->stamp_path) {
                Storage::disk('public')->delete($company->stamp_path);
            }
            $data['stamp_path'] = $request->file('stamp')->store('company-stamps', 'public');
        }

        // Handle signature upload
        if ($request->hasFile('signature')) {
            // Hapus signature lama jika ada
            if ($company->signature_path) {
                Storage::disk('public')->delete($company->signature_path);
            }
            $data['signature_path'] = $request->file('signature')->store('company-signatures', 'public');
        }

        // Handle header image upload
        if ($request->hasFile('header_image')) {
            // Hapus header image lama jika ada
            if ($company->header_image_path) {
                Storage::disk('public')->delete($company->header_image_path);
            }
            $data['header_image_path'] = $request->file('header_image')->store('company-headers', 'public');
        }

        $company->update($data);

        return redirect()->route('superadmin.companies')->with('success', 'Profil perusahaan berhasil diupdate');
    }

    public function deleteCompany($id)
    {
        // Don't allow deletion of the company since we need at least one
        return redirect()->route('superadmin.companies')->with('error', 'Tidak dapat menghapus profil perusahaan. Sistem membutuhkan setidaknya satu profil perusahaan.');
    }

    // Setting situs
    public function settings()
    {
        $site_name = Setting::get('site_name', 'Sistem Manajemen Surat');
        $email_notifications_enabled = Setting::get('email_notifications_enabled', true);
        $mail_config_status = $this->checkMailConfiguration();
        $users = User::whereNotNull('email')->where('email_notifications', true)->get();

        return view('superadmin.settings', compact(
            'site_name', 
            'email_notifications_enabled', 
            'mail_config_status',
            'users'
        ));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'email_notifications_enabled' => 'boolean'
        ]);

        Setting::set('site_name', $request->site_name);
        Setting::set('email_notifications_enabled', $request->has('email_notifications_enabled'));

        return redirect()->route('superadmin.settings')->with('success', 'Pengaturan berhasil disimpan');
    }

    // Fungsi untuk mengirim notifikasi email ke pengguna
    public function sendEmailNotification(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|in:system,letter,disposition'
        ]);

        $user = User::findOrFail($request->user_id);
        
        if (!$user->email) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak memiliki alamat email yang terdaftar.'
            ]);
        }
        
        if (!$user->email_notifications) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna telah menonaktifkan notifikasi email.'
            ]);
        }

        try {
            $emailService = new \App\Services\EmailNotificationService();
            $result = $emailService->sendToUser(
                $user,
                $request->subject,
                $request->message,
                $request->type ?? 'system'
            );

            if ($result) {
                Log::info('Admin email notification sent', [
                    'admin_id' => auth()->id(),
                    'recipient_id' => $user->id,
                    'recipient_email' => $user->email,
                    'subject' => $request->subject
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Notifikasi email berhasil dikirim ke ' . $user->email
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim notifikasi email.'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send admin email notification', [
                'admin_id' => auth()->id(),
                'recipient_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim notifikasi email: ' . $e->getMessage()
            ]);
        }
    }

    // Fungsi untuk mengirim notifikasi email ke semua pengguna aktif
    public function sendBulkEmailNotification(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|in:system,letter,disposition',
            'include_inactive' => 'boolean'
        ]);

        $query = User::where('email_notifications', true)
                     ->whereNotNull('email');

        if (!$request->has('include_inactive') || !$request->include_inactive) {
            $query->where('is_active', true);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada pengguna dengan notifikasi email aktif.'
            ]);
        }

        try {
            $emailService = new \App\Services\EmailNotificationService();
            $results = $emailService->sendBulkNotification(
                $users->toArray(),
                $request->subject,
                $request->message,
                $request->type ?? 'system'
            );

            $sentCount = count(array_filter($results));
            $totalCount = count($users);

            Log::info('Bulk admin email notification sent', [
                'admin_id' => auth()->id(),
                'total_users' => $totalCount,
                'sent_count' => $sentCount,
                'subject' => $request->subject
            ]);

            return response()->json([
                'success' => true,
                'message' => "Notifikasi email berhasil dikirim ke {$sentCount} dari {$totalCount} pengguna."
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send bulk admin email notification', [
                'admin_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim notifikasi massal: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Check email configuration status
     */
    private function checkMailConfiguration()
    {
        $config = [
            'driver' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'username' => config('mail.mailers.smtp.username'),
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
        ];

        $status = 'configured';
        if (empty($config['from_address']) || $config['from_address'] === 'hello@example.com') {
            $status = 'not_configured';
        } elseif ($config['driver'] === 'log') {
            $status = 'log_only';
        }

        return array_merge($config, ['status' => $status]);
    }

    /**
     * Get email notification statistics
     */
    public function getEmailStats()
    {
        $totalUsers = User::count();
        $usersWithEmail = User::whereNotNull('email')->count();
        $emailNotificationsEnabled = User::where('email_notifications', true)->count();
        $activeUsersWithEmail = User::where('email_notifications', true)
                                  ->where('is_active', true)
                                  ->whereNotNull('email')
                                  ->count();

        return response()->json([
            'total_users' => $totalUsers,
            'users_with_email' => $usersWithEmail,
            'email_notifications_enabled' => $emailNotificationsEnabled,
            'active_email_users' => $activeUsersWithEmail,
            'mail_config' => $this->checkMailConfiguration()
        ]);
    }
}