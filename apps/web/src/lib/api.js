// src/lib/api.js
import axios from 'axios'

// pastikan hanya sekali prefix
let base = window.location.hostname === 'localhost' 
  ? 'http://127.0.0.1:8000'
  : 'https://apikarir.skyfluxmedia.cloud'

// hapus semua trailing slash
base = base.replace(/\/+$/, '')

// kalau env sudah mengandung '/api', jangan tambah lagi
if (!base.endsWith('/api')) {
  base += '/api'
}

// hasil akhirnya: http://127.0.0.1:8000/api
export const api = axios.create({
  baseURL: base + '/v1', // hasil akhir: http://127.0.0.1:8000/api/v1
  timeout: 15000,
})

api.interceptors.request.use((cfg) => {
  // Check for admin token first
  const adminToken = localStorage.getItem('admin_token')
  if (adminToken) {
    cfg.headers.Authorization = `Bearer ${adminToken}`
  } else {
    const token = import.meta.env.VITE_API_TOKEN
    if (token) cfg.headers.Authorization = `Bearer ${token}`
  }
  return cfg
})

export default api
