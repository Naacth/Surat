<?php

// File: reset-data-kecuali-seeder.php
// Script PHP sederhana untuk dijalankan via command line

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

// Konfirmasi sebelum eksekusi
echo "Apakah Anda yakin ingin menghapus semua data kecuali data dari seeder? (ketik 'ya' untuk melanjutkan): ";
$handle = fopen("php://stdin", "r");
$input = trim(fgets($handle));

if ($input !== 'ya') {
    echo "Operasi dibatalkan.\n";
    fclose($handle);
    exit;
}

fclose($handle);

echo "Memulai proses penghapusan data...\n";

try {
    DB::statement('SET FOREIGN_KEY_CHECKS = 0');
    
    // Hapus data dari tabel-tabel selain user dan letter
    // (Sesuaikan dengan tabel yang ada di aplikasi Anda)
    
    // Hapus disposisi terlebih dahulu karena terkait dengan letters
    DB::table('dispositions')->whereNotIn('letter_id', function($query) {
        $query->select('id')
              ->from('letters')
              ->where(function($q) {
                  $q->where('letter_number', 'LIKE', 'SM/2024/09/%')
                    ->orWhere('letter_number', 'LIKE', 'SK/2024/09/%')
                    ->orWhereIn('created_by', function($subquery) {
                        $subquery->select('id')
                                 ->from('users')
                                 ->whereIn('name', [
                                     'Admin 1', 'Admin 2', 'Direktur Utama', 'Komisaris Utama', 'Penanggung Jawab',
                                     'Staff Personalia', 'Staff Keuangan', 'Staff Perpajakan', 
                                     'Staff Operasional', 'Staff Pengadaan', 'Staff IT'
                                 ])
                                 ->whereIn('email', [
                                     'admin@demo.com', 'admin2@demo.com', 'direktur@demo.com', 
                                     'komisaris@demo.com', 'pimpinan@demo.com', 'personalia@demo.com', 
                                     'keuangan@demo.com', 'pajak@demo.com', 'operasional@demo.com', 
                                     'pengadaan@demo.com', 'it@demo.com'
                                 ]);
                    })
                    ->orWhereIn('assigned_to', function($subquery) {
                        $subquery->select('id')
                                 ->from('users')
                                 ->whereIn('name', [
                                     'Admin 1', 'Admin 2', 'Direktur Utama', 'Komisaris Utama', 'Penanggung Jawab',
                                     'Staff Personalia', 'Staff Keuangan', 'Staff Perpajakan', 
                                     'Staff Operasional', 'Staff Pengadaan', 'Staff IT'
                                 ])
                                 ->whereIn('email', [
                                     'admin@demo.com', 'admin2@demo.com', 'direktur@demo.com', 
                                     'komisaris@demo.com', 'pimpinan@demo.com', 'personalia@demo.com', 
                                     'keuangan@demo.com', 'pajak@demo.com', 'operasional@demo.com', 
                                     'pengadaan@demo.com', 'it@demo.com'
                                 ]);
                    });
              });
    })->delete();
    
    // Hapus surat selain yang dari seeder
    DB::table('letters')->whereNotIn('id', function($query) {
        $query->select('id')
              ->from('letters')
              ->where(function($q) {
                  $q->where('letter_number', 'LIKE', 'SM/2024/09/%')
                    ->orWhere('letter_number', 'LIKE', 'SK/2024/09/%')
                    ->orWhereIn('created_by', function($subquery) {
                        $subquery->select('id')
                                 ->from('users')
                                 ->whereIn('name', [
                                     'Admin 1', 'Admin 2', 'Direktur Utama', 'Komisaris Utama', 'Penanggung Jawab',
                                     'Staff Personalia', 'Staff Keuangan', 'Staff Perpajakan', 
                                     'Staff Operasional', 'Staff Pengadaan', 'Staff IT'
                                 ])
                                 ->whereIn('email', [
                                     'admin@demo.com', 'admin2@demo.com', 'direktur@demo.com', 
                                     'komisaris@demo.com', 'pimpinan@demo.com', 'personalia@demo.com', 
                                     'keuangan@demo.com', 'pajak@demo.com', 'operasional@demo.com', 
                                     'pengadaan@demo.com', 'it@demo.com'
                                 ]);
                    })
                    ->orWhereIn('assigned_to', function($subquery) {
                        $subquery->select('id')
                                 ->from('users')
                                 ->whereIn('name', [
                                     'Admin 1', 'Admin 2', 'Direktur Utama', 'Komisaris Utama', 'Penanggung Jawab',
                                     'Staff Personalia', 'Staff Keuangan', 'Staff Perpajakan', 
                                     'Staff Operasional', 'Staff Pengadaan', 'Staff IT'
                                 ])
                                 ->whereIn('email', [
                                     'admin@demo.com', 'admin2@demo.com', 'direktur@demo.com', 
                                     'komisaris@demo.com', 'pimpinan@demo.com', 'personalia@demo.com', 
                                     'keuangan@demo.com', 'pajak@demo.com', 'operasional@demo.com', 
                                     'pengadaan@demo.com', 'it@demo.com'
                                 ]);
                    });
              });
    })->delete();
    
    // Hapus user selain yang dari seeder
    DB::table('users')->whereNotIn('id', function($query) {
        $query->select('id')
              ->from('users')
              ->whereIn('name', [
                  'Admin 1', 'Admin 2', 'Direktur Utama', 'Komisaris Utama', 'Penanggung Jawab',
                  'Staff Personalia', 'Staff Keuangan', 'Staff Perpajakan', 
                  'Staff Operasional', 'Staff Pengadaan', 'Staff IT'
              ])
              ->whereIn('email', [
                  'admin@demo.com', 'admin2@demo.com', 'direktur@demo.com', 
                  'komisaris@demo.com', 'pimpinan@demo.com', 'personalia@demo.com', 
                  'keuangan@demo.com', 'pajak@demo.com', 'operasional@demo.com', 
                  'pengadaan@demo.com', 'it@demo.com'
              ]);
    })->delete();
    
    DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    
    echo "Proses penghapusan selesai.\n";
    echo "Sisa data:\n";
    echo "- Users: " . DB::table('users')->count() . "\n";
    echo "- Letters: " . DB::table('letters')->count() . "\n";
    echo "- Dispositions: " . DB::table('dispositions')->count() . "\n";
    
} catch (Exception $e) {
    echo "Terjadi kesalahan: " . $e->getMessage() . "\n";
    DB::statement('SET FOREIGN_KEY_CHECKS = 1');
}