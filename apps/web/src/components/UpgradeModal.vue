<template>
  <transition name="modal">
    <div v-if="show" class="modal-overlay" @click="$emit('close')">
      <div class="modal-content" @click.stop>
        <button class="modal-close" @click="$emit('close')">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>

        <div class="premium-badge">
          <svg fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
          Premium
        </div>

        <h2 class="modal-title">Upgrade ke Premium</h2>
        <p class="modal-subtitle">Dapatkan akses penuh ke semua fitur KARIRAI</p>

        <div class="features-list">
          <div class="feature-item">
            <div class="feature-icon">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="feature-text">
              <h4>Narasi Personal dengan GPT-4</h4>
              <p>Coaching narrative yang dipersonalisasi untuk pengembangan karirmu</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="feature-text">
              <h4>Roadmap Pembelajaran Detail</h4>
              <p>Rencana 4 minggu dengan daily tasks dan resources lengkap</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="feature-text">
              <h4>Analisis Mendalam</h4>
              <p>Insight lebih detail tentang kepribadian dan potensi karirmu</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="feature-text">
              <h4>Priority Support</h4>
              <p>Dukungan prioritas untuk semua pertanyaanmu</p>
            </div>
          </div>
        </div>

        <div class="pricing">
          <div class="price-tag">
            <span class="currency">Rp</span>
            <span class="amount">99.000</span>
            <span class="period">/bulan</span>
          </div>
          <p class="price-note">Batalkan kapan saja</p>
        </div>

        <div class="license-section">
          <div class="divider">
            <span>atau</span>
          </div>
          <h3 class="license-title">Punya Kode Lisensi?</h3>
          <p class="license-subtitle">Masukkan kode lisensi untuk aktivasi premium</p>
          <div class="license-input-group">
            <input
              v-model="licenseKey"
              type="text"
              placeholder="XXXX-XXXX-XXXX-XXXX"
              class="license-input"
              @input="formatLicenseKey"
            />
            <button 
              @click="verifyLicense" 
              class="btn-verify"
              :disabled="verifying || !licenseKey"
            >
              {{ verifying ? 'Memverifikasi...' : 'Verifikasi' }}
            </button>
          </div>
          <p v-if="licenseError" class="error-message">{{ licenseError }}</p>
          <p v-if="licenseSuccess" class="success-message">{{ licenseSuccess }}</p>
        </div>

        <div class="modal-actions">
          <button class="btn-secondary" @click="$emit('close')">
            Nanti Saja
          </button>
          <button class="btn-primary" @click="$emit('upgrade')">
            Upgrade Sekarang
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref } from 'vue';
import api from '../lib/api';

defineProps({
  show: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['close', 'upgrade', 'licenseVerified'])

const licenseKey = ref('');
const verifying = ref(false);
const licenseError = ref('');
const licenseSuccess = ref('');

const formatLicenseKey = (event) => {
  let value = event.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
  let formatted = '';
  for (let i = 0; i < value.length && i < 16; i++) {
    if (i > 0 && i % 4 === 0) {
      formatted += '-';
    }
    formatted += value[i];
  }
  licenseKey.value = formatted;
};

const verifyLicense = async () => {
  licenseError.value = '';
  licenseSuccess.value = '';
  verifying.value = true;

  try {
    // Get user ID from localStorage or context
    const userId = localStorage.getItem('user_id') || 1; // Adjust based on your auth system
    
    const response = await api.post('/license/verify', {
      license_key: licenseKey.value,
      user_id: userId
    });

    licenseSuccess.value = response.data.message;
    
    setTimeout(() => {
      emit('licenseVerified');
      emit('close');
      // Reload page to update premium status
      window.location.reload();
    }, 2000);
  } catch (error) {
    console.error('License verification failed:', error);
    licenseError.value = error.response?.data?.message || 'Kode lisensi tidak valid';
  } finally {
    verifying.value = false;
  }
}
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 1rem;
}

