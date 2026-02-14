<template>
  <div class="assessments-page">
    <div class="page-header">
      <h1>Assessments Management</h1>
    </div>

    <div class="search-bar">
      <input
        v-model="searchQuery"
        @input="handleSearch"
        type="text"
        placeholder="Search by user name or email..."
        class="search-input"
      />
    </div>

    <div class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>User</th>
            <th>Email</th>
            <th>Matches</th>
            <th>Premium</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading">
            <td colspan="7" class="loading-cell">Loading...</td>
          </tr>
          <tr v-else-if="assessments.length === 0">
            <td colspan="7" class="empty-cell">No assessments found</td>
          </tr>
          <tr v-else v-for="assessment in assessments" :key="assessment.id">
            <td>{{ assessment.id }}</td>
            <td>{{ assessment.user.name }}</td>
            <td>{{ assessment.user.email }}</td>
            <td>{{ assessment.matches_count }}</td>
            <td>
              <span :class="['badge', assessment.user.is_premium ? 'premium' : 'regular']">
                {{ assessment.user.is_premium ? '⭐ Premium' : 'Regular' }}
              </span>
            </td>
            <td>{{ formatDate(assessment.created_at) }}</td>
            <td class="actions-cell">
              <button @click="viewDetails(assessment.id)" class="action-button view">
                👁️ View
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

    <!-- Assessment Detail Modal -->
    <div v-if="showDetailModal" class="modal-overlay" @click="closeDetailModal">
      <div class="modal-content large" @click.stop>
        <div class="modal-header">
          <h2>Assessment Details</h2>
          <button @click="closeDetailModal" class="close-button">✕</button>
        </div>
        <div v-if="loadingDetail" class="loading-detail">Loading details...</div>
        <div v-else-if="assessmentDetail" class="detail-content">
          <div class="detail-section">
            <h3>User Information</h3>
            <div class="info-grid">
              <div class="info-item">
                <span class="label">Name:</span>
                <span class="value">{{ assessmentDetail.user.name }}</span>
              </div>
              <div class="info-item">
                <span class="label">Email:</span>
                <span class="value">{{ assessmentDetail.user.email }}</span>
              </div>
              <div class="info-item">
                <span class="label">Status:</span>
                <span :class="['badge', assessmentDetail.user.is_premium ? 'premium' : 'regular']">
                  {{ assessmentDetail.user.is_premium ? '⭐ Premium' : 'Regular' }}
                </span>
              </div>
            </div>
          </div>

          <div class="detail-section">
            <h3>OCEAN Scores</h3>
            <div class="ocean-grid">
              <div v-for="(value, key) in assessmentDetail.profile.ocean" :key="key" class="ocean-item">
                <span class="ocean-label">{{ key }}</span>
                <div class="ocean-bar">
                  <div class="ocean-fill" :style="{ width: value + '%' }"></div>
                </div>
                <span class="ocean-value">{{ value }}</span>
              </div>
            </div>
          </div>

          <div class="detail-section">
            <h3>Interests</h3>
            <p class="interests-text">{{ assessmentDetail.profile.interests || 'No interests provided' }}</p>
          </div>

          <div class="detail-section" v-if="assessmentDetail.profile.extracted_skills && assessmentDetail.profile.extracted_skills.length > 0">
            <h3>Extracted Skills</h3>
            <div class="skills-tags">
              <span v-for="(skill, index) in assessmentDetail.profile.extracted_skills" :key="index" class="skill-tag">
                {{ skill }}
              </span>
            </div>
          </div>

          <div class="detail-section">
            <h3>Job Matches ({{ assessmentDetail.matches.length }})</h3>
            <div class="matches-list">
              <div v-for="match in assessmentDetail.matches" :key="match.id" class="match-card">
                <div class="match-header">
                  <h4>{{ match.job.title }}</h4>
                  <span class="match-score">{{ Math.round(match.score * 100) }}%</span>
                </div>
                <p class="match-family">{{ match.job.family }}</p>
                <p class="match-summary">{{ match.job.summary }}</p>
                <div v-if="match.has_recommendation" class="recommendation-badge">
                  <span v-if="match.recommendation.is_manual" class="manual-badge">🎯 Manual</span>
                  <span v-else class="auto-badge">🤖 Auto</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '../../lib/api';

const assessments = ref([]);
const loading = ref(false);
const loadingDetail = ref(false);
const searchQuery = ref('');
const showDetailModal = ref(false);
const assessmentDetail = ref(null);

const pagination = ref({
  currentPage: 1,
  perPage: 10,
  total: 0
});

const totalPages = computed(() => {
  return Math.ceil(pagination.value.total / pagination.value.perPage);
});

