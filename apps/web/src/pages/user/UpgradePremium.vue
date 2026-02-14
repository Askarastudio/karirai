<template>
  <div class="upgrade-premium-page">
    <div class="page-header">
      <h1 class="page-title">Upgrade ke Premium</h1>
      <p class="page-subtitle">
        Dapatkan akses ke semua fitur premium KARIR AI
      </p>
    </div>

    <!-- Pricing Card -->
    <div class="pricing-section">
      <div class="pricing-card">
        <div class="pricing-header">
          <div class="pricing-badge">Premium</div>
          <h2 class="pricing-title">KARIR AI Premium</h2>
          <div class="pricing-price">
            <span class="price-label">Hubungi Admin</span>
          </div>
          <p class="pricing-description">
            Untuk mendapatkan lisensi premium
          </p>
        </div>

        <div class="pricing-features">
          <h3 class="features-title">Yang Anda Dapatkan:</h3>
          <ul class="features-list">
            <li class="feature-item">
              <span class="feature-icon">✓</span>
              <span>Narasi Personal dengan GPT-4</span>
            </li>
            <li class="feature-item">
              <span class="feature-icon">✓</span>
              <span>Roadmap Pembelajaran Detail</span>
            </li>
            <li class="feature-item">
              <span class="feature-icon">✓</span>
              <span>Download PDF Hasil Assessment</span>
            </li>
            <li class="feature-item">
              <span class="feature-icon">✓</span>
              <span>Priority Support</span>
            </li>
            <li class="feature-item">
              <span class="feature-icon">✓</span>
              <span>Akses Seumur Hidup</span>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- License Key Form -->
    <div class="license-section">
      <div class="license-card">
        <h2 class="license-title">Aktivasi Lisensi Premium</h2>
        <p class="license-description">
          Sudah memiliki kode lisensi? Masukkan di bawah ini untuk mengaktifkan akun premium Anda
        </p>

        <form @submit.prevent="handleVerifyLicense" class="license-form">
          <div class="form-group">
            <label for="license-key" class="form-label">Kode Lisensi</label>
            <input
              id="license-key"
              v-model="licenseKey"
              type="text"
              class="form-input"
              placeholder="XXXX-XXXX-XXXX-XXXX"
              :disabled="loading"
              required
            />
          </div>

          <div v-if="errorMessage" class="error-message">
            {{ errorMessage }}
          </div>

          <div v-if="successMessage" class="success-message">
            {{ successMessage }}
          </div>

          <button type="submit" class="btn-submit" :disabled="loading">
            <span v-if="loading" class="loading-spinner"></span>
            <span v-else>Aktivasi Lisensi</span>
          </button>
        </form>
      </div>
    </div>

    <!-- Contact Admin -->
    <div class="contact-section">
      <div class="contact-card">
        <div class="contact-icon">📧</div>
        <h3 class="contact-title">Belum Punya Lisensi?</h3>
        <p class="contact-description">
          Hubungi admin untuk mendapatkan kode lisensi premium
        </p>
        <p class="contact-info">
          Email: admin@karirai.com
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '@/composables/useAuth'
import api from '@/lib/api'

const router = useRouter()
const { getCurrentUser, getUserToken } = useAuth()

const currentUser = computed(() => getCurrentUser())
const licenseKey = ref('')
const loading = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

