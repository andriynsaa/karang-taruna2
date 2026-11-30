@extends('layouts.app')

@section('title', $activity->judul . ' | ' . \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna'))

@section('content')

<main class="min-h-screen bg-[#f8fafc] pb-24 pt-32">

    {{-- FOTO SAMPUL --}}
    <section class="px-5 sm:px-8">
        <div class="mx-auto max-w-6xl">

            <div class="relative overflow-hidden rounded-2xl bg-slate-200 sm:rounded-3xl">
                @if ($activity->gambar)
                <img
                    src="{{ asset('storage/' . $activity->gambar) }}"
                    alt="{{ $activity->judul }}"
                    class="h-[280px] w-full object-cover sm:h-[420px] lg:h-[520px]">
                @else
                <div class="flex h-[280px] items-center justify-center sm:h-[420px] lg:h-[520px]">
                    <span class="text-slate-400">Belum ada foto sampul</span>
                </div>
                @endif

                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 p-6 sm:p-10">
                    <span class="inline-flex rounded-full bg-white/20 px-4 py-2 text-xs font-bold tracking-wider text-white backdrop-blur-md">
                        DOKUMENTASI KEGIATAN
                    </span>

                    <p class="mt-4 text-sm font-medium text-white/80">
                        {{ $activity->tanggal->translatedFormat('d F Y') }}
                    </p>

                    <h1 class="mt-2 max-w-4xl text-3xl font-extrabold leading-tight text-white sm:text-4xl md:text-5xl lg:text-6xl">
                        {{ $activity->judul }}
                    </h1>
                </div>
            </div>

        </div>
    </section>

    {{-- IDENTITAS KEGIATAN --}}
    <section class="mt-8 px-5 sm:px-8">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        class="text-slate-700">
                        <rect x="3" y="4" width="18" height="17" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Tanggal Kegiatan
                    </p>
                    <p class="mt-1 font-bold text-slate-900">
                        {{ $activity->tanggal->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        class="text-slate-700">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Lokasi Kegiatan
                    </p>
                    <p class="mt-1 font-bold text-slate-900">
                        {{ $activity->lokasi ?: 'Lokasi tidak dicantumkan' }}
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- CERITA KEGIATAN --}}
    <section class="mt-16 px-5 sm:px-8">
        <div class="mx-auto max-w-6xl">

            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-slate-400">
                    CERITA KEGIATAN
                </p>

                <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">
                    Tentang Kegiatan
                </h2>

                @if ($activity->ringkasan)
                <p class="mt-5 text-lg font-medium leading-relaxed text-slate-600">
                    {{ $activity->ringkasan }}
                </p>
                @endif

                <div class="activity-content mt-6">
                    {!! $activity->konten !!}
                </div>
            </div>

        </div>
    </section>

    {{-- GALERI DOKUMENTASI --}}
    @if (!empty($activity->galeri))
    <section class="px-5 sm:px-8" style="margin-top: 120px;">
        <div class="mx-auto max-w-6xl">

            <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-slate-400">
                        MOMEN KEBERSAMAAN
                    </p>

                    <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">
                        Dokumentasi Kegiatan
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Kumpulan momen dari kegiatan yang telah dilaksanakan.
                    </p>
                </div>

                <span class="text-sm font-semibold text-slate-400">
                    {{ min(count($activity->galeri), 10) }} FOTO
                </span>
            </div>

            <div class="grid auto-rows-[160px] grid-cols-2 gap-3 sm:auto-rows-[190px] sm:gap-4 md:grid-cols-3">

                @foreach (array_slice($activity->galeri, 0, 10) as $foto)
                <a href="{{ asset('storage/' . $foto) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group relative overflow-hidden rounded-xl bg-slate-200 sm:rounded-2xl
                           {{ $loop->first ? 'col-span-2 row-span-2' : '' }}">

                    <img
                        src="{{ asset('storage/' . $foto) }}"
                        alt="Dokumentasi {{ $activity->judul }}"
                        loading="lazy"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">

                    <div class="absolute inset-0 bg-slate-950/0 transition group-hover:bg-slate-950/20"></div>

                    <div class="absolute bottom-3 right-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-slate-900 opacity-0 shadow-sm transition group-hover:opacity-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 3h6v6M14 10l7-7" />
                            <path d="M9 21H3v-6M10 14l-7 7" />
                        </svg>
                    </div>
                </a>
                @endforeach

            </div>

        </div>
    </section>
    @endif

    {{-- PENUTUP --}}
    <section class="px-5 sm:px-8" style="padding-top: 120px;">
        <div class="mx-auto max-w-6xl">

            <div class="flex flex-col justify-between gap-6 rounded-3xl bg-slate-950 p-8 sm:flex-row sm:items-center sm:p-12">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-slate-400">
                        JELAJAHI LEBIH LANJUT
                    </p>

                    <h2 class="mt-3 text-2xl font-bold text-white sm:text-3xl">
                        Kegiatan lainnya menanti untuk dilihat.
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-400">
                        Temukan berbagai cerita dan dokumentasi kegiatan lainnya dari
                        {{ \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna') }}.
                    </p>
                </div>

                <a href="{{ route('public.activities.index') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-3 rounded-full bg-white px-7 py-4 text-sm font-bold text-slate-950 transition hover:-translate-y-1 hover:bg-slate-200">
                    Lihat Semua Kegiatan
                    <span>→</span>
                </a>

            </div>

        </div>
    </section>

</main>

<style>
    .activity-content {
        color: #475569;
        font-size: 16px;
        line-height: 1.9;
        overflow-wrap: break-word;
    }

    .activity-content p {
        margin-bottom: 1.25rem;
    }

    .activity-content h2 {
        margin: 2rem 0 1rem;
        color: #0f172a;
        font-size: 1.5rem;
        font-weight: 800;
    }

    .activity-content h3 {
        margin: 1.75rem 0 0.75rem;
        color: #0f172a;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .activity-content ul,
    .activity-content ol {
        margin: 1rem 0 1.5rem;
        padding-left: 1.5rem;
    }

    .activity-content ul {
        list-style: disc;
    }

    .activity-content ol {
        list-style: decimal;
    }

    .activity-content li {
        margin-bottom: 0.5rem;
    }

    .activity-content a {
        color: #2563eb;
        text-decoration: underline;
    }

    .activity-content blockquote {
        margin: 1.5rem 0;
        border-left: 4px solid #0f172a;
        padding: 1rem 1.5rem;
        background: #f1f5f9;
        color: #475569;
    }

    .activity-content img {
        display: block;
        max-width: 100%;
        height: auto;
        margin: 1.5rem auto;
        border-radius: 0.75rem;
    }
</style>

@endsection