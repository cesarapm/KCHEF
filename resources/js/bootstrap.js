import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Load auth token from localStorage if it exists (for auto-login after registration)
const authToken = localStorage.getItem('auth_token');
if (authToken) {
  window.axios.defaults.headers.common['Authorization'] = `Bearer ${authToken}`;
}

// Initialize Sanctum CSRF protection - must be called before any state-changing requests
// Store the promise so we can wait for it in components if needed
window.csrfInitialized = fetch('/sanctum/csrf-cookie', {
  credentials: 'include',
  headers: { 'Accept': 'application/json' },
})
  .then(response => {
    if (!response.ok) {
      console.warn('CSRF cookie initialization failed with status:', response.status);
    }
    return response;
  })
  .catch(err => console.warn('CSRF cookie initialization failed:', err));
