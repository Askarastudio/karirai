# KARIRAI AI Service

AI microservice untuk KARIRAI menggunakan FastAPI, FAISS, dan Sentence Transformers.

## 🚀 Quick Start

### 1. Jalankan Service

```bash
# Windows
start.bat

# Manual
.venv\Scripts\activate
python app.py
```

### 2. Test Service

```bash
curl http://127.0.0.1:5000/health
# Response: {"ok":true,"jobs":40}
```

📖 **Panduan lengkap:** Lihat [QUICK_START.md](QUICK_START.md)

## 📋 Requirements

- Python 3.8+
- MySQL database dengan tabel `jobs` dan `skills`
- Virtual environment sudah setup

## 🔧 Configuration

Edit `.env` untuk konfigurasi database:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=karirai
DB_USERNAME=root
DB_PASSWORD=
```

## 📡 Endpoints

| Endpoint | Method | Deskripsi |
|----------|--------|-----------|
| `/health` | GET | Health check |
| `/embed` | POST | Generate embedding dari text |
| `/match` | POST | Match vector dengan jobs |
| `/skills` | POST | Extract skills dari text |
| `/reload` | POST | Reload data dari database |

**API Documentation:** http://127.0.0.1:5000/docs

## ⚠️ Troubleshooting

### Port 5000 sudah digunakan
```powershell
# Cek process
Get-NetTCPConnection -LocalPort 5000 | Select-Object OwningProcess

# Stop process
Stop-Process -Id <PROCESS_ID> -Force
```

### Loading lama pertama kali
**Normal!** Model sentence-transformers (~500MB) akan di-download otomatis saat pertama kali dijalankan. Tunggu 2-5 menit.

### Database connection error
1. Pastikan MySQL server running
2. Cek kredensial di `.env`
3. Pastikan database `karirai` ada dan berisi data

## 📚 Documentation

- [QUICK_START.md](QUICK_START.md) - Panduan lengkap setup dan running
- [SYNC_DATABASE.md](SYNC_DATABASE.md) - Cara sync data dari database

## 📝 Notes

- Service membaca data langsung dari database MySQL
- Model disimpan di cache `~/.cache/torch/sentence_transformers/`
- Gunakan endpoint `/reload` jika ada perubahan data di database
