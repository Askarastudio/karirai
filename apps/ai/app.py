# apps/ai/app.py
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from sentence_transformers import SentenceTransformer
import faiss
import numpy as np
import os
from rapidfuzz import process, fuzz
import pymysql
from dotenv import load_dotenv

# Load environment variables
load_dotenv()

app = FastAPI(title="KARIRAI AI Microservice")

# ====== Konfigurasi database ======
DB_CONFIG = {
    'host': os.getenv('DB_HOST', '127.0.0.1'),
    'port': int(os.getenv('DB_PORT', 3306)),
    'user': os.getenv('DB_USERNAME', 'root'),
    'password': os.getenv('DB_PASSWORD', ''),
    'database': os.getenv('DB_DATABASE', 'karirai'),
    'charset': 'utf8mb4',
    'cursorclass': pymysql.cursors.DictCursor
}

# ====== Model embedding (multibahasa, ringan, cepat) ======
model = SentenceTransformer('sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2')

# ====== Load jobs & bangun FAISS index ======
jobs, job_vecs = [], []

def _safe_float(x, default=0.0):
    try:
        return float(x)
    except Exception:
        return default

def load_jobs_from_database():
    """Load jobs from MySQL database"""
    connection = pymysql.connect(**DB_CONFIG)
    with connection.cursor() as cursor:
        cursor.execute("SELECT id, title, family, summary, salary_low, salary_high FROM jobs ORDER BY id")
        rows = cursor.fetchall()
        
        jobs_list = []
        for row in rows:
            jobs_list.append({
                "id": int(row['id']),
                "title": row['title'] or "",
                "family": row['family'] or "",
                "summary": row['summary'] or "",
                "salary_low": _safe_float(row['salary_low']),
                "salary_high": _safe_float(row['salary_high']),
            })
    connection.close()
    return jobs_list

def load_skills_from_database():
    """Load skills from MySQL database"""
    connection = pymysql.connect(**DB_CONFIG)
    with connection.cursor() as cursor:
        cursor.execute("SELECT name FROM skills ORDER BY name")
        rows = cursor.fetchall()
        skills_list = [row['name'] for row in rows]
    connection.close()
    return skills_list

def load_jobs_and_index():
    """Load jobs from database and build FAISS index"""
    global jobs, job_vecs, index, dim
    jobs, job_vecs = [], []
    
    print("📊 Loading jobs from database...")
    jobs = load_jobs_from_database()
    print(f"✅ Loaded {len(jobs)} jobs")
    
    # Generate embeddings for all jobs
    print("🔄 Building FAISS index...")
    for job in jobs:
        text = (job.get("summary") or job.get("title") or "").strip()
        job_vecs.append(model.encode(text))
    
    # Build FAISS index
    vecs = np.array(job_vecs, dtype="float32")
    dim = vecs.shape[1]
    faiss.normalize_L2(vecs)
    index = faiss.IndexFlatIP(dim)
    index.add(vecs)
    print("✅ FAISS index ready")

def load_skills():
    """Load skills dictionary from database"""
    global skills_dict
    print("📚 Loading skills from database...")
    skills_dict = load_skills_from_database()
    print(f"✅ Loaded {len(skills_dict)} skills")

# Initialize data on startup
load_jobs_and_index()
load_skills()

# ====== Schemas ======
class TextIn(BaseModel):
    text: str

class MatchIn(BaseModel):
    vector: list[float]
    top_k: int = 10

# ====== Endpoints ======
@app.get("/health")
def health():
    return {"ok": True, "jobs": len(jobs)}

@app.post("/embed")
def embed(inp: TextIn):
    v = model.encode(inp.text).astype("float32")
    faiss.normalize_L2(v.reshape(1,-1))
    return {"vector": v.tolist()}

@app.post("/match")
def match(inp: MatchIn):
    if 'index' not in globals():
        raise HTTPException(500, "Index belum terbangun")
    v = np.array(inp.vector, dtype="float32").reshape(1,-1)
    faiss.normalize_L2(v)
    top_k = max(1, min(inp.top_k, len(jobs)))
    D, I = index.search(v, top_k)
    results = []
    for d, i in zip(D[0], I[0]):
        j = jobs[int(i)]
        results.append({
            "job_id": j["id"],
            "score": float(d),   # cosine similarity karena sudah dinormalisasi
        })
    return {"results": results}

@app.post("/skills")
def extract_skills(inp: TextIn):
    if not skills_dict:
        return {"skills": []}
    # fuzzy match sederhana; ambang batas bisa disesuaikan
    matches = process.extract(inp.text, skills_dict, scorer=fuzz.WRatio, limit=50)
    out = [name for name, score, _ in matches if score >= 80]
    # unik & urut
    uniq = []
    for s in out:
        if s not in uniq:
            uniq.append(s)
    return {"skills": uniq}

@app.post("/reload")
def reload_index():
    """Reload jobs and skills from database"""
    load_jobs_and_index()
    load_skills()
    return {"ok": True, "jobs": len(jobs), "skills": len(skills_dict)}

# ====== Run with uvicorn if executed directly ======
if __name__ == "__main__":
    import uvicorn
    print("->Starting KARIRAI AI Service...")
    print("->Server will run at: http://127.0.0.1:5000")
    print("->Loaded jobs:", len(jobs))
    print("->Press CTRL+C to stop")
    uvicorn.run(app, host="127.0.0.1", port=5000)