const fetchAssessments = async () => {
  loading.value = true;
  try {
    const params = {
      page: pagination.value.currentPage,
      per_page: pagination.value.perPage
    };
    
    if (searchQuery.value) {
      params.search = searchQuery.value;
    }

    const response = await api.get('/admin/assessments', { params });
    assessments.value = response.data.data;
    pagination.value.total = response.data.total;
    pagination.value.currentPage = response.data.current_page;
  } catch (error) {
    console.error('Failed to fetch assessments:', error);
  } finally {
    loading.value = false;
  }
};

const viewDetails = async (id) => {
  showDetailModal.value = true;
  loadingDetail.value = true;
  try {
    const response = await api.get(`/admin/assessments/${id}`);
    assessmentDetail.value = response.data;
  } catch (error) {
    console.error('Failed to fetch assessment details:', error);
  } finally {
    loadingDetail.value = false;
  }
};

const closeDetailModal = () => {
  showDetailModal.value = false;
  assessmentDetail.value = null;
};

const changePage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    pagination.value.currentPage = page;
    fetchAssessments();
  }
};

let searchTimeout;
const handleSearch = () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    pagination.value.currentPage = 1;
    fetchAssessments();
  }, 500);
};

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};

onMounted(() => {
  fetchAssessments();
});
</script>

<style scoped>
.assessments-page {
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

.search-bar {
  margin-bottom: 1.5rem;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  transition: all 0.3s ease;
}

.search-input:focus {
  outline: none;
  border-color: #667eea;
}

.table-container {
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  overflow-x: auto;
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
  padding: 0.25rem 0.75rem;
  border-radius: 12px;
  font-size: 0.875rem;
  font-weight: 500;
}

.badge.premium {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.badge.regular {
  background: #e0e0e0;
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

.action-button.view {
  background: #e3f2fd;
  color: #1976d2;
}

.action-button.view:hover {
  background: #1976d2;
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
  font-weight: 500;
  color: #666;
}

/* Modal Styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 1rem;
}

.modal-content {
  background: white;
  border-radius: 12px;
  max-width: 600px;
  width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

.modal-content.large {
  max-width: 900px;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 2px solid #f0f0f0;
}

.modal-header h2 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #333;
  margin: 0;
}

.close-button {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #666;
  transition: color 0.3s ease;
}

.close-button:hover {
  color: #333;
}

.loading-detail {
  padding: 3rem;
  text-align: center;
  color: #666;
}

.detail-content {
  padding: 1.5rem;
}

.detail-section {
  margin-bottom: 2rem;
}

.detail-section h3 {
  font-size: 1.25rem;
  font-weight: 600;
  color: #333;
  margin-bottom: 1rem;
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
  font-size: 0.875rem;
  color: #666;
  font-weight: 500;
}

.info-item .value {
  font-size: 1rem;
  color: #333;
}

.ocean-grid {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.ocean-item {
  display: grid;
  grid-template-columns: 30px 1fr 50px;
  align-items: center;
  gap: 1rem;
}

.ocean-label {
  font-weight: 600;
  color: #667eea;
}

.ocean-bar {
  height: 24px;
  background: #f0f0f0;
  border-radius: 12px;
  overflow: hidden;
}

.ocean-fill {
  height: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  transition: width 0.5s ease;
}

.ocean-value {
  text-align: right;
  font-weight: 600;
  color: #333;
}

.interests-text {
  padding: 1rem;
  background: #f8f9fa;
  border-radius: 8px;
  color: #333;
  line-height: 1.6;
}

.skills-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.skill-tag {
  padding: 0.5rem 1rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
}

.matches-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.match-card {
  padding: 1rem;
  background: #f8f9fa;
  border-radius: 8px;
  border-left: 4px solid #667eea;
}

.match-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.5rem;
}

.match-header h4 {
  font-size: 1.125rem;
  font-weight: 600;
  color: #333;
  margin: 0;
}

.match-score {
  padding: 0.25rem 0.75rem;
  background: #667eea;
  color: white;
  border-radius: 12px;
  font-weight: 600;
  font-size: 0.875rem;
}

.match-family {
  color: #666;
  font-size: 0.875rem;
  margin: 0.25rem 0;
}

.match-summary {
  color: #333;
  line-height: 1.5;
  margin: 0.5rem 0;
}

.recommendation-badge {
  margin-top: 0.5rem;
}

.manual-badge,
.auto-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 12px;
  font-size: 0.75rem;
  font-weight: 500;
}

.manual-badge {
  background: #fff3cd;
  color: #856404;
}

.auto-badge {
  background: #d1ecf1;
  color: #0c5460;
}

@media (max-width: 768px) {
  .data-table {
    font-size: 0.9rem;
  }
  
  .modal-content.large {
    max-width: 100%;
  }
  
  .info-grid {
    grid-template-columns: 1fr;
  }
}
</style>
