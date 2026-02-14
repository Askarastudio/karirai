import { ref } from 'vue';
import api from '../lib/api';

// Admin auth state
const user = ref(null);
const token = ref(localStorage.getItem('admin_token'));

// User auth state
const currentUser = ref(null);
const userToken = ref(localStorage.getItem('user_token'));

// Initialize user from localStorage if exists
if (userToken.value) {
  const storedUser = localStorage.getItem('user');
  if (storedUser) {
    try {
      currentUser.value = JSON.parse(storedUser);
    } catch (e) {
      console.error('Failed to parse stored user:', e);
    }
  }
}

export function useAuth() {
  // Admin authentication
  const login = async (email, password) => {
    try {
      const response = await api.post('/admin/login', { email, password });
      token.value = response.data.token;
      user.value = response.data.user;
      localStorage.setItem('admin_token', token.value);
      return { success: true };
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.message || 'Login failed' 
      };
    }
  };

  const logout = async () => {
    try {
      await api.post('/admin/logout');
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      token.value = null;
      user.value = null;
      localStorage.removeItem('admin_token');
    }
  };

  const checkAuth = () => {
    return !!token.value;
  };

  // User authentication
  const userLogin = async (email, password) => {
    try {
      const response = await api.post('/auth/login', { email, password });
      userToken.value = response.data.token;
      currentUser.value = response.data.user;
      localStorage.setItem('user_token', userToken.value);
      localStorage.setItem('user_id', response.data.user.id);
      localStorage.setItem('user', JSON.stringify(response.data.user));
      return { success: true, user: response.data.user };
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.message || 'Login failed' 
      };
    }
  };

  const userRegister = async (name, email, password) => {
    try {
      const response = await api.post('/auth/register', { name, email, password });
      userToken.value = response.data.token;
      currentUser.value = response.data.user;
      localStorage.setItem('user_token', userToken.value);
      localStorage.setItem('user_id', response.data.user.id);
      localStorage.setItem('user', JSON.stringify(response.data.user));
      return { success: true, user: response.data.user };
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.message || 'Registration failed' 
      };
    }
  };

  const userLogout = () => {
    userToken.value = null;
    currentUser.value = null;
    localStorage.removeItem('user_token');
    localStorage.removeItem('user_id');
    localStorage.removeItem('user');
  };

  const checkUserAuth = () => {
    return !!userToken.value;
  };

  const getUserToken = () => {
    return userToken.value;
  };

  const getCurrentUser = () => {
    return currentUser.value;
  };

  return {
    // Admin auth
    user,
    token,
    login,
    logout,
    checkAuth,
    
    // User auth
    currentUser,
    userToken,
    userLogin,
    userRegister,
    userLogout,
    checkUserAuth,
    getUserToken,
    getCurrentUser
  };
}
