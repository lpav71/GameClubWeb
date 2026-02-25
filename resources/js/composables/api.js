/**
 * Композируемые функции для API-запросов
 * @module composables/api
 */

import { ref } from 'vue';
import { post } from '../api';

/**
 * Композируемая функция для загрузки данных с обработкой состояния
 * @param {string} endpoint - URL эндпоинта
 * @param {Object} defaultData - Данные по умолчанию
 * @returns {Object} Методы и состояния для загрузки данных
 */
export function useApiLoader(endpoint, defaultData = []) {
    const data = ref(defaultData);
    const loading = ref(false);
    const error = ref(null);

    const load = async (params = {}) => {
        loading.value = true;
        error.value = null;
        try {
            const response = await post(endpoint, params);
            data.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        data,
        loading,
        error,
        load,
    };
}

/**
 * Композируемая функция для финансовых операций
 * @returns {Object} Методы для работы с финансами
 */
export function useFinance(clubId) {
    const finance = ref([]);
    const admins = ref([]);
    const financeData = ref([]);
    const loading = ref(false);
    const error = ref(null);

    const getAllFinance = async () => {
        loading.value = true;
        try {
            const response = await post('/finance/all', { club_id: clubId });
            finance.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const getAdmins = async () => {
        try {
            const response = await post('/finance/admins', { club_id: clubId });
            admins.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const filterFinance = async (adminId, startDate, endDate) => {
        loading.value = true;
        try {
            const response = await post('/finance/filter', {
                club_id: clubId,
                admin_id: adminId,
                start_date: startDate,
                end_date: endDate,
            });
            finance.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const getFinanceData = async (shiftNum) => {
        try {
            const response = await post('/finance/data', {
                club_id: clubId,
                shift_num: shiftNum,
            });
            financeData.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const generateReport = async (collection) => {
        try {
            const response = await post('/export', {
                collection,
                header: 'Имя сотрудника, Номер смены, Начало смены, Конец смены, Наличными, Кол-во операций, Безнал, Кол-во операций, Бонусами, Кол-во операций, Возврат нал, Кол-во операций, Возврат безнал, Кол-во операций, Нал продажи, Кол-во операций, Безнал продажи, Кол-во операций Статус,',
            }, {
                headers: { 'Content-Type': 'application/json' },
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    return {
        finance,
        admins,
        financeData,
        loading,
        error,
        getAllFinance,
        getAdmins,
        filterFinance,
        getFinanceData,
        generateReport,
    };
}

/**
 * Композируемая функция для операций с играми
 * @returns {Object} Методы для работы с играми
 */
export function useGames(clubId, userId) {
    const games = ref([]);
    const zones = ref([]);
    const permissions = ref({});
    const loading = ref(false);
    const error = ref(null);

    const getGames = async () => {
        loading.value = true;
        try {
            const response = await post('/getGames', { club_id: clubId });
            games.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const getPermissions = async () => {
        try {
            const response = await post('/user/getpermissions', {
                club_id: clubId,
                user_id: userId,
            });
            permissions.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const getZone = async () => {
        try {
            const response = await post('/zone/getZone', { club_id: clubId });
            zones.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const changeStatus = async (id, status) => {
        try {
            const response = await post('/changeStatus', { id, status, club_id: clubId });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const searchGame = async (name) => {
        try {
            const response = await post('/searchGame', { name });
            games.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const getGameById = async (id) => {
        try {
            const response = await post('/games/getGameById', { id });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const saveGame = async (gameData) => {
        loading.value = true;
        try {
            const response = await post('/games/savegame', {
                ...gameData,
                club_id: clubId,
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const addSteamAccount = async (gameName, steamId, steamLogin, steamPassword) => {
        try {
            const response = await post('/games/addsteam', {
                gameName,
                steamId,
                steamLogin,
                steamPassword,
                club_id: clubId,
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    return {
        games,
        zones,
        permissions,
        loading,
        error,
        getGames,
        getPermissions,
        getZone,
        changeStatus,
        searchGame,
        getGameById,
        saveGame,
        addSteamAccount,
    };
}

/**
 * Композируемая функция для операций с бронированием
 * @returns {Object} Методы для работы с бронированием
 */
export function useBooking(clubId) {
    const bookings = ref([]);
    const clientList = ref([]);
    const maps = ref([]);
    const loading = ref(false);
    const error = ref(null);

    const getAllBookings = async () => {
        loading.value = true;
        try {
            const response = await post('/booking/all', { club_id: clubId });
            clientList.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const getBookingsPerDay = async (date) => {
        loading.value = true;
        try {
            const response = await post('/booking/get-all', {
                club_id: clubId,
                date,
            });
            maps.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const drawBooking = async (timeStart) => {
        loading.value = true;
        try {
            const response = await post('/booking/draw', {
                club_id: clubId,
                time_start: timeStart,
            });
            maps.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const cancelBooking = async (bookingId) => {
        try {
            const response = await post('/booking/cancel', {
                id: bookingId,
                club_id: clubId,
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    return {
        bookings,
        clientList,
        maps,
        loading,
        error,
        getAllBookings,
        getBookingsPerDay,
        drawBooking,
        cancelBooking,
    };
}

/**
 * Композируемая функция для операций с магазином
 * @returns {Object} Методы для работы с магазином
 */
export function useShop(clubId, userId) {
    const goods = ref([]);
    const clients = ref([]);
    const cart = ref([]);
    const loading = ref(false);
    const error = ref(null);

    const getAllGoods = async () => {
        loading.value = true;
        try {
            const response = await post('/shop/get', { club_id: clubId });
            goods.value = response.data.products || response.data || [];
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const searchGoods = async (search) => {
        try {
            const response = await post('/shop/find', {
                club_id: clubId,
                search,
            });
            goods.value = Array.isArray(response.data) ? response.data : response.data.products || [];
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const getClients = async () => {
        try {
            const response = await post('/client/all', { club_id: clubId });
            clients.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const searchClient = async (query) => {
        try {
            const response = await post('/shop/find/client', {
                club_id: clubId,
                search: query,
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const addToCart = (product, qty = 1) => {
        const existingItem = cart.value.find(item => item.id === product.id);
        if (existingItem) {
            existingItem.qty += qty;
        } else {
            cart.value.push({ ...product, qty });
        }
    };

    const removeFromCart = (index) => {
        cart.value.splice(index, 1);
    };

    const clearCart = () => {
        cart.value = [];
    };

    const getCartTotal = () => {
        return cart.value.reduce((total, item) => {
            return total + (item.price * item.qty);
        }, 0);
    };

    return {
        goods,
        clients,
        cart,
        loading,
        error,
        getAllGoods,
        searchGoods,
        getClients,
        searchClient,
        addToCart,
        removeFromCart,
        clearCart,
        getCartTotal,
    };
}

/**
 * Композируемая функция для операций с задачами
 * @returns {Object} Методы для работы с задачами
 */
export function useTasks(clubId, userId) {
    const tasks = ref([]);
    const users = ref([]);
    const loading = ref(false);
    const error = ref(null);

    const getTasks = async () => {
        loading.value = true;
        try {
            const response = await post('/tasks/get', {
                club_id: clubId,
                user_id: userId,
            });
            tasks.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const getUsers = async () => {
        try {
            const response = await post('/tasks/users', { club_id: clubId });
            users.value = response.data;
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const saveTask = async (taskData) => {
        loading.value = true;
        try {
            const response = await post('/tasks/save', {
                ...taskData,
                club_id: clubId,
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const saveEditTask = async (taskData) => {
        loading.value = true;
        try {
            const response = await post('/tasks/save/edit', {
                ...taskData,
                club_id: clubId,
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    const getNewStatus = async (taskId) => {
        try {
            const response = await post('/tasks/new-status', {
                task_id: taskId,
                club_id: clubId,
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const saveNewStatus = async (taskId, statusId) => {
        try {
            const response = await post('/tasks/save-new-status', {
                task_id: taskId,
                status_id: statusId,
                club_id: clubId,
            });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    const getNewTask = async () => {
        try {
            const response = await post('/task/get-new', { club_id: clubId });
            return response.data;
        } catch (err) {
            error.value = err;
            throw err;
        }
    };

    return {
        tasks,
        users,
        loading,
        error,
        getTasks,
        getUsers,
        saveTask,
        saveEditTask,
        getNewStatus,
        saveNewStatus,
        getNewTask,
    };
}
