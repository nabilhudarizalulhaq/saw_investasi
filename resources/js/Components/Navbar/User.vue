<template>
    <div id="kt_app_header" class="app-header bg-white">
        <div class="container-fluid d-flex align-items-stretch justify-content-between">
            <div class="d-flex align-items-center d-lg-none ms-n3 me-2" title="Show sidebar menu">
                <div class="btn btn-icon btn-myicon w-35px h-35px" id="kt_app_sidebar_mobile_toggle">
                    <i class="ri-menu-line fs-2"></i>
                </div>
            </div>
            <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
                <Link href="/society/home" class="d-lg-none">
                    <img alt="Logo" src="/assets/media/logos/logo-spk-saw.png" class="h-35px" />
                </Link>
            </div>
            <div class="d-flex align-items-center justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
                <div></div>
                <div class="app-navbar-item ms-1 ms-lg-3" v-if="$page.props.auth.society">
                    <Link href="/logout" method="POST" as="button"
                        class="px-5 btn btn-mydanger w-100 text-start">Keluar</Link>
                </div>
                <div class="d-flex gap-2" v-else>
                    <Link href="/" as="button"
                        class="px-5 btn btn-myprimary w-100 text-start">Masuk</Link>
                    <Link href="/societies/register" as="button"
                        class="px-5 btn btn-mydanger w-100 text-start">Daftar</Link>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import {
        Link
    } from '@inertiajs/vue3';

    export default {
        components: {
            Link,
        },
    }
</script>

<style>

</style>
