# Panduan Setup Email Notifikasi

## Konfigurasi Email untuk Sistem Manajemen Surat

Setelah mengupgrade sistem dari WhatsApp ke Email notification, berikut adalah cara untuk mengonfigurasi email:

### 1. Konfigurasi untuk Development (Sederhana)

Tambahkan konfigurasi berikut ke file `.env` Anda:

```env
# Untuk development - email akan disimpan di log file
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@suratmanagement.local
MAIL_FROM_NAME="Sistem Manajemen Surat"
```

### 2. Konfigurasi dengan Mailtrap (Testing)

Untuk testing email tanpa mengirim email nyata:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@suratmanagement.local
MAIL_FROM_NAME="Sistem Manajemen Surat"
```

### 3. Konfigurasi Production dengan Gmail

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_gmail@gmail.com
MAIL_PASSWORD=your_app_password  # Gunakan App Password, bukan password biasa
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@company.com
MAIL_FROM_NAME="Sistem Manajemen Surat"
```

### 4. Konfigurasi dengan SMTP lain (contoh: Outlook)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=your_email@outlook.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@company.com
MAIL_FROM_NAME="Sistem Manajemen Surat"
```

## Cara Setup Gmail App Password (untuk production):

1. Login ke Gmail
2. Pergi ke Google Account Settings → Security
3. Enable 2-Factor Authentication
4. Generate App Password khusus untuk aplikasi
5. Gunakan App Password tersebut di MAIL_PASSWORD

## Pengujian Email

Setelah konfigurasi, Anda dapat:

1. Masuk sebagai Admin
2. Pergi ke Super Admin → Settings
3. Di bagian "Notifikasi Email" dapat:
   - Lihat status konfigurasi email
   - Kirim test email ke pengguna tertentu
   - Kirim email massal ke semua pengguna aktif

## Fitur Email Notifikasi:

### Otomatis:
- Notifikasi ketika ada surat baru
- Notifikasi ketika ada disposisi baru
- Notifikasi sistem lainnya

### Manual (melalui Super Admin):
- Kirim email ke pengguna tertentu
- Kirim email massal
- Atur preferensi notifikasi per pengguna

## Troubleshooting:

### Email tidak terkirim:
1. Pastikan konfigurasi SMTP benar
2. Periksa credential (username/password)
3. Pastikan firewall tidak memblokir port 587/465
4. Untuk Gmail, pastikan menggunakan App Password

### Email masuk ke spam:
1. Atur SPF record di DNS
2. Atur DKIM jika tersedia
3. Gunakan domain yang sama atau terkait dengan website

## Log Email:

Jika menggunakan `MAIL_MAILER=log`, semua email akan disimpan di:
- `storage/logs/laravel.log` (development)
- Dapat dilihat melalui Super Admin dashboard
