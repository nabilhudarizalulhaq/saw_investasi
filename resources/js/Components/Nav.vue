<template>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm border-bottom border-secondary-subtle"
        id="mainNav">
        <div class="container px-4">
            <Link class="navbar-brand fw-extrabold" href="/society/home">SPK SAW</Link>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu
                <i class="bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto me-4 my-3 my-lg-0">
                    <li class="nav-item">
                        <Link class="nav-link me-lg-3 fw-bold" :class="{ 'active': $page.url === '/society/home' }"
                            href="/society/home">Penginputan</Link>
                    </li>
                    <li class="nav-item">
                        <Link class="nav-link me-lg-3 fw-bold" :class="{ 'active': $page.url.startsWith('/society/result') }"
                            href="/society/result">Perangkingan</Link>
                    </li>
                </ul>
                <Link class="btn btn-danger rounded-pill px-3 mb-2 mb-lg-0" href="/logout" method="POST" as="button">
                    <span class="d-flex align-items-center">
                        <i class="bi bi-box-arrow-left me-2"></i>
                        Keluar
                    </span>
                </Link>
            </div>
        </div>
    </nav>
</template>

<script>
    import {
        Link
    } from '@inertiajs/vue3';

    export default {

        components: {
            Link,
        }
    }
</script>

<style>

</style>
