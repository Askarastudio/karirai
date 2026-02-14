<template>
  <aside :class="['user-sidebar', { 'is-open': isOpen }]">
    <div class="sidebar-header">
      <h2 class="sidebar-title">KARIR AI</h2>
      <button class="close-btn" @click="$emit('close')">✕</button>
    </div>

    <nav class="sidebar-nav">
      <router-link
        v-for="item in menuItems"
        :key="item.id"
        :to="item.route"
        class="nav-item"
        active-class="active"
      >
        <span class="nav-icon">{{ item.icon }}</span>
        <span class="nav-label">{{ item.label }}</span>
        <span v-if="item.badge" class="nav-badge">{{ item.badge }}</span>
      </router-link>
    </nav>

    <div class="sidebar-footer">
      <button @click="handleLogout" class="logout-btn">
        <span class="nav-icon">🚪</span>
        <span>Logout</span>
      </button>
    </div>
  </aside>
  <div v-if="isOpen" class="sidebar-overlay" @click="$emit('close')"></div>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuth } from '@/composables/useAuth'

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  }
})

defineEmits(['close'])

const router = useRouter()
const { userLogout, getCurrentUser } = useAuth()

const currentUser = computed(() => getCurrentUser())

const menuItems = computed(() => {
  const items = [
    {
      id: 'dashboard',
      label: 'Dashboard',
      icon: '🏠',
      route: '/dashboard'
    },
    {
      id: 'assessment',
      label: 'Temukan Karir Saya',
      icon: '🎯',
      route: '/dashboard/assessment'
    },
    {
      id: 'results',
      label: 'Lihat Rekomendasi Karir',
      icon: '📊',
      route: '/dashboard/results'
    },
    {
      id: 'premium',
      label: 'Fitur Premium',
      icon: '⭐',
      route: '/dashboard/premium'
    }
  ]

  // Only show upgrade if not premium
  if (!currentUser.value?.is_premium) {
    items.push({
      id: 'upgrade',
      label: 'Upgrade Premium',
      icon: '🚀',
      route: '/dashboard/upgrade',
      badge: 'NEW'
    })
  }

  return items
})

const handleLogout = () => {
  userLogout()
  router.push('/')
}
</script>

<style scoped>
.user-sidebar {
  position: fixed;
  left: 0;
  top: 0;
  width: 280px;
  height: 100vh;
  background: white;
  border-right: 1px solid #e5e7eb;
  display: flex;
  flex-direction: column;
  z-index: 100;
  transition: transform 0.3s ease;
}

.sidebar-header {
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.sidebar-title {
  font-size: 1.5rem;
  font-weight: 700;
  background: linear-gradient(135deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.close-btn {
  display: none;
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #6b7280;
}

.sidebar-nav {
  flex: 1;
  padding: 1rem;
  overflow-y: auto;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.875rem 1rem;
  margin-bottom: 0.5rem;
  border-radius: 0.5rem;
  text-decoration: none;
  color: #6b7280;
  font-weight: 500;
  transition: all 0.2s;
}

.nav-item:hover {
  background: #f3f4f6;
  color: #667eea;
}

.nav-item.active {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
}

.nav-icon {
  font-size: 1.25rem;
}

.nav-label {
  flex: 1;
}

.nav-badge {
  padding: 0.25rem 0.5rem;
  background: #fbbf24;
  color: white;
  font-size: 0.75rem;
  font-weight: 600;
  border-radius: 0.25rem;
}

.sidebar-footer {
  padding: 1rem;
  border-top: 1px solid #e5e7eb;
}

.logout-btn {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.875rem 1rem;
  background: none;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  color: #6b7280;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.logout-btn:hover {
  background: #fee2e2;
  border-color: #fecaca;
  color: #dc2626;
}

.sidebar-overlay {
  display: none;
}

@media (max-width: 768px) {
  .user-sidebar {
    transform: translateX(-100%);
  }

  .user-sidebar.is-open {
    transform: translateX(0);
  }

  .close-btn {
    display: block;
  }

  .sidebar-overlay {
    display: block;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 99;
  }
}
</style>
