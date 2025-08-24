<template>

    <Head>
        <title>Edit Masyarakat - SPK SAW</title>
    </Head>

    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-7 py-lg-8">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <ol class="breadcrumb text-muted fs-6 fw-semibold mb-3">
                            <li class="breadcrumb-item pe-3">
                                <Link href="/admin/home" class="btn-link-myprimary fw-bold pe-3">Beranda</Link>
                            </li>
                            <li class="breadcrumb-item pe-3">
                                <Link href="/admin/societies" class="btn-link-myprimary fw-bold pe-3">Masyarakat</Link>
                            </li>
                            <li class="breadcrumb-item pe-3 text-muted">Edit Masyarakat</li>
                        </ol>
                        <div class="page-heading">
                            <h1 class="mb-0">Edit Masyarakat</h1>
                        </div>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl px-0">
                    <form @submit.prevent="submit">
                        <div class="card border border-gray-300">
                            <div class="card-header p-7 d-flex flex-column m-0 border-bottom border-gray-300"
                                style="min-height: unset;">
                                <h3 class="mb-0">Detail Masyarakat</h3>
                            </div>
                            <div class="card-body p-7">
                                <div class="mb-5 fv-row">
                                    <label class="required form-label fs-6">Nama Masyarakat</label>
                                    <input class="form-control fs-5"
                                        placeholder="Masukkan nama masyarakat disini..." v-model="form.name"
                                        :class="{ 'is-invalid': errors.name }" />
                                    <div v-if="errors.name" class="text-mydanger mt-2">
                                        {{ errors . name }}
                                    </div>
                                </div>
                                <div class="mb-5 row g-6">
                                    <div class="fv-row col-6">
                                        <label class="required form-label fs-6">Jenis Kelamin</label>
                                        <select class="form-select fs-5" v-model="form.gender"
                                            :class="{ 'is-invalid': errors.gender }">
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                        <div v-if="errors.gender" class="text-mydanger mt-2">
                                            {{ errors . gender }}
                                        </div>
                                    </div>
                                    <div class="fv-row col-6">
                                        <label class="form-label fs-6">Nomor Telepon</label>
                                        <input type="number" class="form-control fs-5"
                                            placeholder="Masukkan nomor telepon disini..." v-model="form.phone_number"
                                            :class="{ 'is-invalid': errors.phone_number }" />
                                        <div v-if="errors.phone_number" class="text-mydanger mt-2">
                                            {{ errors . phone_number }}
                                        </div>
                                    </div>
                                </div>
                                <div class="fv-row">
                                    <label class="form-label fs-6">Alamat</label>
                                    <textarea class="form-control fs-5" data-kt-autosize="true" rows="3"
                                        placeholder="Masukkan alamat disini..." v-model="form.address"
                                        :class="{ 'is-invalid': errors.address }"></textarea>
                                    <div v-if="errors.address" class="text-mydanger mt-2">
                                        {{ errors . address }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card border border-gray-300 mt-6">
                            <div class="card-header p-7 d-flex flex-column m-0 border-bottom border-gray-300"
                                style="min-height: unset;">
                                <h3 class="mb-0">Kredensial Akun</h3>
                            </div>
                            <div class="card-body p-7">
                                <div class="mb-5 fv-row">
                                    <label class="required form-label fs-6">Email</label>
                                    <input type="email" class="form-control fs-5"
                                        placeholder="Masukkan email disini..." v-model="form.email"
                                        :class="{ 'is-invalid': errors.email }" />
                                    <div v-if="errors.email" class="text-mydanger mt-2">
                                        {{ errors . email }}
                                    </div>
                                </div>
                                <div class="mb-5 fv-row">
                                    <label class="required form-label fs-6">Password</label>
                                    <input type="password" class="form-control fs-5"
                                        placeholder="Masukkan password disini..." v-model="form.password"
                                        :class="{ 'is-invalid': errors.password }" />
                                    <div v-if="errors.password" class="text-mydanger mt-2">
                                        {{ errors . password }}
                                    </div>
                                </div>
                                <div class="fv-row">
                                    <label class="required form-label fs-6">Konfirmasi Password</label>
                                    <input type="password" class="form-control fs-5"
                                        placeholder="Masukkan konfirmasi password disini..." v-model="form.password_confirmation"
                                        :class="{ 'is-invalid': errors.password_confirmation }" />
                                    <div v-if="errors.password_confirmation" class="text-mydanger mt-2">
                                        {{ errors . password_confirmation }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-7">
                            <Link href="/admin/societies" type="button" class="btn btn-sm btn-mylight fs-5 me-3">Batal</Link>
                            <button type="submit" id="submit_button"
                                class="btn btn-sm btn-myprimary fs-5">
                                <span class="indicator-label">
                                    Edit Masyarakat
                                </span>
                                <span class="indicator-progress">
                                    Mohon Tunggu... <span
                                        class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import LayoutAdmin from '../../../Layouts/Admin.vue';
    import {
        Head,
        Link,
        router
    } from '@inertiajs/vue3';
    import {
        reactive
    } from 'vue';
    import Swal from 'sweetalert2';

    export default {
        layout: LayoutAdmin,

        components: {
            Head,
            Link,
        },

        props: {
            errors: Object,
            society: Object
        },

        setup(props) {
            const form = reactive({
                name: props.society.name,
                gender: props.society.gender,
                phone_number: props.society.phone_number,
                address: props.society.address,
                email: props.society.email,
                password: '',
                password_confirmation: '',
            });

            const submit = () => {
                const submitBtn = document.querySelector('#submit_button');
                if (submitBtn) {
                    submitBtn.setAttribute('data-kt-indicator', 'on');
                    submitBtn.setAttribute('disabled', true);
                }

                const cleanup = () => {
                    if (submitBtn) {
                        submitBtn.removeAttribute('data-kt-indicator');
                        submitBtn.removeAttribute('disabled');
                    }
                };

                router.put(`/admin/societies/${props.society.id}`, {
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
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data Masyarakat Berhasil Diedit!',
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            customClass: {
                                popup: 'swal-custom-icon',
                            }
                        });
                    },
                    onFinish: cleanup
                });
            }

            return {
                form,
                submit,
            };
        }
    }
</script>

<style>

</style>
