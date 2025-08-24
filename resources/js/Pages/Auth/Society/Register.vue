<template>

    <Head>
        <title>Daftar - SPK SAW</title>
    </Head>

    <div class="stepper stepper-pills" id="kt_stepper_example_basic">
        <div class="stepper-nav flex-center flex-wrap mb-10">
            <div class="stepper-item mx-6 my-3 current" data-kt-stepper-element="nav">
                <div class="stepper-wrapper d-flex align-items-center">
                    <div class="stepper-icon w-40px h-40px">
                        <i class="stepper-check bi bi-check-lg fs-2"></i>
                        <span class="stepper-number">1</span>
                    </div>
                    <div class="stepper-label">
                        <p class="stepper-desc mb-1">Langkah 1</p>
                        <h3 class="stepper-title m-0">Informasi Pribadi</h3>
                    </div>
                </div>
            </div>
            <div class="stepper-item mx-6 my-3" data-kt-stepper-element="nav">
                <div class="stepper-wrapper d-flex align-items-center">
                    <div class="stepper-icon w-40px h-40px">
                        <i class="stepper-check bi bi-check-lg fs-2"></i>
                        <span class="stepper-number">2</span>
                    </div>
                    <div class="stepper-label">
                        <p class="stepper-desc mb-1">Langkah 2</p>
                        <h3 class="stepper-title m-0">Kredensial Akun</h3>
                    </div>
                </div>
            </div>
        </div>

        <form @submit.prevent="submit" class="form w-100" id="kt_stepper_example_basic_form">
            <div class="mb-7">
                <div class="flex-column current" data-kt-stepper-element="content">
                    <div class="fv-row mb-5">
                        <label class="required form-label fs-6">Nama Lengkap</label>
                        <input type="text" placeholder="Masukkan nama disini..." required v-model="form.name"
                            class="form-control fs-5" :class="{ 'is-invalid': errors.name }"/>
                        <div v-if="errors.name" class="text-danger mt-2">
                            {{ errors.name }}
                        </div>
                    </div>
                    <div class="fv-row mb-5">
                        <label class="required form-label fs-6">Jenis Kelamin</label>
                        <select class="form-select fs-5" required v-model="form.gender"
                            :class="{ 'is-invalid': errors.gender }">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                        <div v-if="errors.gender" class="text-danger mt-2">
                            {{ errors.gender }}
                        </div>
                    </div>
                    <div class="fv-row mb-5">
                        <label class="form-label fs-6">Alamat Lengkap</label>
                        <textarea type="text" rows="3" placeholder="Masukkan alamat disini..." v-model="form.address"
                            class="form-control fs-5"></textarea>
                        <div v-if="errors.address" class="text-danger mt-2">
                            {{ errors.address }}
                        </div>
                    </div>
                    <div class="fv-row">
                        <label class="form-label fs-6">Nomor Telepon</label>
                        <div class="input-group fs-5">
                            <span class="input-group-text" id="basic-addon1">+62</span>
                            <input type="text" class="form-control fs-5" aria-describedby="basic-addon1" 
                                placeholder="Masukkan nomor telepon disini..." v-model="form.phone_number"/>
                        </div>
                    </div>
                </div>
                <!-- Step 2 -->
                <div class="flex-column" data-kt-stepper-element="content">
                    <div class="fv-row mb-5">
                        <label class="required form-label fs-6">Alamat Email</label>
                        <input type="email" class="form-control fs-5" v-model="form.email"
                            required placeholder="Masukkan alamat email disini..."
                            :class="{ 'is-invalid': errors.email }" />
                        <div v-if="errors.email" class="text-danger mt-2">
                            {{ errors.email }}
                        </div>
                    </div>
                    <div class="fv-row mb-5">
                        <label class="required form-label fs-6">Kata Sandi</label>
                        <input type="password" class="form-control fs-5" v-model="form.password"
                            placeholder="Masukkan kata sandi disini..."
                            :class="{ 'is-invalid': errors.password }" />
                        <div v-if="errors.password" class="text-danger mt-2">
                            {{ errors.password }}
                        </div>
                    </div>
                    <div class="fv-row">
                        <label class="required form-label fs-6">Konfirmasi Kata Sandi</label>
                        <input type="password" class="form-control fs-5" v-model="form.password_confirmation"
                            placeholder="Masukkan konfirmasi kata sandi disini..." />
                    </div>
                </div>
            </div>

            <!-- Stepper buttons -->
            <div class="d-flex w-100 gap-3">
                <button type="button" class="btn btn-mylight" data-kt-stepper-action="previous">
                    Kembali
                </button>
                <div class="w-100">
                    <button type="submit" id="kt_sign_up_button" class="btn btn-myprimary w-100" 
                        :disabled="!isStepOneValid" data-kt-stepper-action="submit">
                        <span class="indicator-label">
                            Daftar
                        </span>
                        <span class="indicator-progress">
                            Mohon Tunggu... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                    <button type="button" class="btn btn-myprimary w-100" data-kt-stepper-action="next"
                        :disabled="!isStepOneValid">
                        Selanjutnya
                    </button>
                </div>
            </div>
            <div class="mt-10 text-gray-500 text-center fw-semibold fs-5">Sudah memiliki akun?
                <Link href="/" class="btn-link-myprimary">Masuk</Link>
            </div>
        </form>
    </div>
</template>

<script>
    import LayoutAuth from '../../../Layouts/Auth.vue';
    import {
        Head,
        Link,
        router
    } from '@inertiajs/vue3';
    import { reactive, computed, onMounted } from 'vue';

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
                name: '',
                gender: '',
                phone_number: '',
                address: '',
                email: '',
                password: '',
                password_confirmation: '',
            });

            const isStepOneValid = computed(() => {
                return form.name && form.gender;
            });

            const submit = () => {
                const submitBtn = document.querySelector('#kt_sign_up_button');
                if (submitBtn) {
                    submitBtn.setAttribute('data-kt-indicator', 'on');
                    submitBtn.setAttribute('disabled', true);
                }

                router.post('/societies/register', {
                    name: form.name,
                    gender: form.gender,
                    phone_number: form.phone_number,
                    address: form.address,
                    email: form.email,
                    password: form.password,
                    password_confirmation: form.password_confirmation,
                }, {
                    onSuccess: () => {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Akun Berhasil Dibuat!',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 2000,
                            buttonsStyling: false,
                            customClass: {
                                popup: 'swal-custom-icon',
                            },
                        });
                        window.location.reload();
                    },
                    onFinish: () => {
                        if (submitBtn) {
                            submitBtn.removeAttribute('data-kt-indicator');
                            submitBtn.removeAttribute('disabled');
                        }
                    },
                });
            };

            onMounted(() => {
                const element = document.querySelector("#kt_stepper_example_basic");
                const stepper = new KTStepper(element);

                stepper.on("kt.stepper.next", function(stepper) {
                    stepper.goNext();
                });

                stepper.on("kt.stepper.previous", function(stepper) {
                    stepper.goPrevious();
                });
            });

            return {
                form,
                isStepOneValid,
                submit,
            };

        }

    }
</script>
