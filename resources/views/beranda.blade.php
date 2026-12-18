@extends('layouts.landing')

@section('title', 'TaskMate – Manajemen Tugas Kuliah')

@section('content')
    @php
        // Cari file karakter (webp/png/jpg/jpeg/svg) di public/images/karakter/
        $cariKarakter = function (string $nama) {
            foreach (['webp', 'png', 'jpg', 'jpeg', 'svg'] as $ext) {
                if (file_exists(public_path("images/karakter/{$nama}.{$ext}"))) {
                    return asset("images/karakter/{$nama}.{$ext}");
                }
            }
            return null;
        };
        $karakterKiri = $cariKarakter('karakter-kiri');
        $karakterKanan = $cariKarakter('karakter-kanan');
        $tampilPlaceholder = app()->environment('local');   // kotak bantu hanya muncul di lokal

        // Ikon kecil untuk mockup (SVG garis)
        $ikon = [
            'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'daftar' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
            'tambah' => '<path d="M12 5v14M5 12h14"/>',
            'saran' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/>',
            'belum' => '<circle cx="12" cy="12" r="8.5"/>',
            'sedang' => '<path d="M6 3h12M6 21h12M7 3v3.5a5 5 0 002 4l1.5 1.5-1.5 1.5a5 5 0 00-2 4V21M17 3v3.5a5 5 0 01-2 4L13.5 12l1.5 1.5a5 5 0 012 4V21"/>',
            'selesai' => '<circle cx="12" cy="12" r="8.5"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
        ];
        $svg = fn (string $k) => '<svg viewBox="0 0 24 24" class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.$ikon[$k].'</svg>';

        $menu = [
            ['Dashboard', 'dashboard', true, null],
            ['Daftar Tugas', 'daftar', false, $statistik[0]['angka']],
            ['Tambah Tugas', 'tambah', false, null],
            ['Tinjau Saran AI', 'saran', false, null],
        ];
        $kelasItem = 'flex items-center gap-2.5 rounded-xl px-3 py-2 text-[12px] font-medium';
    @endphp

    {{-- ================= HEADER ================= --}}
    <header class="flex shrink-0 items-center justify-between gap-3 px-4 py-4 sm:px-10 sm:py-5 lg:px-14">
        <a href="{{ route('beranda') }}" class="flex shrink-0 items-center gap-2 text-lg font-extrabold tracking-tight text-[#0b1020] sm:gap-2.5 sm:text-xl">
            <x-logo ukuran="h-8 w-8 sm:h-9 sm:w-9" />TaskMate
        </a>

        <div class="flex items-center gap-2 sm:gap-2.5">
            <a href="{{ route('masuk') }}"
               class="whitespace-nowrap rounded-lg border-b-[3px] border-[#b9cdf5] bg-[#dce8ff] px-3 py-2 text-xs font-semibold text-[#2f6fe0] transition hover:translate-y-px hover:border-b-2 sm:px-4 sm:text-sm">
                Masuk
            </a>
            <a href="{{ route('daftar') }}"
               class="whitespace-nowrap rounded-lg border-b-[3px] border-[#1d3f8f] bg-[#2f6fe0] px-3 py-2 text-xs font-semibold text-white transition hover:translate-y-px hover:border-b-2 sm:px-4 sm:text-sm">
                Daftar<span class="hidden sm:inline">&nbsp;gratis</span>
            </a>
        </div>
    </header>

    {{-- ================= HERO ================= --}}
    <section class="shrink-0 px-4 pt-3 text-center sm:px-5 sm:pt-8">
        <h1 class="mx-auto max-w-4xl text-[clamp(1.75rem,7.2vw,2.5rem)] font-extrabold leading-[1.08] tracking-tight text-[#0b1020] sm:text-5xl md:text-6xl lg:text-[4.4rem] [@media(max-height:780px)]:lg:text-[3.3rem]">
            Tugas kuliah beres,<br class="hidden sm:block">
            tanpa drama deadline.
            <span class="ml-1 inline-grid h-10 w-10 -rotate-6 place-items-center rounded-2xl bg-white align-middle shadow-[0_8px_22px_rgba(30,40,90,0.18)] ring-1 ring-black/5 sm:ml-2 sm:h-[4.4rem] sm:w-[4.4rem]">
                <x-logo ukuran="h-7 w-7 sm:h-[3.3rem] sm:w-[3.3rem]" />
            </span>
        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-[#2a2f45] sm:mt-5 sm:text-lg [@media(max-height:780px)]:mt-3 [@media(max-height:780px)]:sm:text-base">
            Catat, filter, dan prioritaskan semua tugasmu di satu tempat. Saran AI membantu memberi tag dan prioritas, tetapi kamu yang memutuskan sebelum apa pun tersimpan.
        </p>

        <a href="{{ route('daftar') }}"
           class="mt-5 inline-block rounded-lg border-b-[3px] border-[#1d3f8f] bg-[#2f6fe0] px-5 py-2.5 text-sm font-semibold text-white transition hover:translate-y-px hover:border-b-2 sm:mt-6 sm:px-6 sm:py-3 sm:text-base [@media(max-height:780px)]:mt-4">
            Buat akun gratis
        </a>
    </section>

    {{-- ================= PANGGUNG: MOCKUP + KARAKTER =================
         Di mobile: tinggi penuh sesuai isi mockup agar tidak terpotong; di md+: mengisi sisa layar & terpotong rapi di tepi bawah. --}}
    <section class="relative mx-auto mt-14 w-[min(1000px,76vw)] sm:mt-16 md:min-h-[380px] md:flex-1 [@media(max-height:780px)]:sm:mt-11"
             style="--sw: min(1000px, 76vw)">

        {{-- ===== KARAKTER =====
             Semua ukuran/posisi memakai --sw (= lebar mockup), jadi ikut mengecil/membesar bersama mockup.
             Keduanya berada DI BELAKANG mockup (z-0): tubuhnya "terselip" di balik tepi mockup, persis desain referensi.
             Tampil di semua ukuran layar (mobile hingga desktop). --}}

        <style>
            .tm-k-kanan { width: calc(var(--sw) * .52); right: calc(var(--sw) * -.115); top: calc(var(--sw) * -.11); }
            .tm-k-kanan-ph { height: calc(var(--sw) * .27); }
            .tm-k-kiri { width: calc(var(--sw) * .42); left: calc(var(--sw) * -.135); top: calc(var(--sw) * .10); }
            .tm-k-kiri-ph { height: calc(var(--sw) * .18); }
            @media (min-width: 768px) {
                .tm-k-kanan { width: calc(var(--sw) * .50); right: calc(var(--sw) * -.125); top: calc(var(--sw) * -.098); }
                .tm-k-kanan-ph { height: calc(var(--sw) * .26); }
                .tm-k-kiri { width: calc(var(--sw) * .40); left: calc(var(--sw) * -.15); top: calc(var(--sw) * .12); }
                .tm-k-kiri-ph { height: calc(var(--sw) * .17); }
            }
        </style>

        {{-- Karakter kanan: kepala di atas tepi atas mockup, kaki menjulur keluar di sisi kanan --}}
        @if ($karakterKanan)
            <img src="{{ $karakterKanan }}" alt="" aria-hidden="true" draggable="false"
                 class="tm-k-kanan pointer-events-none absolute z-0 max-w-none select-none">
        @elseif ($tampilPlaceholder)
            <div class="tm-k-kanan tm-k-kanan-ph absolute z-0 flex items-center justify-center rounded-2xl border-2 border-dashed border-[#2f6fe0]/50 p-2 text-center text-[10px] text-[#2f6fe0]">
                Taruh karakter-kanan.webp di public/images/karakter/
            </div>
        @endif

        {{-- Karakter kiri: kepala + ponsel yang mengintip dari balik tepi kiri mockup --}}
        @if ($karakterKiri)
            <img src="{{ $karakterKiri }}" alt="" aria-hidden="true" draggable="false"
                 class="tm-k-kiri pointer-events-none absolute z-0 max-w-none select-none">
        @elseif ($tampilPlaceholder)
            <div class="tm-k-kiri tm-k-kiri-ph absolute z-0 flex items-center justify-center rounded-2xl border-2 border-dashed border-[#2f6fe0]/50 p-2 text-center text-[10px] text-[#2f6fe0]">
                Taruh karakter-kiri.webp di public/images/karakter/
            </div>
        @endif

        {{-- MOCKUP DASHBOARD (hanya tampilan contoh: tidak bisa diklik, disembunyikan dari pembaca layar) --}}
        <div class="pointer-events-none relative z-10 mb-6 select-none overflow-hidden rounded-2xl border border-[#bfcdf0] bg-[#eef0f3] text-left shadow-[0_-10px_50px_-14px_rgba(47,111,224,0.4)] md:absolute md:inset-0 md:mb-0 md:rounded-b-none md:border-b-0"
             aria-hidden="true" inert>

            {{-- Bilah atas gelap --}}
            <div class="flex h-8 items-center justify-end bg-[#1c1d21] px-4 text-[10px] text-white/60">
                Nama Pengguna | <span class="ml-1 text-white underline">Keluar</span>
            </div>

            <div class="flex">
                {{-- ===== Sidebar neumorphic ===== --}}
                <div class="hidden shrink-0 p-3 md:block">
                    <div class="w-[222px] rounded-[20px] bg-[#eef0f3] p-3.5 shadow-[7px_7px_16px_#c3c7ce,-7px_-7px_16px_#ffffff]">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#eef0f3] shadow-[3px_4px_9px_rgba(198,202,209,0.85),-3px_-4px_9px_#ffffff]"><x-logo ukuran="h-6 w-6" /></span>
                                <span>
                                    <p class="text-[13px] font-bold leading-tight text-[#2b3140]">TaskMate</p>
                                    <p class="text-[8px] font-medium uppercase tracking-wider text-[#6f7683]">Tugas Kuliah</p>
                                </span>
                            </div>
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-[#6f7683]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 6l-6 6 6 6"/></svg>
                        </div>

                        <p class="mb-2 mt-4 px-2 text-[8px] font-bold uppercase tracking-[0.15em] text-[#6f7683]">Menu</p>
                        <div class="space-y-1">
                            @foreach ($menu as [$nama, $k, $aktif, $badge])
                                <div class="{{ $kelasItem }} {{ $aktif ? 'bg-[linear-gradient(145deg,#1d3f8f,#2f6fe0)] text-white shadow-[3px_5px_11px_rgba(29,63,143,0.3)]' : 'text-[#6f7683]' }}">
                                    {!! $svg($k) !!}<span class="flex-1 whitespace-nowrap">{{ $nama }}</span>
                                    @if ($badge !== null)
                                        <span class="grid h-4 min-w-[16px] place-items-center rounded-full bg-[#f26b3a] px-1 text-[9px] font-bold text-white">{{ $badge }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="my-3.5 h-px bg-[#d4d8de]"></div>

                        <p class="mb-2 px-2 text-[8px] font-bold uppercase tracking-[0.15em] text-[#6f7683]">Status Tugas</p>
                        <div class="space-y-1">
                            @foreach ([['Belum Dikerjakan', 'belum'], ['Sedang Dikerjakan', 'sedang'], ['Selesai', 'selesai']] as [$nama, $k])
                                <div class="{{ $kelasItem }} text-[#6f7683]">
                                    {!! $svg($k) !!}<span class="flex-1 whitespace-nowrap">{{ $nama }}</span>
                                    <span class="grid h-4 min-w-[16px] place-items-center rounded-full bg-[#f26b3a] px-1 text-[9px] font-bold text-white">{{ $perStatus[$nama] ?? 0 }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- ===== Isi dashboard ===== --}}
                <div class="min-w-0 flex-1 p-3 md:pl-1 md:pr-4 md:pt-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-[18px] font-bold leading-none text-[#17181c] sm:text-[22px]">Dashboard</p>
                        <span class="rounded-full bg-[#1c1d21] px-3 py-1.5 text-[10px] font-semibold text-white sm:px-3.5 sm:py-2 sm:text-[11px]">+ Tambah Tugas</span>
                    </div>

                    {{-- Kartu statistik --}}
                    <div class="mt-3.5 grid grid-cols-2 gap-2 sm:mt-4 sm:grid-cols-3 lg:grid-cols-5">
                        @foreach ($statistik as $s)
                            <div class="rounded-xl border border-[#e9eaee] bg-white p-2.5 shadow-[0_1px_2px_rgba(20,22,28,0.05)] sm:p-3 {{ $loop->last ? 'col-span-2 sm:col-span-1' : '' }}">
                                <p class="text-[10px] text-[#7c808b]">{{ $s['label'] }}</p>
                                <p class="mt-0.5 text-[22px] font-bold leading-tight sm:text-[26px] {{ $s['kelas'] ? 'text-[#eb5757]' : 'text-[#17181c]' }}">{{ $s['angka'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    {{-- Prioritas & mata kuliah --}}
                    <div class="mt-2.5 grid gap-2.5 md:grid-cols-2">
                        <div class="rounded-xl border border-[#e9eaee] bg-white p-3.5">
                            <p class="text-[12px] font-bold text-[#17181c]">Jumlah tugas per prioritas</p>
                            @foreach (['High', 'Medium', 'Low'] as $p)
                                <div class="flex justify-between gap-2 border-b border-[#e9eaee] py-1.5 text-[11px] text-[#17181c] last:border-0">
                                    <span>{{ $p }}</span><b>{{ $perPrioritas[$p] ?? 0 }}</b>
                                </div>
                            @endforeach
                        </div>

                        <div class="rounded-xl border border-[#e9eaee] bg-white p-3.5">
                            <p class="text-[12px] font-bold text-[#17181c]">Belum selesai per mata kuliah</p>
                            @foreach ($perMatkul as $matkul => $jumlah)
                                <div class="flex justify-between gap-2 border-b border-[#e9eaee] py-1.5 text-[11px] text-[#17181c] last:border-0">
                                    <span class="truncate">{{ $matkul }}</span><b class="shrink-0">{{ $jumlah }}</b>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Ringkasan mingguan --}}
                    <div class="mt-2.5 rounded-xl border border-[#e9eaee] bg-white p-3.5">
                        <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-3">
                            <div class="min-w-0">
                                <p class="text-[12px] font-bold text-[#17181c]">Ringkasan tugas mingguan</p>
                                <p class="text-[10px] text-[#7c808b]">Berisi tugas belum selesai dengan deadline dalam 7 hari ke depan.</p>
                            </div>
                            <span class="shrink-0 rounded-full border border-[#e9eaee] px-3 py-1.5 text-[10px] font-semibold text-[#17181c]">Ringkasan Mingguan AI</span>
                        </div>
                        <div class="mt-3 rounded-lg border border-dashed border-[#e9eaee] p-3 text-[11px] text-[#7c808b]">Tekan tombol untuk membuat ringkasan.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection