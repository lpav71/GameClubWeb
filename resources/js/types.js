/**
 * @module types
 * @description Типы данных для API-ответов и структур данных
 */

/**
 * @typedef {Object} User
 * @property {number} id - ID пользователя
 * @property {string} login - Логин пользователя
 * @property {string} name - Имя пользователя
 * @property {string} email - Email
 * @property {string} phone - Телефон
 * @property {number} amount - Баланс (рубли)
 * @property {number} bonus - Бонусы
 */

/**
 * @typedef {Object} Club
 * @property {number} id - ID клуба
 * @property {string} name - Название клуба
 * @property {string} address - Адрес
 */

/**
 * @typedef {Object} Finance
 * @property {string} name - Имя сотрудника
 * @property {number} shift - Номер смены
 * @property {string} open_shift - Начало смены
 * @property {string} close_shift - Конец смены
 * @property {number} cash - Наличные
 * @property {number} cash_num - Кол-во операций наличными
 * @property {number} nocash - Безнал
 * @property {number} nocash_num - Кол-во операций безнал
 * @property {number} return_cash - Возврат нал
 * @property {number} return_cash_num - Кол-во операций возврат нал
 * @property {number} return_nocash - Возврат безнал
 * @property {number} return_nocash_num - Кол-во операций возврат безнал
 * @property {number} bonus - Бонусы
 * @property {number} bonus_num - Кол-во операций бонусами
 * @property {string} status - Статус смены
 * @property {number} shop_cash - Нал продажи
 * @property {number} shop_cash_num - Кол-во операций нал продажи
 * @property {number} shop_nocash - Безнал продажи
 * @property {number} shop_nocash_num - Кол-во операций безнал продажи
 */

/**
 * @typedef {Object} FinanceTransaction
 * @property {number} id - ID транзакции
 * @property {number} user_id - ID клиента
 * @property {string} admin - Администратор
 * @property {number} shift - Номер смены
 * @property {number} amount - Сумма
 * @property {string} name - Тип операции
 * @property {string} dt_operation - Дата и время операции
 */

/**
 * @typedef {Object} Game
 * @property {number} id - ID игры
 * @property {string} name - Название
 * @property {string} icon - Ссылка на иконку
 * @property {string} link - Путь к приложению
 * @property {string} param - Параметры запуска
 * @property {string} steam_id - Steam App ID
 * @property {string} description - Описание
 * @property {boolean} status - Статус (вкл/выкл)
 * @property {boolean} club_account - Использовать лицензии клуба
 * @property {number} type - Тип (0 - игра, 1 - софт)
 */

/**
 * @typedef {Object} Zone
 * @property {number} num - Номер зоны
 * @property {string} name - Название зоны
 */

/**
 * @typedef {Object} Position
 * @property {number} id - ID позиции
 * @property {number} top - Позиция сверху (px)
 * @property {number} left - Позиция слева (px)
 * @property {number} offsetLeft - Смещение слева
 * @property {string} bg - Цвет фона
 * @property {boolean} mainborder - Основная граница
 * @property {boolean} sos - SOS статус
 * @property {number|null} user_id - ID пользователя на ПК
 * @property {string} mac - MAC адрес
 * @property {string} ip - IP адрес
 */

/**
 * @typedef {Object} Booking
 * @property {number} id - ID бронирования
 * @property {string} login - Логин клиента
 * @property {string} zone - Название зоны
 * @property {string} map_comp_id - Номер компьютера
 * @property {string} date - Дата
 * @property {string} time_start - Время начала
 * @property {string} time_stop - Время окончания
 * @property {string} tariff - Тариф
 * @property {string} phone - Телефон
 * @property {string} email - Email
 */

/**
 * @typedef {Object} Product
 * @property {number} storeid - ID товара на складе
 * @property {string} name - Название
 * @property {string} product - Тип продукта
 * @property {string} product_param - Параметры продукта
 * @property {number} price - Цена (рубли)
 * @property {number} price_bonus - Цена (бонусы)
 * @property {number} num - Количество на складе
 * @property {string} icon - Ссылка на изображение
 * @property {string} barcode - Штрихкод
 * @property {boolean} discount - Разрешить скидки
 * @property {number} types - Тип товара
 * @property {string} nalog - Система налогообложения
 * @property {boolean} showInClient - Показывать в клиентском ПО
 */

/**
 * @typedef {Object} CartItem
 * @property {string} name - Название
 * @property {number} id - ID товара
 * @property {string} nalog - Система налогообложения
 * @property {boolean} allowDiscount - Разрешить скидку
 * @property {number} price - Цена
 * @property {number} price_bonus - Цена в бонусах
 * @property {number} qty - Количество
 * @property {number} [discount] - Скидка
 */

/**
 * @typedef {Object} Task
 * @property {number} id - ID задачи
 * @property {string} descript_admin - Описание от админа
 * @property {string} create_dt - Дата создания
 * @property {string} end_dt - Срок выполнения
 * @property {string} name - Кто поручил
 * @property {string} employ - Исполнитель
 * @property {string} description - Статус
 * @property {string} color - Цвет статуса
 */

/**
 * @typedef {Object} Permissions
 * @property {boolean} create_game - Создание игр
 * @property {boolean} create_zone - Создание зон
 * @property {boolean} create_pc - Создание ПК
 * @property {boolean} balance_money - Операции с деньгами
 * @property {boolean} balance_bonus - Операции с бонусами
 */

/**
 * @typedef {Object} ApiResponse
 * @property {*} data - Данные ответа
 * @property {number} status - HTTP статус
 * @property {string} statusText - Текст статуса
 * @property {Object} headers - Заголовки
 */

/**
 * @typedef {Object} ApiError
 * @property {Object} [response] - Ответ сервера
 * @property {number} [response.status] - HTTP статус ошибки
 * @property {Object} [response.data] - Данные ошибки
 * @property {string} [response.data.message] - Сообщение об ошибке
 * @property {Object} [response.data.errors] - Ошибки валидации
 * @property {string} message - Сообщение об ошибке
 */

/**
 * @typedef {Object} ShiftData
 * @property {string} status - Статус смены (open/closed)
 * @property {Array<Finance>} finance - Финансовые данные
 * @property {string} time - Время
 */

/**
 * @typedef {Object} DiagramData
 * @property {number} total_cash - Общая сумма наличных
 * @property {number} bonus - Сумма бонусов
 */

/**
 * @typedef {Object} PromoCode
 * @property {number} id - ID промокода
 * @property {string} code - Код промокода
 * @property {number} num - Размер скидки
 * @property {string} description - Описание
 */

export default {};
