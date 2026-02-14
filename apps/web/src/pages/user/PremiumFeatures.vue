<template>
  <div class="premium-features-page">
    <div class="page-header">
      <h1 class="page-title">Fitur Premium KARIR AI</h1>
      <p class="page-subtitle">
        Tingkatkan pengalaman Anda dengan fitur-fitur eksklusif
      </p>
    </div>

    <!-- Feature Comparison Table -->
    <div class="comparison-section">
      <h2 class="section-title">Perbandingan Fitur</h2>
      <div class="comparison-table">
        <div class="comparison-header">
          <div class="feature-column">Fitur</div>
          <div class="plan-column free-column">
            <div class="plan-badge">Free</div>
            <div class="plan-price">Rp 0</div>
          </div>
          <div class="plan-column premium-column">
            <div class="plan-badge premium-badge">Premium</div>
            <div class="plan-price">Hubungi Admin</div>
          </div>
        </div>

        <div class="comparison-row">
          <div class="feature-name">Assessment Kepribadian OCEAN</div>
          <div class="feature-value">✓</div>
          <div class="feature-value premium-value">✓</div>
        </div>

        <div class="comparison-row">
          <div class="feature-name">10 Rekomendasi Karir Teratas</div>
          <div class="feature-value">✓</div>
          <div class="feature-value premium-value">✓</div>
        </div>

        <div class="comparison-row">
          <div class="feature-name">Grafik Kepribadian OCEAN</div>
          <div class="feature-value">✓</div>
          <div class="feature-value premium-value">✓</div>
        </div>

        <div class="comparison-row">
          <div class="feature-name">Match Score untuk Setiap Karir</div>
          <div class="feature-value">✓</div>
          <div class="feature-value premium-value">✓</div>
        </div>

        <div class="comparison-row highlight-row">
          <div class="feature-name">
            <strong>Narasi Personal dengan GPT-4</strong>
            <p class="feature-description">Coaching narrative yang dipersonalisasi</p>
          </div>
          <div class="feature-value">✗</div>
          <div class="feature-value premium-value">✓</div>
        </div>

        <div class="comparison-row highlight-row">
          <div class="feature-name">
            <strong>Roadmap Pembelajaran Detail</strong>
            <p class="feature-description">Panduan step-by-step untuk mencapai karir impian</p>
          </div>
          <div class="feature-value">✗</div>
          <div class="feature-value premium-value">✓</div>
        </div>

        <div class="comparison-row highlight-row">
          <div class="feature-name">
            <strong>Download PDF Hasil</strong>
            <p class="feature-description">Simpan hasil assessment dalam format PDF</p>
          </div>
          <div class="feature-value">✗</div>
          <div class="feature-value premium-value">✓</div>
        </div>

        <div class="comparison-row highlight-row">
          <div class="feature-name">
            <strong>Priority Support</strong>
            <p class="feature-description">Dukungan prioritas dari tim kami</p>
          </div>
          <div class="feature-value">✗</div>
          <div class="feature-value premium-value">✓</div>
        </div>
      </div>
    </div>

    <!-- Premium Benefits -->
    <div class="benefits-section">
      <h2 class="section-title">Keuntungan Premium</h2>
      <div class="benefits-grid">
        <div class="benefit-card">
          <div class="benefit-icon">🤖</div>
          <h3 class="benefit-title">Narasi GPT-4</h3>
          <p class="benefit-description">
            Dapatkan coaching narrative yang dipersonalisasi menggunakan GPT-4 untuk memahami 
            kekuatan dan area pengembangan Anda
          </p>
        </div>

        <div class="benefit-card">
          <div class="benefit-icon">🗺️</div>
          <h3 class="benefit-title">Roadmap Detail</h3>
          <p class="benefit-description">
            Panduan pembelajaran step-by-step yang disesuaikan dengan karir target Anda, 
            termasuk skill yang perlu dipelajari
          </p>
        </div>

        <div class="benefit-card">
          <div class="benefit-icon">📄</div>
          <h3 class="benefit-title">Download PDF</h3>
          <p class="benefit-description">
            Simpan dan bagikan hasil assessment Anda dalam format PDF profesional yang 
            dapat digunakan untuk portfolio
          </p>
        </div>

        <div class="benefit-card">
          <div class="benefit-icon">⚡</div>
          <h3 class="benefit-title">Priority Support</h3>
          <p class="benefit-description">
            Dapatkan bantuan prioritas dari tim kami untuk pertanyaan atau kendala yang Anda hadapi
          </p>
        </div>
      </div>
    </div>

    <!-- CTA Section -->
    <div v-if="!currentUser?.is_premium" class="cta-section">
      <div class="cta-card">
        <h2 class="cta-title">Siap Upgrade ke Premium?</h2>
        <p class="cta-description">
          Dapatkan akses ke semua fitur premium dan maksimalkan potensi karir Anda
        </p>
        <router-link to="/dashboard/upgrade" class="btn-upgrade">
          Upgrade Sekarang
        </router-link>
      </div>
    </div>

    <!-- Already Premium -->
    <div v-else class="premium-status">
      <div class="status-card">
        <div class="status-icon">⭐</div>
        <h2 class="status-title">Anda adalah Member Premium!</h2>
        <p class="status-description">
          Nikmati semua fitur premium yang tersedia
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useAuth } from '@/composables/useAuth'

