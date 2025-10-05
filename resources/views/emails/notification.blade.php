<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 30px 20px;
        }
        .message {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
            margin: 20px 0;
        }
        .message-text {
            font-size: 16px;
            margin: 0;
        }
        .type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 15px;
        }
        .type-system { background-color: #6c757d; color: white; }
        .type-disposition { background-color: #28a745; color: white; }
        .type-letter { background-color: #007bff; color: white; }
        
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
            font-size: 14px;
        }
        .footer a {
            color: #007bff;
            text-decoration: none;
        }
        .company-info {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 14px;
            color: #495057;
        }
        @media only screen and (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 5px;
            }
            .header, .content, .footer {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $company->name ?? 'Sistem Manajemen Surat' }}</h1>
            <p>Sistem Notifikasi Otomatis</p>
        </div>
        
        <div class="content">
            <h2 style="margin-top: 0; color: #333;">Halo {{ $user->name }}!</h2>
            
            <div class="type-badge type-{{ $type }}">{{ ucfirst($type) }}</div>
            
            <p style="font-size: 16px; color: #555; margin: 15px 0;">
                Kirim dari sistem manajemen surat Anda:
            </p>
            
            <div class="message">
                <p class="message-text">{{ $message }}</p>
            </div>
            
            @if($data && isset($data['link']))
            <div style="text-align: center; margin: 25px 0;">
                <a href="{{ $data['link'] }}" 
                   style="display: inline-block; background-color: #007bff; 
                          color: white; padding: 12px 24px; 
                          text-decoration: none; border-radius: 6px;
                          font-weight: 600;">
                    Lihat Detail
                </a>
            </div>
            @endif
            
            @php($companyName = auth()->user()->company->name ?? 'Perusahaan Anda')
            <div class="company-info">
                <strong>{{ $companyName }}</strong><br>
                Sistem Manajemen Surat<br>
                Email otomatis - Mohon tidak membalas
            </div>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem manajemen surat.</p>
            <p>Jika Anda memiliki pertanyaan, silakan <a href="mailto:{{ config('app.contact_email', 'admin@company.com') }}">hubungi administrator sistem</a>.</p>
            <br>
            <p style="font-size: 12px; color: #adb5bd;">
                © {{ date('Y') }} {{ $companyName ?? 'Sistem Manajemen Surat' }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
