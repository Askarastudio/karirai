<script setup>
import { onMounted, ref, nextTick, computed } from 'vue'
import { useRoute } from 'vue-router'
import RadarChart from '@/components/RadarChart.vue'
import Footer from '@/components/Footer.vue'
import { useProfile } from '@/composables/useProfile'
import { useMatchTop } from '@/composables/useMatch'
import { useRecommendation } from '@/composables/useRecommendation'
import { useAuth } from '@/composables/useAuth'
import api from '@/lib/api'

const route = useRoute()
const { getCurrentUser } = useAuth()

// Get current user
const currentUser = computed(() => getCurrentUser())

// Try to get profileId from query, otherwise use latest profile from user
const profileId = ref(null)
const userId = computed(() => currentUser.value?.id || Number(route.query.user || 1))

const { fetchProfile, scores } = useProfile()
const { items, fetchTop, loading: loadingTop, error: errorTop } = useMatchTop()

const {
  rec,
  loading: loadingRec,
  error: errorRec,
  ensureRecommendation,
  fetchRoadmap,
  addPlan,
} = useRecommendation()

const active = ref(null)
const roadmap = ref(null)
const note = ref('')
const show = ref(false)
const expandedJob = ref(null)
const chartCard = ref(null)
const jobsCard = ref(null)
const jobCards = ref([])
const animatedScores = ref([])
const downloadingPdf = ref(false)
const showAllJobs = ref(false)

// Computed property for displayed jobs
const displayedJobs = computed(() => {
  if (showAllJobs.value) {
    return items.value
  }
  return items.value.slice(0, 3) // Show only first 3 by default
})

const toggleJobDetail = (index) => {
  expandedJob.value = expandedJob.value === index ? null : index
}

const openPlan = async (row) => {
  active.value = row
  try {
    await ensureRecommendation(row.id)
    roadmap.value = await fetchRoadmap(row.job.id)
    show.value = true
  } catch (e) {
    alert(errorRec.value || 'Gagal menyiapkan rencana.')
  }
}

const savePlan = async () => {
  await addPlan(userId.value, active.value.job.id, { note: note.value })
  show.value = false
}

const downloadPdf = async () => {
  if (!profileId.value) {
    alert('Profil tidak ditemukan')
    return
  }
  
  downloadingPdf.value = true
  try {
    const response = await fetch(`${import.meta.env.VITE_API_URL}/pdf/download/${profileId.value}`, {
      method: 'GET',
      headers: {
        'Accept': 'application/pdf',
      },
    })
    
    if (!response.ok) {
      throw new Error('Failed to download PDF')
    }
    
    const blob = await response.blob()
    const url = window.URL.createObjectURL(blob)
    const a = document.createElement('a')
    a.href = url
    a.download = `karirai-results-${profileId.value}-${new Date().toISOString().split('T')[0]}.pdf`
    document.body.appendChild(a)
    a.click()
    window.URL.revokeObjectURL(url)
    document.body.removeChild(a)
  } catch (error) {
    console.error('Error downloading PDF:', error)
    alert('Gagal mengunduh PDF. Silakan coba lagi.')
  } finally {
    downloadingPdf.value = false
  }
}

const animateScores = () => {
  items.value.forEach((item, index) => {
    const targetScore = Number(item.score) * 100
    let currentScore = 0
    const increment = targetScore / 50
    
    const interval = setInterval(() => {
      currentScore += increment
      if (currentScore >= targetScore) {
        animatedScores.value[index] = targetScore
        clearInterval(interval)
      } else {
        animatedScores.value[index] = currentScore
      }
    }, 20)
  })
}

const observeElements = () => {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible')
        }
      })
    },
    { threshold: 0.1 }
  )

  if (chartCard.value) observer.observe(chartCard.value)
  if (jobsCard.value) observer.observe(jobsCard.value)
  jobCards.value.forEach((card) => {
    if (card) observer.observe(card)
  })
}

