// src/composables/useProfile.js
import { ref, computed } from 'vue'
import { api } from '@/lib/api'

export function useProfile() {
  const loading = ref(false)
  const error = ref(null)
  const profile = ref(null) // bentuk dari API: { id, ocean: {O,C,E,A,N}, ... }

  async function fetchProfile(profileId) {
    loading.value = true; error.value = null
    try {
      const { data } = await api.get(`/profile/${profileId}`)
      profile.value = data.profile || null
    } catch (e) {
      error.value = e?.message || 'Gagal memuat profil'
    } finally {
      loading.value = false
    }
  }

  async function buildProfile(payload) {
    loading.value = true; error.value = null
    try {
      const { data } = await api.post('/profile/build', payload)
      profile.value = data.profile
      return data.profile
    } catch (e) {
      error.value = e?.message || 'Gagal membuat profil'
      throw e
    } finally {
      loading.value = false
    }
  }

  // ✅ konversi ke shape yang dipakai RadarChart
  const scores = computed(() => {
    const o = profile.value?.ocean || {}
    return {
      O: Number(o.O ?? 0),
      C: Number(o.C ?? 0),
      E: Number(o.E ?? 0),
      A: Number(o.A ?? 0),
      N: Number(o.N ?? 0),
    }
  })

  return { loading, error, profile, scores, fetchProfile, buildProfile }
}
