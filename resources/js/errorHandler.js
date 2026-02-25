/**
 * Глобальный обработчик ошибок для Vue 3 приложения
 * @module errorHandler
 */

/**
 * Обрабатывает ошибки API и возвращает человекочитаемое сообщение
 * @param {Error|Object} error - Объект ошибки
 * @returns {string} Сообщение об ошибке
 */
export function handleApiError(error) {
    if (!error) {
        return 'Неизвестная ошибка';
    }

    // Ошибка axios с ответом сервера
    if (error.response) {
        const status = error.response.status;
        const data = error.response.data;

        switch (status) {
            case 401:
                return 'Сессия истекла. Пожалуйста, войдите снова.';
            case 403:
                return data?.message || 'Доступ запрещён. У вас недостаточно прав.';
            case 404:
                return data?.message || 'Запрашиваемый ресурс не найден.';
            case 422:
                // Ошибки валидации Laravel
                if (data?.errors) {
                    const messages = Object.values(data.errors).flat();
                    return messages.join('\n');
                }
                return data?.message || 'Ошибка валидации данных.';
            case 429:
                return 'Слишком много запросов. Пожалуйста, подождите.';
            case 500:
                return 'Ошибка сервера. Попробуйте позже.';
            case 503:
                return 'Сервис временно недоступен. Ведутся технические работы.';
            default:
                return data?.message || `Ошибка ${status}: ${data?.message || 'Неизвестная ошибка'}`;
        }
    }

    // Ошибка сети
    if (error.request) {
        return 'Нет соединения с сервером. Проверьте подключение к интернету.';
    }

    // Ошибка при настройке запроса
    return error.message || 'Произошла неизвестная ошибка.';
}

/**
 * Показывает уведомление об ошибке через компонент message
 * @param {Object} messageComponent - Реф на компонент сообщения
 * @param {Error|Object} error - Объект ошибки
 */
export function showError(messageComponent, error) {
    if (messageComponent && messageComponent.value) {
        const errorMessage = handleApiError(error);
        if (messageComponent.value.showError) {
            messageComponent.value.showError(errorMessage);
        } else if (messageComponent.value.modal) {
            messageComponent.value.modal.show();
        }
    }
    console.error('[API Error]:', error);
}

/**
 * Логгирует ошибку с контекстом
 * @param {string} context - Контекст возникновения ошибки (имя компонента/метода)
 * @param {Error|Object} error - Объект ошибки
 * @param {Object} data - Дополнительные данные
 */
export function logError(context, error, data = {}) {
    const logData = {
        timestamp: new Date().toISOString(),
        context,
        error: {
            message: error.message,
            stack: error.stack,
            status: error.response?.status,
            data: error.response?.data,
        },
        ...data,
    };

    console.error(`[Error in ${context}]:`, logData);

    // В продакшене можно отправлять на сервер логирования
    // if (import.meta.env.PROD) {
    //     sendToLoggingService(logData);
    // }
}

/**
 * Создаёт обработчик ошибок для конкретного компонента
 * @param {Object} component - Экземпляр компонента Vue
 * @returns {Object} Методы для обработки ошибок
 */
export function createErrorHandler(component) {
    return {
        /**
         * Обрабатывает ошибку с показом уведомления
         * @param {Error|Object} error
         */
        handle(error) {
            showError(component.$refs.message, error);
        },

        /**
         * Обрабатывает ошибку с логгированием
         * @param {string} context
         * @param {Error|Object} error
         * @param {Object} data
         */
        log(context, error, data = {}) {
            logError(context, error, data);
        },

        /**
         * Обрабатывает ошибку с показом уведомления и логгированием
         * @param {string} context
         * @param {Error|Object} error
         * @param {Object} data
         */
        handleAndLog(context, error, data = {}) {
            this.handle(error);
            this.log(context, error, data);
        },
    };
}

export default {
    handleApiError,
    showError,
    logError,
    createErrorHandler,
};
