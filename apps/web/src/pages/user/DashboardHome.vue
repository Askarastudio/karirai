<template>
  <div class="dashboard-home">
    <!-- Welcome Section -->
    <div class="welcome-section">
      <h1 class="welcome-title">Selamat Datang, {{ currentUser?.name }}! 👋</h1>
      <p class="welcome-subtitle">
        {{ welcomeMessage }}
      </p>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">📝</div>
        <div class="stat-content">
          <p class="stat-label">Status Assessment</p>
          <p class="stat-value">{{ assessmentStatus }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-content">
          <p class="stat-label">Status Akun</p>
          <p class="stat-value">{{ accountStatus }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-content">
          <p class="stat-label">Rekomendasi</p>
          <p class="stat-value">{{ recommendationCount }}</p>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="actions-section">
      <h2 class="section-title">Aksi Cepat</h2>
      <div class="actions-grid">
        <router-link to="/dashboard/assessment" class="action-card">
          <div class="action-icon">🎯</div>
          <h3 class="action-title">Mulai Assessment</h3>
          <p class="action-description">
            Isi kuesioner kepribadian untuk mendapatkan rekomendasi karir
          </p>
        </router-link>

        <router-link 
          v-if="currentUser?.has_assessment" 
          to="/dashboard/results" 
          class="action-card"
        >
          <div class="action-icon">📊</div>
          <h3 class="action-title">Lihat Hasil</h3>
          <p class="action-description">
            Lihat rekomendasi karir dan analisis kepribadian Anda
          </p>
        </router-link>

        <router-link 
          v-if="!currentUser?.is_premium" 
          to="/dashboard/upgrade" 
          class="action-card premium-card"
        >
          <div class="action-icon">🚀</div>
          <h3 class="action-title">Upgrade Premium</h3>
          <p class="action-description">
            Dapatkan fitur premium seperti narasi GPT-4 dan roadmap detail
          </p>
        </router-link>

        <router-link to="/dashboard/premium" class="action-card">
          <div class="action-icon">⭐</div>
          <h3 class="action-title">Fitur Premium</h3>
          <p class="action-description">
            Lihat semua fitur premium yang tersedia
          </p>
        </router-link>
      </div>
    </div>

    <!-- Recent Activity -->
    <div v-if="currentUser?.has_assessment" class="activity-section">
      <h2 class="section-title">Aktivitas Terakhir</h2>
      <div class="activity-card">
        <div class="activity-icon">✅</div>
        <div class="activity-content">
          <p class="activity-title">Assessment Selesai</p>
          <p class="activity-description">
            Anda telah menyelesaikan assessment kepribadian OCEAN
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useAuth } from '@/composables/useAuth'

const { getCurrentUser } = useAuth()

const currentUser = computed(() => getCurrentUser())

const welcomeMessage = computed(() => {
  if (currentUser.value?.has_assessment) {
    return 'Lihat rekomendasi karir Anda atau mulai assessment baru'
  }
  return 'Mari mulai perjalanan menemukan karir impian Anda'
})

const assessmentStatus = computed(() => {
  return currentUser.value?.has_assessment ? 'Selesai' : 'Belum Selesai'
})

const accountStatus = computed(() => {
  return currentUser.value?.is_premium ? 'Premium' : 'Free'
})

const recommendationCount = computed(() => {
  return currentUser.value?.has_assessment ? '10 Karir' : 'Belum Ada'
})
</script>

<style scoped>
.dashboard-home {
  max-width: 1200px;
  margin: 0 auto;
}

/* Welcome Section */
.welcome-section {
  margin-bottom: 2rem;
}

.welcome-title {
  font-size: 2rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 0.5rem;
}

.welcome-subtitle {
  font-size: 1.125rem;
  color: #6b7280;
}

/* Stats Grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
  margin-bottom: 3rem;
}

.stat-card {
  background: white;
  padding: 1.5rem;
  border-radius: 1rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  display: flex;
  align-items: center;
  gap: 1rem;
}

.stat-icon {
  font-size: 2.5rem;
}

.stat-content {
  flex: 1;
}

.stat-label {
  font-size: 0.875rem;
  color: #6b7280;
  margin-bottom: 0.25rem;
}

.stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: #111827;
}

/* Actions Section */
.actions-section {
  margin-bottom: 3rem;
}

.section-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 1.5rem;
}

.actions-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1.5rem;
}

.action-card {
  background: white;
  padding: 2rem;
  border-radius: 1rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  text-decoration: none;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.action-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
  border-color: #667eea;
}

.premium-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.premium-card .action-title,
.premium-card .action-description {
  color: white;
}

.action-icon {
  font-size: 2.5rem;
  margin-bottom: 1rem;
}

.action-title {
  font-size: 1.25rem;
  font-weight: 600;
  color: #111827;
  margin-bottom: 0.5rem;
}

.action-description {
  font-size: 0.95rem;
  color: #6b7280;
  line-height: 1.5;
}

/* Activity Section */
.activity-section {
  margin-bottom: 2rem;
}

.activity-card {
  background: white;
  padding: 1.5rem;
  border-radius: 1rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  display: flex;
  align-items: center;
  gap: 1rem;
}

.activity-icon {
  font-size: 2rem;
}

.activity-content {
  flex: 1;
}

.activity-title {
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
  margin-bottom: 0.25rem;
}

.activity-description {
  font-size: 0.95rem;
  color: #6b7280;
}

/* Responsive */
@media (max-width: 768px) {
  .welcome-title {
    font-size: 1.5rem;
  }

  .welcome-subtitle {
    font-size: 1rem;
  }

  .stats-grid {
    grid-template-columns: 1fr;
  }

  .actions-grid {
    grid-template-columns: 1fr;
  }
}
</style>
