
@extends('layouts.app')

@section('title', $news->judul . ' | ' . \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna'))

@section('content')

<style>
    .news-article-content {
        color: #334155;
        font-size: 17px;
        line-height: 1.95;
        overflow-wrap: break-word;
    }

    .news-article-content p {
        margin: 0 0 1.5rem;
    }

    .news-article-content h2 {
        margin: 2.5rem 0 1rem;
        color: #0f172a;
        font-size: 1.65rem;
        font-weight: 800;
        line-height: 1.35;
    }

    .news-article-content h3 {
        margin: 2rem 0 0.8rem;
        color: #0f172a;
        font-size: 1.3rem;
        font-weight: 700;
    }

    .news-article-content ul,
    .news-article-content ol {
        margin: 1.2rem 0 1.8rem;
        padding-left: 1.8rem;
    }

    .news-article-content ul {
        list-style: disc;
    }

    .news-article-content ol {
        list-style: decimal;
    }

    .news-article-content li {
        margin-bottom: 0.5rem;
        padding-left: 0.3rem;
    }

    .news-article-content a {
        color: #2563eb;
        text-decoration: underline;
    }

    .news-article-content blockquote {
        margin: 2rem 0;
        border-left: 4px solid #0f172a;
        padding: 1rem 1.5rem;
        background: #f1f5f9;
        color: #475569;
        font-style: italic;
    }

    .news-article-content img {
        display: block;
        max-width: 100%;
        height: auto;
        margin: 2rem auto;
        border-radius: 0.75rem;
    }

    @media (max-width: 640px) {
        .news-article-content {
            font-size: 16px;
            line-height: 1.85;
        }

        .news-article-content h2 {
            font-size: 1.4rem;
        }
    }
</style>

<main class="min-h-screen bg-white pb-20 pt-36">

    {{-- HEADER ARTIKEL --}}
    <section class="px-5 sm:px-8">
        <div class="mx-auto max-w-5xl">

            {{-- BREADCRUMB --}}
            <div class="mb-8 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ url('/') }}" class="transition hover:text-blue-700">
                    Beranda
                </a>
                <span>/</span>
                <a href="{{ url('/#berita') }}" class="transition hover:text-blue-700">
                    Berita
                </a>
                <span>/</span>
                <span class="max-w-[180px] truncate text-slate-400">
                    Artikel
                </span>
            </div>

            {{-- KATEGORI DAN TANGGAL --}}
            <div class="mb-5 flex flex-wrap items-center gap-3">
                <span class="bg-slate-900 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">
                    Berita
                </span>

                <span class="text-sm text-slate-500">
                    {{ ($news->published_at ?? $news->created_at)->translatedFormat('d F Y') }}
                </span>
            </div>

            {{-- JUDUL --}}
            <h1 class="max-w-4xl text-3xl font-extrabold leading-[1.2] tracking-tight text-slate-950 sm:text-4xl md:text-5xl lg:text-[3.4rem]">
                {{ $news->judul }}
            </h1>

            {{-- RINGKASAN --}}
            @if ($news->ringkasan)
                <p class="mt-7 max-w-4xl border-l-4 border-slate-900 pl-5 text-lg leading-relaxed text-slate-600 sm:text-xl">
                    {{ $news->ringkasan }}
                </p>
            @endif

            {{-- IDENTITAS PENERBIT --}}
            <div class="mt-8 flex items-center gap-3 border-b border-slate-200 pb-8">
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-white">
                    KT
                </div>

                <div>
                    <p class="text-sm font-bold text-slate-900">
                        {{ \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna') }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Informasi dan berita organisasi
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- GAMBAR UTAMA --}}
    @if ($news->gambar)
        <section class="mt-8 px-5 sm:px-8">
            <figure class="mx-auto max-w-5xl">
                <div class="overflow-hidden rounded-xl bg-slate-100">
                    <img
                        src="{{ asset('storage/' . $news->gambar) }}"
                        alt="{{ $news->judul }}"
                        class="max-h-[580px] w-full object-cover"
                    >
                </div>
                <figcaption class="mt-3 text-xs text-slate-400">
                    {{ $news->judul }}
                </figcaption>
            </figure>
        </section>
    @endif

    {{-- ISI ARTIKEL --}}
    <section class="mt-12 px-5 sm:px-8">
        <div class="mx-auto max-w-5xl">

            <div class="grid grid-cols-1 gap-12 lg:grid-cols-[minmax(0,760px)_220px]">

                {{-- KONTEN UTAMA --}}
                <article class="min-w-0">
                    <div class="news-article-content">
                        {!! $news->konten !!}
                    </div>

                    {{-- PENUTUP --}}
                    <div class="mt-14 border-t border-slate-200 pt-8">
                        <p class="text-sm font-semibold text-slate-500">
                            Berita dari
                        </p>

                        <p class="mt-1 text-lg font-bold text-slate-900">
                            {{ \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna') }}
                        </p>

                        <a href="{{ url('/#berita') }}"
                           class="mt-7 inline-flex items-center gap-2 rounded-lg bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                            <span>←</span>
                            Kembali ke Berita
                        </a>
                    </div>
                </article>

                {{-- SIDEBAR --}}
                <aside class="hidden lg:block">
                    <div class="sticky top-32 border-t-2 border-slate-900 pt-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">
                            Tentang Kami
                        </p>

                        <h3 class="mt-4 text-lg font-bold text-slate-900">
                            {{ \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna') }}
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            {{ \App\Models\SiteSetting::getValue('site_description', 'Website resmi Karang Taruna.') }}
                        </p>

                        <a href="{{ url('/') }}"
                           class="mt-5 inline-flex text-sm font-semibold text-blue-700 hover:text-blue-900">
                            Kunjungi Website →
                        </a>
                    </div>
                </aside>

            </div>
        </div>
    </section>

</main>

@endsection