const handleVerifyLicense = async () => {
  if (!licenseKey.value.trim()) {
    errorMessage.value = 'Mohon masukkan kode lisensi'
    return
  }

  loading.value = true
  errorMessage.value = ''
  successMessage.value = ''

  try {
    const token = getUserToken()
    const response = await api.post('/license/verify', {
      license_key: licenseKey.value.trim(),
      user_id: currentUser.value?.id
    }, {
      headers: {
        'Authorization': `Bearer ${token}`
      }
    })

    if (response.data.success) {
      successMessage.value = 'Lisensi berhasil diaktifkan! Akun Anda sekarang Premium.'
      
      // Update user data in localStorage
      const updatedUser = { ...currentUser.value, is_premium: true }
      localStorage.setItem('user', JSON.stringify(updatedUser))
      
      // Redirect to dashboard after 2 seconds
      setTimeout(() => {
        router.push('/dashboard')
      }, 2000)
    } else {
      errorMessage.value = response.data.message || 'Gagal mengaktifkan lisensi'
    }
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Terjadi kesalahan. Silakan coba lagi.'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.upgrade-premium-page {
  max-width: 900px;
  margin: 0 auto;
}

/* Page Header */
.page-header {
  text-align: center;
  margin-bottom: 3rem;
}

.page-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 0.75rem;
}

.page-subtitle {
  font-size: 1.125rem;
  color: #6b7280;
}

/* Pricing Section */
.pricing-section {
  margin-bottom: 3rem;
}

.pricing-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 1rem;
  padding: 3rem;
  color: white;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.pricing-header {
  text-align: center;
  margin-bottom: 2rem;
  padding-bottom: 2rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.pricing-badge {
  display: inline-block;
  padding: 0.5rem 1rem;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 9999px;
  font-size: 0.875rem;
  font-weight: 600;
  margin-bottom: 1rem;
}

.pricing-title {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.pricing-price {
  margin-bottom: 0.5rem;
}

.price-label {
  font-size: 1.5rem;
  font-weight: 700;
}

.pricing-description {
  opacity: 0.9;
}

.pricing-features {
  max-width: 500px;
  margin: 0 auto;
}

.features-title {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 1rem;
  text-align: center;
}

.features-list {
  list-style: none;
  padding: 0;
}

.feature-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 0;
  font-size: 1.05rem;
}

.feature-icon {
  width: 24px;
  height: 24px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

/* License Section */
.license-section {
  margin-bottom: 3rem;
}

.license-card {
  background: white;
  border-radius: 1rem;
  padding: 2.5rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.license-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 0.75rem;
  text-align: center;
}

.license-description {
  text-align: center;
  color: #6b7280;
  margin-bottom: 2rem;
}

.license-form {
  max-width: 500px;
  margin: 0 auto;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-label {
  display: block;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
}

.form-input {
  width: 100%;
  padding: 0.875rem 1rem;
  border: 2px solid #e5e7eb;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-family: monospace;
  text-transform: uppercase;
  transition: all 0.2s;
}

.form-input:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-input:disabled {
  background: #f9fafb;
  cursor: not-allowed;
}

.error-message {
  padding: 0.875rem 1rem;
  background: #fee2e2;
  color: #dc2626;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  text-align: center;
}

.success-message {
  padding: 0.875rem 1rem;
  background: #d1fae5;
  color: #059669;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  text-align: center;
}

.btn-submit {
  width: 100%;
  padding: 1rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 0.5rem;
  font-size: 1.125rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
}

.btn-submit:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

.btn-submit:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.loading-spinner {
  display: inline-block;
  width: 20px;
  height: 20px;
  border: 3px solid rgba(255, 255, 255, 0.3);
  border-top-color: white;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

/* Contact Section */
.contact-section {
  margin-bottom: 2rem;
}

.contact-card {
  background: #f9fafb;
  border-radius: 1rem;
  padding: 2.5rem;
  text-align: center;
}

.contact-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.contact-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 0.75rem;
}

.contact-description {
  color: #6b7280;
  margin-bottom: 1rem;
}

.contact-info {
  font-weight: 600;
  color: #667eea;
  font-size: 1.125rem;
}

/* Responsive */
@media (max-width: 768px) {
  .page-title {
    font-size: 2rem;
  }

  .pricing-card {
    padding: 2rem;
  }

  .pricing-title {
    font-size: 1.5rem;
  }

  .license-card {
    padding: 2rem;
  }

  .license-title {
    font-size: 1.5rem;
  }
}
</style>