onMounted(async () => {
  // Determine profileId: from query or from current user's latest profile
  if (route.query.profile) {
    profileId.value = Number(route.query.profile)
  } else {
    // Get latest profile for current user
    try {
      const userId = currentUser.value?.id
      if (!userId) {
        errorTop.value = 'User tidak ditemukan. Silakan login terlebih dahulu.'
        return
      }
      
      // Fetch latest profile from API
      const response = await api.get(`/profiles/user/${userId}/latest`)
      if (response.data && response.data.profile) {
        profileId.value = response.data.profile.id
      } else {
        errorTop.value = 'Profil belum ada. Silakan isi kuisioner terlebih dahulu.'
        return
      }
    } catch (e) {
      console.error('Error fetching latest profile:', e)
      errorTop.value = 'Gagal memuat profil. Silakan isi kuisioner terlebih dahulu.'
      return
    }
  }
  
  if (!profileId.value) {
    errorTop.value = 'Profil tidak ditemukan. Silakan isi kuisioner terlebih dahulu.'
    return
  }

  await fetchProfile(profileId.value)
  await fetchTop(profileId.value, 10)
  
  // Auto-retry if no matches (might be generating)
  if (items.value.length === 0 && !errorTop.value) {
    setTimeout(async () => {
      await fetchTop(profileId.value, 10)
    }, 2000)
  }
  
  // Force re-render
  await nextTick()
  
  animateScores()
  observeElements()
})
</script>

