
@extends('layouts.app')

@section('title', 'Pendaftaran Anggota | ' . \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna'))

@section('content')

<main
    x-data="registrationHistory()"
    class="min-h-screen bg-[#f8fafc] px-5 pb-24 pt-36 sm:px-8">

    <div class="mx-auto max-w-5xl">

        {{-- HEADER --}}
        <div class="mx-auto mb-12 max-w-2xl text-center">

            <p class="text-xs font-bold tracking-[0.25em] text-[#8b2635]">
                JOIN OUR COMMUNITY
            </p>

            <h1 class="mt-5 text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl">
                Pendaftaran Anggota
            </h1>

            <p class="mt-5 text-sm leading-7 text-slate-500 sm:text-base">
                Mari menjadi bagian dari Karang Taruna dan ikut berkontribusi
                dalam kegiatan positif untuk masyarakat.
            </p>

            <div class="mx-auto mt-7 h-1 w-16 rounded-full bg-[#8b2635]"></div>

        </div>

        {{-- INFORMASI PENDAFTARAN --}}
        <div class="mb-8 rounded-2xl border border-[#8b2635]/10 bg-[#8b2635]/5 p-5 sm:p-6">

            <div class="flex items-start gap-4">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#8b2635]/10 text-[#8b2635]">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4M12 8h.01" />
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-slate-900">
                        Informasi Pendaftaran
                    </h2>

                    <p class="mt-1 text-sm leading-6 text-slate-600">
                        Silakan isi formulir dengan data yang benar dan lengkap.
                        Pendaftaran akan diperiksa oleh pengurus sebelum calon
                        anggota dinyatakan diterima.
                    </p>
                </div>

            </div>

        </div>

        {{-- FORMULIR --}}
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

            <div class="h-2 bg-[#8b2635]"></div>

            <div class="p-6 sm:p-10">

                <div class="mb-9">

                    <p class="text-xs font-bold tracking-[0.2em] text-[#8b2635]">
                        FORMULIR CALON ANGGOTA
                    </p>

                    <h2 class="mt-2 text-2xl font-bold text-slate-950">
                        Data Diri
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Lengkapi informasi berikut untuk mengajukan pendaftaran.
                    </p>

                </div>

                @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
                @endif

                @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">Periksa kembali formulir kamu:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('public.registration.store') }}" method="POST">
                    @csrf

                    {{-- NAMA LENGKAP --}}
                    <div class="mb-6">
                        <label for="nama_lengkap" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            value="{{ old('nama_lengkap') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#8b2635] focus:ring-4 focus:ring-[#8b2635]/10">
                    </div>

                    {{-- TEMPAT DAN TANGGAL LAHIR --}}
                    <div class="mb-6 grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div>
                            <label for="tempat_lahir" class="mb-2 block text-sm font-semibold text-slate-700">
                                Tempat Lahir <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="tempat_lahir"
                                name="tempat_lahir"
                                value="{{ old('tempat_lahir') }}"
                                placeholder="Contoh: Bekasi"
                                required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#8b2635] focus:ring-4 focus:ring-[#8b2635]/10">
                        </div>

                        <div>
                            <label for="tanggal_lahir" class="mb-2 block text-sm font-semibold text-slate-700">
                                Tanggal Lahir <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="date"
                                id="tanggal_lahir"
                                name="tanggal_lahir"
                                value="{{ old('tanggal_lahir') }}"
                                required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm text-slate-700 outline-none transition focus:border-[#8b2635] focus:ring-4 focus:ring-[#8b2635]/10">
                        </div>

                    </div>

                    {{-- JENIS KELAMIN --}}
                    <div class="mb-6">
                        <label for="jenis_kelamin" class="mb-2 block text-sm font-semibold text-slate-700">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="jenis_kelamin"
                            name="jenis_kelamin"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-700 outline-none transition focus:border-[#8b2635] focus:ring-4 focus:ring-[#8b2635]/10">

                            <option value="">Pilih jenis kelamin</option>
                            <option value="laki_laki" @selected(old('jenis_kelamin') === 'laki_laki')>Laki-laki</option>
                            <option value="perempuan" @selected(old('jenis_kelamin') === 'perempuan')>Perempuan</option>

                        </select>
                    </div>

                    {{-- ALAMAT --}}
                    <div class="mb-6">
                        <label for="alamat" class="mb-2 block text-sm font-semibold text-slate-700">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>

                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            placeholder="Masukkan alamat tempat tinggal"
                            required
                            class="w-full resize-y rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#8b2635] focus:ring-4 focus:ring-[#8b2635]/10">{{ old('alamat') }}</textarea>
                    </div>

                    {{-- NOMOR WHATSAPP --}}
                    <div class="mb-6">
                        <label for="nomor_whatsapp" class="mb-2 block text-sm font-semibold text-slate-700">
                            Nomor WhatsApp <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="tel"
                            id="nomor_whatsapp"
                            name="nomor_whatsapp"
                            value="{{ old('nomor_whatsapp') }}"
                            placeholder="Contoh: 081234567890"
                            required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#8b2635] focus:ring-4 focus:ring-[#8b2635]/10">

                        <p class="mt-2 text-xs text-slate-400">
                            Pastikan nomor WhatsApp aktif dan dapat dihubungi.
                        </p>
                    </div>

                    {{-- PERSETUJUAN --}}
                    <div class="mb-8 rounded-xl bg-slate-50 p-4">
                        <label class="flex cursor-pointer items-start gap-3">
                            <input
                                type="checkbox"
                                required
                                class="mt-1 h-4 w-4 shrink-0 accent-[#8b2635]">

                            <span class="text-sm leading-6 text-slate-600">
                                Saya menyatakan bahwa informasi yang saya isi
                                merupakan data yang benar dan dapat dipertanggungjawabkan.
                            </span>
                        </label>
                    </div>

                    {{-- TOMBOL KIRIM --}}
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-[#8b2635] px-7 py-4 text-sm font-bold text-white shadow-sm transition hover:-translate-y-1 hover:bg-[#701d2a]">

                        Kirim Pendaftaran

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m22 2-7 20-4-9-9-4Z" />
                            <path d="M22 2 11 13" />
                        </svg>
                    </button>

                </form>

                {{-- TOMBOL RIWAYAT --}}
                <div class="mt-5 text-center">
                    <button
                        type="button"
                        @click="openModal()"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-[#8b2635] px-7 py-3.5 text-sm font-bold text-[#8b2635] transition hover:bg-[#8b2635] hover:text-white">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                            <path d="M3 3v5h5" />
                            <path d="M12 7v5l3 2" />
                        </svg>

                        Riwayat Pendaftaran
                    </button>
                </div>

            </div>
        </div>

    </div>

    {{-- POPUP RIWAYAT --}}
    <div
        x-cloak
        x-show="modalOpen"
        x-transition.opacity
        @keydown.escape.window="closeModal()"
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-slate-950/60 px-4 py-8 backdrop-blur-sm">

        <div
            @click.outside="closeModal()"
            x-transition
            class="my-auto w-full max-w-lg overflow-hidden rounded-3xl bg-white shadow-2xl">

            <div class="h-2 bg-[#8b2635]"></div>

            <div class="p-6 sm:p-8">

                <div class="mb-6 flex items-start justify-between gap-4">

                    <div>
                        <p class="text-xs font-bold tracking-[0.2em] text-[#8b2635]">
                            CEK STATUS
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-slate-950">
                            Riwayat Pendaftaran
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Masukkan nomor WhatsApp yang digunakan saat mendaftar.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="closeModal()"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-slate-800">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                            <path d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>

                </div>

                {{-- FORM PENCARIAN --}}
                <form @submit.prevent="searchHistory()">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Nomor WhatsApp
                    </label>

                    <input
                        type="tel"
                        x-model="phone"
                        placeholder="Contoh: 081234567890"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#8b2635] focus:ring-4 focus:ring-[#8b2635]/10">

                    <p
                        x-show="error"
                        x-text="error"
                        class="mt-2 text-sm text-red-600">
                    </p>

                    <button
                        type="submit"
                        :disabled="loading"
                        class="mt-4 flex w-full items-center justify-center gap-2 rounded-full bg-[#8b2635] px-6 py-3.5 text-sm font-bold text-white transition hover:bg-[#701d2a] disabled:cursor-not-allowed disabled:opacity-60">

                        <span x-show="!loading">Cari Riwayat</span>
                        <span x-show="loading">Sedang mencari...</span>
                    </button>

                </form>

                {{-- HASIL PENCARIAN --}}
                <div x-show="searched" x-cloak class="mt-7">

                    <div class="mb-4 border-t border-slate-100"></div>

                    <template x-if="histories.length === 0">
                        <div class="rounded-2xl bg-slate-50 px-5 py-7 text-center">
                            <p class="font-semibold text-slate-800">
                                Riwayat tidak ditemukan
                            </p>
                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                Pastikan nomor WhatsApp yang kamu masukkan sama dengan nomor saat mendaftar.
                            </p>
                        </div>
                    </template>

                    <template x-if="histories.length > 0">
                        <div>
                            <h3 class="mb-4 font-bold text-slate-900">
                                Hasil Pencarian
                            </h3>

                            <div class="max-h-80 space-y-4 overflow-y-auto pr-1">

                                <template x-for="(item, index) in histories" :key="index">
                                    <div class="rounded-2xl border border-slate-200 p-5">

                                        <div class="flex flex-wrap items-start justify-between gap-3">

                                            <div>
                                                <p class="text-xs text-slate-400">
                                                    Nama Pendaftar
                                                </p>

                                                <p class="mt-1 font-bold text-slate-900" x-text="item.nama"></p>

                                                <p class="mt-1 text-xs text-slate-400" x-text="item.tanggal"></p>
                                            </div>

                                            <span
                                                class="rounded-full px-3 py-1.5 text-xs font-bold"
                                                :class="{
                                                    'bg-amber-100 text-amber-700': item.status === 'menunggu',
                                                    'bg-green-100 text-green-700': item.status === 'diterima',
                                                    'bg-red-100 text-red-700': item.status === 'ditolak'
                                                }"
                                                x-text="item.status === 'menunggu' ? 'Menunggu' : (item.status === 'diterima' ? 'Diterima' : 'Ditolak')">
                                            </span>

                                        </div>

                                        <template x-if="item.status === 'ditolak'">
                                            <div class="mt-4 rounded-xl border border-red-100 bg-red-50 p-4">
                                                <p class="text-xs font-bold text-red-700">
                                                    Alasan Penolakan
                                                </p>

                                                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-red-800" x-text="item.alasan"></p>
                                            </div>
                                        </template>

                                    </div>
                                </template>

                            </div>
                        </div>
                    </template>

                </div>

            </div>
        </div>
    </div>

</main>

<script>
    function registrationHistory() {
        return {
            modalOpen: false,
            phone: '',
            loading: false,
            searched: false,
            error: '',
            histories: [],

            openModal() {
                this.modalOpen = true;
                this.error = '';
                this.searched = false;
                this.histories = [];
                this.phone = '';
            },

            closeModal() {
                this.modalOpen = false;
            },

            async searchHistory() {
                this.loading = true;
                this.error = '';
                this.searched = false;
                this.histories = [];

                try {
                    const response = await fetch(
                        "{{ route('public.registration.history') }}",
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            },
                            body: JSON.stringify({
                                nomor_whatsapp: this.phone,
                            }),
                        }
                    );

                    const result = await response.json();

                    if (!response.ok) {
                        this.error = result.errors?.nomor_whatsapp?.[0]
                            || 'Terjadi kesalahan. Silakan coba kembali.';
                        return;
                    }

                    this.histories = result.data || [];
                    this.searched = true;

                } catch (error) {
                    this.error = 'Tidak dapat menghubungi server. Periksa koneksi kamu.';
                } finally {
                    this.loading = false;
                }
            },
        };
    }
</script>

@endsection
