<template>

    <Head>
        <title>Login - SPK SAW</title>
    </Head>

    <form @submit.prevent="submit" class="form w-100" id="kt_sign_in_form">
        <div class="text-center mb-11">
            <h1 class="text-dark fs-2hx fw-bolder mb-4">Hai Peternak 👋</h1>
            <div class="text-gray-600 fw-semibold fs-3">Sistem pendukung keputusan pemilihan jenis bisnis investasi menggunakan metode Simple Addetive Weighting (SAW)</div>
        </div>
        <div class="fv-row mb-4">
            <input type="email" placeholder="Alamat Email" name="email" autocomplete="off" v-model="form.email"
                class="form-control fs-5" :class="{ 'is-invalid': $page.props.session.error }" />
            <div v-if="errors.email" class="text-danger mt-2">
                {{ errors . email }}
            </div>
            <div v-if="errors.message" class="text-danger mt-2">
                {{ errors . message }}
            </div>
            <div v-if="$page.props.session.error" class="text-danger mt-2">
                {{ $page.props.session.error }}
            </div>
        </div>
        <div class="fv-row mb-7">
            <input type="password" placeholder="Kata Sandi" name="password" autocomplete="off" v-model="form.password"
                class="form-control fs-5" :class="{ 'is-invalid': errors.password }" />
            <div v-if="errors.password" class="text-danger mt-2">
                {{ errors . password }}
            </div>
        </div>
        <div class="d-grid mb-10">
            <button type="submit" id="kt_sign_in_submit" class="btn btn-md btn-myprimary fs-5">
                <span class="indicator-label">Masuk</span>
                <span class="indicator-progress">Mohon tunggu...
                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
            </button>
        </div>
        <div class="text-gray-500 text-center fw-semibold fs-5">Belum memiliki akun?
            <Link href="/societies/register" class="btn-link-myprimary">Daftar</Link>
        </div>
    </form>
</template>

<script>
    import LayoutAuth from '../../../Layouts/Auth.vue';
    import {
        Head,
        Link,
        router
    } from '@inertiajs/vue3';
    import {
        reactive
    } from 'vue';

    export default {
        layout: LayoutAuth,

        components: {
            Head,
            Link
        },

        props: {
            errors: Object,
        },

        setup() {
            const form = reactive({
                email: '',
                password: '',
            });

            const submit = () => {
                const submitBtn = document.querySelector('#kt_sign_in_submit');
                if (submitBtn) {
                    submitBtn.setAttribute('data-kt-indicator', 'on');
                    submitBtn.setAttribute('disabled', true);
                }

                router.post('/societies/login', {
                    email: form.email,
                    password: form.password,
                }, {
                    onFinish: () => {
                        if (submitBtn) {
                            submitBtn.removeAttribute('data-kt-indicator');
                            submitBtn.removeAttribute('disabled');
                        }
                    }
                });
            }

            return {
                form,
                submit,
            };

        }

    }
</script>
