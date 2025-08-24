<template>
    <Head>
        <title>Beranda - SPK SAW</title>
    </Head>

    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_content" class="app-content flex-column-fluid py-7 py-lg-10">
                <div id="kt_app_content_container" class="app-container container-xxl px-0">
                    
                    <!-- Heading -->
                    <div class="mb-10">
                        <h1 class="fw-bold fs-2hx text-dark mb-3">Selamat Datang di Sistem Pendukung Keputusan Pemilihan Jenis Bisnis Investasi Menggunakan Metode Simple Addetive Weighting (SAW)</h1>
                        <p class="text-gray-600 fs-4">Sistem ini membantu Anda membandingkan berbagai jenis peternakan berdasarkan kriteria investasi yang relevan.</p>
                        <hr>
                      </div>

                    <!-- Section: Jenis Peternakan -->
                    <div class="mb-10">
                        <h1 class="fs-1 fw-bold text-dark mb-6">Jenis Peternakan</h1>
                        <div class="row g-4">
                            <div v-for="(item, index) in peternakanList" :key="index" class="col-md-4">
                                <div class="card border border-gray-300 h-100">
                                    <div class="card-body">
                                        <h3 class="text-dark fw-bold mb-3">{{ item.nama }}</h3>
                                        <p class="text-gray-600 fs-5 mb-0">{{ item.deskripsi }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section: Kriteria Investasi -->
                    <div>
                        <h1 class="fs-1 fw-bold text-dark mb-6">Kriteria Investasi</h1>
                        <div class="row g-4">
                            <div v-for="(kriteria, index) in kriteriaList" :key="index" class="col-md-4">
                                <div class="card border border-gray-300 h-100">
                                    <div class="card-body">
                                        <h3 class="text-dark fw-bold mb-3">{{ kriteria.nama }}</h3>
                                        <p class="text-gray-600 fs-5 mb-0">{{ kriteria.deskripsi }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutUser from '../../../Layouts/User.vue';
import { Head, Link } from '@inertiajs/vue3';

export default {
    layout: LayoutUser,

    components: {
        Head,
        Link,
    },

    data() {
        return {
            peternakanList: [
                {
                    nama: 'Peternakan Ayam Petelur 🐔',
                    deskripsi: 'Fokus pada produksi telur ayam untuk kebutuhan konsumsi harian.'
                },
                {
                    nama: 'Peternakan Ayam Potong 🐥',
                    deskripsi: 'Menghasilkan daging ayam siap konsumsi dengan siklus panen cepat.'
                },
                {
                    nama: 'Peternakan Ikan Lele 🐟',
                    deskripsi: 'Budidaya ikan lele yang mudah dikelola dan cepat masa panennya.'
                },
                {
                    nama: 'Peternakan Ikan Nila 🐠',
                    deskripsi: 'Ikan konsumsi bernilai gizi tinggi dengan pangsa pasar luas.'
                },
                {
                    nama: 'Peternakan Itik 🦆',
                    deskripsi: 'Menghasilkan telur asin dan daging itik dengan nilai jual tinggi.'
                },
            ],
            kriteriaList: [
                {
                    nama: 'Modal Awal 💸',
                    deskripsi: 'Estimasi dana yang dibutuhkan untuk memulai usaha peternakan.'
                },
                {
                    nama: 'Kebutuhan Lahan 📏',
                    deskripsi: 'Luas lahan yang dibutuhkan untuk aktivitas budidaya.'
                },
                {
                    nama: 'Harga Lahan 🏷️',
                    deskripsi: 'Biaya per meter persegi lahan di area yang ditargetkan.'
                },
                {
                    nama: 'Dukungan Pasar 🛒',
                    deskripsi: 'Tingkat permintaan dan ketersediaan pasar untuk produk ternak.'
                },
                {
                    nama: 'Kemudahan Operasional ⚙️',
                    deskripsi: 'Kemudahan dalam pengelolaan harian, teknis, dan SDM.'
                },
                {
                    nama: 'Waktu Balik Modal ⏳',
                    deskripsi: 'Durasi waktu hingga modal awal dapat kembali.'
                },
                {
                    nama: 'Kapasitas Produksi 📦',
                    deskripsi: 'Jumlah produksi dalam periode tertentu, misalnya per tahun.'
                },
                {
                    nama: 'Potensi Keuntungan 📈',
                    deskripsi: 'Estimasi pendapatan bersih dari hasil usaha peternakan.'
                },
                {
                    nama: 'Jarak dari Perumahan 🏡',
                    deskripsi: 'Tingkat kenyamanan lingkungan terhadap keberadaan peternakan.'
                },
            ]
        };
    }
};
</script>

<style scoped>
/* Tambahan gaya jika perlu */
</style>
