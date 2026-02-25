/**
 * Композируемая функция для drag-n-drop функциональности
 * @module composables/dragDrop
 */

import { ref, reactive } from 'vue';

/**
 * Создаёт менеджер drag-n-drop для перемещения элементов
 * @param {Object} positionsRef - Vue ref массива позиций для перемещения
 * @param {Object} constraints - Ограничения перемещения
 * @returns {Object} Методы для управления drag-n-drop
 */
export function useDragDrop(positionsRef, constraints = {}) {
    const dragObject = ref(false);
    const globalIndex = ref(-1);
    const offsetX = ref(0);
    const offsetY = ref(0);

    const {
        otstupLeft = 15,
        otstupTop = 0,
        boxWidth = 35,
        boxHeight = 35,
        widthout = 1400,
        lowout = 750,
    } = constraints;

    /**
     * Начинает перетаскивание элемента
     * @param {MouseEvent} e - Событие мыши
     * @param {number} index - Индекс элемента
     */
    function mdown(e, index) {
        globalIndex.value = index;
        dragObject.value = true;
        // Сохраняем смещение относительно левого верхнего угла элемента
        const position = positionsRef.value[index];
        if (position) {
            offsetX.value = e.pageX - position.left;
            offsetY.value = e.pageY - position.top;
        }
    }

    /**
     * Перемещает элемент
     * @param {MouseEvent} e - Событие мыши
     */
    function move(e) {
        if (!dragObject.value || globalIndex.value === -1) {
            return;
        }

        const position = positionsRef.value[globalIndex.value];
        if (!position) {
            return;
        }

        // Вычисляем новую позицию с учётом смещения
        const newLeft = e.pageX - offsetX.value;
        const newTop = e.pageY - offsetY.value;

        // Смещение по сетке 10px
        position.left = Math.round(newLeft / 10) * 10;
        position.offsetLeft = position.left - otstupLeft;
        position.top = Math.round(newTop / 10) * 10;

        // Ограничение смещения в пределах разрешенной зоны
        if (position.left <= otstupLeft) {
            position.left = otstupLeft;
        }
        if (position.top <= otstupTop) {
            position.top = otstupTop;
        }
        if (position.left > widthout + otstupLeft - boxWidth) {
            position.left = widthout + otstupLeft - boxWidth;
        }
        if (position.top > lowout - boxHeight) {
            position.top = lowout - boxHeight;
        }
    }

    /**
     * Завершает перетаскивание элемента
     * @param {MouseEvent} e - Событие мыши
     * @returns {Object|null} Данные о новой позиции
     */
    function mup(e) {
        if (!dragObject.value) return null;

        dragObject.value = false;

        if (positionsRef.value[globalIndex.value] !== undefined) {
            const position = positionsRef.value[globalIndex.value];
            const result = {
                comp: globalIndex.value + 1,
                posx: position.left,
                posy: position.top,
            };
            globalIndex.value = -1;
            return result;
        }

        globalIndex.value = -1;
        return null;
    }

    /**
     * Сбрасывает состояние drag-n-drop
     */
    function reset() {
        dragObject.value = false;
        globalIndex.value = -1;
        offsetX.value = 0;
        offsetY.value = 0;
    }

    return {
        dragObject,
        globalIndex,
        offsetX,
        offsetY,
        mdown,
        move,
        mup,
        reset,
    };
}

/**
 * Композируемая функция для контекстного меню
 * @returns {Object} Методы и состояния для управления контекстным меню
 */
export function useContextMenu() {
    const contextMenuState = reactive({
        show: false,
        showHeader: false,
        showAdd: false,
        left: 100,
        top: 100,
        topAdd: 100,
        height: 175,
        heightAdd: 350,
        userId: 0,
        data: {},
    });

    function show(e, data = {}) {
        contextMenuState.show = true;
        contextMenuState.left = e.pageX;
        contextMenuState.top = e.pageY;
        contextMenuState.topAdd = e.pageY;
        contextMenuState.data = data;
    }

    function hide() {
        contextMenuState.show = false;
        contextMenuState.showAdd = false;
    }

    function toggleHeader() {
        contextMenuState.showHeader = !contextMenuState.showHeader;
        contextMenuState.height = contextMenuState.showHeader ? 175 : 140;
    }

    function toggleAdd() {
        contextMenuState.showAdd = !contextMenuState.showAdd;
    }

    return {
        contextMenuState,
        show,
        hide,
        toggleHeader,
        toggleAdd,
    };
}

export default {
    useDragDrop,
    useContextMenu,
};
