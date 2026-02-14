<template>
  <div class="admin-layout">
    <AdminSidebar :isOpen="sidebarOpen" @toggle="toggleSidebar" />
    <div class="main-content" :class="{ 'sidebar-open': sidebarOpen }">
      <AdminNavbar @toggleSidebar="toggleSidebar" />
      <div class="content-wrapper">
        <router-view />
      </div>
      <Footer />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import AdminSidebar from '../components/admin/AdminSidebar.vue';
import AdminNavbar from '../components/admin/AdminNavbar.vue';
import Footer from '../components/Footer.vue';

const sidebarOpen = ref(true);

const toggleSidebar = () => {
  sidebarOpen.value = !sidebarOpen.value;
};
</script>

<style scoped>
.admin-layout {
  display: flex;
  min-height: 100vh;
  background-color: #f4f7fa;
}

.main-content {
  flex: 1;
  margin-left: 250px;
  transition: margin-left 0.3s ease;
}

.main-content.sidebar-open {
  margin-left: 250px;
}

.content-wrapper {
  padding: 2rem;
}

@media (max-width: 768px) {
  .main-content {
    margin-left: 0;
  }
}
</style>
