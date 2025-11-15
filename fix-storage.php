<?php
// Script untuk memperbaiki masalah symlink dan permission pada hosting

echo "Memperbaiki masalah symlink dan permission...\n";

// 1. Periksa apakah direktori storage ada
if (!is_dir(storage_path('app/public'))) {
    mkdir(storage_path('app/public'), 0755, true);
    echo "Direktori storage/app/public dibuat\n";
}

// 2. Periksa dan buat direktori untuk masing-masing tipe file
$directories = [
    'company-logos',
    'company-stamps',
    'company-signatures',
    'company-headers',
    'letters',
    'avatars'
];

foreach ($directories as $dir) {
    $path = storage_path('app/public/' . $dir);
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
        echo "Direktori $path dibuat\n";
    }
}

// 3. Periksa apakah symlink public/storage sudah ada
$symlinkPath = public_path('storage');
$targetPath = storage_path('app/public');

if (!is_link($symlinkPath)) {
    // Di Windows, kita tidak bisa menggunakan symlink secara langsung
    // Jadi kita perlu membuat directory junction atau copy
    if (DIRECTORY_SEPARATOR === '\\') {
        // Windows - buat junction atau copy
        if (is_dir($symlinkPath) || is_file($symlinkPath)) {
            system('rmdir "' . $symlinkPath . '"');
        }
        system('mklink /J "' . $symlinkPath . '" "' . $targetPath . '"');
        echo "Junction dibuat untuk Windows\n";
    } else {
        // Unix-like - buat symlink
        symlink($targetPath, $symlinkPath);
        echo "Symlink dibuat: $symlinkPath -> $targetPath\n";
    }
} else {
        echo "Symlink sudah ada\n";
}

// 4. Set permission untuk direktori dan file
function setPermission($dir) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
    );
    foreach ($iterator as $item) {
        if ($item->isDir()) {
            chmod($item->getPathname(), 0755);
        } else {
            chmod($item->getPathname(), 0644);
        }
    }
}

try {
    setPermission(storage_path('app/public'));
    echo "Permission diatur untuk direktori storage\n";
} catch (Exception $e) {
    echo "Gagal mengatur permission: " . $e->getMessage() . "\n";
}

echo "Perbaikan selesai. Silakan cek kembali aplikasi Anda.\n";
echo "Jika masih bermasalah, mungkin perlu hubungi tim hosting untuk bantuan lebih lanjut mengenai symlink.\n";