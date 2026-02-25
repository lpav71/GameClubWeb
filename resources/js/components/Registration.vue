<template>
    <div class="login-main">
        <div class="login-window">
            <img src="images/logo.png" alt="Logo"/>
            <div class="form-control form-login">

                <div class="row mb-3">
                    <div class="info" style="color: red" v-if="errorEmail">E-mail {{ $props.email }} уже зарегистрирован</div>
                </div>

                <div class="row mb-3">
                    <label for="phone" class="col-md-4 col-form-label text-md-end">Номер телефона</label>
                    <div class="col-md-6">
                        <input id="phone" type="text" class="form-control" v-model="phone">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="login" class="col-md-4 col-form-label text-md-end">Логин*</label>
                    <div class="col-md-6">
                        <input id="login" type="text" class="form-control" v-model="login">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="lastName" class="col-md-4 col-form-label text-md-end">Фамилия</label>
                    <div class="col-md-6">
                        <input id="lastName" type="text" class="form-control" v-model="lastName">
                    </div>
                </div>


                <div class="row mb-3">
                    <label for="firstName" class="col-md-4 col-form-label text-md-end">Имя</label>
                    <div class="col-md-6">
                        <input id="firstName" type="text" class="form-control" v-model="firstName">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="middleName" class="col-md-4 col-form-label text-md-end">Отчество</label>
                    <div class="col-md-6">
                        <input id="middleName" type="text" class="form-control" v-model="middleName">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="pass1" class="col-md-4 col-form-label text-md-end">Введите пароль*</label>
                    <div class="col-md-6">
                        <input id="pass1" type="password" class="form-control" v-model="pass1">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="pass2" class="col-md-4 col-form-label text-md-end">Повторите пароль*</label>
                    <div class="col-md-6">
                        <input id="pass2" type="password" class="form-control" v-model="pass2">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="info">* - обязательные поля</div>
                </div>

                <div style="display: flex;justify-content: center;">
                    <button v-if="!errorEmail" type="submit" class="btn btn-success" @click="register">
                        Зарегистрироваться
                    </button>
                </div>
            </div>
        </div>
    </div>

    <message ref="message"></message>

</template>

<script>
import { createLog } from '../logger';

export default {
    name: "Registration",
    props: ['club_id', 'email', 'idUser'],
    data() {
        return {
            phone: '',
            login: '',
            lastName: '', //Фамилия
            firstName: '', //Имя
            middleName: '', //Отчество
            birthDate: '', //Дата рождения
            pass1: '',
            pass2: '',
            errorEmail: false
        }
    },
    methods: {
        async verify() {
            var myHeaders = new Headers();
            myHeaders.append("Content-Type", "application/x-www-form-urlencoded");
            myHeaders.append("X-CSRF-TOKEN", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            var urlencoded = new URLSearchParams();
            urlencoded.append("email", this.$props.email);

            var requestOptions = {
                method: 'POST',
                headers: myHeaders,
                body: urlencoded,
                redirect: 'follow',
                credentials: 'include'
            };

            var response = await fetch("/api/user/verify", requestOptions);
            if (!response.ok) {
                this.errorEmail = true;
            }
            else {
                this.$refs.message.modal.show();
            }
        },
        async register() {
            if (this.pass1 === this.pass2) {
                var myHeaders = new Headers();
                myHeaders.append("Content-Type", "application/x-www-form-urlencoded");
            myHeaders.append("X-CSRF-TOKEN", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                var urlencoded = new URLSearchParams();
                urlencoded.append("email", this.$props.email);
                urlencoded.append("idUserSetting", this.$attrs.iduser);
                urlencoded.append("club_id", this.$props.club_id);
                urlencoded.append("login", this.login);
                urlencoded.append("lastName", this.lastName);
                urlencoded.append("firstName", this.firstName);
                urlencoded.append("middleName", this.middleName);
                urlencoded.append("birthDate", this.birthDate);
                urlencoded.append("pass1", this.pass1);

                var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: urlencoded,
                    redirect: 'follow',
                credentials: 'include'
                };

                var response = await fetch("/api/user/registration", requestOptions);
                if (response.ok) {
                    var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    var myHeaders2 = new Headers();
                    myHeaders2.append("Content-Type", "application/x-www-form-urlencoded");
                    myHeaders2.append("X-CSRF-TOKEN", token);

                    var urlencoded2 = new URLSearchParams();

                    var requestOptions2 = {
                        method: 'POST',
                        headers: myHeaders2,
                        body: urlencoded2,
                        redirect: 'follow',
                credentials: 'include'
                    };

                    var response2 = await fetch("logout", requestOptions2);
                    window.location.href = 'login';
                }
                else {
                    this.$refs.message.modal.show();
                }
            }
        }
    },
    mounted() {
        this.verify();
    }
}
</script>

<style scoped>
.info {
    text-align: center;
    color: var(--standart-gray);
    margin-bottom: 14px;
}
.login-window {
    height: 670px;
}
</style>
