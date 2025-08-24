<template>
    <Head>
        <title>Tabel Alternatif - SPK SAW</title>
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
                            <li class="breadcrumb-item pe-3 text-muted">Tabel Alternatif</li>
                        </ol>
                        <div class="page-heading">
                            <h1 class="mb-0">Tabel Alternatif</h1>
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
                                <h3 class="mb-0">Rentang Nilai Kriteria terhadap Alternatif</h3>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table id="kt_datatable_horizontal_scroll"
                                        class="table align-middle table-row-bordered fs-5 gy-5 border-bottom border-gray-300 mb-0">
                                        <thead>
                                            <tr class="text-start text-gray-600 fw-bold fs-7 text-uppercase gs-0">
                                                <th class="w-20px ps-6 pe-5 bg-secondary" style="letter-spacing: 0.04em;">#</th>
                                                <th class="bg-secondary min-w-300px" style="letter-spacing: 0.04em;">Kriteria</th>
                                                <th class="bg-secondary min-w-125px" style="letter-spacing: 0.04em;">Peternakan Ayam Petelur</th>
                                                <th class="bg-secondary min-w-125px" style="letter-spacing: 0.04em;">Peternakan Ayam Potong</th>
                                                <th class="bg-secondary min-w-125px" style="letter-spacing: 0.04em;">Peternakan Ikan Lele</th>
                                                <th class="bg-secondary min-w-125px" style="letter-spacing: 0.04em;">Peternakan Ikan Nila</th>
                                                <th class="bg-secondary min-w-125px pe-6" style="letter-spacing: 0.04em;">Peternakan Itik</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fw-semibold text-gray-600">
                                            <tr>
                                                <td class="ps-6">1</td>
                                                <td class="text-dark fw-bold">Modal Awal (Rp)</td>
                                                <td>50-70jt</td>
                                                <td>30-60jt</td>
                                                <td>7-15jt</td>
                                                <td>10-18jt</td>
                                                <td class="pe-6">6-12jt</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-6">2</td>
                                                <td class="text-dark fw-bold">Kebutuhan Lahan (m2)</td>
                                                <td>50-80</td>
                                                <td>40-60</td>
                                                <td>20-40</td>
                                                <td>30-55</td>
                                                <td class="pe-6">20-35</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-6">3</td>
                                                <td class="text-dark fw-bold">Harga Lahan (Rp/m2)</td>
                                                <td>2-3jt</td>
                                                <td>1-2jt</td>
                                                <td>1-2jt</td>
                                                <td>1-2jt</td>
                                                <td class="pe-6">1-2jt</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-6">4</td>
                                                <td class="text-dark fw-bold" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-inverse" data-bs-placement="top" title="1=Kurang, 5=Baik">Dukungan Pasar
                                                    (Skala 1-5)</td>
                                                <td>4-5</td>
                                                <td>3-4</td>
                                                <td>3-5</td>
                                                <td>2-3</td>
                                                <td class="pe-6">2-3</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-6">5</td>
                                                <td class="text-dark fw-bold" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-inverse" data-bs-placement="top" title="1=Sulit, 5=Mudah">Kemudahan
                                                    Operasional (Skala 1-5)</td>
                                                <td>3-4</td>
                                                <td>4-5</td>
                                                <td>4-5</td>
                                                <td>3-4</td>
                                                <td class="pe-6">4-5</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-6">6</td>
                                                <td class="text-dark fw-bold">Waktu Balik Modal (Bulan)</td>
                                                <td>10-14</td>
                                                <td>8-11</td>
                                                <td>6-9</td>
                                                <td>7-10</td>
                                                <td class="pe-6">9-12</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-6">7</td>
                                                <td class="text-dark fw-bold">Kapasitas Produksi (Unit/tahun)</td>
                                                <td>600-1.000</td>
                                                <td>400-800</td>
                                                <td>300-700</td>
                                                <td>400-800</td>
                                                <td class="pe-6">100-500</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-6">8</td>
                                                <td class="text-dark fw-bold">Potensi Keuntungan (Rp/tahun)</td>
                                                <td>15-25jt</td>
                                                <td>10-22jt</td>
                                                <td>9-18jt</td>
                                                <td>8-17jt</td>
                                                <td class="pe-6">7-15jt</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-6">9</td>
                                                <td class="text-dark fw-bold">Jarak dari Perumahan (Meter)</td>
                                                <td>500-600</td>
                                                <td>300-400</td>
                                                <td>50-100</td>
                                                <td>40-90</td>
                                                <td class="pe-6">150-200</td>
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
    } from '@inertiajs/vue3';

    export default {
        layout: LayoutUser,

        components: {
            Head,
            Link,
        },

    }
</script>
<style>
</style>