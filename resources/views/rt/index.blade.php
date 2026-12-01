@extends('layouts.app')

@section('title', 'Rekap Suara')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-red-100 bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                Dashboard Data RT
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Rekap Suara</h1>
            <p class="mt-1 text-sm text-slate-600">Ringkasan koordinator dan anggota di setiap RT, lengkap dengan analisis data.</p>
        </div>
        <div class="grid grid-cols-2 gap-2 print:hidden sm:flex sm:flex-wrap">
            @auth
                <a href="{{ route('anggota.import.form') }}" class="btn-ghost !w-full sm:!w-auto">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 12 4-4m-4 4-4-4M4 20h16"/></svg>
                    Import Excel
                </a>
            @endauth
            <button type="button" onclick="window.print()" class="btn-ghost !w-full sm:!w-auto {{ auth()->check() ? '' : 'col-span-2' }}">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V3h12v6M6 18H4a1 1 0 0 1-1-1v-5a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v5a1 1 0 0 1-1 1h-2M6 14h12v7H6v-7Z"/></svg>
                Cetak rekap
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <div class="card p-4 sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-medium text-slate-500 sm:text-sm">Total DPT</p>
                <div class="rounded-lg bg-red-50 p-1.5 text-red-700 sm:p-2"><svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/></svg></div>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900 sm:mt-3 sm:text-3xl">{{ number_format($summary['dpt']) }}</p>
            <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Daftar Pemilih Tetap</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-medium text-slate-500 sm:text-sm">Suara Tercatat</p>
                <div class="rounded-lg bg-red-50 p-1.5 text-red-700 sm:p-2"><svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg></div>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900 sm:mt-3 sm:text-3xl">{{ number_format($summary['anggota']) }}</p>
            <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Dari {{ $summary['rt'] }} RT</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-medium text-slate-500 sm:text-sm">Cakupan Suara</p>
                <div class="rounded-lg bg-red-50 p-1.5 text-red-700 sm:p-2"><svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg></div>
            </div>
            <p class="mt-2 text-2xl font-bold text-slate-900 sm:mt-3 sm:text-3xl">{{ $summary['dpt'] > 0 ? number_format($summary['anggota'] / $summary['dpt'] * 100, 1) . '%' : '-' }}</p>
            <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Suara dibanding DPT</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-medium text-slate-500 sm:text-sm">Suara Lawan</p>
                <div class="rounded-lg bg-red-50 p-1.5 text-red-700 sm:p-2"><svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/></svg></div>
            </div>
            <p class="mt-2 text-2xl font-bold text-red-700 sm:mt-3 sm:text-3xl">{{ number_format($summary['suara_lawan']) }}</p>
            <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Total suara lawan</p>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-3 print:hidden">
        <div class="card min-w-0 p-4 sm:p-5 xl:col-span-3">
            <div class="mb-3 flex items-center gap-2 sm:mb-4">
                <div class="rounded-lg bg-red-50 p-2 text-red-700"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg></div>
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Perbandingan Suara per RT</h2>
                    <p class="text-xs text-slate-500">DPT, suara (hijau), dan suara lawan (merah).</p>
                </div>
            </div>
            <div class="h-64 sm:h-80"><canvas id="chartDptSuara"></canvas></div>
        </div>

    </div>

    <div class="card overflow-hidden">
        <div class="border-b border-slate-200 px-4 py-4 sm:px-5">
            <div class="flex items-center gap-2">
                <div class="rounded-lg bg-red-50 p-2 text-red-700"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg></div>
                <h2 class="text-base font-semibold text-slate-900">Ringkasan</h2>
            </div>
        </div>
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">RT</th>
                        <th class="px-5 py-3 font-semibold">Koordinator</th>
                        <th class="px-5 py-3 font-semibold">DPT</th>
                        <th class="px-5 py-3 font-semibold">Suara</th>
                        <th class="px-5 py-3 font-semibold">Suara Lawan</th>
                        <th class="px-5 py-3 font-semibold">Cakupan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($rts as $rt)
                        <tr class="hover:bg-red-50/20">
                            <td class="px-5 py-3 font-medium text-slate-900">{{ $rt->label }}</td>
                            <td class="px-5 py-3 text-slate-700">
                                @if ($rt->daftarKoordinator->isNotEmpty())
                                    {{ $rt->daftarKoordinator->pluck('nama')->join(', ') }}
                                @else
                                    <span class="text-slate-400">Tanpa koordinator</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-slate-700">{{ $rt->dpt }}</td>
                            <td class="px-5 py-3 font-medium text-emerald-700">{{ $rt->anggota_count }}</td>
                            <td class="px-5 py-3 font-medium text-red-700">{{ $rt->suara_lawan }}</td>
                            <td class="px-5 py-3">
                                @php $pct = $rt->dpt > 0 ? $rt->anggota_count / $rt->dpt * 100 : null; @endphp
                                @if ($pct !== null)
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-red-600" style="width: {{ min($pct, 100) }}%"></div></div>
                                        <span class="text-xs font-medium {{ $pct >= 80 ? 'text-emerald-700' : ($pct >= 50 ? 'text-amber-700' : 'text-slate-600') }}">{{ number_format($pct, 1) }}%</span>
                                    </div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data RT.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="divide-y divide-slate-100 md:hidden">
            @forelse ($rts as $rt)
                <div class="space-y-2 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-semibold text-slate-900">{{ $rt->label }}</p>
                        @php $pct = $rt->dpt > 0 ? $rt->anggota_count / $rt->dpt * 100 : null; @endphp
                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $pct !== null && $pct >= 80 ? 'bg-emerald-50 text-emerald-700' : ($pct !== null && $pct >= 50 ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ $pct !== null ? number_format($pct, 1).'%' : '-' }}</span>
                    </div>
                    <div class="flex flex-wrap gap-x-3 gap-y-1 text-xs text-slate-500">
                        <span>Suara: <strong class="text-emerald-700">{{ $rt->anggota_count }}</strong></span>
                        <span>Lawan: <strong class="text-red-700">{{ $rt->suara_lawan }}</strong></span>
                        <span>DPT: <strong class="text-slate-800">{{ $rt->dpt }}</strong></span>
                    </div>
                    <p class="text-sm text-slate-600">
                        <span class="font-medium text-slate-500">Koordinator:</span>
                        @if ($rt->daftarKoordinator->isNotEmpty())
                            {{ $rt->daftarKoordinator->pluck('nama')->join(', ') }}
                        @else
                            <span class="text-slate-400">Tanpa koordinator</span>
                        @endif
                    </p>
                </div>
            @empty
                <p class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data RT.</p>
            @endforelse
        </div>
    </div>

    <div class="card p-4 print:hidden">
        <label for="cari-anggota" class="label flex items-center gap-2">
            <svg class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.6-5.4a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
            Cari anggota
        </label>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <input type="search" id="cari-anggota" class="input" placeholder="Ketik nama anggota..." autocomplete="off">
            <p id="hasil-cari" class="text-sm font-medium text-slate-500 sm:whitespace-nowrap"></p>
        </div>
    </div>

    <div class="space-y-4" id="daftar-rt">
        @if ($rts->isNotEmpty())
            <div class="card p-3 print:hidden">
                <div class="flex w-full items-center gap-2 overflow-x-auto pb-1 [scrollbar-width:thin]" id="rt-tabs" role="tablist" aria-label="Daftar RT" style="-webkit-overflow-scrolling:touch;">
                    @foreach ($rts as $rt)
                        <button type="button" class="rt-tab inline-flex flex-none shrink-0 items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2 {{ $loop->first ? 'border-red-700 bg-red-700 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-red-200 hover:bg-red-50 hover:text-red-700' }}" data-rt-tab="{{ $rt->id }}" data-active="{{ $loop->first ? '1' : '0' }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                            <span>{{ $rt->label }}</span>
                            <span class="rt-tab-count rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $loop->first ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $rt->anggota_count }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        @forelse ($rts as $rt)
            <section class="card rt-card overflow-hidden {{ $loop->first ? '' : 'hidden' }} print:!block" data-rt-panel="{{ $rt->id }}" data-rt-label="{{ $rt->label }}">
                <div class="flex flex-col gap-4 border-b border-slate-200 px-4 py-4 sm:px-5 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-bold text-slate-900">{{ $rt->label }}</h2>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ $rt->anggota_count }} suara</span>
                            <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">{{ $rt->suara_lawan }} lawan</span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $rt->dpt }} DPT</span>
                            @php $pct = $rt->dpt > 0 ? $rt->anggota_count / $rt->dpt * 100 : null; @endphp
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $pct !== null && $pct >= 80 ? 'bg-emerald-50 text-emerald-700' : ($pct !== null && $pct >= 50 ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ $pct !== null ? number_format($pct,1).'%' : '-' }} cakupan</span>
                        </div>
                        @if ($rt->keterangan)
                            <p class="mt-1 text-sm text-slate-600">{{ $rt->keterangan }}</p>
                        @endif
                    </div>
                    @auth
                    <div class="grid grid-cols-2 gap-2 print:hidden sm:flex sm:flex-wrap">
                        <a href="{{ route('koordinator.create', ['rt_id' => $rt->id]) }}" class="btn-primary !w-full !px-3 !py-2 !text-xs sm:!w-auto sm:!text-sm"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>Koordinator</a>
                        <a href="{{ route('anggota.create', ['rt_id' => $rt->id]) }}" class="btn-primary !w-full !px-3 !py-2 !text-xs sm:!w-auto sm:!text-sm"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>Anggota</a>
                        <a href="{{ route('rt.edit', $rt) }}" class="btn-ghost !w-full sm:!w-auto"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/></svg>Ubah</a>
                        <form action="{{ route('rt.kosongkan', $rt) }}" method="POST" onsubmit="return confirm('Hapus semua data di {{ $rt->label }}? Semua koordinator dan anggota akan dihapus, tetapi RT tetap ada.');">
                            @csrf
                            <button type="submit" class="btn-ghost !w-full !border-amber-200 !text-amber-700 hover:!bg-amber-50 sm:!w-auto"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9.75 14.25 12m0 0 2.25 2.25M14.25 12l2.25-2.25M14.25 12 12 14.25m-2.58 4.92-6.374-6.375a1.125 1.125 0 0 1 0-1.59L9.42 4.83c.21-.211.497-.33.795-.33H19.5a2.25 2.25 0 0 1 2.25 2.25v10.5a2.25 2.25 0 0 1-2.25 2.25h-9.284c-.298 0-.585-.119-.795-.33Z"/></svg>Kosongkan</button>
                        </form>
                        <form action="{{ route('rt.destroy', $rt) }}" method="POST" class="col-span-2 sm:col-auto" onsubmit="return confirm('Hapus {{ $rt->label }}? Semua koordinator dan anggota di RT ini akan ikut terhapus.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger !w-full sm:!w-auto"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>Hapus RT</button>
                        </form>
                    </div>
                    @endauth
                </div>

                <div class="space-y-4 p-4 sm:p-5">
                    @forelse ($rt->daftarKoordinator as $koordinator)
                        <div class="rounded-xl border border-red-100 bg-red-50/30" data-collapse-container>
                            <div class="flex flex-col gap-3 border-b border-red-100 px-4 py-4 sm:flex-row sm:items-start sm:justify-between">
                                <button type="button" class="group flex min-w-0 flex-1 items-start gap-3 text-left" data-collapse-toggle aria-expanded="false" aria-controls="koordinator-{{ $koordinator->id }}">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 19.5a7.5 7.5 0 0 1 15 0"/></svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="break-words font-semibold text-slate-900">{{ $koordinator->nama }}</h3>
                                            <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">Koordinator</span>
                                            <span class="text-xs text-slate-500">{{ $koordinator->anggota->count() }} anggota</span>
                                        </div>
                                        <p class="mt-1 text-xs text-slate-400 print:hidden">Klik untuk lihat/sembunyikan anggota</p>
                                    </div>
                                    <svg class="mt-1 h-5 w-5 shrink-0 text-slate-400 transition-transform print:hidden" data-collapse-icon fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                                </button>
                                @auth
                                <div class="grid grid-cols-3 gap-2 print:hidden sm:flex sm:flex-wrap">
                                    <a href="{{ route('anggota.create', ['rt_id' => $rt->id, 'koordinator_id' => $koordinator->id]) }}" class="btn-ghost !min-h-[38px] !px-2 !py-1.5 !text-xs">Tambah</a>
                                    <a href="{{ route('koordinator.edit', $koordinator) }}" class="btn-ghost !min-h-[38px] !px-2 !py-1.5 !text-xs">Ubah</a>
                                    <form action="{{ route('koordinator.destroy', $koordinator) }}" method="POST" onsubmit="return confirm('Hapus koordinator {{ e($koordinator->nama) }}? {{ $koordinator->anggota->count() }} anggota akan dipindahkan ke Tanpa koordinator.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger !min-h-[38px] !w-full !px-2 !py-1.5 !text-xs">Hapus</button>
                                    </form>
                                </div>
                                @endauth
                            </div>
                            <div id="koordinator-{{ $koordinator->id }}" class="hidden px-3 py-3 print:!block sm:px-4 sm:py-4" data-collapse-content>
                                @if ($koordinator->anggota->isEmpty())
                                    <p class="text-sm text-slate-500">Belum ada anggota.</p>
                                @else
                                    <ul class="space-y-2">
                                        @foreach ($koordinator->anggota as $item)
                                            <li class="anggota-item flex flex-col gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2.5 sm:flex-row sm:items-center sm:justify-between" data-nama="{{ strtolower($item->nama) }}">
                                                <div class="flex min-w-0 items-center gap-2 text-sm text-slate-800">
                                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-red-400"></span>
                                                    <span class="break-words">{{ $item->nama }}</span>
                                                </div>
                                                @auth
                                                <div class="grid grid-cols-2 gap-2 print:hidden sm:flex">
                                                    <a href="{{ route('anggota.edit', $item) }}" class="btn-ghost !min-h-[36px] !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                                    <form action="{{ route('anggota.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus anggota {{ e($item->nama) }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-danger !min-h-[36px] !w-full !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                                    </form>
                                                </div>
                                                @endauth
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 px-4 py-5 text-sm text-slate-500">
                            Belum ada koordinator di RT ini.
                        </div>
                    @endforelse

                    @if ($rt->anggotaTanpaKoordinator->isNotEmpty())
                        <div class="rounded-xl border border-slate-200 bg-slate-50/70" data-collapse-container>
                            <button type="button" class="flex w-full items-center gap-3 border-b border-slate-200 px-4 py-4 text-left" data-collapse-toggle aria-expanded="false" aria-controls="tanpa-koordinator-{{ $rt->id }}">
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-semibold text-slate-900">Tanpa koordinator</h3>
                                    <p class="text-xs text-slate-500">{{ $rt->anggotaTanpaKoordinator->count() }} anggota · Klik untuk lihat/sembunyikan</p>
                                </div>
                                <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform print:hidden" data-collapse-icon fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                            </button>
                            <div id="tanpa-koordinator-{{ $rt->id }}" class="hidden px-3 py-3 print:!block sm:px-4 sm:py-4" data-collapse-content>
                                <ul class="space-y-2">
                                    @foreach ($rt->anggotaTanpaKoordinator as $item)
                                        <li class="anggota-item flex flex-col gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2.5 sm:flex-row sm:items-center sm:justify-between" data-nama="{{ strtolower($item->nama) }}">
                                            <div class="flex min-w-0 items-center gap-2 text-sm text-slate-800">
                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-slate-400"></span>
                                                <span class="break-words">{{ $item->nama }}</span>
                                            </div>
                                            @auth
                                            <div class="grid grid-cols-2 gap-2 print:hidden sm:flex">
                                                <a href="{{ route('anggota.edit', $item) }}" class="btn-ghost !min-h-[36px] !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                                <form action="{{ route('anggota.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus anggota {{ e($item->nama) }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-danger !min-h-[36px] !w-full !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                                </form>
                                            </div>
                                            @endauth
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if ($rt->daftarKoordinator->isEmpty() && $rt->anggotaTanpaKoordinator->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
                            RT ini belum memiliki koordinator maupun anggota.
                        </div>
                    @endif
                </div>
            </section>
        @empty
            <div class="card px-6 py-12 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-red-700">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-5H9v5H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-900">Belum ada RT</h2>
                <p class="mt-2 text-sm text-slate-600">Mulai dengan menambahkan data RT terlebih dahulu.</p>
                <a href="{{ route('rt.create') }}" class="btn-primary mt-5">Tambah RT</a>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const input = document.getElementById('cari-anggota');
        const hasil = document.getElementById('hasil-cari');
        const tabs = Array.from(document.querySelectorAll('[data-rt-tab]'));
        const panels = Array.from(document.querySelectorAll('[data-rt-panel]'));
        const normalize = (text) => (text || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();

        function styleTab(tab, active) {
            tab.dataset.active = active ? '1' : '0';
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.className = 'rt-tab inline-flex shrink-0 items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2 ' +
                (active ? 'border-red-700 bg-red-700 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-red-200 hover:bg-red-50 hover:text-red-700');
            const count = tab.querySelector('.rt-tab-count');
            if (count) count.className = 'rt-tab-count rounded-full px-2 py-0.5 text-[11px] font-semibold ' + (active ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600');
        }

        function setActiveRt(rtId) {
            tabs.forEach((tab) => styleTab(tab, tab.dataset.rtTab === rtId));
            panels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.rtPanel !== rtId));
        }

        tabs.forEach((tab) => tab.addEventListener('click', () => setActiveRt(tab.dataset.rtTab)));

        function setCollapse(container, open) {
            const toggle = container.querySelector('[data-collapse-toggle]');
            const content = container.querySelector('[data-collapse-content]');
            const icon = container.querySelector('[data-collapse-icon]');
            if (!content) return;
            content.classList.toggle('hidden', !open);
            if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (icon) icon.classList.toggle('rotate-180', open);
        }

        document.querySelectorAll('[data-collapse-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const container = btn.closest('[data-collapse-container]');
                const content = container?.querySelector('[data-collapse-content]');
                if (!content) return;
                setCollapse(container, content.classList.contains('hidden'));
            });
        });

        function applyFilter() {
            const q = normalize(input ? input.value : '');
            let visibleTotal = 0;
            let firstMatchRt = null;
            const activeRt = (tabs.find((t) => t.dataset.active === '1') || tabs[0])?.dataset.rtTab;

            panels.forEach((panel) => {
                const items = Array.from(panel.querySelectorAll('.anggota-item'));
                let visibleInPanel = 0;
                items.forEach((item) => {
                    const match = !q || normalize(item.dataset.nama || item.textContent).includes(q);
                    item.style.display = match ? '' : 'none';
                    if (match) visibleInPanel++;
                });
                visibleTotal += visibleInPanel;
                if (q && visibleInPanel > 0 && !firstMatchRt) firstMatchRt = panel.dataset.rtPanel;
                const tab = tabs.find((t) => t.dataset.rtTab === panel.dataset.rtPanel);
                const count = tab?.querySelector('.rt-tab-count');
                if (count) count.textContent = q ? visibleInPanel : items.length;

                panel.querySelectorAll('[data-collapse-container]').forEach((container) => {
                    const hasVisible = Array.from(container.querySelectorAll('.anggota-item')).some((i) => i.style.display !== 'none');
                    if (q) setCollapse(container, hasVisible);
                    else setCollapse(container, false);
                });
            });

            if (q) {
                const activePanel = panels.find((p) => p.dataset.rtPanel === activeRt);
                const activeHasMatch = activePanel && Array.from(activePanel.querySelectorAll('.anggota-item')).some((i) => i.style.display !== 'none');
                if (!activeHasMatch && firstMatchRt) setActiveRt(firstMatchRt);
            } else if (activeRt) {
                setActiveRt(activeRt);
            }

            if (hasil) hasil.textContent = q ? visibleTotal + ' anggota ditemukan' : '';
        }

        if (input) input.addEventListener('input', applyFilter);
        if (tabs[0]) setActiveRt(tabs[0].dataset.rtTab);

        const data = @json($chart);
        const red = '#b91c1c', redSoft = 'rgba(185,28,28,0.12)', slateSoft = 'rgba(100,116,139,0.18)';
        const grid = 'rgba(148,163,184,0.18)';
        const common = { responsive: true, maintainAspectRatio: false, plugins: { legend: { labels: { boxWidth: 12, usePointStyle: true, color: '#334155' } } }, scales: { x: { grid: { display: false }, ticks: { color: '#64748b' } }, y: { beginAtZero: true, ticks: { precision: 0, color: '#64748b' }, grid: { color: grid } } } };

        const green = '#16a34a', greenSoft = 'rgba(22,163,74,0.2)';
        const d = document.getElementById('chartDptSuara');
        if (d) new Chart(d, { type: 'bar', data: { labels: data.labels, datasets: [
            { label: 'DPT', data: data.dpt, backgroundColor: 'rgba(148,163,184,0.25)', borderColor: '#94a3b8', borderWidth: 1.5, borderRadius: 6 },
            { label: 'Suara', data: data.suara, backgroundColor: greenSoft, borderColor: green, borderWidth: 1.5, borderRadius: 6 },
            { label: 'Suara Lawan', data: data.suara_lawan, backgroundColor: 'rgba(220,38,38,0.2)', borderColor: '#dc2626', borderWidth: 1.5, borderRadius: 6 }
        ] }, options: common });
    })();
</script>
@endpush
