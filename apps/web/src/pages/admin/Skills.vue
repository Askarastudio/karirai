<template>
  <div class="skills-page">
    <div class="page-header">
      <h1>Skills Management</h1>
      <button @click="openCreateModal" class="primary-button">
        ➕ Add New Skill
      </button>
    </div>

    <div class="search-bar">
      <input
        v-model="searchQuery"
        @input="handleSearch"
        type="text"
        placeholder="Search skills by name or category..."
        class="search-input"
      />
    </div>

    <div class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Related Jobs</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading">
            <td colspan="4" class="loading-cell">Loading...</td>
          </tr>
          <tr v-else-if="skills.length === 0">
            <td colspan="4" class="empty-cell">No skills found</td>
          </tr>
          <tr v-else v-for="skill in skills" :key="skill.id">
            <td>{{ skill.name }}</td>
            <td>{{ skill.category || '-' }}</td>
            <td>
              <span class="badge">{{ skill.jobs_count || 0 }} jobs</span>
            </td>
            <td class="actions-cell">
              <button @click="openDetailModal(skill)" class="action-button view">
                👁️ View
              </button>
              <button @click="openEditModal(skill)" class="action-button edit">
                ✏️ Edit
              </button>
              <button @click="confirmDelete(skill)" class="action-button delete">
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

    <!-- Skill Form Modal -->
    <div v-if="showModal" class="modal-overlay" @click="closeModal">
      <div class="modal-content" @click.stop>
        <div class="modal-header">
          <h2>{{ isEditing ? 'Edit Skill' : 'Create New Skill' }}</h2>
          <button @click="closeModal" class="close-button">✕</button>
        </div>
        <form @submit.prevent="handleSubmit" class="skill-form">
          <div class="form-group">
            <label for="name">Skill Name *</label>
            <input
              id="name"
              v-model="formData.name"
              type="text"
              required
              placeholder="e.g., JavaScript"
            />
            <span v-if="errors.name" class="error">{{ errors.name }}</span>
          </div>
          <div class="form-group">
            <label for="category">Category</label>
            <input
              id="category"
              v-model="formData.category"
              type="text"
              placeholder="e.g., Programming Language"
            />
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

    <!-- Skill Detail Modal -->
    <div v-if="showDetailModal" class="modal-overlay" @click="closeDetailModal">
      <div class="modal-content large" @click.stop>
        <div class="modal-header">
          <h2>{{ selectedSkill?.name }}</h2>
          <button @click="closeDetailModal" class="close-button">✕</button>
        </div>
        <div class="detail-content">
          <div class="detail-section">
            <h3>Category</h3>
            <p>{{ selectedSkill?.category || 'Not specified' }}</p>
          </div>
          <div class="detail-section">
            <h3>Related Jobs ({{ selectedSkill?.jobs?.length || 0 }})</h3>
            <div v-if="selectedSkill?.jobs?.length > 0" class="jobs-list">
              <div v-for="job in selectedSkill.jobs" :key="job.id" class="job-item">
                {{ job.title }} - {{ job.family }}
              </div>
            </div>
            <p v-else class="empty-text">No related jobs</p>
          </div>
          <div class="detail-section">
            <h3>Manage Job Relationships</h3>
            <div class="job-selector">
              <select v-model="selectedJobs" multiple size="10">
                <option v-for="job in allJobs" :key="job.id" :value="job.id">
                  {{ job.title }} ({{ job.family }})
                </option>
              </select>
              <button @click="updateJobRelationships" class="primary-button" :disabled="submitting">
                {{ submitting ? 'Updating...' : 'Update Relationships' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="modal-overlay" @click="closeDeleteModal">
      <div class="modal-content small" @click.stop>
        <div class="modal-header">
          <h2>Confirm Delete</h2>
        </div>
        <p>Are you sure you want to delete "{{ skillToDelete?.name }}"?</p>
        <p v-if="skillToDelete?.jobs_count > 0" class="warning-text">
          ⚠️ This skill is associated with {{ skillToDelete.jobs_count }} job(s).
        </p>
        <div class="form-actions">
          <button @click="closeDeleteModal" class="secondary-button">Cancel</button>
          <button @click="handleDelete" class="danger-button" :disabled="submitting">
            {{ submitting ? 'Deleting...' : 'Delete' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '../../lib/api';

const skills = ref([]);
const allJobs = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const showModal = ref(false);
const showDetailModal = ref(false);
const showDeleteModal = ref(false);
const isEditing = ref(false);
const submitting = ref(false);
const skillToDelete = ref(null);
const selectedSkill = ref(null);
const selectedJobs = ref([]);
const errors = ref({});

const formData = ref({
  name: '',
  category: ''
});

const pagination = ref({
  currentPage: 1,
  perPage: 10,
  total: 0
});

const totalPages = computed(() => {
  return Math.ceil(pagination.value.total / pagination.value.perPage);
});

const fetchSkills = async () => {
  loading.value = true;
  try {
    const params = {
      page: pagination.value.currentPage,
      per_page: pagination.value.perPage
    };
    
    if (searchQuery.value) {
      params.search = searchQuery.value;
    }

    const response = await api.get('/admin/skills', { params });
    skills.value = response.data.data;
    pagination.value.total = response.data.total;
    pagination.value.currentPage = response.data.current_page;
  } catch (error) {
    console.error('Failed to fetch skills:', error);
  } finally {
    loading.value = false;
  }
};

const fetchAllJobs = async () => {
  try {
    const response = await api.get('/admin/jobs', { params: { per_page: 1000 } });
    allJobs.value = response.data.data;
  } catch (error) {
    console.error('Failed to fetch jobs:', error);
  }
};

const handleSearch = () => {
  pagination.value.currentPage = 1;
  fetchSkills();
};

const changePage = (page) => {
  pagination.value.currentPage = page;
  fetchSkills();
};

const openCreateModal = () => {
  isEditing.value = false;
  formData.value = { name: '', category: '' };
  errors.value = {};
  showModal.value = true;
};

const openEditModal = (skill) => {
  isEditing.value = true;
  formData.value = { ...skill };
  errors.value = {};
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  formData.value = { name: '', category: '' };
  errors.value = {};
};

const openDetailModal = async (skill) => {
  try {
    const response = await api.get(`/admin/skills/${skill.id}`);
    selectedSkill.value = response.data;
    selectedJobs.value = selectedSkill.value.jobs?.map(j => j.id) || [];
    await fetchAllJobs();
    showDetailModal.value = true;
  } catch (error) {
    console.error('Failed to fetch skill details:', error);
  }
};

const closeDetailModal = () => {
  showDetailModal.value = false;
  selectedSkill.value = null;
  selectedJobs.value = [];
};

const handleSubmit = async () => {
  errors.value = {};
  submitting.value = true;

  try {
    if (isEditing.value) {
      await api.put(`/admin/skills/${formData.value.id}`, formData.value);
    } else {
      await api.post('/admin/skills', formData.value);
    }
    
    closeModal();
    fetchSkills();
  } catch (error) {
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors;
    }
  } finally {
    submitting.value = false;
  }
};

const updateJobRelationships = async () => {
  submitting.value = true;
  try {
    await api.post(`/admin/skills/${selectedSkill.value.id}/attach-jobs`, {
      job_ids: selectedJobs.value
    });
    closeDetailModal();
    fetchSkills();
  } catch (error) {
    console.error('Failed to update relationships:', error);
  } finally {
    submitting.value = false;
  }
};

const confirmDelete = (skill) => {
  skillToDelete.value = skill;
  showDeleteModal.value = true;
};

const closeDeleteModal = () => {
  showDeleteModal.value = false;
  skillToDelete.value = null;
};

const handleDelete = async () => {
  submitting.value = true;
  try {
    await api.delete(`/admin/skills/${skillToDelete.value.id}`);
    closeDeleteModal();
    fetchSkills();
  } catch (error) {
    if (error.response?.status === 422) {
      alert(error.response.data.message);
    } else {
      console.error('Failed to delete skill:', error);
    }
  } finally {
    submitting.value = false;
  }
};

onMounted(() => {
  fetchSkills();
});
</script>

<style scoped>
.skills-page {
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

.badge {
  display: inline-block;
  padding: 0.25rem 0.75rem;
  background: #e3f2fd;
  color: #1976d2;
  border-radius: 12px;
  font-size: 0.85rem;
  font-weight: 500;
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

.skill-form {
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

.form-group input {
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  transition: border-color 0.3s ease;
}

.form-group input:focus {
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

.detail-content {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.detail-section h3 {
  font-size: 1.1rem;
  font-weight: 600;
  margin-bottom: 0.75rem;
  color: #333;
}

.jobs-list {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.job-item {
  padding: 0.75rem;
  background: #f8f9fa;
  border-radius: 6px;
  font-size: 0.95rem;
}

.empty-text {
  color: #666;
  font-style: italic;
}

.job-selector {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.job-selector select {
  padding: 0.5rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 0.95rem;
}

.warning-text {
  color: #f57c00;
  font-weight: 500;
  margin-top: 0.5rem;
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
