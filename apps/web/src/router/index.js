import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '@/composables/useAuth'

// Eager load critical pages
import NewLanding from '@/pages/NewLanding.vue'
import Auth from '@/pages/Auth.vue'

// Lazy load other pages for better performance
const Assessment = () => import('@/pages/Assessment.vue')
const Result = () => import('@/pages/Result.vue')
const Learning = () => import('@/pages/Learning.vue')

// Lazy load admin pages
const AdminLogin = () => import('@/pages/admin/Login.vue')
const AdminLayout = () => import('@/layouts/AdminLayout.vue')
const AdminDashboard = () => import('@/pages/admin/Dashboard.vue')
const AdminJobs = () => import('@/pages/admin/Jobs.vue')
const AdminSkills = () => import('@/pages/admin/Skills.vue')
const AdminUsers = () => import('@/pages/admin/Users.vue')
const AdminAssessments = () => import('@/pages/admin/Assessments.vue')

// Lazy load user dashboard pages
const UserLayout = () => import('@/layouts/UserLayout.vue')
const DashboardHome = () => import('@/pages/user/DashboardHome.vue')
const PremiumFeatures = () => import('@/pages/user/PremiumFeatures.vue')
const UpgradePremium = () => import('@/pages/user/UpgradePremium.vue')

const router = createRouter({
  history: createWebHistory(),
  routes: [
    // Public Routes
    { path: '/', name: 'landing', component: NewLanding },
    { path: '/auth', name: 'auth', component: Auth },
    
    // Legacy routes (keep for backward compatibility)
    { path: '/assessment', redirect: '/dashboard/assessment' },
    { path: '/result', redirect: '/dashboard/results' },
    { path: '/learning', component: Learning },
    
    // User Routes (Protected)
    {
      path: '/dashboard',
      component: UserLayout,
      meta: { requiresAuth: true, userAuth: true },
      children: [
        { path: '', name: 'dashboard', component: DashboardHome },
        { path: 'assessment', name: 'user-assessment', component: Assessment },
        { path: 'premium', name: 'premium-features', component: PremiumFeatures },
        { path: 'upgrade', name: 'upgrade', component: UpgradePremium },
        { path: 'results', name: 'user-results', component: Result },
      ]
    },
    
    // Admin Routes (Protected)
    { path: '/admin/login', name: 'admin-login', component: AdminLogin },
    {
      path: '/admin',
      component: AdminLayout,
      meta: { requiresAuth: true, requiresAdmin: true },
      children: [
        { path: 'dashboard', name: 'admin-dashboard', component: AdminDashboard },
        { path: 'jobs', name: 'admin-jobs', component: AdminJobs },
        { path: 'skills', name: 'admin-skills', component: AdminSkills },
        { path: 'users', name: 'admin-users', component: AdminUsers },
        { path: 'assessments', name: 'admin-assessments', component: AdminAssessments },
      ]
    }
  ],
})

router.beforeEach((to, from, next) => {
  const { checkAuth, checkUserAuth } = useAuth()
  
  // Check if route requires authentication
  if (to.meta.requiresAuth) {
    // Admin routes
    if (to.meta.requiresAdmin) {
      if (!checkAuth()) {
        next('/admin/login')
      } else {
        next()
      }
    }
    // User routes
    else if (to.meta.userAuth) {
      if (!checkUserAuth()) {
        next('/auth')
      } else {
        next()
      }
    }
    else {
      next()
    }
  }
  // Redirect authenticated users away from auth pages
  else if (to.path === '/auth' && checkUserAuth()) {
    next('/dashboard')
  }
  else if (to.path === '/admin/login' && checkAuth()) {
    next('/admin/dashboard')
  }
  else {
    next()
  }
})

export default router