<template>
  <div class="users-page">
    <div class="page-header">
      <h1>Users Management</h1>
    </div>

    <div class="filters-bar">
      <input
        v-model="searchQuery"
        @input="handleSearch"
        type="text"
        placeholder="Search users by name or email..."
        class="search-input"
      />
      <select v-model="premiumFilter" @change="handleSearch" class="filter-select">
        <option value="">All Users</option>
        <option value="1">Premium Only</option>
        <option value="0">Regular Only</option>
      </select>
    </div>

    <div class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading">
            <td colspan="5" class="loading-cell">Loading...</td>
          </tr>
          <tr v-else-if="users.length === 0">
            <td colspan="5" class="empty-cell">No users found</td>
          </tr>
          <tr v-else v-for="user in users" :key="user.id">
            <td>{{ user.name }}</td>
            <td>{{ user.email }}</td>
            <td>
              <span class="badge" :class="{ premium: user.is_premium }">
                {{ user.is_premium ? '⭐ Premium' : 'Regular' }}
              </span>
            </td>
            <td>{{ formatDate(user.created_at) }}</td>
            <td class="actions-cell">
              <button @click="openDetailModal(user)" class="action-button view">
                👁️ View
              </button>
              <button v-if="!user.is_premium" @click="generateLicense(user)" class="action-button license">
                🎫 Generate License
              </button>
              <button @click="togglePremium(user)" class="action-button toggle">
                {{ user.is_premium ? '⬇️ Downgrade' : '⬆️ Upgrade' }}
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="pagination" v-if="pagination.total > pagination.perPage">
      <button
        @click="changePage(pagination.currentPage - 1)"
        :disabled="pagination.currentPage === 1"
        class="pagination-button"
      >
        Previous
      </button>
      <span class="pagination-info">
        Page {{ pagination.currentPage }} of {{ totalPages }}
      </span>
      <button
        @click="changePage(pagination.currentPage + 1)"
        :disabled="pagination.currentPage === totalPages"
        class="pagination-button"
      >
        Next
      </button>
    </div>

    <!-- User Detail Modal -->
    <div v-if="showDetailModal" class="modal-overlay" @click="closeDetailModal">
      <div class="modal-content large" @click.stop>
        <div class="modal-header">
          <h2>{{ selectedUser?.name }}</h2>
          <button @click="closeDetailModal" class="close-button">✕</button>
        </div>
        <div class="detail-content">
          <div class="detail-section">
            <h3>User Information</h3>
            <div class="info-grid">
              <div class="info-item">
                <span class="label">Email:</span>
                <span class="value">{{ selectedUser?.email }}</span>
              </div>
              <div class="info-item">
                <span class="label">Status:</span>
                <span class="value">
                  <span class="badge" :class="{ premium: selectedUser?.is_premium }">
                    {{ selectedUser?.is_premium ? '⭐ Premium' : 'Regular' }}
                  </span>
                </span>
              </div>
              <div class="info-item">
                <span class="label">Joined:</span>
                <span class="value">{{ formatDate(selectedUser?.created_at) }}</span>
              </div>
            </div>
          </div>

          <div class="detail-section">
            <h3>Assessment History ({{ selectedUser?.profiles?.length || 0 }})</h3>
            <div v-if="selectedUser?.profiles?.length > 0" class="history-list">
              <div v-for="profile in selectedUser.profiles" :key="profile.id" class="history-item">
                <div class="history-header">
                  <span class="history-date">{{ formatDate(profile.created_at) }}</span>
                  <span class="badge">{{ profile.matches?.length || 0 }} matches</span>
                </div>
                <div v-if="profile.matches?.length > 0" class="matches-list">
                  <div v-for="match in profile.matches.slice(0, 3)" :key="match.id" class="match-item">
                    <span class="job-title">{{ match.job?.title }}</span>
                    <span class="match-score">{{ (match.score * 100).toFixed(0) }}%</span>
                  </div>
                  <div v-if="profile.matches.length > 3" class="more-matches">
                    +{{ profile.matches.length - 3 }} more
                  </div>
                </div>
              </div>
            </div>
            <p v-else class="empty-text">No assessment history</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Premium Toggle Confirmation Modal -->
    <div v-if="showToggleModal" class="modal-overlay" @click="closeToggleModal">
      <div class="modal-content small" @click.stop>
        <div class="modal-header">
          <h2>Confirm Status Change</h2>
        </div>
        <p>
          Are you sure you want to {{ userToToggle?.is_premium ? 'downgrade' : 'upgrade' }}
          "{{ userToToggle?.name }}" {{ userToToggle?.is_premium ? 'to regular' : 'to premium' }}?
        </p>
        <div class="form-actions">
          <button @click="closeToggleModal" class="secondary-button">Cancel</button>
          <button @click="confirmTogglePremium" class="primary-button" :disabled="submitting">
            {{ submitting ? 'Updating...' : 'Confirm' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '../../lib/api';

const users = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const premiumFilter = ref('');
const showDetailModal = ref(false);
const showToggleModal = ref(false);
const submitting = ref(false);
const selectedUser = ref(null);
const userToToggle = ref(null);

const pagination = ref({
  currentPage: 1,
  perPage: 10,
  total: 0
});

const totalPages = computed(() => {
  return Math.ceil(pagination.value.total / pagination.value.perPage);
});

const fetchUsers = async () => {
  loading.value = true;
  try {
    const params = {
      page: pagination.value.currentPage,
      per_page: pagination.value.perPage
    };
    
    if (searchQuery.value) {
      params.search = searchQuery.value;
    }
    
    if (premiumFilter.value !== '') {
      params.premium_status = premiumFilter.value;
    }

    const response = await api.get('/admin/users', { params });
    users.value = response.data.data;
    pagination.value.total = response.data.total;
    pagination.value.currentPage = response.data.current_page;
  } catch (error) {
    console.error('Failed to fetch users:', error);
  } finally {
    loading.value = false;
  }
};

const handleSearch = () => {
  pagination.value.currentPage = 1;
  fetchUsers();
};

const changePage = (page) => {
  pagination.value.currentPage = page;
  fetchUsers();
};

const openDetailModal = async (user) => {
  try {
    const response = await api.get(`/admin/users/${user.id}`);
    selectedUser.value = response.data;
    showDetailModal.value = true;
  } catch (error) {
    console.error('Failed to fetch user details:', error);
  }
};

const closeDetailModal = () => {
  showDetailModal.value = false;
  selectedUser.value = null;
};

const togglePremium = (user) => {
  userToToggle.value = user;
  showToggleModal.value = true;
};

const closeToggleModal = () => {
  showToggleModal.value = false;
  userToToggle.value = null;
};

const confirmTogglePremium = async () => {
  submitting.value = true;
  try {
    await api.put(`/admin/users/${userToToggle.value.id}/toggle-premium`, {
      is_premium: !userToToggle.value.is_premium
    });
    closeToggleModal();
    fetchUsers();
  } catch (error) {
    console.error('Failed to toggle premium:', error);
  } finally {
    submitting.value = false;
  }
};

const generateLicense = async (user) => {
  if (!confirm(`Generate premium license for ${user.name}?`)) {
    return;
  }
  
  try {
    const response = await api.post(`/admin/users/${user.id}/generate-license`);
    alert(`License generated successfully!\n\nLicense Key: ${response.data.license.license_key}\n\nEmail has been sent to ${user.email}`);
    fetchUsers();
  } catch (error) {
    console.error('Failed to generate license:', error);
    alert(error.response?.data?.message || 'Failed to generate license');
  }
};

const formatDate = (dateString) => {
  if (!dateString) return '-';
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
};

onMounted(() => {
  fetchUsers();
});
</script>

<style scoped>
.users-page {
  max-width: 1400px;
  margin: 0 auto;
}

.page-header {
  margin-bottom: 2rem;
}

.page-header h1 {
  font-size: 2rem;
  font-weight: 700;
  color: #333;
}

.filters-bar {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.search-input {
  flex: 1;
  padding: 0.75rem 1rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  transition: border-color 0.3s ease;
}

.search-input:focus {
  outline: none;
  border-color: #667eea;
}

.filter-select {
  padding: 0.75rem 1rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  background: white;
  cursor: pointer;
  transition: border-color 0.3s ease;
}

.filter-select:focus {
  outline: none;
  border-color: #667eea;
}

.table-container {
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table thead {
  background: #f8f9fa;
}

.data-table th {
  padding: 1rem;
  text-align: left;
  font-weight: 600;
  color: #333;
  border-bottom: 2px solid #e0e0e0;
}

.data-table td {
  padding: 1rem;
  border-bottom: 1px solid #f0f0f0;
}

.badge {
  display: inline-block;
  padding: 0.25rem 0.75rem;
  background: #e0e0e0;
  color: #666;
  border-radius: 12px;
  font-size: 0.85rem;
  font-weight: 500;
}

.badge.premium {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.actions-cell {
  display: flex;
  gap: 0.5rem;
}

.action-button {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.9rem;
  transition: all 0.3s ease;
}

.action-button.view {
  background: #f3e5f5;
  color: #7b1fa2;
}

.action-button.view:hover {
  background: #7b1fa2;
  color: white;
}

.action-button.toggle {
  background: #e3f2fd;
  color: #1976d2;
}

.action-button.toggle:hover {
  background: #1976d2;
  color: white;
}

.action-button.license {
  background: #fff3cd;
  color: #856404;
}

.action-button.license:hover {
  background: #856404;
  color: white;
}

.loading-cell,
.empty-cell {
  text-align: center;
  padding: 2rem;
  color: #666;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 2rem;
}

.pagination-button {
  padding: 0.5rem 1rem;
  background: white;
  border: 2px solid #e0e0e0;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.pagination-button:hover:not(:disabled) {
  border-color: #667eea;
  color: #667eea;
}

.pagination-button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.pagination-info {
  color: #666;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.modal-content {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  max-width: 600px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  animation: slideUp 0.3s ease;
}

.modal-content.small {
  max-width: 400px;
}

.modal-content.large {
  max-width: 800px;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.modal-header h2 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #333;
}

.close-button {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #666;
  padding: 0;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: all 0.3s ease;
}

.close-button:hover {
  background: #f0f0f0;
}

.detail-content {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.detail-section h3 {
  font-size: 1.1rem;
  font-weight: 600;
  margin-bottom: 1rem;
  color: #333;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.info-item {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.info-item .label {
  font-size: 0.85rem;
  color: #666;
  font-weight: 500;
}

.info-item .value {
  font-size: 1rem;
  color: #333;
}

.history-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.history-item {
  padding: 1rem;
  background: #f8f9fa;
  border-radius: 8px;
}

.history-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.75rem;
}

.history-date {
  font-weight: 500;
  color: #333;
}

.matches-list {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.match-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.5rem;
  background: white;
  border-radius: 6px;
  font-size: 0.9rem;
}

.job-title {
  color: #333;
}

.match-score {
  font-weight: 600;
  color: #667eea;
}

.more-matches {
  padding: 0.5rem;
  text-align: center;
  color: #666;
  font-size: 0.85rem;
  font-style: italic;
}

.empty-text {
  color: #666;
  font-style: italic;
}

.form-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  margin-top: 1rem;
}

.primary-button {
  padding: 0.75rem 1.5rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
}

.primary-button:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.primary-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.secondary-button {
  padding: 0.75rem 1.5rem;
  background: #f0f0f0;
  color: #333;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
}

.secondary-button:hover {
  background: #e0e0e0;
}

@media (max-width: 768px) {
  .filters-bar {
    flex-direction: column;
  }
  
  .actions-cell {
    flex-direction: column;
  }
  
  .data-table {
    font-size: 0.9rem;
  }
  
  .info-grid {
    grid-template-columns: 1fr;
  }
}
</style>
