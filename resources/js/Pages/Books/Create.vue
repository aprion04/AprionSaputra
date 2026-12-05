<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const form = useForm({
    kode_buku: '', judul: '', pengarang: '',
    penerbit: '', tahun: '', stok: 0,
});

// ---------- Validasi realtime kode buku (tugas mandiri Pertemuan 10) ----------
// statusKode: '' (belum diperiksa), 'memeriksa', 'tersedia', 'terpakai', 'gagal'
const statusKode = ref('');

let timerKode = null;
let permintaanKode = null;

async function periksaKode() {
    if (permintaanKode) {
        permintaanKode.abort();
    }
    permintaanKode = new AbortController();
    statusKode.value = 'memeriksa';

    try {
        const respons = await axios.get(route('books.cek-kode'), {
            params: {
                kode_buku: form.kode_buku.trim(),
            },
            signal: permintaanKode.signal,
        });
        statusKode.value = respons.data.tersedia ? 'tersedia' : 'terpakai';
    } catch (error) {
        if (axios.isCancel(error)) {
            return;
        }
        statusKode.value = 'gagal';
    }
}

watch(() => form.kode_buku, (nilai) => {
    clearTimeout(timerKode);

    if (!nilai || nilai.trim() === '') {
        if (permintaanKode) {
            permintaanKode.abort();
        }
        statusKode.value = '';
        return;
    }

    timerKode = setTimeout(periksaKode, 500);
});

onBeforeUnmount(() => {
    clearTimeout(timerKode);
    if (permintaanKode) {
        permintaanKode.abort();
    }
});

function submit() {
    form.post(route('books.store'));
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-4">
            <h1 class="text-xl font-bold">Tambah Buku</h1>

            <!-- @submit.prevent mencegah form reload halaman, lalu menjalankan submit() -->
            <!-- space-y-3: jarak antar kelompok isian; setiap isian dibungkus div -->
            <form @submit.prevent="submit" class="mt-3 space-y-3">
                <div>
                    <!-- label class="block": label tampil sebagai baris sendiri, isian turun ke bawah -->
                    <label class="block">Kode Buku</label>
                    <input v-model="form.kode_buku" type="text">

                    <!-- Pesan hasil pemeriksaan realtime; hanya satu yang tampil -->
                    <div v-if="statusKode === 'memeriksa'" class="text-gray-500">
                        Memeriksa kode buku...
                    </div>
                    <div v-else-if="statusKode === 'tersedia'" class="text-green-700">
                        Kode buku ini tersedia.
                    </div>
                    <div v-else-if="statusKode === 'terpakai'" class="text-red-600">
                        Kode buku ini sudah terdaftar. Gunakan kode lain.
                    </div>
                    <div v-else-if="statusKode === 'gagal'" class="text-yellow-700">
                        Pemeriksaan otomatis gagal. Anda tetap dapat menyimpan; server akan memeriksa ulang.
                    </div>

                    <!-- Menampilkan pesan error dari validasi Laravel jika ada -->
                    <div v-if="form.errors.kode_buku" class="text-red-600">{{ form.errors.kode_buku }}</div>
                </div>

                <div>
                    <label class="block">Judul</label>
                    <input v-model="form.judul" type="text">
                    <div v-if="form.errors.judul" class="text-red-600">{{ form.errors.judul }}</div>
                </div>

                <div>
                    <label class="block">Pengarang</label>
                    <input v-model="form.pengarang" type="text">
                    <div v-if="form.errors.pengarang" class="text-red-600">{{ form.errors.pengarang }}</div>
                </div>

                <div>
                    <label class="block">Penerbit</label>
                    <input v-model="form.penerbit" type="text">
                    <div v-if="form.errors.penerbit" class="text-red-600">{{ form.errors.penerbit }}</div>
                </div>

                <div>
                    <label class="block">Tahun</label>
                    <input v-model="form.tahun" type="text">
                    <div v-if="form.errors.tahun" class="text-red-600">{{ form.errors.tahun }}</div>
                </div>

                <div>
                    <label class="block">Stok</label>
                    <input v-model="form.stok" type="number">
                    <div v-if="form.errors.stok" class="text-red-600">{{ form.errors.stok }}</div>
                </div>

                <button type="submit" :disabled="form.processing || statusKode === 'terpakai'">Simpan</button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
