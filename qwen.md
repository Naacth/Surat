# Informasi Akun Super Admin

Berikut adalah informasi akun super admin untuk aplikasi:

- **Email**: admin@demo.com
- **Password**: demo123

Jika akun tersebut tidak bisa digunakan, Anda bisa membuat akun admin baru dengan perintah artisan:

```bash
php artisan make:command CreateAdminUser
```

Atau secara manual melalui tampilan login dengan menggunakan fitur "Lupa Password" atau dengan membuat akun baru dan mengupdate role-nya di database menjadi 'admin'.

**Catatan Penting:**
- Jika aplikasi ini untuk produksi, segera ganti password default setelah login pertama
- Gunakan password yang kuat dan aman
- Simpan informasi ini di tempat yang aman