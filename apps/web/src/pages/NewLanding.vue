<template>
  <div class="landing-page">
    <!-- Header Navigation -->
    <header class="header-nav" role="banner">
      <div class="container">
        <nav class="nav-content" aria-label="Main navigation">
          <div class="nav-brand">
            <router-link to="/" class="brand-link" aria-label="KARIR AI Home">
              <span class="brand-icon">🎯</span>
              <span class="brand-name">KARIR AI</span>
            </router-link>
          </div>
          <div class="nav-actions">
            <router-link to="/auth?mode=login" class="btn-login" aria-label="Login ke akun">
              Masuk
            </router-link>
            <router-link to="/auth?mode=register" class="btn-register" aria-label="Daftar akun baru">
              Daftar
            </router-link>
          </div>
        </nav>
      </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section" aria-label="Hero section">
      <div class="container">
        <div class="hero-content">
          <h1 class="hero-title">
            Temukan Karir Impianmu dengan <span class="gradient-text">Kecerdasan Buatan</span>
          </h1>
          <p class="hero-subtitle">
            KARIR AI menggunakan Machine Learning untuk memberikan rekomendasi karir yang dipersonalisasi 
            berdasarkan kepribadian dan minat Anda
          </p>
          <div class="hero-cta">
            <router-link to="/auth" class="btn-primary" aria-label="Mulai menggunakan KARIR AI">
              Mulai Temukan Karirmu
            </router-link>
          </div>
        </div>
      </div>
      <div class="hero-decoration" aria-hidden="true">
        <div class="decoration-circle circle-1"></div>
        <div class="decoration-circle circle-2"></div>
        <div class="decoration-circle circle-3"></div>
      </div>
    </section>

    <!-- About Section -->
    <section class="about-section" aria-labelledby="about-title">
      <div class="container">
        <h2 id="about-title" class="section-title">Tentang KARIR AI</h2>
        <p class="section-description">
          KARIR AI adalah sistem rekomendasi karir berbasis AI yang dikembangkan oleh UNSIA S501 Kelompok 6. 
          Menggunakan analisis kepribadian OCEAN (Big Five) dan teknologi NLP terkini, kami membantu Anda 
          menemukan karir yang paling sesuai dengan profil Anda.
        </p>
      </div>
    </section>

    <!-- Benefits Section -->
    <section class="benefits-section" aria-labelledby="benefits-title">
      <div class="container">
        <h2 id="benefits-title" class="section-title">Mengapa Memilih KARIR AI?</h2>
        <div class="benefits-grid" role="list">
          <article class="benefit-card" role="listitem">
            <div class="benefit-icon" aria-hidden="true">🧠</div>
            <h3 class="benefit-title">Analisis Kepribadian Mendalam</h3>
            <p class="benefit-description">
              Menggunakan model Big Five yang terbukti ilmiah untuk memahami kepribadian Anda
            </p>
          </article>
          <article class="benefit-card" role="listitem">
            <div class="benefit-icon" aria-hidden="true">🤖</div>
            <h3 class="benefit-title">Rekomendasi Berbasis AI</h3>
            <p class="benefit-description">
              Sentence Transformers & FAISS untuk matching karir yang akurat
            </p>
          </article>
          <article class="benefit-card" role="listitem">
            <div class="benefit-icon" aria-hidden="true">🗺️</div>
            <h3 class="benefit-title">Roadmap Pembelajaran</h3>
            <p class="benefit-description">
              Panduan step-by-step untuk mencapai karir impian Anda
            </p>
          </article>
          <article class="benefit-card" role="listitem">
            <div class="benefit-icon" aria-hidden="true">✨</div>
            <h3 class="benefit-title">Narasi Personal Premium</h3>
            <p class="benefit-description">
              Coaching narrative dengan GPT-4 untuk panduan yang lebih personal
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works-section" aria-labelledby="how-it-works-title">
      <div class="container">
        <h2 id="how-it-works-title" class="section-title">Bagaimana Cara Kerjanya?</h2>
        <div class="steps-container" role="list">
          <div class="step">
            <div class="step-number">1</div>
            <h3 class="step-title">Daftar & Login</h3>
            <p class="step-description">Buat akun gratis dalam 30 detik</p>
          </div>
          <div class="step-arrow">→</div>
          <div class="step">
            <div class="step-number">2</div>
            <h3 class="step-title">Isi Kuesioner</h3>
            <p class="step-description">Jawab 20 pertanyaan kepribadian OCEAN</p>
          </div>
          <div class="step-arrow">→</div>
          <div class="step">
            <div class="step-number">3</div>
            <h3 class="step-title">Dapatkan Rekomendasi</h3>
            <p class="step-description">AI menganalisis dan memberikan 10 karir terbaik</p>
          </div>
          <div class="step-arrow">→</div>
          <div class="step">
            <div class="step-number">4</div>
            <h3 class="step-title">Mulai Perjalanan</h3>
            <p class="step-description">Ikuti roadmap pembelajaran yang dipersonalisasi</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ML Technology Section -->
    <section class="technology-section" aria-labelledby="technology-title">
      <div class="container">
        <h2 id="technology-title" class="section-title">Teknologi Machine Learning yang Kami Gunakan</h2>
        <div class="tech-grid">
          <div class="tech-item">
            <div class="tech-icon">🔤</div>
            <h4>Sentence Transformers</h4>
            <p>Natural Language Processing</p>
          </div>
          <div class="tech-item">
            <div class="tech-icon">🔍</div>
            <h4>FAISS</h4>
            <p>Vector Similarity Search</p>
          </div>
          <div class="tech-item">
            <div class="tech-icon">⚡</div>
            <h4>RapidFuzz</h4>
            <p>Skill Extraction</p>
          </div>
          <div class="tech-item">
            <div class="tech-icon">🧠</div>
            <h4>GPT-4</h4>
            <p>Premium Narrative</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Final CTA Section -->
    <section class="final-cta-section" aria-labelledby="cta-title">
      <div class="container">
        <div class="cta-content">
          <h2 id="cta-title" class="cta-title">Siap Menemukan Karir Impianmu?</h2>
          <p class="cta-description">
            Bergabunglah dengan ribuan pengguna yang telah menemukan karir yang tepat dengan KARIR AI
          </p>
          <router-link to="/auth" class="btn-cta" aria-label="Mulai menggunakan KARIR AI secara gratis">
            Mulai Sekarang - Gratis!
          </router-link>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer" role="contentinfo">
      <div class="container">
        <div class="footer-content">
          <div class="footer-brand">
            <h3>KARIR AI</h3>
            <p>Temukan karir impianmu dengan kecerdasan buatan</p>
          </div>
          <div class="footer-copyright">
            <p>&copy; 2024 KARIR AI by UNSIA S501 | Kelompok 6</p>
            <p>All rights reserved</p>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
