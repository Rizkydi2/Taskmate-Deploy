@extends('layouts.app')

@section('title', 'Log Pemanggilan AI (Admin) – TaskMate')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8">
        <h1 class="font-head text-2xl font-bold sm:text-3xl">Log Pemanggilan AI</h1>

        <form method="GET" action="{{ route('admin.log') }}" class="card mt-5">
            <h2 class="mb-3 font-bold">Filter</h2>
            <div class="grid items-end gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_1fr_1fr_1fr_auto]">
                <div class="min-w-0">
                    <label class="lb">Tanggal mulai</label>
                    <input type="date" name="dari" value="{{ request('dari') }}" class="inp">
                </div>
                <div class="min-w-0">
                    <label class="lb">Tanggal akhir</label>
                    <input type="date" name="sampai" value="{{ request('sampai') }}" class="inp">
                </div>
                <div class="min-w-0">
                    <label class="lb">Fitur</label>
                    <select name="fitur" class="inp">
                        <option value="">Semua fitur</option>
                        @foreach (['tagging', 'priority', 'summary'] as $f)
                            <option value="{{ $f }}" @selected(request('fitur') === $f)>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="lb">Status</label>
                    <select name="status" class="inp">
                        <option value="">Semua status</option>
                        @foreach (['sukses', 'timeout', 'gagal', 'tidak_valid'] as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-wrap gap-2 sm:col-span-2 xl:col-span-1">
                    <button type="submit" class="btn bp flex-1 sm:flex-none">Filter</button>
                    <a href="{{ route('admin.log') }}" class="btn flex-1 sm:flex-none">Reset Filter</a>
                </div>
            </div>
            @if ($galatFilter)
                <p class="er">{{ $galatFilter }}</p>
            @endif
        </form>

        <div class="card mt-4 overflow-x-auto !p-0">
            @if ($log->isNotEmpty())
                <table class="log-table w-full md:min-w-[760px]">
                    <thead class="bg-soft">
                        <tr>
                            @foreach (['Waktu (WIB)', 'Referensi pengguna', 'Fitur', 'Status', 'Latensi (ms)', 'Fallback dipakai', 'Kode galat'] as $h)
                                <th class="th">{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ln">
                        @foreach ($log as $l)
                            <tr>
                                <td class="td" data-label="Waktu (WIB)">{{ $l->waktu->translatedFormat('d M Y H:i') }} WIB</td>
                                <td class="td" data-label="Referensi pengguna">{{ $l->pengguna }}</td>
                                <td class="td" data-label="Fitur">{{ $l->fitur }}</td>
                                <td class="td" data-label="Status">
                                    <span class="chip {{ $l->status === 'sukses' ? '' : '!bg-br !text-on !border-br' }}">{{ $l->status }}</span>
                                </td>
                                <td class="td" data-label="Latensi (ms)">{{ $l->latensi ?? '—' }}</td>
                                <td class="td" data-label="Fallback dipakai">{{ $l->fallback ? 'Ya' : 'Tidak' }}</td>
                                <td class="td" data-label="Kode galat">{{ $l->kode ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="p-6 text-center text-sm text-mu sm:p-8">Belum ada log atau filter tidak cocok dengan data yang tersedia.</p>
            @endif
        </div>

        <style>
            @media (max-width: 767px) {
                .log-table, .log-table tbody, .log-table tr, .log-table td { display: block; width: 100%; }
                .log-table thead { display: none; }
                .log-table tr { padding: .75rem 1rem; }
                .log-table .td {
                    display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem;
                    padding: .35rem 0; text-align: right; word-break: break-word;
                }
                .log-table .td::before {
                    content: attr(data-label);
                    flex-shrink: 0; font-size: .75rem; font-weight: 600; color: var(--mu); text-align: left;
                }
            }
        </style>

        <p class="mt-3 rounded-xl border border-dashed border-ln p-3 text-xs text-mu">Urutan waktu terbaru di atas. Tabel hanya memuat metadata: tidak ada password, API key, judul, atau deskripsi tugas.</p>
    </div>
@endsection