# KARIRAI - Career Recommendation System

Sistem rekomendasi karir berbasis AI dan analisis kepribadian OCEAN (Big Five).

## 🚀 Features

### User Features
- **OCEAN Personality Assessment**: Analisis kepribadian menggunakan model Big Five
- **AI-Powered Career Matching**: Rekomendasi karir yang dipersonalisasi
- **Learning Roadmap**: Panduan pembelajaran untuk mengembangkan skill
- **Premium Features**: Narasi coaching dengan GPT-4 untuk pengguna premium
- **PDF Export**: Download hasil analisis sebagai PDF
- **Multi-language**: Dukungan Bahasa Indonesia dan English
- **Dark Mode**: Tema gelap untuk kenyamanan mata
- **Responsive Design**: Optimal di desktop, tablet, dan mobile

### Admin Features
- **Dashboard Analytics**: Statistik pengguna, pekerjaan, dan asesmen
- **Job Management**: CRUD pekerjaan dengan search dan pagination
- **Skills Management**: Manajemen skill dan relasi dengan pekerjaan
- **User Management**: Kelola pengguna dan status premium
- **Modern UI**: Menggunakan Mazer Bootstrap 5 template

## 🛠️ Tech Stack

### Frontend
- **Vue 3** - Progressive JavaScript Framework
- **Vite** - Next Generation Frontend Tooling
- **TailwindCSS** - Utility-first CSS Framework
- **Chart.js** - Data Visualization
- **vue-i18n** - Internationalization
- **vue-toastification** - Toast Notifications

### Backend
- **Laravel 10** - PHP Framework
- **Laravel Sanctum** - API Authentication
- **PostgreSQL** - Database
- **DomPDF** - PDF Generation

### AI Service
- **Python FastAPI** - AI Service
- **FAISS** - Vector Similarity Search
- **OpenAI GPT-4** - Narasi Generation
- **Sentence Transformers** - Text Embeddings

## 📋 Prerequisites

- PHP >= 8.1
- Composer
- Node.js >= 18
- PostgreSQL >= 13
- Python >= 3.9

## 🔧 Installation

### 1. Clone Repository
```bash
git clone https://github.com/your-org/karirai.git
cd karirai
```

### 2. Backend Setup (Laravel)
```bash
cd apps/api

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=karirai
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Start server
php artisan serve
```

### 3. Frontend Setup (Vue)
```bash
cd apps/web

# Install dependencies
npm install

# Copy environment file
cp .env.example .env

# Configure API URL in .env
# VITE_API_URL=http://localhost:8000/api/v1

# Start development server
npm run dev
```

### 4. AI Service Setup (Python)
```bash
cd apps/ai

# Create virtual environment
python -m venv .venv
source .venv/bin/activate  # On Windows: .venv\Scripts\activate

# Install dependencies
pip install -r requirements.txt

# Start service
uvicorn app:app --host 127.0.0.1 --port 5000
```

**⚠️ Important Notes:**
- AI service HARUS berjalan agar assessment bisa generate embedding
- Pertama kali jalan akan download model (~500MB), tunggu sampai selesai
- Service akan berjalan di `http://127.0.0.1:5000`
- Pastikan port 5000 tidak digunakan aplikasi lain
- Jika profile tidak memiliki embedding, user perlu isi assessment ulang

## 🧪 Testing

### Backend Tests
```bash
cd apps/api
php artisan test
```

### Frontend Tests
```bash
cd apps/web
npm run test
```

## 📚 API Documentation

API documentation tersedia di `docs/openapi.yml`. Anda dapat membukanya dengan:
- Swagger UI: https://editor.swagger.io/
- Postman: Import file openapi.yml

## 🔐 Environment Variables

### Backend (.env)
```env
APP_NAME=KARIRAI
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=karirai
DB_USERNAME=
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:5173
SESSION_DOMAIN=localhost

AI_SERVICE_URL=http://localhost:8001
OPENAI_API_KEY=
```

### Frontend (.env)
```env
VITE_API_URL=http://localhost:8000/api/v1
```

### AI Service (.env)
```env
OPENAI_API_KEY=your_openai_api_key
MODEL_NAME=gpt-4
```

## 📖 User Guide

### Untuk Pengguna

1. **Mulai Asesmen**
   - Kunjungi halaman landing
   - Klik "Mulai Asesmen Gratis"
   - Jawab 20 pertanyaan kepribadian OCEAN
   - Isi minat dan keahlian Anda

2. **Lihat Hasil**
   - Lihat profil OCEAN Anda dalam radar chart
   - Dapatkan 10 rekomendasi karir terbaik
   - Klik job card untuk melihat detail
   - Lihat rencana pembelajaran 4 minggu

3. **Download PDF**
   - Klik tombol "Download PDF"
   - PDF berisi profil OCEAN, rekomendasi, dan narasi (premium)

### Untuk Administrator

1. **Login Admin**
   - Akses `/admin/login`
   - Masukkan kredensial admin
   - Email: admin@karirai.com
   - Password: (sesuai database)

2. **Dashboard**
   - Lihat statistik sistem
   - Monitor user registrations
   - Analisis top jobs

3. **Kelola Data**
   - **Jobs**: Tambah, edit, hapus pekerjaan
   - **Skills**: Kelola skill dan relasi dengan jobs
   - **Users**: Lihat pengguna, toggle premium status

## 🚀 Deployment

### Production Build

#### Frontend
```bash
cd apps/web
npm run build
# Output di folder dist/
```

#### Backend
```bash
cd apps/api
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Environment Setup
- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Configure proper database credentials
- Setup HTTPS
- Configure CORS properly
- Setup queue workers
- Setup scheduled tasks (cron)

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📝 License

This project is licensed under the MIT License.

## 👥 Team

- **Backend Developer**: Laravel API & Database
- **Frontend Developer**: Vue.js UI/UX
- **AI Engineer**: Python AI Service & ML Models
- **DevOps**: Deployment & Infrastructure

## 📧 Contact

- Email: support@karirai.com
- Website: https://karirai.com
- Documentation: https://docs.karirai.com

## 🙏 Acknowledgments

- Mazer Template for admin dashboard
- OpenAI for GPT-4 API
- FAISS for vector similarity search
- Vue.js & Laravel communities
