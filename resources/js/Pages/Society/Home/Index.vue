<template>

    <Head>
        <title>Penginputan - SPK SAW</title>
    </Head>
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-7 py-lg-8">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <ol class="breadcrumb text-muted fs-6 fw-semibold mb-3">
                            <li class="breadcrumb-item pe-3">
                                <Link href="/society/home" class="btn-link-myprimary fw-bold pe-3">Beranda</Link>
                            </li>
                            <li class="breadcrumb-item pe-3 text-muted">Penginputan</li>
                        </ol>
                        <div class="page-heading">
                            <h1 class="mb-0">Penginputan</h1>
                        </div>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl px-0">
                    <form @submit.prevent="submit">
                        <div class="card border border-gray-300">
                            <div class="card-header p-6 d-flex flex-column m-0 border-bottom border-gray-300"
                                style="min-height: unset;">
                                <h3 class="mb-0">Input Kriteria Peternakan</h3>
                            </div>
                            <div class="card-body p-6">
                                <div class="mb-5 fv-row" v-for="(criteria, index) in criterias" :key="index">
                                    <label class="required form-label fs-6">{{ criteria . name }}</label>
                                    <input type="number" required class="form-control fs-5"
                                        :placeholder="'Masukkan nilai kriteria disini...'"
                                        v-model.number="form[criteria.id]" />
                                </div>
                                <button type="submit" id="submit_button"
                                    class="w-100 btn btn-sm btn-myprimary fs-5 mt-2">
                                    <span class="indicator-label">
                                        Prediksi SAW
                                    </span>
                                    <span class="indicator-progress">
                                        Mohon Tunggu... <span
                                            class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import LayoutUser from '../../../Layouts/User.vue';
    import {
        Head,
        Link,
        router
    } from '@inertiajs/vue3';
    import {
        reactive
    } from 'vue'
    import Swal from 'sweetalert2';

    export default {
        layout: LayoutUser,

        components: {
            Head,
            Link,
        },

        props: {
            criterias: Array,
            alternatives: Array,
        },

        setup(props) {
            const form = reactive({})

            props.criterias.forEach((criteria) => {
                form[criteria.id] = ''
            })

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

                router.post('/society/predict', {
                    form
                }, {
                    onSuccess: () => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data SAW Berhasil Ditambah dan Dirangking',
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
            }
        },
    }
</script>

<style>

</style>