// Landing page with all content sections
</script>

<style scoped>
.landing-page {
  min-height: 100vh;
  background: #ffffff;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
}

/* Header Navigation */
.header-nav {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.nav-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 0;
}

.nav-brand {
  display: flex;
  align-items: center;
}

.brand-link {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  text-decoration: none;
  color: #111827;
  font-weight: 700;
  font-size: 1.25rem;
  transition: all 0.3s ease;
}

.brand-link:hover {
  color: #667eea;
}

.brand-icon {
  font-size: 1.5rem;
}

.brand-name {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.nav-actions {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.btn-login {
  padding: 0.625rem 1.5rem;
  color: #667eea;
  font-weight: 600;
  text-decoration: none;
  border-radius: 0.5rem;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.btn-login:hover {
  background: #f3f4f6;
  border-color: #667eea;
}

.btn-register {
  padding: 0.625rem 1.5rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  font-weight: 600;
  text-decoration: none;
  border-radius: 0.5rem;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-register:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
}

/* Hero Section */
.hero-section {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  overflow: hidden;
  padding-top: 80px; /* Space for fixed header */
}

.hero-content {
  position: relative;
  z-index: 10;
  text-align: center;
  color: white;
  padding: 4rem 0;
}

.hero-title {
  font-size: 3.5rem;
  font-weight: 800;
  line-height: 1.2;
  margin-bottom: 1.5rem;
  animation: fadeInUp 0.8s ease-out;
}

.gradient-text {
  background: linear-gradient(135deg, #fbbf24, #f59e0b);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-subtitle {
  font-size: 1.25rem;
  line-height: 1.75;
  margin-bottom: 2.5rem;
  opacity: 0.95;
  max-width: 700px;
  margin-left: auto;
  margin-right: auto;
  animation: fadeInUp 0.8s ease-out 0.2s both;
}

.hero-cta {
  animation: fadeInUp 0.8s ease-out 0.4s both;
}

.btn-primary {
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

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
}

/* Hero Decorations */
.hero-decoration {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
}

.decoration-circle {
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.1);
  animation: float 6s ease-in-out infinite;
}

.circle-1 {
  width: 300px;
  height: 300px;
  top: 10%;
  right: 10%;
  animation-delay: 0s;
}

.circle-2 {
  width: 200px;
  height: 200px;
  bottom: 20%;
  left: 5%;
  animation-delay: 2s;
}

.circle-3 {
  width: 150px;
  height: 150px;
  top: 50%;
  left: 15%;
  animation-delay: 4s;
}

/* Animations */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes float {
  0%, 100% {
    transform: translateY(0) scale(1);
  }
  50% {
    transform: translateY(-20px) scale(1.05);
  }
}

/* About Section */
.about-section {
  padding: 5rem 0;
  background: #f9fafb;
}

.section-title {
  font-size: 2.5rem;
  font-weight: 700;
  text-align: center;
  color: #111827;
  margin-bottom: 1.5rem;
}

.section-description {
  font-size: 1.125rem;
  line-height: 1.75;
  text-align: center;
  color: #6b7280;
  max-width: 800px;
  margin: 0 auto;
}

/* Benefits Section */
.benefits-section {
  padding: 5rem 0;
  background: white;
}

.benefits-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
  margin-top: 3rem;
}

.benefit-card {
  padding: 2rem;
  background: white;
  border-radius: 1rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
  text-align: center;
}

.benefit-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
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

/* How It Works Section */
.how-it-works-section {
  padding: 5rem 0;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.how-it-works-section .section-title {
  color: white;
}

.steps-container {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1.5rem;
  margin-top: 3rem;
  flex-wrap: wrap;
}

.step {
  flex: 1;
  min-width: 200px;
  max-width: 250px;
  text-align: center;
}

.step-number {
  width: 60px;
  height: 60px;
  background: white;
  color: #667eea;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  font-weight: 700;
  margin: 0 auto 1rem;
}

.step-title {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.step-description {
  opacity: 0.9;
  font-size: 0.95rem;
}

.step-arrow {
  font-size: 2rem;
  opacity: 0.7;
}

/* Technology Section */
.technology-section {
  padding: 5rem 0;
  background: #f9fafb;
}

.tech-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 2rem;
  margin-top: 3rem;
}

.tech-item {
  text-align: center;
  padding: 2rem;
  background: white;
  border-radius: 1rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.tech-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.tech-icon {
  font-size: 2.5rem;
  margin-bottom: 1rem;
}

.tech-item h4 {
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
  margin-bottom: 0.5rem;
}

.tech-item p {
  color: #6b7280;
  font-size: 0.9rem;
}

/* Final CTA Section */
.final-cta-section {
  padding: 5rem 0;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  text-align: center;
}

.cta-content {
  max-width: 700px;
  margin: 0 auto;
}

.cta-title {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.cta-description {
  font-size: 1.125rem;
  opacity: 0.95;
  margin-bottom: 2rem;
}

.btn-cta {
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

.btn-cta:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
}

/* Footer */
.footer {
  padding: 3rem 0;
  background: #111827;
  color: white;
}

.footer-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 2rem;
}

.footer-brand h3 {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  color: #667eea;
}

.footer-brand p {
  color: #9ca3af;
  font-size: 0.9rem;
}

.footer-copyright {
  text-align: right;
}

.footer-copyright p {
  color: #9ca3af;
  font-size: 0.875rem;
  margin: 0.25rem 0;
}

/* Responsive */
@media (max-width: 768px) {
  .nav-content {
    padding: 0.75rem 0;
  }

  .brand-name {
    font-size: 1rem;
  }

  .brand-icon {
    font-size: 1.25rem;
  }

  .nav-actions {
    gap: 0.5rem;
  }

  .btn-login,
  .btn-register {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
  }

  .hero-title {
    font-size: 2.5rem;
  }

  .hero-subtitle {
    font-size: 1.125rem;
  }

  .btn-primary {
    padding: 0.875rem 2rem;
    font-size: 1rem;
  }

  .decoration-circle {
    display: none;
  }

  .section-title {
    font-size: 2rem;
  }

  .benefits-grid {
    grid-template-columns: 1fr;
  }

  .steps-container {
    flex-direction: column;
  }

  .step-arrow {
    transform: rotate(90deg);
  }

  .tech-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .cta-title {
    font-size: 2rem;
  }

  .footer-content {
    flex-direction: column;
    text-align: center;
  }

  .footer-copyright {
    text-align: center;
  }
}

@media (max-width: 480px) {
  .brand-link {
    font-size: 1rem;
  }

  .btn-login,
  .btn-register {
    padding: 0.5rem 0.75rem;
    font-size: 0.8rem;
  }

  .hero-title {
    font-size: 2rem;
  }

  .hero-subtitle {
    font-size: 1rem;
  }

  .section-title {
    font-size: 1.75rem;
  }

  .tech-grid {
    grid-template-columns: 1fr;
  }

  .cta-title {
    font-size: 1.75rem;
  }

  .cta-description {
    font-size: 1rem;
  }
}
</style>
