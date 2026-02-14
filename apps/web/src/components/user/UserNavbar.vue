<template>
  <nav class="user-navbar">
    <button class="menu-toggle" @click="$emit('toggle-sidebar')">
      ☰
    </button>

    <div class="navbar-content">
      <div class="user-info">
        <div class="user-avatar">
          {{ userInitials }}
        </div>
        <div class="user-details">
          <p class="user-name">{{ currentUser?.name || 'User' }}</p>
          <p class="user-status">
            <span v-if="currentUser?.is_premium" class="premium-badge">⭐ Premium</span>
            <span v-else class="free-badge">Free</span>
          </p>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { computed } from 'vue'
import { useAuth } from '@/composables/useAuth'

defineEmits(['toggle-sidebar'])

const { getCurrentUser } = useAuth()

const currentUser = computed(() => getCurrentUser())

const userInitials = computed(() => {
  const name = currentUser.value?.name || 'U'
  return name
    .split(' ')
    .map(n => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2)
})
</script>

<style scoped>
.user-navbar {
  height: 70px;
  background: white;
  border-bottom: 1px solid #e5e7eb;
  display: flex;
  align-items: center;
  padding: 0 2rem;
  gap: 1rem;
}

.menu-toggle {
  display: none;
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #6b7280;
  padding: 0.5rem;
}

.navbar-content {
  flex: 1;
  display: flex;
  justify-content: flex-end;
  align-items: center;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.user-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 0.875rem;
}

.user-details {
  display: flex;
  flex-direction: column;
  gap: 0.125rem;
}

.user-name {
  font-weight: 600;
  color: #111827;
  font-size: 0.95rem;
}

.user-status {
  font-size: 0.8rem;
}

.premium-badge {
  color: #f59e0b;
  font-weight: 600;
}

.free-badge {
  color: #6b7280;
}

@media (max-width: 768px) {
  .menu-toggle {
    display: block;
  }

  .user-navbar {
    padding: 0 1rem;
  }

  .user-details {
    display: none;
  }
}
</style>