const { getCurrentUser } = useAuth()
const currentUser = computed(() => getCurrentUser())
</script>

<style scoped>
.premium-features-page {
  max-width: 1200px;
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

/* Comparison Section */
.comparison-section {
  margin-bottom: 4rem;
}

.section-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 2rem;
  text-align: center;
}

.comparison-table {
  background: white;
  border-radius: 1rem;
  overflow: hidden;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.comparison-header {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr;
  background: #f9fafb;
  border-bottom: 2px solid #e5e7eb;
}

.feature-column {
  padding: 1.5rem;
  font-weight: 600;
  color: #374151;
}

.plan-column {
  padding: 1.5rem;
  text-align: center;
  border-left: 1px solid #e5e7eb;
}

.premium-column {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.plan-badge {
  font-size: 0.875rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.premium-badge {
  color: #fbbf24;
}

.plan-price {
  font-size: 1.25rem;
  font-weight: 700;
}

.comparison-row {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr;
  border-bottom: 1px solid #e5e7eb;
  transition: background 0.2s;
}

.comparison-row:hover {
  background: #f9fafb;
}

.highlight-row {
  background: #fef3c7;
}

.highlight-row:hover {
  background: #fde68a;
}

.feature-name {
  padding: 1.25rem 1.5rem;
  color: #374151;
}

.feature-description {
  font-size: 0.875rem;
  color: #6b7280;
  margin-top: 0.25rem;
}

.feature-value {
  padding: 1.25rem;
  text-align: center;
  font-size: 1.25rem;
  color: #6b7280;
  border-left: 1px solid #e5e7eb;
}

.premium-value {
  color: #667eea;
  font-weight: 600;
}

/* Benefits Section */
.benefits-section {
  margin-bottom: 4rem;
}

.benefits-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 2rem;
}

.benefit-card {
  background: white;
  padding: 2rem;
  border-radius: 1rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  text-align: center;
  transition: all 0.3s ease;
}

.benefit-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.benefit-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.benefit-title {
  font-size: 1.25rem;
  font-weight: 600;
  color: #111827;
  margin-bottom: 0.75rem;
}

.benefit-description {
  color: #6b7280;
  line-height: 1.6;
}

/* CTA Section */
.cta-section {
  margin-bottom: 2rem;
}

.cta-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 3rem;
  border-radius: 1rem;
  text-align: center;
  color: white;
}

.cta-title {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.cta-description {
  font-size: 1.125rem;
  margin-bottom: 2rem;
  opacity: 0.95;
}

.btn-upgrade {
  display: inline-block;
  padding: 1rem 2.5rem;
  background: white;
  color: #667eea;
  font-weight: 700;
  font-size: 1.125rem;
  border-radius: 0.75rem;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.btn-upgrade:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
}

/* Premium Status */
.premium-status {
  margin-bottom: 2rem;
}

.status-card {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  padding: 3rem;
  border-radius: 1rem;
  text-align: center;
  color: white;
}

.status-icon {
  font-size: 4rem;
  margin-bottom: 1rem;
}

.status-title {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 0.75rem;
}

.status-description {
  font-size: 1.125rem;
  opacity: 0.95;
}

/* Responsive */
@media (max-width: 768px) {
  .page-title {
    font-size: 2rem;
  }

  .comparison-header,
  .comparison-row {
    grid-template-columns: 1.5fr 1fr 1fr;
  }

  .feature-column,
  .plan-column,
  .feature-name,
  .feature-value {
    padding: 1rem;
    font-size: 0.875rem;
  }

  .benefits-grid {
    grid-template-columns: 1fr;
  }

  .cta-card {
    padding: 2rem;
  }

  .cta-title {
    font-size: 1.5rem;
  }
}
</style>
