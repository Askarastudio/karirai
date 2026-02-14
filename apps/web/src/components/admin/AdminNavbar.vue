<template>
  <nav class="navbar">
    <button class="sidebar-toggle" @click="$emit('toggleSidebar')">
      ☰
    </button>
    <div class="navbar-right">
      <div class="user-dropdown" @click="toggleDropdown">
        <span class="user-name">{{ user?.name || 'Admin' }}</span>
        <span class="dropdown-icon">▼</span>
        <div v-if="dropdownOpen" class="dropdown-menu">
          <button @click="handleLogout" class="dropdown-item">Logout</button>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuth } from '../../composables/useAuth';

defineEmits(['toggleSidebar']);

const router = useRouter();
const { user, logout } = useAuth();
const dropdownOpen = ref(false);

const toggleDropdown = () => {
  dropdownOpen.value = !dropdownOpen.value;
};

const handleLogout = async () => {
  await logout();
  router.push('/admin/login');
};
</script>

<style scoped>
.navbar {
  background: white;
  padding: 1rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 100;
}

.sidebar-toggle {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  padding: 0.5rem;
  color: #333;
}

.navbar-right {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.user-dropdown {
  position: relative;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  transition: background 0.3s ease;
}

.user-dropdown:hover {
  background: #f4f7fa;
}

.user-name {
  font-weight: 500;
  color: #333;
}

.dropdown-icon {
  font-size: 0.8rem;
  color: #666;
}

.dropdown-menu {
  position: absolute;
  top: 100%;
  right: 0;
  margin-top: 0.5rem;
  background: white;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  min-width: 150px;
  overflow: hidden;
}

.dropdown-item {
  width: 100%;
  padding: 0.75rem 1rem;
  border: none;
  background: none;
  text-align: left;
  cursor: pointer;
  transition: background 0.3s ease;
}

.dropdown-item:hover {
  background: #f4f7fa;
}
</style>
