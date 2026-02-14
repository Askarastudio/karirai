<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karirai Premium License</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
        }
        .license-box {
            background: white;
            border: 2px dashed #667eea;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
            border-radius: 8px;
        }
        .license-key {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
        .instructions {
            background: #e8f4f8;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
        }
        .footer {
            background: #333;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 0 0 10px 10px;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Selamat!</h1>
        <p>Anda telah mendapatkan akses Premium Karirai</p>
    </div>
    
    <div class="content">
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        
        <p>Terima kasih telah bergabung dengan Karirai Premium! Berikut adalah kode lisensi Anda:</p>
        
        <div class="license-box">
            <p style="margin: 0; color: #666; font-size: 14px;">Kode Lisensi Anda</p>
            <p class="license-key">{{ $licenseKey }}</p>
        </div>
        
        <div class="instructions">
            <h3 style="margin-top: 0;">📋 Cara Aktivasi:</h3>
            <ol>
                <li>Login ke akun Karirai Anda</li>
                <li>Buka halaman Profil atau Pengaturan</li>
                <li>Temukan bagian "Aktivasi Premium"</li>
                <li>Masukkan kode lisensi di atas</li>
                <li>Klik tombol "Aktivasi"</li>
            </ol>
        </div>
        
        <p><strong>Fitur Premium yang Anda dapatkan:</strong></p>
        <ul>
            <li>✅ Akses unlimited ke semua rekomendasi karir</li>
            <li>✅ Analisis mendalam tentang kepribadian dan minat</li>
            <li>✅ Roadmap pembelajaran yang dipersonalisasi</li>
            <li>✅ Download hasil assessment dalam format PDF</li>
            <li>✅ Prioritas dukungan pelanggan</li>
        </ul>
        
        <p style="text-align: center; margin-top: 30px;">
            <a href="{{ config('app.url') }}" class="button">Aktivasi Sekarang</a>
        </p>
        
        <p style="margin-top: 30px; font-size: 12px; color: #666;">
            <strong>Catatan:</strong> Kode lisensi ini hanya dapat digunakan satu kali dan terkait dengan akun email Anda. 
            Jangan bagikan kode ini kepada orang lain.
        </p>
    </div>
    
    <div class="footer">
        <p>Copyright © UNSIA SI501 Kecerdasan Buatan | Kelompok 1</p>
        <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
    </div>
</body>
</html>
