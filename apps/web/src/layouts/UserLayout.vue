<template>
  <div class="user-layout">
    <UserSidebar :is-open="sidebarOpen" @close="sidebarOpen = false" />
    <div class="main-content">
      <UserNavbar @toggle-sidebar="sidebarOpen = !sidebarOpen" />
      <div class="content-area">
        <router-view />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import UserSidebar from '@/components/user/UserSidebar.vue'
import UserNavbar from '@/components/user/UserNavbar.vue'

const sidebarOpen = ref(false)
</script>

<style scoped>
.user-layout {
  display: flex;
  min-height: 100vh;
  background: #f9fafb;
}

.main-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  margin-left: 280px;
  transition: margin-left 0.3s ease;
}

.content-area {
  flex: 1;
  padding: 2rem;
}

@media (max-width: 768px) {
  .main-content {
    margin-left: 0;
  }

  .content-area {
    padding: 1rem;
  }
}
</style>
