import axios from 'axios';

// Determine base URL dynamically
const getBaseUrl = () => {
  if (import.meta.env.VITE_API_URL) {
    return import.meta.env.VITE_API_URL;
  }
  // If served from the same domain (production/Apache), use relative path
  if (window.location.origin.includes('localhost') && window.location.port !== '5173') {
     return '/api'; // Likely served by Laravel/Apache directly
  }
  // Fallback for Vite dev server (usually port 5173) connecting to Laravel serve (port 8000)
  return 'http://127.0.0.1:8000/api';
};

const api = axios.create({
  baseURL: getBaseUrl(),
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  withCredentials: true,
});

api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers['Authorization'] = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response && error.response.status === 401) {
      localStorage.removeItem('auth_token');
      localStorage.removeItem('bhousekeeper_current_user');
    }
    return Promise.reject(error);
  }
);

export default api;
