<template>

    <Head>
        <title>Edit Masyarakat • SPK SAW</title>
    </Head>
    <div class="container-fluid my-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card border">
                    <div class="card-body">
                        <p class="lead fw-bold mt-1">Edit Masyarakat</p>
                        <hr>
                        <form @submit.prevent="submit" class="mt-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="mb-1">Nama Masyarakat</label>
                                        <input type="text" class="form-control"
                                            placeholder="Masukkan nama masyarakat disini..." v-model="form.name">
                                        <div v-if="errors.name" class="alert alert-danger mt-1">
                                            {{ errors . name }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6 pe-md-2 pe-xl-2">
                                    <label class="mb-1">Jenis Kelamin</label>
                                    <select class="form-select form-control" v-model="form.gender">
                                        <option disabled value="">Pilih jenis kelamin disini...</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                    <div v-if="errors.gender" class="alert alert-danger mt-1">
                                        {{ errors . gender }}
                                    </div>
                                </div>
                                <div class="col-md-6 ps-md-2 ps-xl-2">
                                    <label class="mb-1">Nomor Telepon</label>
                                    <input type="number" class="form-control"
                                        placeholder="Masukkan nomor telepon disini..." v-model="form.phone_number">
                                    <div v-if="errors.phone_number" class="alert alert-danger mt-1">
                                        {{ errors . phone_number }}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="mb-1">Alamat</label>
                                        <textarea class="form-control" rows="3" v-model="form.address"
                                            placeholder="Masukkan alamat disini..."></textarea>
                                        <div v-if="errors.address" class="alert alert-danger mt-1">
                                            {{ errors . address }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="mb-1">Email</label>
                                        <input type="email" class="form-control"
                                            placeholder="Masukkan email disini..." v-model="form.email">
                                        <div v-if="errors.email" class="alert alert-danger mt-1">
                                            {{ errors . email }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 ps-md-2 ps-xl-2">
                                    <label class="mb-1">Password</label>
                                    <input type="password" class="form-control"
                                        placeholder="Masukkan password disini..." v-model="form.password">
                                    <div v-if="errors.password" class="alert alert-danger mt-1">
                                        {{ errors . password }}
                                    </div>
                                </div>
                                <div class="col-md-6 ps-md-2 ps-xl-2">
                                    <label class="mb-1">Konfirmasi Password</label>
                                    <input type="password" class="form-control"
                                        placeholder="Masukkan konfirmasi password disini..." v-model="form.password_confirmation">
                                    <div v-if="errors.password_confirmation" class="alert alert-danger mt-1">
                                        {{ errors . password_confirmation }}
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <button type="submit" class="w-100 rounded-pill btn btn-md btn-primary">Simpan</button>
                        </form>
                    </div>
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
            Link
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
                            title: 'Berhasil!',
                            text: 'Data Masyarakat Berhasil Diedit',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    },
                });
            };


            return {
                form,
                submit,
            };

        }

    }
</script>

<style>

</style>
