<template>
    <!-- Модальное окно -->
    <div class="modal fade" id="messageSystemModal" tabindex="-1" aria-labelledby="messageSystemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" :class="{'modal-lg': wide}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="messageSystemModalLabel">{{ header }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    {{ text }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Message",
    data(){
        return{
            modal: null,
            header: 'Системное сообщение',
            text: 'Информация',
            wide: false
        }
    },
    methods: {

    },
    mounted() {
        var messageSystemModal = document.getElementById('messageSystemModal')
        this.modal = bootstrap.Modal.getOrCreateInstance(messageSystemModal);
    }
}
</script>

<style scoped>
.modal-body {
    padding: 15px;
}
</style>
