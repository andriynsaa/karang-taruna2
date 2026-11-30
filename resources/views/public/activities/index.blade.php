
@extends('layouts.app')

@section('title', 'Kegiatan | ' . \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna'))

@section('content')
<section class="min-h-screen bg-[#f8fafc] px-6 pb-28 pt-36">
    <div class="mx-auto max-w-6xl">

        <div class="mb-12">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">
                Dokumentasi Aktivitas
            </p>

            <h1 class="mt-3 text-3xl font-bold text-slate-900 md:text-4xl">
                Kegiatan Kami
            </h1>

            <p class="mt-3 max-w-2xl text-slate-600">
                Lihat berbagai kegiatan, kebersamaan, dan aksi nyata Karang Taruna.
            </p>
        </div>

        @if ($activities->isNotEmpty())
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($activities as $item)
                    <a href="{{ route('public.activities.show', $item->slug) }}"
                       class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                        <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                            @if ($item->gambar)
                                <img
                                    src="{{ asset('storage/' . $item->gambar) }}"
                                    alt="{{ $item->judul }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            @else
                                <div class="flex h-full items-center justify-center text-4xl text-slate-400">
                                    ◷
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <p class="text-xs font-medium text-slate-500">
                                {{ $item->tanggal->translatedFormat('d F Y') }}
                            </p>

                            <h2 class="mt-3 text-lg font-bold leading-snug text-slate-900 transition group-hover:text-blue-700">
                                {{ $item->judul }}
                            </h2>

                            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-slate-600">
                                {{ $item->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($item->konten), 140) }}
                            </p>

                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-900">
                                Lihat Kegiatan
                                <span class="transition group-hover:translate-x-1">→</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $activities->links() }}
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl text-slate-500">
                    ◷
                </div>

                <h2 class="mt-5 text-lg font-bold text-slate-900">
                    Belum Ada Kegiatan
                </h2>

                <p class="mt-2 text-sm text-slate-600">
                    Dokumentasi kegiatan akan ditampilkan di sini.
                </p>
            </div>
        @endif

        <div class="mt-12">
            <a href="{{ route('home') }}"
               class="text-sm font-semibold text-slate-600 transition hover:text-slate-950">
                ← Kembali ke Beranda
            </a>
        </div>

    </div>
</section>
@endsection
