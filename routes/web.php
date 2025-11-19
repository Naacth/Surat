<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\DispositionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SuperAdminController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
});


/*
|--------------------------------------------------------------------------
| Protected Routes (Auth Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |-------------------------------
    | Logout
    |-------------------------------
    */
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Logout GET (hindari 419)
    Route::get('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');


    /*
    |--------------------------------------------------------------------------
    | Surat (Masuk & Keluar)
    |--------------------------------------------------------------------------
    */
    // Default list (incoming / outgoing via query ?type=)
    Route::get('/letters', [LetterController::class, 'index'])->name('letters.index');

    // List berdasarkan parameter (incoming / outgoing)
    Route::get('/letters/type/{type}', [LetterController::class, 'index'])->name('letters.type');

    // Tambah surat keluar
    Route::get('/letters/create', [LetterController::class, 'create'])->name('letters.create');

    // Simpan surat
    Route::post('/letters', [LetterController::class, 'store'])->name('letters.store');

    // Detail
    Route::get('/letters/{letter}', [LetterController::class, 'show'])->name('letters.show');

    // Edit
    Route::get('/letters/{letter}/edit', [LetterController::class, 'edit'])->name('letters.edit');

    // Update
    Route::put('/letters/{letter}', [LetterController::class, 'update'])->name('letters.update');

    // Send draft letter
    Route::patch('/letters/{letter}/send', [LetterController::class, 'sendDraft'])->name('letters.send');

    // Hapus
    Route::delete('/letters/{letter}', [LetterController::class, 'destroy'])->name('letters.destroy');

    // Download file surat
    Route::get('/letters/{letter}/download', [LetterController::class, 'download'])->name('letters.download');

    // Shortcut tombol sidebar
    Route::get('/incoming-letters', fn() => redirect()->route('letters.type', ['type' => 'incoming']))
        ->name('incoming-letters');

    Route::get('/outgoing-letters', fn() => redirect()->route('letters.type', ['type' => 'outgoing']))
        ->name('outgoing-letters');

        Route::patch('/letters/{letter}', [LetterController::class, 'update'])->name('letters.update.patch');



    /*
    |--------------------------------------------------------------------------
    | Disposition Routes
    |--------------------------------------------------------------------------
    */
    Route::resource('dispositions', DispositionController::class);
    Route::patch('/dispositions/{disposition}/status', [DispositionController::class, 'updateStatus'])
        ->name('dispositions.update-status');


    /*
    |--------------------------------------------------------------------------
    | Staff Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/data-laporan-divisi', [\App\Http\Controllers\StaffController::class, 'dataLaporanDivisi'])->name('data-laporan-divisi');
        Route::get('/arsip-surat', [\App\Http\Controllers\StaffController::class, 'arsipSurat'])->name('arsip-surat');
    });


    /*
    |--------------------------------------------------------------------------
    | Notification Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications', [NotificationController::class, 'page'])->name('notifications.page');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications', [NotificationController::class, 'destroyAll'])->name('notifications.destroy-all');


    /*
    |--------------------------------------------------------------------------
    | Chat Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/chat', [\App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{userId}', [\App\Http\Controllers\ChatController::class, 'chatWith'])->name('chat.with');
    Route::get('/chat/{chatId}/message/{messageId}', [\App\Http\Controllers\ChatController::class, 'chatWithMessage'])->name('chat.with-message');

    Route::post('/api/chat/update-last-seen', [\App\Http\Controllers\ChatController::class, 'updateLastSeen'])->name('chat.update-last-seen');
    Route::get('/api/chat/chats', [\App\Http\Controllers\ChatController::class, 'getChats'])->name('chat.get-chats');
    Route::get('/api/chat/{chatId}/messages', [\App\Http\Controllers\ChatController::class, 'getMessages'])->name('chat.get-messages');
    Route::post('/api/chat/{chatId}/send', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send-message');
    Route::post('/api/chat/get-or-create/{userId}', [\App\Http\Controllers\ChatController::class, 'getOrCreateChat'])->name('chat.get-or-create');


    /*
    |--------------------------------------------------------------------------
    | Company Settings
    |--------------------------------------------------------------------------
    */
    Route::get('/company', [\App\Http\Controllers\CompanyController::class, 'edit'])->name('company.edit');
    Route::put('/company', [\App\Http\Controllers\CompanyController::class, 'update'])->name('company.update');


    /*
    |--------------------------------------------------------------------------
    | Leader (Pimpinan) Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:pimpinan')->prefix('leader')->name('leader.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\LeaderDashboardController::class, 'index'])->name('dashboard');
        Route::get('/letters', [\App\Http\Controllers\LeaderDashboardController::class, 'getAllLetters'])->name('letters');
        Route::get('/dispositions', [\App\Http\Controllers\LeaderDashboardController::class, 'getAllDispositions'])->name('dispositions');
        Route::get('/staff/{id}/letters', [\App\Http\Controllers\LeaderDashboardController::class, 'getStaffLetters'])->name('staff.letters');
        Route::get('/staff/{id}/dispositions', [\App\Http\Controllers\LeaderDashboardController::class, 'getStaffDispositions'])->name('staff.dispositions');

        // Menu Tambahan
        Route::get('/data-file', [\App\Http\Controllers\LeaderDashboardController::class, 'dataFile'])->name('data-file');
        Route::get('/data-laporan', [\App\Http\Controllers\LeaderDashboardController::class, 'dataLaporan'])->name('data-laporan');
        Route::get('/arsip-surat', [\App\Http\Controllers\LeaderDashboardController::class, 'arsipSurat'])->name('arsip-surat');
        Route::get('/data-user', [\App\Http\Controllers\LeaderDashboardController::class, 'dataUser'])->name('data-user');
        Route::get('/data-perusahaan', [\App\Http\Controllers\LeaderDashboardController::class, 'dataPerusahaan'])->name('data-perusahaan');
    });

});



/*
|--------------------------------------------------------------------------
| SUPERADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('superadmin')->name('superadmin.')->group(function () {

    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    // Users
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::get('/users/create', [SuperAdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [SuperAdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [SuperAdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [SuperAdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [SuperAdminController::class, 'deleteUser'])->name('users.delete');

    // Company
    Route::get('/companies', [SuperAdminController::class, 'companies'])->name('companies');
    Route::get('/companies/create', [SuperAdminController::class, 'createCompany'])->name('companies.create');
    Route::post('/companies', [SuperAdminController::class, 'storeCompany'])->name('companies.store');
    Route::get('/companies/{id}/edit', [SuperAdminController::class, 'editCompany'])->name('companies.edit');
    Route::put('/companies/{id}', [SuperAdminController::class, 'updateCompany'])->name('companies.update');
    Route::delete('/companies/{id}', [SuperAdminController::class, 'deleteCompany'])->name('companies.delete');

    // Settings
    Route::get('/settings', [SuperAdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [SuperAdminController::class, 'updateSettings'])->name('settings.update');

    // Email
    Route::post('/email/send-notification', [SuperAdminController::class, 'sendEmailNotification'])->name('email.send-notification');
    Route::post('/email/send-bulk-notification', [SuperAdminController::class, 'sendBulkEmailNotification'])->name('email.send-bulk-notification');
    Route::get('/email/stats', [SuperAdminController::class, 'getEmailStats'])->name('email.stats');
});


/*
|--------------------------------------------------------------------------
| ADMIN (Biasa, Bukan Superadmin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-aplikasi', [\App\Http\Controllers\AdminController::class, 'dataAplikasi'])->name('data-aplikasi');
    Route::get('/data-master', [\App\Http\Controllers\AdminController::class, 'dataMaster'])->name('data-master');

    // Data Master
    Route::prefix('data-master')->name('data-master.')->group(function () {
        Route::get('/jenis-surat', [\App\Http\Controllers\AdminController::class, 'jenisSurat'])->name('jenis-surat');

        // Perusahaan
        Route::get('/data-perusahaan', [\App\Http\Controllers\AdminController::class, 'dataPerusahaan'])->name('data-perusahaan');
        Route::get('/data-perusahaan/{id}/edit', [\App\Http\Controllers\AdminController::class, 'editCompany'])->name('data-perusahaan.edit');
        Route::put('/data-perusahaan/{id}', [\App\Http\Controllers\AdminController::class, 'updateCompany'])->name('data-perusahaan.update');

        // Divisi
        Route::get('/data-divisi', [\App\Http\Controllers\AdminController::class, 'dataDivisi'])->name('data-divisi');
        Route::get('/data-divisi/create', [\App\Http\Controllers\AdminController::class, 'createDivision'])->name('data-divisi.create');
        Route::post('/data-divisi', [\App\Http\Controllers\AdminController::class, 'storeDivision'])->name('data-divisi.store');
        Route::get('/data-divisi/{id}/edit', [\App\Http\Controllers\AdminController::class, 'editDivision'])->name('data-divisi.edit');
        Route::put('/data-divisi/{id}', [\App\Http\Controllers\AdminController::class, 'updateDivision'])->name('data-divisi.update');
        Route::delete('/data-divisi/{id}', [\App\Http\Controllers\AdminController::class, 'deleteDivision'])->name('data-divisi.delete');

        // Jabatan
        Route::get('/data-jabatan', [\App\Http\Controllers\AdminController::class, 'dataJabatan'])->name('data-jabatan');
        Route::get('/data-jabatan/create', [\App\Http\Controllers\AdminController::class, 'createPosition'])->name('data-jabatan.create');
        Route::post('/data-jabatan', [\App\Http\Controllers\AdminController::class, 'storePosition'])->name('data-jabatan.store');
        Route::delete('/data-jabatan/{id}', [\App\Http\Controllers\AdminController::class, 'deletePosition'])->name('data-jabatan.delete');
    });

    Route::get('/data-surat', [\App\Http\Controllers\AdminController::class, 'dataSurat'])->name('data-surat');
    Route::get('/arsip-surat', [\App\Http\Controllers\AdminController::class, 'arsipSurat'])->name('arsip-surat');
    Route::get('/data-file', [\App\Http\Controllers\AdminController::class, 'dataFile'])->name('data-file');
    Route::get('/data-laporan', [\App\Http\Controllers\AdminController::class, 'dataLaporan'])->name('data-laporan');

    // Backup
    Route::get('/backup-restore', [\App\Http\Controllers\AdminController::class, 'backupRestore'])->name('backup-restore');
    Route::post('/backup-restore/create', [\App\Http\Controllers\AdminController::class, 'createBackup'])->name('backup-restore.create');
    Route::post('/backup-restore/restore', [\App\Http\Controllers\AdminController::class, 'restoreBackup'])->name('backup-restore.restore');
    Route::get('/backup-restore/download/{filename}', [\App\Http\Controllers\AdminController::class, 'downloadBackup'])->name('backup-restore.download');
    Route::delete('/backup-restore/{filename}', [\App\Http\Controllers\AdminController::class, 'deleteBackup'])->name('backup-restore.delete');

    // Data User
    Route::get('/data-user', [\App\Http\Controllers\AdminController::class, 'dataUser'])->name('data-user');
    Route::get('/data-user/create', [\App\Http\Controllers\AdminController::class, 'createUser'])->name('data-user.create');
    Route::post('/data-user', [\App\Http\Controllers\AdminController::class, 'storeUser'])->name('data-user.store');
    Route::get('/data-user/{id}/edit', [\App\Http\Controllers\AdminController::class, 'editUser'])->name('data-user.edit');
    Route::put('/data-user/{id}', [\App\Http\Controllers\AdminController::class, 'updateUser'])->name('data-user.update');
    Route::delete('/data-user/{id}', [\App\Http\Controllers\AdminController::class, 'deleteUser'])->name('data-user.delete');

    Route::get('/kelompok-akses-user', [\App\Http\Controllers\AdminController::class, 'kelompokAksesUser'])->name('kelompok-akses-user');

    // Tanda Tangan & Cap Perusahaan
    Route::get('/signature-stamp', [\App\Http\Controllers\AdminController::class, 'signatureStamp'])->name('signature-stamp');
    Route::put('/signature-stamp', [\App\Http\Controllers\AdminController::class, 'updateSignatureStamp'])->name('signature-stamp.update');
});