<template>
  <div class="results-page">
    <div class="results-container">
      <!-- Header -->
      <div class="results-header">
        <h1 class="results-title">Hasil Analisis Kepribadian</h1>
        <p class="results-subtitle">Temukan karir yang paling cocok dengan kepribadianmu</p>
      </div>

      <div class="results-grid">
        <!-- OCEAN Chart Card -->
        <div class="chart-card" ref="chartCard">
          <h3 class="card-title">Profil OCEAN Anda</h3>
          <div class="chart-wrapper">
            <RadarChart :scores="scores" title="OCEAN Profile" :max="100" />
          </div>
          <div class="ocean-legend">
            <div class="legend-item">
              <span class="legend-dot" style="background: #667eea"></span>
              <span class="legend-label">O: Openness (Keterbukaan)</span>
            </div>
            <div class="legend-item">
              <span class="legend-dot" style="background: #764ba2"></span>
              <span class="legend-label">C: Conscientiousness (Kehati-hatian)</span>
            </div>
            <div class="legend-item">
              <span class="legend-dot" style="background: #f093fb"></span>
              <span class="legend-label">E: Extraversion (Ekstraversi)</span>
            </div>
            <div class="legend-item">
              <span class="legend-dot" style="background: #4facfe"></span>
              <span class="legend-label">A: Agreeableness (Keramahan)</span>
            </div>
            <div class="legend-item">
              <span class="legend-dot" style="background: #43e97b"></span>
              <span class="legend-label">N: Neuroticism (Neurotisisme)</span>
            </div>
          </div>
        </div>

        <!-- Top Jobs Card -->
        <div class="jobs-card" ref="jobsCard">
          <div class="card-header">
            <h3 class="card-title">Rekomendasi Karir Terbaik</h3>
            <button class="refresh-btn" @click="fetchTop(profileId.value,10)" title="Refresh">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
            </button>
          </div>

          <div v-if="loadingTop" class="loading-state">
            <div class="spinner"></div>
            <p>Memuat rekomendasi...</p>
          </div>
          <div v-else-if="errorTop" class="error-state">
            <svg class="error-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p>{{ errorTop }}</p>
          </div>
          <div v-else class="jobs-list">
            <div v-if="items.length === 0" class="empty-state">
              <p>Rekomendasi belum tersedia.</p>
              <button class="btn btn-primary" @click="fetchTop(profileId.value, 10)" style="margin-top: 1rem;">
                <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Muat Rekomendasi
              </button>
            </div>
            <div 
              v-for="(it, idx) in displayedJobs" 
              :key="it.id" 
              class="job-card"
              :ref="el => jobCards[idx] = el"
              @click="toggleJobDetail(idx)"
            >
              <div class="job-rank">{{ idx + 1 }}</div>
              <div class="job-content">
                <div class="job-header">
                  <h4 class="job-title">{{ it.job?.title }}</h4>
                  <span class="job-family">{{ it.job?.family }}</span>
                </div>
                <p class="job-description">{{ it.job?.summary }}</p>
                
                <!-- Match Score -->
                <div class="match-score">
                  <div class="score-label">Match Score</div>
                  <div class="score-bar-container">
                    <div 
                      class="score-bar" 
                      :style="{ width: animatedScores[idx] + '%' }"
                    ></div>
                  </div>
                  <div class="score-value">{{ (Number(it.score) * 100).toFixed(1) }}%</div>
                </div>

                <!-- Expanded Details -->
                <transition name="expand">
                  <div v-if="expandedJob === idx" class="job-details">
                    <div class="gap-skills">
                      <h5 class="details-title">Skill yang Dibutuhkan</h5>
                      <div class="skills-badges">
                        <span 
                          v-for="skill in it.gap_skills?.slice(0, 5) || []" 
                          :key="skill"
                          class="skill-badge"
                        >
                          {{ skill }}
                        </span>
                      </div>
                    </div>
                    <button class="plan-btn" @click.stop="openPlan(it)">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                      </svg>
                      Lihat Rencana Pembelajaran
                    </button>
                  </div>
                </transition>
              </div>
            </div>

            <!-- Show More Button -->
            <div v-if="items.length > 3 && !showAllJobs" class="show-more-container">
              <button class="show-more-btn" @click="showAllJobs = true">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
                Lihat {{ items.length - 3 }} Rekomendasi Lainnya
              </button>
            </div>

            <!-- Show Less Button -->
            <div v-if="showAllJobs && items.length > 3" class="show-more-container">
              <button class="show-more-btn" @click="showAllJobs = false">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                </svg>
                Tampilkan Lebih Sedikit
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="results-actions">
        <router-link class="action-btn secondary" to="/assessment">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
          Isi Kuisioner Lagi
        </router-link>
        <button class="action-btn primary" @click="downloadPdf" :disabled="downloadingPdf">
          <div v-if="downloadingPdf" class="btn-spinner"></div>
          <svg v-else fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          {{ downloadingPdf ? 'Mengunduh...' : 'Download PDF' }}
        </button>
      </div>
    </div>

    <!-- Modal Rencana -->
    <transition name="modal">
      <div v-if="show" class="modal-overlay" @click="show = false">
        <div class="modal-content" @click.stop>
          <button class="modal-close" @click="show = false">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>

          <h4 class="modal-title">Rencana Pembelajaran 4 Minggu</h4>
          <h5 class="modal-subtitle">{{ active?.job?.title }}</h5>
          <p class="modal-summary">{{ rec?.summary }}</p>

          <div v-if="loadingRec" class="modal-loading">
            <div class="spinner"></div>
            <p>Menyiapkan rencana...</p>
          </div>
          <div v-else-if="errorRec" class="modal-error">{{ errorRec }}</div>
          <div v-else class="study-plan-grid">
            <div class="week-card" v-for="w in rec?.study_plan || []" :key="w.week">
              <div class="week-header">
                <span class="week-number">Minggu {{ w.week }}</span>
                <span class="week-focus">{{ w.focus }}</span>
              </div>
              <ul class="week-tasks">
                <li v-for="t in w.tasks" :key="t">{{ t }}</li>
              </ul>
            </div>
          </div>

          <div class="priority-skills">
            <h5 class="skills-title">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
              </svg>
              Skills Prioritas
            </h5>
            <div class="skills-badges">
              <span v-for="s in roadmap?.roadmap?.skills || []" :key="s" class="skill-badge priority">
                {{ s }}
              </span>
            </div>
          </div>

          <textarea
            v-model="note"
            class="modal-textarea"
            placeholder="Tambahkan catatan pribadi (opsional)"
            rows="3"
          ></textarea>

          <div class="modal-actions">
            <button class="modal-btn secondary" @click="show = false">Tutup</button>
            <button class="modal-btn primary" @click="savePlan">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Simpan ke Rencana Saya
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- Footer -->
    <Footer />
  </div>
</template>

<style scoped>
.results-page {
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 2rem 1rem;
}

.results-container {
  max-width: 1400px;
  margin: 0 auto;
}

/* Header */
.results-header {
  text-align: center;
  color: white;
  margin-bottom: 3rem;
  animation: fadeInDown 0.6s ease-out;
}

