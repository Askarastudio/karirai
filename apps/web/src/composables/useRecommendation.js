// src/composables/useRecommendation.js
import { ref } from 'vue'
import { api } from '@/lib/api'

export function useRecommendation() {
  const loading = ref(false)
  const error = ref(null)
  const rec = ref(null)

  const setErr = (e, fallback) => {
    const msg = e?.response?.data?.message || e?.message || fallback
    error.value = msg
    return msg
  }

  // dipakai internal oleh ensureRecommendation
  const _get = async (matchId) => {
    const { data } = await api.get(`/recommendation/${matchId}`)
    return data?.recommendation ?? null
  }
  const _post = async (matchId) => {
    const { data } = await api.post(`/recommendation/${matchId}`)
    return data?.recommendation ?? null
  }

  // ✅ PASTIKAN ADA REKOMENDASI
  // GET; kalau 404 → POST; selain itu → lempar error
  const ensureRecommendation = async (matchId) => {
    loading.value = true; error.value = null
    try {
      const got = await _get(matchId)
      rec.value = got
      return rec.value
    } catch (e) {
      if (e?.response?.status === 404) {
        try {
          const created = await _post(matchId)   // <-- ini yang memicu POST
          rec.value = created
          return rec.value
        } catch (e2) {
          setErr(e2, 'Gagal membuat rekomendasi')
          throw e2
        } finally {
          loading.value = false
        }
      }
      setErr(e, 'Gagal mengambil rekomendasi')
      throw e
    } finally {
      loading.value = false
    }
  }

  // util lainnya tetap
  const fetchRoadmap = async (careerId) => {
    const { data } = await api.get(`/careers/${careerId}/roadmap`)
    return data
  }
  const addPlan = async (userId, careerId, notes) => {
    await api.post('/plan', { user_id: userId, career_id: careerId, notes })
  }

  // (opsional) expose GET/POST terpisah kalau butuh
  const getRecommendation  = async (id) => { try { rec.value = await _get(id); return rec.value } catch (e){ error.value = setErr(e,'Gagal mengambil rekomendasi'); throw e } }
  const generateRecommendation = async (id) => { try { rec.value = await _post(id); return rec.value } catch (e){ error.value = setErr(e,'Gagal membuat rekomendasi'); throw e } }

  return { loading, error, rec, ensureRecommendation, getRecommendation, generateRecommendation, fetchRoadmap, addPlan }
}
