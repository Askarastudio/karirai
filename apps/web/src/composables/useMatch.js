// src/composables/useMatch.js
import { ref } from 'vue'
import { api } from '@/lib/api'

export function useMatchTop() {
  const loading = ref(false)
  const error = ref(null)
  const items = ref([]) // [{ id:match_id, score, gap_skills, job:{id,name,family,description} }]

  async function fetchTop(profileId, topK = 10) {
    loading.value = true; error.value = null
    try {
      const { data } = await api.get(`/match/top/${profileId}`, { params: { top_k: topK } })
      items.value = data.matches || []
    } catch (e) {
      // tampilkan pesan ramah untuk 422 "Profile has no embedding"
      if (e?.response?.status === 422) {
        error.value = 'Profil belum memiliki embedding. Silakan bangun profil dari halaman Kuisioner (isi minat/teks bebas) lalu coba lagi.'
      } else {
        error.value = e?.message || 'Gagal memuat rekomendasi pekerjaan'
      }
    } finally {
      loading.value = false
    }
  }

  return { loading, error, items, fetchTop }
}
