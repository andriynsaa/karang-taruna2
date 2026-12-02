
@extends('layouts.app')

@section('title', 'Galeri | ' . \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna'))

@section('content')

<main
    x-data="galleryPage(@js($photos), @js($years))"
    class="min-h-screen bg-[#f8fafc] pb-24 pt-32">

    {{-- HEADER --}}
    <section class="px-5 sm:px-8">
        <div class="mx-auto max-w-6xl">

            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#8b2635]">
                    JEJAK KEBERSAMAAN
                </p>

                <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-slate-950 sm:text-5xl md:text-6xl">
                    Galeri<span class="text-[#8b2635]">.</span>
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-500 sm:text-lg">
                    Setiap foto menyimpan cerita. Lihat kembali berbagai
                    momen kebersamaan dan perjalanan Karang Taruna kami.
                </p>
            </div>

            <div class="mt-12 flex flex-col justify-between gap-5 border-b border-slate-200 pb-6 sm:flex-row sm:items-end">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">
                        ARSIP DOKUMENTASI
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-slate-900">
                        Momen dalam bingkai
                    </h2>
                </div>

                <p class="text-sm font-semibold text-slate-400">
                    <span x-text="filteredPhotos.length"></span> FOTO
                </p>

            </div>
        </div>
    </section>

    {{-- MAGIC GLASS YEAR FILTER --}}
    <section class="mt-8 px-5 sm:px-8">
        <div class="mx-auto max-w-6xl">

            <div class="rounded-[26px] border border-slate-300/60 bg-slate-800/[0.88] p-2 shadow-[0_12px_40px_rgba(15,23,42,0.12)] backdrop-blur-2xl sm:p-3">

                {{-- JUDUL FILTER --}}
                <div class="flex items-center justify-between px-1 py-1.5">

                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-white/90 sm:text-xs">
                        JELAJAHI BERDASARKAN TAHUN
                    </p>

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="#fbcfe8"
                        stroke-width="1.6"
                        stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z"/>
                        <path d="m19 14 1.1 2.9L23 18l-2.9 1.1L19 22l-1.1-2.9L15 18l2.9-1.1L19 14Z"/>
                    </svg>

                </div>

                {{-- TOMBOL TAHUN --}}
                <div class="mt-2 overflow-x-auto rounded-full bg-white/10 p-1.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">

                    <div
                        class="relative flex min-w-max items-center"
                        :style="'min-width: ' + (filters.length * 100) + 'px'">

                        {{-- INDIKATOR TAHUN AKTIF --}}
                        <div
                            class="absolute bottom-0 left-0 top-0 rounded-full bg-[#941b4b] shadow-[0_5px_18px_rgba(148,27,75,0.35)] transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]"
                            :style="'width: calc(100% / ' + filters.length + '); transform: translateX(' + (activeIndex * 100) + '%)'">
                        </div>

                        <template x-for="filter in filters" :key="filter.value">

                            <button
                                type="button"
                                @click="selectYear(filter.value)"
                                class="relative z-10 flex h-11 flex-1 items-center justify-center rounded-full px-5 text-xs font-extrabold transition-colors duration-300 sm:text-sm"
                                :class="activeYear === filter.value
                                    ? 'text-white'
                                    : 'text-white/85 hover:text-white'">

                                <span x-text="filter.label"></span>

                            </button>

                        </template>

                    </div>

                </div>

                {{-- TAHUN TERPILIH --}}
                <div class="px-1 pb-0.5 pt-3">

                    <p class="text-xs font-medium text-white/75">
                        Tahun terpilih:
                        <span
                            class="font-bold text-white"
                            x-text="activeYear === 'semua' ? 'Semua Tahun' : activeYear">
                        </span>
                    </p>

                </div>

            </div>

        </div>
    </section>

    {{-- MASONRY GRID --}}
    <section class="mt-8 px-5 sm:px-8">
        <div class="mx-auto max-w-6xl">

            <div
                class="grid auto-rows-[90px] grid-cols-2 gap-3 sm:auto-rows-[110px] sm:gap-4 md:grid-cols-3 lg:grid-cols-4">

                <template x-for="(photo, index) in filteredPhotos" :key="photo.path + '-' + index">

                    <button
                        type="button"
                        @click="openPhoto(index)"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 translate-y-5 scale-[0.97]"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        class="group relative overflow-hidden rounded-2xl bg-slate-200 text-left shadow-sm transition-shadow duration-300 hover:shadow-xl sm:rounded-3xl"
                        :class="masonryClass(index)"
                        :style="'transition-delay: ' + (index % 8 * 55) + 'ms'">

                        <img
                            :src="imageUrl(photo.path)"
                            :alt="'Dokumentasi Karang Taruna tahun ' + photo.year"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/0 to-transparent opacity-70 transition-opacity duration-300 group-hover:opacity-100"></div>

                        <div class="absolute inset-x-0 bottom-0 p-3 text-white sm:p-5">

                            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-white/70 sm:text-xs">
                                DOKUMENTASI
                            </p>

                            <h3
                                class="mt-1 text-sm font-bold leading-snug sm:text-base"
                                x-text="photo.year">
                            </h3>

                        </div>

                        <div class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full border border-white/30 bg-white/20 text-white opacity-0 backdrop-blur-md transition-all duration-300 group-hover:opacity-100 sm:right-4 sm:top-4">

                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                                <path d="M11 8v6M8 11h6" />
                            </svg>

                        </div>

                    </button>

                </template>

            </div>

            {{-- KOSONG --}}
            <div
                x-show="filteredPhotos.length === 0"
                x-transition.opacity
                class="py-24 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">

                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <path d="m21 15-5-5L5 21" />
                    </svg>

                </div>

                <h3 class="mt-5 text-lg font-bold text-slate-800">
                    Belum ada dokumentasi
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Foto untuk tahun ini belum tersedia.
                </p>

            </div>

        </div>
    </section>

    {{-- LIGHTBOX --}}
    <div
        x-show="lightboxOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @keydown.escape.window="closeLightbox()"
        @keydown.arrow-left.window="previousPhoto()"
        @keydown.arrow-right.window="nextPhoto()"
        @click.self="closeLightbox()"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/95 p-4 backdrop-blur-md sm:p-8">

        <div
            x-show="lightboxOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-y-5 scale-95"
            x-transition:enter-end="translate-y-0 scale-100"
            class="relative flex w-full max-w-6xl flex-col items-center">

            {{-- TOMBOL TUTUP --}}
            <button
                type="button"
                @click="closeLightbox()"
                aria-label="Tutup foto"
                class="absolute -top-12 right-0 z-20 flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition hover:bg-white/20 sm:-top-14">

                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round">
                    <path d="m18 6-12 12M6 6l12 12" />
                </svg>

            </button>

            {{-- FOTO --}}
            <div class="relative flex h-[65vh] w-full items-center justify-center sm:h-[75vh]">

                <img
                    :src="currentPhoto ? imageUrl(currentPhoto.path) : ''"
                    :alt="currentPhoto ? 'Dokumentasi tahun ' + currentPhoto.year : ''"
                    class="max-h-full max-w-full rounded-xl object-contain shadow-2xl sm:rounded-2xl">

                {{-- SEBELUMNYA --}}
                <button
                    type="button"
                    @click="previousPhoto()"
                    aria-label="Foto sebelumnya"
                    class="absolute left-0 flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-black/40 text-white backdrop-blur-md transition hover:bg-white/20 sm:-left-16 sm:h-12 sm:w-12">

                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>

                </button>

                {{-- BERIKUTNYA --}}
                <button
                    type="button"
                    @click="nextPhoto()"
                    aria-label="Foto berikutnya"
                    class="absolute right-0 flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-black/40 text-white backdrop-blur-md transition hover:bg-white/20 sm:-right-16 sm:h-12 sm:w-12">

                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>

                </button>

            </div>

            {{-- INFORMASI FOTO --}}
            <div class="mt-5 w-full max-w-3xl text-center text-white">

                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-white/50">
                    DOKUMENTASI KARANG TARUNA
                </p>

                <h3
                    class="mt-2 text-lg font-bold sm:text-xl"
                    x-text="currentPhoto ? 'Tahun ' + currentPhoto.year : ''">
                </h3>

                <p class="mt-3 text-xs font-semibold tracking-wider text-white/40">
                    <span x-text="lightboxIndex + 1"></span>
                    /
                    <span x-text="filteredPhotos.length"></span>
                </p>

            </div>

        </div>
    </div>

</main>

@endsection

@push('script')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('galleryPage', (photos, years) => ({
            photos: photos,
            years: years,
            activeYear: 'semua',
            lightboxOpen: false,
            lightboxIndex: 0,

            get filters() {
                return [
                    { label: 'Semua', value: 'semua' },
                    ...this.years.map(year => ({
                        label: year,
                        value: year
                    }))
                ];
            },

            get activeIndex() {
                return this.filters.findIndex(
                    filter => filter.value === this.activeYear
                );
            },

            get filteredPhotos() {
                if (this.activeYear === 'semua') {
                    return this.photos;
                }

                return this.photos.filter(
                    photo => photo.year === this.activeYear
                );
            },

            get currentPhoto() {
                return this.filteredPhotos[this.lightboxIndex] ?? null;
            },

            imageUrl(path) {
                return "{{ asset('storage') }}/" + path;
            },

            selectYear(year) {
                this.activeYear = year;
                this.lightboxOpen = false;
                this.lightboxIndex = 0;
            },

            masonryClass(index) {
                const patterns = [
                    'col-span-2 row-span-3',
                    'row-span-2',
                    'row-span-3',
                    'row-span-2',
                    'col-span-2 row-span-2',
                    'row-span-2',
                    'row-span-3',
                    'row-span-2'
                ];

                return patterns[index % patterns.length];
            },

            openPhoto(index) {
                this.lightboxIndex = index;
                this.lightboxOpen = true;
            },

            closeLightbox() {
                this.lightboxOpen = false;
            },

            previousPhoto() {
                if (!this.lightboxOpen || this.filteredPhotos.length === 0) return;

                this.lightboxIndex =
                    (this.lightboxIndex - 1 + this.filteredPhotos.length)
                    % this.filteredPhotos.length;
            },

            nextPhoto() {
                if (!this.lightboxOpen || this.filteredPhotos.length === 0) return;

                this.lightboxIndex =
                    (this.lightboxIndex + 1) % this.filteredPhotos.length;
            }
        }));
    });
</script>
@endpush
