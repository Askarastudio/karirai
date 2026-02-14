<template>
  <div class="dashboard">
    <div class="dashboard-header">
      <h1>Dashboard</h1>
      <button @click="refreshData" class="refresh-button" :disabled="loading">
        <span v-if="!loading">🔄 Refresh</span>
        <span v-else>⏳ Loading...</span>
      </button>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-content">
          <h3>Total Users</h3>
          <p class="stat-number">{{ animatedStats.totalUsers }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">💼</div>
        <div class="stat-content">
          <h3>Total Jobs</h3>
          <p class="stat-number">{{ animatedStats.totalJobs }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-content">
          <h3>Assessments</h3>
          <p class="stat-number">{{ animatedStats.totalAssessments }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-content">
          <h3>Total Skills</h3>
          <p class="stat-number">{{ animatedStats.totalSkills }}</p>
        </div>
      </div>
      <div class="stat-card premium">
        <div class="stat-icon">⭐</div>
        <div class="stat-content">
          <h3>Premium Users</h3>
          <p class="stat-number">{{ animatedStats.premiumUsers }}</p>
        </div>
      </div>
    </div>

    <div class="charts-grid">
      <div class="chart-card">
        <h3>User Registrations (Last 30 Days)</h3>
        <canvas ref="registrationChart"></canvas>
      </div>
      <div class="chart-card">
        <h3>Top 10 Recommended Jobs</h3>
        <canvas ref="jobsChart"></canvas>
      </div>
      <div class="chart-card">
        <h3>Premium vs Regular Users</h3>
        <canvas ref="premiumChart"></canvas>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { Chart, registerables } from 'chart.js';
import api from '../../lib/api';

Chart.register(...registerables);

const loading = ref(false);
const stats = ref({
  totalUsers: 0,
  totalJobs: 0,
  totalSkills: 0,
  totalAssessments: 0,
  premiumUsers: 0,
  registrationData: [],
  topJobs: [],
  premiumDistribution: {}
});

const animatedStats = ref({
  totalUsers: 0,
  totalJobs: 0,
  totalSkills: 0,
  totalAssessments: 0,
  premiumUsers: 0
});

const registrationChart = ref(null);
const jobsChart = ref(null);
const premiumChart = ref(null);

let charts = {
  registration: null,
  jobs: null,
  premium: null
};

const animateNumber = (key, target) => {
  const start = animatedStats.value[key];
  const duration = 1000;
  const startTime = Date.now();

  const animate = () => {
    const elapsed = Date.now() - startTime;
    const progress = Math.min(elapsed / duration, 1);
    
    animatedStats.value[key] = Math.floor(start + (target - start) * progress);
    
    if (progress < 1) {
      requestAnimationFrame(animate);
    }
  };

  animate();
};

const fetchStats = async () => {
  loading.value = true;
  try {
    const response = await api.get('/admin/dashboard/stats');
    console.log('Dashboard stats response:', response.data);
    stats.value = response.data;
    
    // Animate numbers
    animateNumber('totalUsers', stats.value.totalUsers || 0);
    animateNumber('totalJobs', stats.value.totalJobs || 0);
    animateNumber('totalSkills', stats.value.totalSkills || 0);
    animateNumber('totalAssessments', stats.value.totalAssessments || 0);
    animateNumber('premiumUsers', stats.value.premiumUsers || 0);
    
    updateCharts();
  } catch (error) {
    console.error('Failed to fetch stats:', error);
    console.error('Error details:', error.response?.data);
  } finally {
    loading.value = false;
  }
};

const updateCharts = () => {
  // Registration Chart
  if (charts.registration) {
    charts.registration.destroy();
  }
  
  const regCtx = registrationChart.value.getContext('2d');
  charts.registration = new Chart(regCtx, {
    type: 'line',
    data: {
      labels: stats.value.registrationData?.map(d => d.date) || [],
      datasets: [{
        label: 'New Users',
        data: stats.value.registrationData?.map(d => d.count) || [],
        borderColor: '#667eea',
        backgroundColor: 'rgba(102, 126, 234, 0.1)',
        tension: 0.4,
        fill: true
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  // Jobs Chart
  if (charts.jobs) {
    charts.jobs.destroy();
  }
  
  const jobsCtx = jobsChart.value.getContext('2d');
  charts.jobs = new Chart(jobsCtx, {
    type: 'bar',
    data: {
      labels: stats.value.topJobs?.map(j => j.title) || [],
      datasets: [{
        label: 'Recommendations',
        data: stats.value.topJobs?.map(j => j.count) || [],
        backgroundColor: '#764ba2'
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  // Premium Chart
  if (charts.premium) {
    charts.premium.destroy();
  }
  
  const premiumCtx = premiumChart.value.getContext('2d');
  charts.premium = new Chart(premiumCtx, {
    type: 'pie',
    data: {
      labels: ['Premium', 'Regular'],
      datasets: [{
        data: [
          stats.value.premiumDistribution?.premium || 0,
          stats.value.premiumDistribution?.regular || 0
        ],
        backgroundColor: ['#667eea', '#e0e0e0']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });
};

const refreshData = () => {
  fetchStats();
};

onMounted(() => {
  fetchStats();
});
</script>

<style scoped>
.dashboard {
  max-width: 1400px;
  margin: 0 auto;
}

.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.dashboard-header h1 {
  font-size: 2rem;
  font-weight: 700;
  color: #333;
}

.refresh-button {
  padding: 0.75rem 1.5rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
}

.refresh-button:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.refresh-button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: white;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  display: flex;
  align-items: center;
  gap: 1rem;
  transition: all 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.stat-card.premium {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.stat-icon {
  font-size: 2.5rem;
}

.stat-content h3 {
  font-size: 0.9rem;
  font-weight: 500;
  margin-bottom: 0.5rem;
  opacity: 0.8;
}

.stat-number {
  font-size: 2rem;
  font-weight: 700;
  margin: 0;
}

.charts-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
  gap: 1.5rem;
}

.chart-card {
  background: white;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.chart-card h3 {
  font-size: 1.1rem;
  font-weight: 600;
  margin-bottom: 1rem;
  color: #333;
}

.chart-card canvas {
  max-height: 300px;
}

@media (max-width: 768px) {
  .stats-grid {
    grid-template-columns: 1fr;
  }
  
  .charts-grid {
    grid-template-columns: 1fr;
  }
}
</style>
