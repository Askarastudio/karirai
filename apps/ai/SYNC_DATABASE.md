# Database Synchronization Guide

AI service sekarang membaca data jobs langsung dari database MySQL, bukan dari CSV file.

## 🔄 Automatic Sync

Service akan otomatis load jobs dari database saat:
1. **Startup** - Pertama kali service dijalankan
2. **Reload** - Ketika endpoint `/reload` dipanggil

## 📝 Kapan Perlu Reload?

Panggil endpoint `/reload` setiap kali ada perubahan data jobs di database:

- ✅ Menambah job baru
- ✅ Mengupdate job yang sudah ada
- ✅ Menghapus job

## 🔧 Cara Reload

### Menggunakan curl (Windows PowerShell)
```powershell
Invoke-WebRequest -Uri "http://127.0.0.1:5000/reload" -Method POST
```

### Menggunakan curl (Linux/Mac)
```bash
curl -X POST http://127.0.0.1:5000/reload
```

### Menggunakan Browser
Buka: `http://127.0.0.1:5000/docs` dan cari endpoint `/reload`, lalu klik "Try it out"

## ✅ Verifikasi Sync

Cek apakah database dan AI service sudah sync:

```powershell
# Cek jumlah jobs di AI service
Invoke-WebRequest -Uri "http://127.0.0.1:5000/health" -Method GET
# Response: {"ok":true,"jobs":10}
```

Bandingkan dengan jumlah jobs di database:
```sql
SELECT COUNT(*) FROM jobs;
```

Jika jumlahnya berbeda, panggil `/reload`.

## 🔄 Fallback ke CSV

Jika database tidak tersedia (MySQL mati, koneksi error, dll), service akan otomatis fallback ke CSV file di `datasets/jobs.csv`.

Log akan menampilkan:
```
⚠️  Error loading from database: Can't connect to MySQL server
📄 Falling back to CSV file...
✅ Loaded 20 jobs
```

## 🚨 Troubleshooting

### Jobs tidak muncul setelah ditambahkan

**Problem:** Menambah job baru di database tapi tidak muncul di hasil matching

**Solution:**
1. Panggil endpoint `/reload`
2. Cek log AI service untuk memastikan reload berhasil
3. Verifikasi dengan endpoint `/health`

### Database connection error

**Problem:** Service tidak bisa connect ke database

**Solution:**
1. Cek apakah MySQL server running
2. Verifikasi konfigurasi di file `.env`:
   - `DB_HOST`
   - `DB_PORT`
   - `DB_USERNAME`
   - `DB_PASSWORD`
   - `DB_DATABASE`
3. Service akan fallback ke CSV jika database tidak tersedia

### Sync otomatis untuk production

Untuk production, bisa buat webhook atau event listener yang otomatis panggil `/reload` setiap kali ada perubahan jobs:

**Laravel Event Listener:**
```php
// app/Listeners/ReloadAiService.php
class ReloadAiService
{
    public function handle($event)
    {
        Http::post(config('services.ai.url') . '/reload');
    }
}
```

**Register di EventServiceProvider:**
```php
protected $listen = [
    JobCreated::class => [ReloadAiService::class],
    JobUpdated::class => [ReloadAiService::class],
    JobDeleted::class => [ReloadAiService::class],
];
```
