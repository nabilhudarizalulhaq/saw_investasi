<template>

    <Head>
        <title>Edit Kriteria - SPK SAW</title>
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
                                <Link href="/admin/criterias" class="btn-link-myprimary fw-bold pe-3">Kriteria</Link>
                            </li>
                            <li class="breadcrumb-item pe-3 text-muted">Edit Kriteria</li>
                        </ol>
                        <div class="page-heading">
                            <h1 class="mb-0">Edit Kriteria</h1>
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
                                <h3 class="mb-0">Detail Kriteria</h3>
                            </div>
                            <div class="card-body p-7">
                                <div class="mb-5 fv-row">
                                    <label class="required form-label fs-6">Nama Kriteria</label>
                                    <input class="form-control fs-5" 
                                        placeholder="Masukkan nama kriteria disini..." v-model="form.name"
                                        :class="{ 'is-invalid': errors.name }" />
                                    <div v-if="errors.name" class="text-mydanger mt-2">
                                        {{ errors . name }}
                                    </div>
                                </div>
                                <div class="row g-6">
                                    <div class="fv-row col-6">
                                        <label class="required form-label fs-6">Tipe</label>
                                        <select class="form-select fs-5" v-model="form.type"
                                            :class="{ 'is-invalid': errors.type }">
                                            <option value="benefit">Benefit</option>
                                            <option value="cost">Cost</option>
                                        </select>
                                        <div v-if="errors.type" class="text-mydanger mt-2">
                                            {{ errors . type }}
                                        </div>
                                    </div>

                                    <div class="fv-row col-6">
                                        <label class="required form-label fs-6">Bobot</label>
                                        <input type="number" step="any" class="form-control fs-5"
                                            placeholder="Masukkan bobot disini..." v-model="form.weight"
                                            :class="{ 'is-invalid': errors.weight }" />
                                        <div v-if="errors.weight" class="text-mydanger mt-2">
                                            {{ errors . weight }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-7">
                            <Link href="/admin/criterias" type="button" class="btn btn-sm btn-mylight fs-5 me-3">Batal</Link>
                            <button type="submit" id="submit_button"
                                class="btn btn-sm btn-myprimary fs-5">
                                <span class="indicator-label">
                                    Edit Kriteria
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
            criteria: Object
        },

        setup(props) {
            const form = reactive({
                name: props.criteria.name,
                type: props.criteria.type,
                weight: props.criteria.weight,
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

                router.put(`/admin/criterias/${props.criteria.id}`, {
                    name: form.name,
                    type: form.type,
                    weight: parseFloat(form.weight),
                }, {
                    onSuccess: () => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data Kriteria Berhasil Diedit!',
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
