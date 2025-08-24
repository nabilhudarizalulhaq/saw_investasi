<template>
    <Head>
        <title>Perangkingan - SPK SAW</title>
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
                            <li class="breadcrumb-item pe-3 text-muted">Jenis Investasi</li>
                        </ol>
                        <div class="page-heading">
                            <h1 class="mb-0">Jenis Investasi</h1>
                        </div>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl px-0">
                    <form @submit.prevent="submit">
                        <div class="card border border-gray-300">
                            <div class="card-header p-6 d-flex flex-wrap flex-row align-items-center m-0 border-bottom border-gray-300"
                                style="min-height: unset;">
                                <h3 class="mb-0 d-flex flex-grow-1">Rekomendasi Jenis Investasi</h3>
                                <div class="card-toolbar btn-print m-0">
                                    <a href="#" type="button" 
                                        onclick="window.print(); return false;"
                                        class="d-flex align-items-center justify-content-center align-items-center btn btn-sm btn-myprimary fs-5 w-100">
                                        <i class="fs-4 ri-printer-line me-1"></i>
                                        Print
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table id="kt_datatable_horizontal_scroll"
                                        class="table align-middle table-row-bordered fs-5 gy-5 border-bottom border-gray-300 mb-0">
                                        <thead>
                                            <tr class="text-start text-gray-600 fw-bold fs-7 text-uppercase gs-0">
                                                <th class="w-20px ps-6 pe-5 bg-secondary" style="letter-spacing: 0.04em;">#</th>
                                                <th class="bg-secondary min-w-250px" style="letter-spacing: 0.04em;">Investasi</th>
                                                <th class="bg-secondary min-w-100px" style="letter-spacing: 0.04em;">Skor</th>
                                                <th v-for="criteria in criterias" :key="criteria" class="bg-secondary min-w-125px" style="letter-spacing: 0.04em;">{{ criteria }}</th>
                                                <th class="bg-secondary pe-6 min-w-75px undisplay-print" style="letter-spacing: 0.04em;"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="fw-semibold text-gray-600">
                                            <tr v-for="(item, index) in scores" :key="index">
                                                <td class="ps-6">{{ index + 1 }}</td>
                                                <td class="text-dark fw-bold">{{ item . alternative }}</td>
                                                <td class="text-myprimary fw-bold">{{ item . score }}</td>
                                                <td v-for="criteria in criterias" :key="criteria">
                                                    {{ item . inputs[criteria] }}</td>
                                                <td class="text-end pe-6 undisplay-print">
                                                    <button @click.prevent="destroy(item.session_code)"
                                                        class="btn btn-sm btn-icon btn-mydanger">
                                                        <i class="ri-delete-bin-fill fs-3"></i></button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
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
    import Swal from 'sweetalert2';

    export default {
        layout: LayoutUser,

        components: {
            Head,
            Link,
        },

        props: {
            scores: Array,
            criterias: Array
        },

        setup() {
            const destroy = (sessionCode) => {
                Swal.fire({
                        icon: 'warning',
                        title: 'Apakah Anda yakin?',
                        text: "Anda tidak akan dapat mengembalikan ini",
                        showCancelButton: true,
                        confirmButtonText: "Hapus",
                        cancelButtonText: "Batal",
                        customClass: {
                            popup: 'swal-custom-icon',
                            confirmButton: "btn btn-sm btn-myprimary",
                            cancelButton: "btn btn-sm btn-mydanger"
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            router.delete(`/society/result/${sessionCode}`, {
                                onSuccess: () => {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Dihapus!',
                                        text: 'Data SAW Berhasil Dihapus!',
                                        timer: 2000,
                                        timerProgressBar: true,
                                        showConfirmButton: false,
                                        customClass: {
                                            popup: 'swal-custom-icon',
                                        }
                                    });
                                }
                            });
                        }
                    })
            }

            return {
                destroy,
            }
        }
    }
</script>
<style>
@media print {
    @page {
        size: landscape;
        margin: 16pt;
    }

    #kt_app_header {
        display: none;
    }

    .table {
        width: 100%;
        page-break-inside: auto;
        table-layout: fixed;
    }

    table th, table td {
        word-wrap: break-word;
    }

    body {
        font-size: 6pt !important;
    }

    .page-title, .app-toolbar {
        display: none;
    }

    .table-responsive {
        padding: 0 !important;
    }

    .undisplay-print,
    .btn-print {
        display: none !important;
    }
}

</style>