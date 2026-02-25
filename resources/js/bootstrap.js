import 'bootstrap';

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';
window.axios = axios;

window.axios.defaults.baseURL = '/api';
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['Accept'] = 'application/json';
window.axios.defaults.headers.common['Content-Type'] = 'application/json';

/**
 * Получает CSRF-токен из meta-тега
 * @returns {string|null}
 */
function getCsrfToken() {
    const metaTag = document.querySelector('meta[name="csrf-token"]');
    return metaTag ? metaTag.getAttribute('content') : null;
}

/**
 * Устанавливает CSRF-токен в заголовки axios перед каждым запросом
 */
axios.interceptors.request.use((config) => {
    const token = getCsrfToken();
    if (token) {
        config.headers['X-CSRF-TOKEN'] = token;
    }
    return config;
});

/**
 * Обрабатывает ошибки axios на глобальном уровне
 */
axios.interceptors.response.use(
    (response) => response,
    (error) => {
        const status = error.response?.status;
        const message = error.response?.data?.message || error.message;

        switch (status) {
            case 401:
                console.error('[AXIOS] Неавторизованный доступ. Перенаправление на страницу входа...');
                window.location.href = '/login';
                break;
            case 403:
                console.error('[AXIOS] Доступ запрещён:', message);
                break;
            case 404:
                console.error('[AXIOS] Ресурс не найден:', message);
                break;
            case 422:
                console.error('[AXIOS] Ошибка валидации:', error.response?.data?.errors);
                break;
            case 500:
                console.error('[AXIOS] Ошибка сервера:', message);
                break;
            default:
                console.error('[AXIOS] Ошибка:', message);
        }

        return Promise.reject(error);
    }
);

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Конфигурация Pusher напрямую (для обхода проблемы с Vite env)
const PUSHER_CONFIG = {
    key: '6a5d1d953f639e0236dc',
    cluster: 'mt1',
    wsHost: 'ws-mt1.pusher.com',
    wssPort: 443,
    forceTLS: true,
    encrypted: true,
    disableStats: true,
    enabledTransports: ['wss'],
};

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: PUSHER_CONFIG.key,
    cluster: PUSHER_CONFIG.cluster,
    wsHost: PUSHER_CONFIG.wsHost,
    wsPort: 443,
    wssPort: 443,
    forceTLS: true,
    encrypted: true,
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
    logToConsole: false
});

/**
 * Экспорт утилит для использования в компонентах
 */
export { getCsrfToken };
export default axios;
