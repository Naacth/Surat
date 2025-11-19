<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

<style>
/* (CSS sama persis seperti file kamu sebelumnya) */
</style>

</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $company->name ?? 'Sistem Manajemen Surat' }}</h1>
            <p>Sistem Notifikasi Otomatis</p>
        </div>

        <div class="content">
            <h2>Halo {{ $user->name }}!</h2>

            <div class="type-badge type-{{ $type }}">{{ ucfirst($type) }}</div>

            <p>Kirim dari sistem manajemen surat Anda:</p>

            <div class="message">
                <p class="message-text">
                    {{ is_string($body) ? $body : json_encode($body) }}
                </p>
            </div>

            @if($data && isset($data['link']))
            <div style="text-align:center;margin:25px 0;">
                <a href="{{ $data['link'] }}"
                   style="display:inline-block;background:#007bff;color:white;padding:12px 24px;border-radius:6px;">
                    Lihat Detail
                </a>
            </div>
            @endif

            <div class="company-info">
                <strong>{{ $company->name ?? 'Perusahaan Anda' }}</strong><br>
                Sistem Manajemen Surat<br>
                (Email otomatis - tidak perlu dibalas)
            </div>
        </div>

        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem.</p>
        </div>
    </div>
</body>
</html>
