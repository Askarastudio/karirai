<template>
  <footer class="app-footer">
    <div class="footer-content">
      <p class="copyright-text">
        Copyright © UNSIA SI501 Kecerdasan Buatan | Kelompok 1
      </p>
    </div>
  </footer>
</template>

<script setup>
// Footer component for copyright information
</script>

<style scoped>
.app-footer {
  width: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 1.5rem 2rem;
  margin-top: auto;
}

.footer-content {
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
}

.copyright-text {
  font-size: 0.875rem;
  opacity: 0.95;
  margin: 0;
}

@media (max-width: 768px) {
  .app-footer {
    padding: 1rem 1.5rem;
  }

  .copyright-text {
    font-size: 0.75rem;
  }
}
</style>
