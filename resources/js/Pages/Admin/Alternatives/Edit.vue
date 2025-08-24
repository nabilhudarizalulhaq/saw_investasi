<template>

    <Head>
        <title>Edit Alternatif - SPK SAW</title>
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
                                <Link href="/admin/alternatives" class="btn-link-myprimary fw-bold pe-3">Alternatif</Link>
                            </li>
                            <li class="breadcrumb-item pe-3 text-muted">Edit Alternatif</li>
                        </ol>
                        <div class="page-heading">
                            <h1 class="mb-0">Edit Alternatif</h1>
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
                                <h3 class="mb-0">Detail Alternatif</h3>
                            </div>
                            <div class="card-body p-7">
                                <div class="mb-5 fv-row">
                                    <label class="required form-label fs-6">Nama Alternatif</label>
                                    <input class="form-control fs-5"
                                        placeholder="Masukkan nama alternatif disini..." v-model="form.name"
                                        :class="{ 'is-invalid': errors.name }" />
                                    <div v-if="errors.name" class="text-mydanger mt-2">
                                        {{ errors . name }}
                                    </div>
                                </div>
                                <div class="fv-row">
                                    <label class="required form-label fs-6">Deskripsi</label>
                                    <textarea class="form-control fs-5" data-kt-autosize="true" rows="3"
                                        placeholder="Masukkan deskripsi disini..." v-model="form.description"
                                        :class="{ 'is-invalid': errors.description }"></textarea>
                                    <div v-if="errors.description" class="text-mydanger mt-2">
                                        {{ errors . description }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-7">
                            <Link href="/admin/alternatives" type="button" class="btn btn-sm btn-mylight fs-5 me-3">Batal</Link>
                            <button type="submit" id="submit_button"
                                class="btn btn-sm btn-myprimary fs-5">
                                <span class="indicator-label">
                                    Edit Alternatif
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
            alternative: Object
        },

        setup(props) {
            const form = reactive({
                name: props.alternative.name,
                description: props.alternative.description,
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

                router.put(`/admin/alternatives/${props.alternative.id}`, {
                    name: form.name,
                    description: form.description,
                }, {
                    onSuccess: () => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data Alternatif Berhasil Diedit!',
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
