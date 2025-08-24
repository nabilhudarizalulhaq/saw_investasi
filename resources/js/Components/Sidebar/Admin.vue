<template>
    <div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
        data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px"
        data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
        <div class="app-sidebar-logo px-6 border-end border-gray-300" id="kt_app_sidebar_logo">
            <Link href="/admin/home">
                <img alt="Logo" src="/assets/media/logos/logo-spk-saw.png"
                    class="h-40px app-sidebar-logo-default theme-light-show" />
            </Link>
        </div>
        <div class="app-sidebar-menu overflow-hidden flex-column-fluid border-end border-gray-300">
            <div id="kt_app_sidebar_menu_wrapper"
                class="app-sidebar-wrapper d-flex flex-column justify-content-between gap-8 hover-scroll-overlay-y mt-5 mb-2"
                data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
                data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px"
                data-kt-scroll-save-state="true">
                <div class="menu menu-column menu-rounded menu-sub-indention px-4" id="#kt_app_sidebar_menu"
                    data-kt-menu="true" data-kt-menu-expand="false">
                    <div class="menu-item">
                        <Link class="menu-link menu-link-mysecondary"
                            :class="{ 'active': $page.url.startsWith('/admin/home') }" href="/admin/home">
                        <span class="menu-icon">
                            <i
                                :class="[$page.url.startsWith('/admin/home') ? 'ri-home-4-fill' : 'ri-home-4-line',
                                    'fs-2'
                                ]"></i>
                        </span>
                        <span
                            :class="[$page.url.startsWith('/admin/home') ? 'fw-bold' : 'fw-semibold', 'menu-title fs-5']">Beranda</span>
                        </Link>
                    </div>
                    <div class="menu-item pt-4">
                        <div class="menu-content py-1">
                            <span class="text-gray-500 fw-semibold text-uppercase fs-7" style="letter-spacing: 0.06em;">SPK SAW</span>
                        </div>
                    </div>
                    <div class="menu-item">
                        <Link class="menu-link menu-link-mysecondary"
                            :class="{ 'active': $page.url.startsWith('/admin/criterias') }" href="/admin/criterias">
                        <span class="menu-icon">
                            <i
                                :class="[$page.url.startsWith('/admin/criterias') ? 'ri-equalizer-fill' :
                                    'ri-equalizer-line', 'fs-2'
                                ]"></i>
                        </span>
                        <span
                            :class="[$page.url.startsWith('/admin/criterias') ? 'fw-bold' : 'fw-semibold', 'menu-title fs-5']">Kriteria</span>
                        </Link>
                    </div>
                    <div class="menu-item">
                        <Link class="menu-link menu-link-mysecondary"
                            :class="{ 'active': $page.url.startsWith('/admin/alternatives') }" href="/admin/alternatives">
                        <span class="menu-icon">
                            <i
                                :class="[$page.url.startsWith('/admin/alternatives') ? 'ri-shuffle-fill' :
                                    'ri-shuffle-line', 'fs-2'
                                ]"></i>
                        </span>
                        <span
                            :class="[$page.url.startsWith('/admin/alternatives') ? 'fw-bold' : 'fw-semibold', 'menu-title fs-5']">Alternatif</span>
                        </Link>
                    </div>
                    <div class="menu-item pt-4">
                        <div class="menu-content py-1">
                            <span class="text-gray-500 fw-semibold text-uppercase fs-7" style="letter-spacing: 0.06em;">Akun</span>
                        </div>
                    </div>
                    <div class="menu-item">
                        <Link class="menu-link menu-link-mysecondary"
                            :class="{ 'active': $page.url.startsWith('/admin/societies') }" href="/admin/societies">
                        <span class="menu-icon">
                            <i
                                :class="[$page.url.startsWith('/admin/societies') ? 'ri-team-fill' :
                                    'ri-team-line', 'fs-2'
                                ]"></i>
                        </span>
                        <span
                            :class="[$page.url.startsWith('/admin/societies') ? 'fw-bold' : 'fw-semibold', 'menu-title fs-5']">Masyarakat</span>
                        </Link>
                    </div>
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