.modal-content {
  position: relative;
  background: white;
  border-radius: 1.5rem;
  padding: 2.5rem;
  width: 100%;
  max-width: 600px;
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
  width: 36px;
  height: 36px;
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

.premium-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 9999px;
  font-weight: 600;
  font-size: 0.875rem;
  margin-bottom: 1.5rem;
}

.premium-badge svg {
  width: 16px;
  height: 16px;
}

.modal-title {
  font-size: 2rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 0.5rem;
}

.modal-subtitle {
  font-size: 1.125rem;
  color: #64748b;
  margin-bottom: 2rem;
}

.features-list {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.feature-item {
  display: flex;
  gap: 1rem;
}

.feature-icon {
  flex-shrink: 0;
  width: 24px;
  height: 24px;
  color: #10b981;
}

.feature-text h4 {
  font-size: 1rem;
  font-weight: 600;
  color: #1e293b;
  margin-bottom: 0.25rem;
}

.feature-text p {
  font-size: 0.875rem;
  color: #64748b;
}

.pricing {
  text-align: center;
  padding: 2rem;
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
  border-radius: 1rem;
  margin-bottom: 2rem;
}

.price-tag {
  display: flex;
  align-items: baseline;
  justify-content: center;
  gap: 0.25rem;
  margin-bottom: 0.5rem;
}

.currency {
  font-size: 1.5rem;
  font-weight: 600;
  color: #667eea;
}

.amount {
  font-size: 3rem;
  font-weight: 700;
  color: #667eea;
}

.period {
  font-size: 1.125rem;
  color: #64748b;
}

.price-note {
  font-size: 0.875rem;
  color: #64748b;
}

.modal-actions {
  display: flex;
  gap: 1rem;
}

.btn-secondary,
.btn-primary {
  flex: 1;
  padding: 1rem 2rem;
  font-size: 1rem;
  font-weight: 600;
  border: none;
  border-radius: 0.75rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-secondary {
  background: #f1f5f9;
  color: #64748b;
}

.btn-secondary:hover {
  background: #e2e8f0;
}

.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

.license-section {
  margin-top: 2rem;
  padding-top: 2rem;
}

.divider {
  position: relative;
  text-align: center;
  margin-bottom: 1.5rem;
}

.divider::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 0;
  right: 0;
  height: 1px;
  background: #e0e0e0;
}

.divider span {
  position: relative;
  background: white;
  padding: 0 1rem;
  color: #666;
  font-size: 0.875rem;
}

.license-title {
  font-size: 1.25rem;
  font-weight: 600;
  color: #333;
  margin-bottom: 0.5rem;
}

.license-subtitle {
  color: #666;
  margin-bottom: 1rem;
  font-size: 0.875rem;
}

.license-input-group {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 0.5rem;
}

.license-input {
  flex: 1;
  padding: 0.75rem 1rem;
  border: 2px solid #e0e0e0;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-family: monospace;
  letter-spacing: 0.05em;
  transition: all 0.3s ease;
}

.license-input:focus {
  outline: none;
  border-color: #667eea;
}

.btn-verify {
  padding: 0.75rem 1.5rem;
  background: #667eea;
  color: white;
  border: none;
  border-radius: 0.5rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  white-space: nowrap;
}

.btn-verify:hover:not(:disabled) {
  background: #5568d3;
}

.btn-verify:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error-message {
  color: #dc2626;
  font-size: 0.875rem;
  margin-top: 0.5rem;
}

.success-message {
  color: #16a34a;
  font-size: 0.875rem;
  margin-top: 0.5rem;
}

@media (max-width: 640px) {
  .modal-content {
    padding: 2rem 1.5rem;
  }

  .modal-title {
    font-size: 1.5rem;
  }

  .amount {
    font-size: 2.5rem;
  }

  .modal-actions {
    flex-direction: column;
  }
}
</style>
