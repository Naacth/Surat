# Dashboard Pimpinan - Fitur Baru

## Overview
Sistem telah diperbarui dengan dashboard khusus untuk pimpinan yang dapat mengakses semua surat dan disposisi dari semua staff, serta sistem akses berdasarkan divisi untuk staff.

## Fitur Dashboard Pimpinan

### 1. Dashboard Khusus Pimpinan
- **URL**: `/leader/dashboard`
- **Akses**: Hanya untuk role `pimpinan`
- **Fitur**:
  - Statistik lengkap semua surat (masuk, keluar, pending, selesai)
  - Statistik disposisi (total, pending, selesai)
  - Statistik per divisi
  - Aktivitas terbaru dari semua staff
  - Quick actions untuk akses cepat

### 2. Akses Semua Surat
- **URL**: `/leader/letters`
- **Fitur**:
  - Melihat semua surat dari semua staff
  - Filter berdasarkan divisi, tipe surat, dan status
  - Pagination untuk performa optimal
  - Informasi pembuat dan penerima surat

### 3. Akses Semua Disposisi
- **URL**: `/leader/dispositions`
- **Fitur**:
  - Melihat semua disposisi dari semua staff
  - Filter berdasarkan divisi dan status
  - Informasi lengkap dari siapa ke siapa
  - Status tracking disposisi

## Sistem Divisi Staff

### Divisi yang Tersedia
1. **Personalia** (2 staff)
   - Staff Personalia 1 (personalia1@demo.com)
   - Staff Personalia 2 (personalia2@demo.com)

2. **Keuangan** (2 staff)
   - Staff Keuangan 1 (keuangan1@demo.com)
   - Staff Keuangan 2 (keuangan2@demo.com)

3. **Operasional** (2 staff)
   - Staff Operasional 1 (operasional1@demo.com)
   - Staff Operasional 2 (operasional2@demo.com)

### Akses Berdasarkan Divisi
- Staff hanya dapat mengakses surat dan disposisi sesuai divisinya
- Admin dan pimpinan dapat mengakses semua divisi
- Middleware `division` telah dibuat untuk kontrol akses

## User yang Tersedia

### Pimpinan (3 user)
- **Direktur Utama** (direktur@demo.com)
- **Komisaris Utama** (komisaris@demo.com)
- **Penanggung Jawab** (pimpinan@demo.com)

### Admin (2 user)
- **Admin 1** (admin@demo.com)
- **Admin 2** (admin2@demo.com)

### Staff (6 user)
- 2 staff Personalia
- 2 staff Keuangan
- 2 staff Operasional

## Cara Menggunakan

### 1. Login sebagai Pimpinan
1. Buka `http://127.0.0.1:8000`
2. Login dengan salah satu akun pimpinan
3. Otomatis diarahkan ke dashboard pimpinan

### 2. Akses Semua Surat
1. Dari dashboard pimpinan, klik "Semua Surat"
2. Gunakan filter untuk mencari surat tertentu
3. Lihat detail surat dan statusnya

### 3. Akses Semua Disposisi
1. Dari dashboard pimpinan, klik "Semua Disposisi"
2. Filter berdasarkan divisi atau status
3. Monitor progress disposisi

### 4. Login sebagai Staff
1. Login dengan akun staff (misal: personalia1@demo.com)
2. Hanya dapat melihat surat dan disposisi divisi Personalia
3. Tidak dapat mengakses divisi lain

## Keamanan

### Middleware yang Diterapkan
- `auth`: Memastikan user sudah login
- `role:pimpinan`: Hanya pimpinan yang dapat akses dashboard khusus
- `division`: Kontrol akses berdasarkan divisi (untuk staff)

### Validasi Akses
- Pimpinan dapat melihat semua data
- Staff hanya dapat mengakses data divisinya
- Admin memiliki akses penuh ke sistem

## Performa

### Optimisasi yang Diterapkan
- Cache untuk statistik dashboard (5 menit)
- Cache untuk aktivitas terbaru (2 menit)
- Pagination untuk data besar
- Query optimization dengan conditional aggregation

## Password Default
Semua user menggunakan password: `demo123`

## Catatan Penting
- Dashboard pimpinan otomatis redirect dari dashboard biasa
- Staff tetap menggunakan dashboard biasa dengan akses terbatas
- Sistem divisi dapat dikustomisasi sesuai kebutuhan organisasi
