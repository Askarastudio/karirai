<template>
  <aside class="sidebar" :class="{ 'open': isOpen }">
    <div class="sidebar-header">
      <h2>KARIRAI Admin</h2>
    </div>
    <nav class="sidebar-nav">
      <router-link to="/admin/dashboard" class="nav-item">
        <span class="icon">📊</span>
        <span class="text">Dashboard</span>
      </router-link>
      <router-link to="/admin/jobs" class="nav-item">
        <span class="icon">💼</span>
        <span class="text">Jobs</span>
      </router-link>
      <router-link to="/admin/skills" class="nav-item">
        <span class="icon">🎯</span>
        <span class="text">Skills</span>
      </router-link>
      <router-link to="/admin/assessments" class="nav-item">
        <span class="icon">📋</span>
        <span class="text">Assessments</span>
      </router-link>
      <router-link to="/admin/users" class="nav-item">
        <span class="icon">👥</span>
        <span class="text">Users</span>
      </router-link>

    </nav>
  </aside>
</template>

<script setup>
defineProps({
  isOpen: {
    type: Boolean,
    default: true
  }
});

defineEmits(['toggle']);
</script>

<style scoped>
.sidebar {
  width: 250px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  position: fixed;
  left: 0;
  top: 0;
  bottom: 0;
  transition: transform 0.3s ease;
  z-index: 1000;
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
}

.sidebar-header {
  padding: 2rem 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 700;
}

.sidebar-nav {
  padding: 1rem 0;
}

.nav-item {
  display: flex;
  align-items: center;
  padding: 1rem 1.5rem;
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  transition: all 0.3s ease;
}

.nav-item:hover {
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

.nav-item.router-link-active {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  border-left: 4px solid white;
}

.nav-item .icon {
  margin-right: 1rem;
  font-size: 1.2rem;
}

@media (max-width: 768px) {
  .sidebar {
    transform: translateX(-100%);
  }
  
  .sidebar.open {
    transform: translateX(0);
  }
}
</style>
