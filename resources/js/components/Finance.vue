<template>
    <div class="home">
        <a ref="csvfile" :href="filename" download="" style="display: none">{{ filename }}</a>
        <div class="filter">
            <label for="start">Начало периода</label>&emsp;
            <input type="text" placeholder="Выберите дату" id="start" class="input_1" v-model="start_date" @click="calendarShowStart">&emsp;

            <label for="end">Конец периода</label>&emsp;
            <input type="text" placeholder="Выберите дату" id="end" class="input_1" v-model="end_date" @click="calendarShowEnd">&emsp;

            <label for="admin">Администратор</label>&emsp;
            <select id="admin" class="select-admin" v-model="admin">
                <option value="-1">Все</option>
                <option v-for="a in admins" :value="a.id">{{ a.name }}</option>
            </select>&emsp;

            <button class="btn btn-success" @click="filter">Фильтр</button>&emsp;
            <button class="btn btn-success" @click="getAllFinance">Сбросить</button>&emsp;
            <button class="btn btn-success" @click="generateReport"><img src="img/download-bold.svg" alt="" style="margin-bottom: 5px;"></button>&emsp;
        </div>

        <table>
            <thead>
                <tr>
                    <th>Имя сотрудника</th>
                    <th>Номер смены</th>
                    <th>Начало смены</th>
                    <th>Конец смены</th>
                    <th>Наличными</th>
                    <th>Кол-во операций</th>
                    <th>Безнал</th>
                    <th>Кол-во операций</th>
                    <th>Возврат нал</th>
                    <th>Кол-во операций</th>
                    <th>Возврат безнал</th>
                    <th>Кол-во операций</th>
                    <th>Бонусами</th>
                    <th>Кол-во операций</th>
                    <th>Статус</th>
                    <th>Нал продажи</th>
                    <th>Кол-во операций</th>
                    <th>Безнал продажи</th>
                    <th>Кол-во операций</th>
                    <th>Операции</th>
                </tr>
            </thead>
            <tbody>
            <tr v-for="(f, index) in finance">
                <td>{{ f.name }}</td>
                <td>{{ f.shift }}</td>
                <td>{{ f.open_shift }}</td>
                <td>{{ f.close_shift }}</td>
                <td>{{ f.cash }}</td>
                <td>{{ f.cash_num }}</td>
                <td>{{ f.nocash }}</td>
                <td>{{ f.nocash_num }}</td>
                <td>{{ f.return_cash }}</td>
                <td>{{ f.return_cash_num }}</td>
                <td>{{ f.return_nocash }}</td>
                <td>{{ f.return_nocash_num }}</td>
                <td>{{ f.bonus }}</td>
                <td>{{ f.bonus_num }}</td>
                <td>{{ f.status }}</td>
                <td>{{ f.shop_cash }}</td>
                <td>{{ f.shop_cash_num }}</td>
                <td>{{ f.shop_nocash }}</td>
                <td>{{ f.shop_nocash_num }}</td>
                <td>
                    <button class="btn btn-success" @click="finShow(index)">финансы</button>
                </td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Модальное окно -->
    <div class="modal fade" id="financeModal" tabindex="-1" aria-labelledby="financeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="financeModalLabel">Финансы</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Транзакция</th>
                                <th>Клиент ID</th>
                                <th>Администратор</th>
                                <th>Смена</th>
                                <th>Сумма</th>
                                <th>Тип</th>
                                <th>Дата и время</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(f, index) in financeData">
                                <td>{{ f.id }}</td>
                                <td>{{ f.user_id }}</td>
                                <td>{{ f.admin }}</td>
                                <td>{{ f.shift }}</td>
                                <td>{{ f.amount }}</td>
                                <td>{{ f.name }}</td>
                                <td>{{ f.dt_operation }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>

    <calendar ref="calandarStart" @item-selected="calendarSelectStart"></calendar>
    <calendar ref="calandarEnd" @item-selected="calendarSelectEnd"></calendar>
    <message ref="message"></message>

</template>

<script>
import { createLog } from '../logger';
import { useFinance } from '../composables/api';

export default {
    props: ['club_id'],
    data() {
        return {
            modal: null,
            admin: '',
            start_date: '',
            end_date: '',
            filename: '',
            financeApi: null,
        }
    },
    created() {
        this.financeApi = useFinance(this.$props.club_id);
    },
    computed: {
        finance() {
            return this.financeApi.finance;
        },
        admins() {
            return this.financeApi.admins;
        },
        financeData() {
            return this.financeApi.financeData;
        },
        loading() {
            return this.financeApi.loading;
        }
    },
    methods: {
        async generateReport() {
            try {
                const result = await this.financeApi.generateReport(this.finance);
                this.filename = 'CSV/' + result;
                setTimeout(() => {
                    this.$refs.csvfile.click();
                }, 500);
            } catch (error) {
                console.error('[Finance] Ошибка генерации отчёта:', error);
                this.$refs.message?.modal?.show();
            }
        },
        calendarSelectStart() {
            const day = this.$refs.calandarStart.selectedDay;
            const month = this.$refs.calandarStart.currentMonth + 1;
            const year = this.$refs.calandarStart.currentYear;
            const date = new Date(year, month - 1, day);
            this.start_date = formatDate(date);
            this.$refs.calandarStart.hide();
        },
        calendarSelectEnd() {
            const day = this.$refs.calandarEnd.selectedDay;
            const month = this.$refs.calandarEnd.currentMonth + 1;
            const year = this.$refs.calandarEnd.currentYear;
            const date = new Date(year, month - 1, day);
            this.end_date = formatDate(date);
            this.$refs.calandarEnd.hide();
        },
        calendarShowStart() {
            const start = document.getElementById('start');
            this.$refs.calandarStart.top = start.offsetTop + 50;
            this.$refs.calandarStart.left = start.offsetLeft;
            this.$refs.calandarStart.show();
        },
        calendarShowEnd() {
            const end = document.getElementById('end');
            this.$refs.calandarEnd.top = end.offsetTop + 50;
            this.$refs.calandarEnd.left = end.offsetLeft;
            this.$refs.calandarEnd.show();
        },
        finShow(i) {
            const shift_number = this.finance[i].shift;
            this.financeFromBD(shift_number);
            this.modal.show();
        },
        async financeFromBD(shift_num) {
            try {
                await this.financeApi.getFinanceData(shift_num);
            } catch (error) {
                console.error('[Finance] Ошибка загрузки данных о финансах:', error);
                this.$refs.message?.modal?.show();
            }
        },
        async getAllFinance() {
            try {
                await this.financeApi.getAllFinance();
            } catch (error) {
                console.error('[Finance] Ошибка загрузки всех финансов:', error);
                this.$refs.message?.modal?.show();
            }
        },
        async getAdmins() {
            try {
                await this.financeApi.getAdmins();
            } catch (error) {
                console.error('[Finance] Ошибка загрузки администраторов:', error);
            }
        },
        async filter() {
            try {
                const adminId = this.admin === '-1' ? null : this.admin;
                await this.financeApi.filterFinance(adminId, this.start_date, this.end_date);
            } catch (error) {
                console.error('[Finance] Ошибка фильтрации:', error);
                this.$refs.message?.modal?.show();
            }
        }
    },
    mounted() {
        const financeModal = document.getElementById('financeModal');
        this.modal = bootstrap.Modal.getOrCreateInstance(financeModal);

        this.getAllFinance();
        this.getAdmins();
    }
}
</script>

<style scoped lang="scss">

input[type="date"]::-webkit-calendar-picker-indicator {
    display: none;
}
.home {
    width: 1795px;
    margin-left: 11px;
    table{
        width: 100%;
        color: white;
        background: var(--light-blue-bg-color);
        padding: 5px;
        font-size: 11px;
        border-radius: 10px;
        thead tr th {
            padding: 8px;
        }
        tr td {
            padding: 8px;
        }
    }
}
.filter {
    margin-bottom: 20px;
}
option{
    background: var(--dark-blue-bg-color);
}
label {
    color: var(--standart-gray);
}
.input_1 {
    background: var(--light-blue-bg-color);
    box-shadow: 0 1px 10px rgba(0, 0, 0, 0.12);
    border-radius: 10px;
    border: none;
    padding: 5px;
    margin-top: 5px;
    color: white;
    width: 200px;
    height: 40px;
}
.select-admin {
    background: var(--light-blue-bg-color);
    width: 290px;
    color: var(--standart-gray);
    margin-right: 10px;
    border: none;
    border-radius: 10px;
    padding: 5px;
    margin-top: 5px;
    height: 40px;
}
select option {
    margin: 40px;
    background: #122834;
    color: var(--standart-gray);
    text-shadow: 0 1px 0 rgba(0, 0, 0, 0.4);
}
.modal-body {
    padding: 15px;
    table {
        width: 100%;
        padding: 5px;
        thead tr th {
            padding: 8px;
        }
        tr td {
            padding: 8px;
        }
    }
}
</style>
