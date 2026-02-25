/**
 * Централизованный API-клиент для Laravel + Vue 3
 * @module api
 */

import axios from 'axios';

/**
 * Получает CSRF-токен из meta-тега
 * @returns {string|null}
 */
function getCsrfToken() {
    const metaTag = document.querySelector('meta[name="csrf-token"]');
    return metaTag ? metaTag.getAttribute('content') : null;
}

/**
 * Базовый экземпляр axios с предустановленными настройками
 */
const apiClient = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

/**
 * Интерцептор запроса - добавляет CSRF-токен
 */
apiClient.interceptors.request.use(
    (config) => {
        const token = getCsrfToken();
        if (token) {
            config.headers['X-CSRF-TOKEN'] = token;
        }
        return config;
    },
    (error) => {
        console.error('[API] Ошибка запроса:', error);
        return Promise.reject(error);
    }
);

/**
 * Интерцептор ответа - обработка ошибок
 */
apiClient.interceptors.response.use(
    (response) => response,
    (error) => {
        const status = error.response?.status;
        const message = error.response?.data?.message || error.message;

        switch (status) {
            case 401:
                console.error('[API] Неавторизованный доступ');
                window.location.href = '/login';
                break;
            case 403:
                console.error('[API] Доступ запрещён:', message);
                break;
            case 404:
                console.error('[API] Ресурс не найден:', message);
                break;
            case 422:
                console.error('[API] Ошибка валидации:', error.response?.data?.errors);
                break;
            case 500:
                console.error('[API] Ошибка сервера:', message);
                break;
            default:
                console.error('[API] Ошибка:', message);
        }

        return Promise.reject(error);
    }
);

/**
 * POST-запрос с автоматическим преобразованием данных
 * @param {string} url - URL эндпоинта
 * @param {Object} data - Данные запроса
 * @param {Object} config - Дополнительная конфигурация
 * @returns {Promise<AxiosResponse>}
 */
export function post(url, data = {}, config = {}) {
    return apiClient.post(url, data, config);
}

/**
 * GET-запрос
 * @param {string} url - URL эндпоинта
 * @param {Object} params - Параметры запроса
 * @param {Object} config - Дополнительная конфигурация
 * @returns {Promise<AxiosResponse>}
 */
export function get(url, params = {}, config = {}) {
    return apiClient.get(url, { params, ...config });
}

/**
 * PUT-запрос
 * @param {string} url - URL эндпоинта
 * @param {Object} data - Данные запроса
 * @param {Object} config - Дополнительная конфигурация
 * @returns {Promise<AxiosResponse>}
 */
export function put(url, data = {}, config = {}) {
    return apiClient.put(url, data, config);
}

/**
 * DELETE-запрос
 * @param {string} url - URL эндпоинта
 * @param {Object} config - Дополнительная конфигурация
 * @returns {Promise<AxiosResponse>}
 */
export function del(url, config = {}) {
    return apiClient.delete(url, config);
}

export default apiClient;
