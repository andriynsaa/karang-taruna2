
@extends('layouts.app')

@section('title', 'Struktur Organisasi | ' . \App\Models\SiteSetting::getValue('site_name', 'Karang Taruna'))

@section('content')

@php
    $organizationRoles = [
        'wakil_ketua' => 'Wakil Ketua',
        'sekretaris_1' => 'Sekretaris 1',
        'sekretaris_2' => 'Sekretaris 2',
        'bendahara_1' => 'Bendahara 1',
        'bendahara_2' => 'Bendahara 2',
    ];

    $advisorRoles = [
        'penasihat' => 'Penasihat',
        'pembina' => 'Pembina',
    ];

    $chairman = $positions->get('ketua_karang_taruna');
@endphp

<main class="min-h-screen bg-[#f8fafc] pb-24 pt-32">

    {{-- HEADER --}}
    <section class="mx-auto max-w-7xl px-5 sm:px-8">

        <div class="mx-auto max-w-3xl text-center">

            <p class="text-xs font-bold tracking-[0.25em] text-[#8b2635]">
                ORGANIZATION STRUCTURE
            </p>

            <h1 class="mt-5 text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl">
                Struktur Organisasi
            </h1>

            <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-slate-500 sm:text-base">
                Kenali susunan kepengurusan Karang Taruna beserta
                pembagian tanggung jawab dalam organisasi.
            </p>

            <div class="mx-auto mt-7 h-1 w-16 rounded-full bg-[#8b2635]"></div>

        </div>

    </section>


    {{-- BAGAN ORGANISASI --}}
    <section class="mx-auto mt-16 max-w-6xl px-5 sm:px-8">

        {{-- PENASIHAT DAN PEMBINA --}}
        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-5 sm:grid-cols-2">

            @foreach ($advisorRoles as $role => $label)

                @php
                    $member = $positions->get($role);
                @endphp

                <div class="relative rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                    <p class="text-[10px] font-bold tracking-[0.2em] text-[#8b2635]">
                        {{ strtoupper($label) }}
                    </p>

                    @if ($member)

                        <div class="mx-auto mt-5 h-24 w-24 overflow-hidden rounded-2xl bg-slate-100">

                            @if ($member->foto)
                                <img
                                    src="{{ asset('storage/' . $member->foto) }}"
                                    alt="{{ $member->nama_lengkap }}"
                                    class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-2xl font-bold text-slate-400">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif

                        </div>

                        <h3 class="mt-4 font-bold text-slate-900">
                            {{ $member->nama_lengkap }}
                        </h3>

                    @else

                        <div class="mx-auto mt-5 flex h-24 w-24 items-center justify-center rounded-2xl bg-slate-100">
                            <span class="text-2xl text-slate-300">?</span>
                        </div>

                        <h3 class="mt-4 font-semibold text-slate-400">
                            Belum ditentukan
                        </h3>

                    @endif

                </div>

            @endforeach

        </div>


        {{-- GARIS PENGHUBUNG --}}
        <div class="mx-auto flex h-12 w-full max-w-2xl items-start justify-center">
            <div class="h-full w-px bg-slate-300"></div>
        </div>


        {{-- KETUA KARANG TARUNA --}}
        <div class="mx-auto max-w-sm">

            <div class="overflow-hidden rounded-3xl border border-[#8b2635]/20 bg-white p-7 text-center shadow-md transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                <span class="inline-flex rounded-full bg-[#8b2635]/10 px-4 py-2 text-[10px] font-bold tracking-[0.18em] text-[#8b2635]">
                    KETUA KARANG TARUNA
                </span>

                @if ($chairman)

                    <div class="mx-auto mt-6 h-32 w-32 overflow-hidden rounded-2xl bg-slate-100">

                        @if ($chairman->foto)
                            <img
                                src="{{ asset('storage/' . $chairman->foto) }}"
                                alt="{{ $chairman->nama_lengkap }}"
                                class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-3xl font-bold text-slate-400">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($chairman->nama_lengkap, 0, 1)) }}
                            </div>
                        @endif

                    </div>

                    <h2 class="mt-5 text-xl font-bold text-slate-950">
                        {{ $chairman->nama_lengkap }}
                    </h2>

                @else

                    <div class="mx-auto mt-6 flex h-32 w-32 items-center justify-center rounded-2xl bg-slate-100">
                        <span class="text-3xl text-slate-300">?</span>
                    </div>

                    <h2 class="mt-5 font-semibold text-slate-400">
                        Belum ditentukan
                    </h2>

                @endif

            </div>

        </div>


        {{-- GARIS MENUJU PENGURUS INTI --}}
        <div class="mx-auto flex h-12 items-start justify-center">
            <div class="h-full w-px bg-slate-300"></div>
        </div>


        {{-- PENGURUS INTI --}}
        <div>

            <div class="mb-8 text-center">

                <p class="text-xs font-bold tracking-[0.2em] text-[#8b2635]">
                    MANAGEMENT TEAM
                </p>

                <h2 class="mt-2 text-2xl font-bold text-slate-950">
                    Pengurus Inti
                </h2>

            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($organizationRoles as $role => $label)

                    @php
                        $member = $positions->get($role);
                    @endphp

                    <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">

                        @if ($member && $member->foto)

                            <img
                                src="{{ asset('storage/' . $member->foto) }}"
                                alt="{{ $member->nama_lengkap }}"
                                class="h-16 w-16 shrink-0 rounded-xl object-cover">

                        @else

                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-[#8b2635]/10 text-xl font-bold text-[#8b2635]">
                                {{ $member ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->nama_lengkap, 0, 1)) : '?' }}
                            </div>

                        @endif

                        <div class="min-w-0">

                            <p class="text-[10px] font-bold tracking-wider text-[#8b2635]">
                                {{ strtoupper($label) }}
                            </p>

                            <h3 class="mt-1 truncate font-bold text-slate-900">
                                {{ $member?->nama_lengkap ?? 'Belum ditentukan' }}
                            </h3>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>


        {{-- PENGURUS LAINNYA --}}
        @if ($otherManagers->isNotEmpty())

            <div class="mt-16">

                <div class="mb-8 text-center">

                    <p class="text-xs font-bold tracking-[0.2em] text-[#8b2635]">
                        ORGANIZATION TEAM
                    </p>

                    <h2 class="mt-2 text-2xl font-bold text-slate-950">
                        Pengurus Lainnya
                    </h2>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ($otherManagers as $member)

                        <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">

                            @if ($member->foto)

                                <img
                                    src="{{ asset('storage/' . $member->foto) }}"
                                    alt="{{ $member->nama_lengkap }}"
                                    class="h-16 w-16 shrink-0 rounded-xl object-cover">

                            @else

                                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-[#8b2635]/10 text-xl font-bold text-[#8b2635]">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->nama_lengkap, 0, 1)) }}
                                </div>

                            @endif

                            <div class="min-w-0">

                                <p class="text-[10px] font-bold tracking-wider text-[#8b2635]">
                                    PENGURUS
                                </p>

                                <h3 class="mt-1 truncate font-bold text-slate-900">
                                    {{ $member->nama_lengkap }}
                                </h3>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif


        {{-- DIVISI --}}
        <div class="mt-20">

            <div class="mb-10 text-center">

                <p class="text-xs font-bold tracking-[0.2em] text-[#8b2635]">
                    DIVISION STRUCTURE
                </p>

                <h2 class="mt-2 text-2xl font-bold text-slate-950 sm:text-3xl">
                    Bidang dan Divisi
                </h2>

                <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-500">
                    Setiap divisi dipimpin oleh ketua divisi yang bertanggung jawab
                    atas pelaksanaan kegiatan dan program kerja bidangnya.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                @forelse ($divisions as $division)

                    @php
                        $divisionChairman = $division->members->first();
                    @endphp

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                        <div class="h-1.5 bg-[#8b2635]"></div>

                        <div class="p-6">

                            <h3 class="text-lg font-bold text-slate-950">
                                {{ $division->nama_divisi }}
                            </h3>

                            @if ($division->deskripsi)
                                <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">
                                    {{ $division->deskripsi }}
                                </p>
                            @endif

                            <div class="mt-6 flex items-center gap-4 border-t border-slate-100 pt-5">

                                @if ($divisionChairman && $divisionChairman->foto)

                                    <img
                                        src="{{ asset('storage/' . $divisionChairman->foto) }}"
                                        alt="{{ $divisionChairman->nama_lengkap }}"
                                        class="h-14 w-14 shrink-0 rounded-xl object-cover">

                                @else

                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#8b2635]/10 text-xl font-bold text-[#8b2635]">
                                        {{ $divisionChairman ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($divisionChairman->nama_lengkap, 0, 1)) : '?' }}
                                    </div>

                                @endif

                                <div class="min-w-0">

                                    <p class="text-[10px] font-bold tracking-wider text-[#8b2635]">
                                        KETUA DIVISI
                                    </p>

                                    <h4 class="mt-1 truncate font-semibold text-slate-900">
                                        {{ $divisionChairman?->nama_lengkap ?? 'Belum ditentukan' }}
                                    </h4>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">

                        <p class="font-semibold text-slate-500">
                            Belum ada data divisi.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

</main>

@endsection