.results-title {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.results-subtitle {
  font-size: 1.125rem;
  opacity: 0.95;
}

@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Grid Layout */
.results-grid {
  display: grid;
  grid-template-columns: 1fr 2fr;
  gap: 2rem;
  margin-bottom: 2rem;
}

@media (max-width: 1024px) {
  .results-grid {
    grid-template-columns: 1fr;
  }
}

/* Cards */
.chart-card,
.jobs-card {
  background: white;
  border-radius: 1rem;
  padding: 2rem;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  opacity: 0;
  transform: translateY(30px);
  transition: all 0.8s ease;
}

.chart-card.visible,
.jobs-card.visible {
  opacity: 1;
  transform: translateY(0);
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.card-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1e293b;
}

.refresh-btn {
  padding: 0.5rem;
  background: #f1f5f9;
  border: none;
  border-radius: 0.5rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.refresh-btn svg {
  width: 20px;
  height: 20px;
  color: #667eea;
}

.refresh-btn:hover {
  background: #e2e8f0;
  transform: rotate(180deg);
}

/* Chart */
.chart-wrapper {
  margin-bottom: 1.5rem;
}

.ocean-legend {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
}

.legend-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
}

.legend-label {
  color: #64748b;
}

/* Loading & Error States */
.loading-state,
.error-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 3rem;
  color: #64748b;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 4px solid #e2e8f0;
  border-top-color: #667eea;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  margin-bottom: 1rem;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.error-icon {
  width: 48px;
  height: 48px;
  color: #ef4444;
  margin-bottom: 1rem;
}

/* Jobs List */
.jobs-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.show-more-container {
  display: flex;
  justify-content: center;
  margin-top: 1rem;
}

.show-more-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.875rem 1.5rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.show-more-btn svg {
  width: 20px;
  height: 20px;
}

.show-more-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 3rem;
  text-align: center;
  color: #64748b;
}

.job-card {
  display: flex;
  gap: 1rem;
  padding: 1.5rem;
  background: #f8fafc;
  border-radius: 0.75rem;
  cursor: pointer;
  transition: all 0.3s ease;
  opacity: 1;
  transform: translateY(0);
  animation: staggerFadeIn 0.5s ease-out forwards;
}

.job-card.visible {
  opacity: 1;
  transform: translateY(0);
}

