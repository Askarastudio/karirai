<template>
  <div class="jobs-page">
    <div class="page-header">
      <h1>Jobs Management</h1>
      <div class="header-actions">
        <button @click="openManualRecommendModal" class="secondary-button">
          🎯 Manual Recommendation
        </button>
        <button @click="openCreateModal" class="primary-button">
          ➕ Add New Job
        </button>
      </div>
    </div>

    <div class="search-bar">
      <input
        v-model="searchQuery"
        @input="handleSearch"
        type="text"
        placeholder="Search jobs by title, family, or summary..."
        class="search-input"
      />
    </div>

    <div class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>Title</th>
            <th>Family</th>
            <th>Summary</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading">
            <td colspan="4" class="loading-cell">Loading...</td>
          </tr>
          <tr v-else-if="jobs.length === 0">
            <td colspan="4" class="empty-cell">No jobs found</td>
          </tr>
          <tr v-else v-for="job in jobs" :key="job.id">
            <td>{{ job.title }}</td>
            <td>{{ job.family }}</td>
            <td class="summary-cell">{{ truncate(job.summary, 100) }}</td>
            <td class="actions-cell">
              <button @click="openEditModal(job)" class="action-button edit">
                ✏️ Edit
              </button>
              <button @click="confirmDelete(job)" class="action-button delete">
                🗑️ Delete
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

    <!-- Job Form Modal -->
    <div v-if="showModal" class="modal-overlay" @click="closeModal">
      <div class="modal-content" @click.stop>
        <div class="modal-header">
          <h2>{{ isEditing ? 'Edit Job' : 'Create New Job' }}</h2>
          <button @click="closeModal" class="close-button">✕</button>
        </div>
        <form @submit.prevent="handleSubmit" class="job-form">
          <div class="form-group">
            <label for="title">Job Title *</label>
            <input
              id="title"
              v-model="formData.title"
              type="text"
              required
              placeholder="e.g., Software Engineer"
            />
            <span v-if="errors.title" class="error">{{ errors.title }}</span>
          </div>
          <div class="form-group">
            <label for="family">Job Family *</label>
            <input
              id="family"
              v-model="formData.family"
              type="text"
              required
              placeholder="e.g., Technology"
            />
            <span v-if="errors.family" class="error">{{ errors.family }}</span>
          </div>
          <div class="form-group">
            <label for="summary">Summary</label>
            <textarea
              id="summary"
              v-model="formData.summary"
              rows="4"
              placeholder="Job description..."
            ></textarea>
          </div>
          <div class="form-actions">
            <button type="button" @click="closeModal" class="secondary-button">
              Cancel
            </button>
            <button type="submit" class="primary-button" :disabled="submitting">
              {{ submitting ? 'Saving...' : 'Save' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="modal-overlay" @click="closeDeleteModal">
      <div class="modal-content small" @click.stop>
        <div class="modal-header">
          <h2>Confirm Delete</h2>
        </div>
        <p>Are you sure you want to delete "{{ jobToDelete?.title }}"?</p>
        <div class="form-actions">
          <button @click="closeDeleteModal" class="secondary-button">Cancel</button>
          <button @click="handleDelete" class="danger-button" :disabled="submitting">
            {{ submitting ? 'Deleting...' : 'Delete' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Manual Recommendation Modal -->
    <div v-if="showManualRecommendModal" class="modal-overlay" @click="closeManualRecommendModal">
      <div class="modal-content" @click.stop>
        <div class="modal-header">
          <h2>Create Manual Recommendation</h2>
          <button @click="closeManualRecommendModal" class="close-button">✕</button>
        </div>
        <form @submit.prevent="handleManualRecommend" class="job-form">
          <div class="form-group">
            <label for="user_id">User ID *</label>
            <input
              id="user_id"
              v-model.number="manualRecommendData.user_id"
              type="number"
              required
              placeholder="Enter user ID"
            />
            <span v-if="manualRecommendErrors.user_id" class="error">{{ manualRecommendErrors.user_id }}</span>
          </div>
          <div class="form-group">
            <label for="job_id">Job ID *</label>
            <input
              id="job_id"
              v-model.number="manualRecommendData.job_id"
              type="number"
              required
              placeholder="Enter job ID"
            />
            <span v-if="manualRecommendErrors.job_id" class="error">{{ manualRecommendErrors.job_id }}</span>
          </div>
          <div class="form-group">
            <label for="profile_id">Profile ID (Optional)</label>
            <input
              id="profile_id"
              v-model.number="manualRecommendData.profile_id"
              type="number"
              placeholder="Leave empty to use latest profile"
            />
          </div>
          <div v-if="manualRecommendSuccess" class="success-message">
            ✅ {{ manualRecommendSuccess }}
          </div>
          <div v-if="manualRecommendError" class="error-message">
            ❌ {{ manualRecommendError }}
          </div>
          <div class="form-actions">
            <button type="button" @click="closeManualRecommendModal" class="secondary-button">
              Cancel
            </button>
            <button type="submit" class="primary-button" :disabled="submittingManualRecommend">
              {{ submittingManualRecommend ? 'Creating...' : 'Create Recommendation' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '../../lib/api';

const jobs = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const showModal = ref(false);
const showDeleteModal = ref(false);
const showManualRecommendModal = ref(false);
const isEditing = ref(false);
const submitting = ref(false);
const submittingManualRecommend = ref(false);
const jobToDelete = ref(null);
const errors = ref({});
const manualRecommendErrors = ref({});
const manualRecommendSuccess = ref('');
const manualRecommendError = ref('');

const formData = ref({
  title: '',
  family: '',
  summary: ''
});

const manualRecommendData = ref({
  user_id: null,
  job_id: null,
  profile_id: null
});

const pagination = ref({
  currentPage: 1,
  perPage: 10,
  total: 0
});

const totalPages = computed(() => {
  return Math.ceil(pagination.value.total / pagination.value.perPage);
});

const fetchJobs = async () => {
  loading.value = true;
  try {
    const params = {
      page: pagination.value.currentPage,
      per_page: pagination.value.perPage
    };
    
    if (searchQuery.value) {
      params.search = searchQuery.value;
    }

    const response = await api.get('/admin/jobs', { params });
    jobs.value = response.data.data;
    pagination.value.total = response.data.total;
    pagination.value.currentPage = response.data.current_page;
  } catch (error) {
    console.error('Failed to fetch jobs:', error);
  } finally {
    loading.value = false;
  }
};

const handleSearch = () => {
  pagination.value.currentPage = 1;
  fetchJobs();
};

const changePage = (page) => {
  pagination.value.currentPage = page;
  fetchJobs();
};

const openCreateModal = () => {
  isEditing.value = false;
  formData.value = { title: '', family: '', summary: '' };
  errors.value = {};
  showModal.value = true;
};

const openEditModal = (job) => {
  isEditing.value = true;
  formData.value = { ...job };
  errors.value = {};
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  formData.value = { title: '', family: '', summary: '' };
  errors.value = {};
};

const handleSubmit = async () => {
  errors.value = {};
  submitting.value = true;

  try {
    if (isEditing.value) {
      await api.put(`/admin/jobs/${formData.value.id}`, formData.value);
    } else {
      await api.post('/admin/jobs', formData.value);
    }
    
    closeModal();
    fetchJobs();
  } catch (error) {
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors;
    }
  } finally {
    submitting.value = false;
  }
};

const confirmDelete = (job) => {
  jobToDelete.value = job;
  showDeleteModal.value = true;
};

const closeDeleteModal = () => {
  showDeleteModal.value = false;
  jobToDelete.value = null;
};

const handleDelete = async () => {
  submitting.value = true;
  try {
    await api.delete(`/admin/jobs/${jobToDelete.value.id}`);
    closeDeleteModal();
    fetchJobs();
  } catch (error) {
    console.error('Failed to delete job:', error);
  } finally {
    submitting.value = false;
  }
};

const truncate = (text, length) => {
  if (!text) return '';
  return text.length > length ? text.substring(0, length) + '...' : text;
};

const openManualRecommendModal = () => {
  manualRecommendData.value = {
    user_id: null,
    job_id: null,
    profile_id: null
  };
  manualRecommendErrors.value = {};
  manualRecommendSuccess.value = '';
  manualRecommendError.value = '';
  showManualRecommendModal.value = true;
};

const closeManualRecommendModal = () => {
  showManualRecommendModal.value = false;
  manualRecommendData.value = {
    user_id: null,
    job_id: null,
    profile_id: null
  };
  manualRecommendErrors.value = {};
  manualRecommendSuccess.value = '';
  manualRecommendError.value = '';
};

const handleManualRecommend = async () => {
  submittingManualRecommend.value = true;
  manualRecommendErrors.value = {};
  manualRecommendSuccess.value = '';
  manualRecommendError.value = '';
  
  try {
    const payload = {
      user_id: manualRecommendData.value.user_id,
      job_id: manualRecommendData.value.job_id
    };
    
    if (manualRecommendData.value.profile_id) {
      payload.profile_id = manualRecommendData.value.profile_id;
    }
    
    const response = await api.post('/admin/jobs/recommend', payload);
    manualRecommendSuccess.value = response.data.message || 'Manual recommendation created successfully!';
    
    setTimeout(() => {
      closeManualRecommendModal();
    }, 2000);
  } catch (error) {
    console.error('Failed to create manual recommendation:', error);
    if (error.response?.data?.errors) {
      manualRecommendErrors.value = error.response.data.errors;
    }
    manualRecommendError.value = error.response?.data?.message || 'Failed to create manual recommendation';
  } finally {
    submittingManualRecommend.value = false;
  }
};

onMounted(() => {
  fetchJobs();
});
</script>

<style scoped>
.jobs-page {
  max-width: 1400px;
  margin: 0 auto;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.page-header h1 {
  font-size: 2rem;
  font-weight: 700;
  color: #333;
}

.header-actions {
  display: flex;
  gap: 1rem;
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

.primary-button:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.search-bar {
  margin-bottom: 1.5rem;
}

.search-input {
  width: 100%;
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

.summary-cell {
  max-width: 300px;
  color: #666;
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

.action-button.edit {
  background: #e3f2fd;
  color: #1976d2;
}

.action-button.edit:hover {
  background: #1976d2;
  color: white;
}

.action-button.delete {
  background: #ffebee;
  color: #c62828;
}

.action-button.delete:hover {
  background: #c62828;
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

.job-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.form-group label {
  font-weight: 500;
  color: #333;
}

.form-group input,
.form-group textarea {
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #667eea;
}

.error {
  color: #c62828;
  font-size: 0.85rem;
}

.form-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  margin-top: 1rem;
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

.danger-button {
  padding: 0.75rem 1.5rem;
  background: #c62828;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
}

.danger-button:hover {
  background: #b71c1c;
}

.success-message {
  padding: 0.75rem 1rem;
  background: #d4edda;
  color: #155724;
  border-radius: 6px;
  margin-bottom: 1rem;
}

.error-message {
  padding: 0.75rem 1rem;
  background: #f8d7da;
  color: #721c24;
  border-radius: 6px;
  margin-bottom: 1rem;
}

@media (max-width: 768px) {
  .page-header {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
  }
  
  .actions-cell {
    flex-direction: column;
  }
  
  .data-table {
    font-size: 0.9rem;
  }
}
</style>
