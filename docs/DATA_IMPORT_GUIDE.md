# Data Import Guide

Panduan untuk mengimport data master (skills dan jobs) ke database KARIRAI.

## 📋 Prerequisites

- Python dengan pandas dan openpyxl installed
- PHP dan Composer
- MySQL database running
- AI Service running (optional, untuk auto-reload)

## 📁 File Format

### Skills File (Excel)
**File:** `datasets/skills_master_200plus.xlsx`

**Columns:**
- `name` - Nama skill (required)
- `category` - Kategori skill (optional)

**Example:**
```
name,category
Python,Programming
JavaScript,Programming
Photoshop,Design
```

### Jobs File (Excel)
**File:** `datasets/job_list.xlsx`

**Columns:**
- `Title` - Nama pekerjaan (required)
- `Family` - Kategori pekerjaan (optional)
- `Summary` - Deskripsi pekerjaan (optional)

**Example:**
```
Title,Family,Summary
Full Stack Developer,Technology,Mengembangkan aplikasi web...
Data Scientist,Technology,Menganalisis data kompleks...
```

## 🚀 Import Process

### Step 1: Convert Excel to CSV

```bash
python scripts/convert_excel_to_csv.py
```

This will create:
- `datasets/skills_master.csv`
- `datasets/jobs_master.csv`

### Step 2: Import to Database

```bash
cd apps/api
php import_master_data.php
```

This script will:
1. ✅ Import skills (skip if already exists by name)
2. ✅ Import jobs (skip if already exists by title)
3. ✅ Auto-link skills to jobs (keyword matching)
4. ✅ Reload AI service

### Step 3: Generate Roadmaps

```bash
php generate_roadmaps.php
```

This will generate learning roadmaps for all jobs based on:
- Job family (Technology, Design, Business, etc.)
- Linked skills
- Industry best practices

### Step 4: View Summary

```bash
php show_import_summary.php
```

## 🔄 Update Existing Data

### Update Skills

1. Edit `datasets/skills_master_200plus.xlsx`
2. Run convert script: `python scripts/convert_excel_to_csv.py`
3. Run import script: `php import_master_data.php`
   - Existing skills will be skipped
   - New skills will be added

### Update Jobs

1. Edit `datasets/job_list.xlsx`
2. Run convert script: `python scripts/convert_excel_to_csv.py`
3. Run import script: `php import_master_data.php`
   - Existing jobs will be skipped
   - New jobs will be added
4. Run roadmap generator: `php generate_roadmaps.php`

### Force Update (Replace Existing)

If you want to update existing records:

```php
// In import_master_data.php, change:
$existing = Skill::where('name', $name)->first();
if ($existing) {
    // Update instead of skip
    $existing->update(['category' => $category]);
    continue;
}
```

## 🔗 Job-Skill Linking

The import script automatically links skills to jobs using keyword matching:

```php
// Example: "Full Stack Developer" job
// Will be linked to skills containing:
// - "JavaScript", "React", "Node.js", etc.
```

**Matching Logic:**
- Case-insensitive
- Searches in job title and summary
- Links all matching skills

**Manual Linking:**

```php
// Add custom job-skill links
DB::table('job_skill')->insert([
    'job_id' => 1,
    'skill_id' => 5,
    'weight' => 1.0,
]);
```

## 🗺️ Roadmap Generation

Roadmaps are generated based on job family:

### Technology Jobs
1. Pelajari dasar-dasar pemrograman
2. Kuasai skills utama: [linked skills]
3. Pahami konsep dan tools
4. Buat project portfolio
5. Ikuti sertifikasi
6. Networking dan cari pengalaman

### Design Jobs
1. Pelajari prinsip dasar desain
2. Kuasai tools desain profesional
3. Pahami UX/UI
4. Buat portfolio desain
5. Ikuti workshop
6. Networking dengan komunitas

### Business/Management Jobs
1. Pelajari dasar bisnis dan manajemen
2. Pahami analisis data
3. Kuasai tools produktivitas
4. Kembangkan soft skills
5. Ikuti pelatihan manajemen
6. Cari pengalaman industri

**Custom Roadmap:**

```php
$job->roadmap = json_encode([
    'steps' => [
        'Step 1',
        'Step 2',
        'Step 3',
    ],
    'skills' => ['Skill 1', 'Skill 2']
]);
$job->save();
```

## 🤖 AI Service Sync

After importing jobs, always reload AI service:

```bash
# Using curl
curl -X POST http://127.0.0.1:5000/reload

# Using PowerShell
Invoke-WebRequest -Uri "http://127.0.0.1:5000/reload" -Method POST
```

Or the import script will do it automatically.

## 📊 Database Schema

### skills
```sql
- id (bigint)
- name (varchar) - unique
- category (varchar) - nullable
- created_at
- updated_at
```

### jobs
```sql
- id (bigint)
- title (varchar)
- family (varchar) - nullable
- summary (text) - nullable
- salary_low (int) - nullable
- salary_high (int) - nullable
- job_embedding (longtext) - nullable
- roadmap (json) - nullable
- created_at
- updated_at
```

### job_skill
```sql
- id (bigint)
- job_id (foreign key -> jobs.id)
- skill_id (foreign key -> skills.id)
- weight (float) - default 1.0
```

## 🐛 Troubleshooting

### Excel file not found
```
❌ File not found: datasets/skills_master_200plus.xlsx
```
**Solution:** Make sure Excel files are in `datasets/` directory

### Pandas not installed
```
ModuleNotFoundError: No module named 'pandas'
```
**Solution:** `pip install pandas openpyxl`

### Table not found
```
SQLSTATE[42S02]: Base table or view not found
```
**Solution:** Run migrations: `php artisan migrate`

### AI Service not responding
```
⚠️  Could not reload AI Service
```
**Solution:** 
1. Check if AI service is running
2. Reload manually: `POST http://127.0.0.1:5000/reload`

### Duplicate entries
```
SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry
```
**Solution:** Script already handles duplicates by skipping. Check your data for exact duplicates.

## 📝 Notes

- Import is idempotent (safe to run multiple times)
- Existing records are skipped, not updated
- Job-skill links are regenerated on each import
- Roadmaps are only generated for jobs without existing roadmaps
- AI service must be reloaded after job changes

## 🎯 Best Practices

1. **Backup database** before large imports
2. **Test with small dataset** first
3. **Verify data** in Excel before import
4. **Check summary** after import
5. **Reload AI service** after job changes
6. **Regenerate roadmaps** if job descriptions change