@keyframes staggerFadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.job-card:hover {
  background: white;
  transform: translateY(-4px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.job-rank {
  flex-shrink: 0;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  font-weight: 700;
  font-size: 1.25rem;
  border-radius: 0.5rem;
}

.job-content {
  flex: 1;
}

.job-header {
  display: flex;
  justify-content: space-between;
  align-items: start;
  margin-bottom: 0.5rem;
}

.job-title {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1e293b;
}

.job-family {
  padding: 0.25rem 0.75rem;
  background: #e0e7ff;
  color: #667eea;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 500;
}

.job-description {
  color: #64748b;
  font-size: 0.875rem;
  margin-bottom: 1rem;
}

/* Match Score */
.match-score {
  margin-bottom: 1rem;
}

.score-label {
  font-size: 0.75rem;
  font-weight: 600;
  color: #64748b;
  margin-bottom: 0.25rem;
}

.score-bar-container {
  height: 8px;
  background: #e2e8f0;
  border-radius: 9999px;
  overflow: hidden;
  margin-bottom: 0.25rem;
}

.score-bar {
  height: 100%;
  background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
  border-radius: 9999px;
  transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
}

.score-value {
  font-size: 0.875rem;
  font-weight: 600;
  color: #667eea;
}

/* Job Details (Expanded) */
.job-details {
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #e2e8f0;
}

.expand-enter-active,
.expand-leave-active {
  transition: all 0.3s ease;
  overflow: hidden;
}

.expand-enter-from,
.expand-leave-to {
  opacity: 0;
  max-height: 0;
}

.expand-enter-to,
.expand-leave-from {
  opacity: 1;
  max-height: 500px;
}

.details-title {
  font-size: 0.875rem;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 0.75rem;
}

.gap-skills {
  margin-bottom: 1rem;
}

.skills-badges {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.skill-badge {
  padding: 0.375rem 0.75rem;
  background: #e0e7ff;
  color: #667eea;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 500;
}

.skill-badge.priority {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.plan-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.plan-btn svg {
  width: 20px;
  height: 20px;
}

.plan-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

/* Actions */
.results-actions {
  display: flex;
  justify-content: center;
  gap: 1rem;
  animation: fadeIn 0.6s ease-out 0.8s both;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.action-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 1rem 2rem;
  font-size: 1rem;
  font-weight: 600;
  border: none;
  border-radius: 0.5rem;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
}

.action-btn svg {
  width: 20px;
  height: 20px;
}

.action-btn.secondary {
  background: white;
  color: #667eea;
}

.action-btn.secondary:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.action-btn.primary {
  background: white;
  color: #667eea;
}

.action-btn.primary:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.action-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-spinner {
  width: 20px;
  height: 20px;
  border: 3px solid #e2e8f0;
  border-top-color: #667eea;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

/* Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 50;
  padding: 1rem;
}

.modal-content {
  position: relative;
  background: white;
  border-radius: 1rem;
  padding: 2rem;
  width: 100%;
  max-width: 900px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-enter-active,
.modal-leave-active {
  transition: all 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-from .modal-content,
.modal-leave-to .modal-content {
  transform: translateY(30px) scale(0.95);
}

.modal-close {
  position: absolute;
  top: 1rem;
  right: 1rem;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f1f5f9;
  border: none;
  border-radius: 50%;
  cursor: pointer;
  transition: all 0.3s ease;
}

.modal-close svg {
  width: 20px;
  height: 20px;
  color: #64748b;
}

.modal-close:hover {
  background: #e2e8f0;
  transform: rotate(90deg);
}

.modal-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 0.5rem;
}

.modal-subtitle {
  font-size: 1.25rem;
  font-weight: 600;
  color: #667eea;
  margin-bottom: 0.5rem;
}

.modal-summary {
  color: #64748b;
  margin-bottom: 2rem;
}

.modal-loading,
.modal-error {
  text-align: center;
  padding: 2rem;
  color: #64748b;
}

.modal-error {
  color: #ef4444;
}

.study-plan-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.week-card {
  padding: 1.5rem;
  background: #f8fafc;
  border-radius: 0.75rem;
  border-left: 4px solid #667eea;
}

.week-header {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  margin-bottom: 1rem;
}

.week-number {
  font-weight: 700;
  color: #667eea;
  font-size: 0.875rem;
}

.week-focus {
  font-weight: 600;
  color: #1e293b;
}

.week-tasks {
  list-style: disc;
  margin-left: 1.25rem;
  color: #64748b;
  font-size: 0.875rem;
}

.week-tasks li {
  margin-bottom: 0.5rem;
}

.priority-skills {
  margin-bottom: 1.5rem;
  padding: 1.5rem;
  background: #f8fafc;
  border-radius: 0.75rem;
}

.skills-title {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 1rem;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 1rem;
}

.skills-title svg {
  width: 20px;
  height: 20px;
  color: #667eea;
}

.modal-textarea {
  width: 100%;
  padding: 0.75rem;
  border: 2px solid #e2e8f0;
  border-radius: 0.5rem;
  font-size: 0.875rem;
  font-family: inherit;
  resize: vertical;
  margin-bottom: 1.5rem;
  transition: all 0.3s ease;
}

.modal-textarea:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}

.modal-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  font-weight: 600;
  border: none;
  border-radius: 0.5rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.modal-btn svg {
  width: 20px;
  height: 20px;
}

.modal-btn.secondary {
  background: #f1f5f9;
  color: #475569;
}

.modal-btn.secondary:hover {
  background: #e2e8f0;
}

.modal-btn.primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.modal-btn.primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

/* Responsive */
@media (max-width: 768px) {
  .results-page {
    padding: 1rem 0.5rem;
  }

  .results-title {
    font-size: 1.75rem;
  }

  .results-subtitle {
    font-size: 1rem;
  }

  .chart-card,
  .jobs-card {
    padding: 1.5rem;
  }

  .job-card {
    flex-direction: column;
  }

  .job-rank {
    align-self: flex-start;
  }

  .results-actions {
    flex-direction: column;
  }

  .action-btn {
    width: 100%;
    justify-content: center;
  }

  .study-plan-grid {
    grid-template-columns: 1fr;
  }

  .modal-content {
    padding: 1.5rem;
  }

  .modal-actions {
    flex-direction: column;
  }

  .modal-btn {
    width: 100%;
    justify-content: center;
  }
}
</style>
