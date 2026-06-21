import axios from 'axios';

/**
 * Instância do Axios pré-configurada para se comunicar com o Laravel Sanctum.
 * Garantimos o envio de credenciais (cookies) e a tratativa do token CSRF.
 */
const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api',
  withCredentials: true, // Essencial para envio de Cookies do Sanctum
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  }
});

// Interceptor de Request: Antes de cada requisição
api.interceptors.request.use(config => {
  // Você pode injetar o Bearer Token aqui se não usar SPA/Cookie Authentication
  // const token = localStorage.getItem('token');
  // if (token) {
  //   config.headers.Authorization = `Bearer ${token}`;
  // }
  return config;
});

// Interceptor de Response: Tratamento global de erros
api.interceptors.response.use(
  (response) => response,
  async (error) => {
    // Tratamento de Erro CSRF Token mismatch (419 no Laravel)
    if (error.response && error.response.status === 419) {
      // Se houver erro de CSRF, podemos tentar buscar o cookie de csrf novamente e refazer a request
      try {
        await axios.get('http://localhost:8000/sanctum/csrf-cookie', { withCredentials: true });
        // Refaz a requisição original
        return api.request(error.config);
      } catch (e) {
        return Promise.reject(e);
      }
    }

    // Tratamento genérico para erros de Autenticação (401)
    if (error.response && error.response.status === 401) {
      // Redirecionar para login usando o Vue Router ou disparar evento global
      // window.location.href = '/login';
    }

    return Promise.reject(error);
  }
);

export default api;
