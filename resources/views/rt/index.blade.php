@extends('layouts.app')

@section('title', $shareTitle ?? 'Rekap Suara')

@section('content')
<div class="space-y-6">
    @php
        $isPublicShare = $publicShare ?? false;
        $isSingleRtShare = $singleRtShare ?? false;
    @endphp
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between print:hidden">
        <div class="min-w-0">
            <div class="mb-2 inline-flex items-center gap-2 rounded-full border {{ $isPublicShare ? 'border-slate-200 bg-slate-50 text-slate-700' : 'border-red-100 bg-red-50 text-red-700' }} px-3 py-1 text-xs font-semibold">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                {{ $isPublicShare ? ($isSingleRtShare ? 'Link Share RT' : 'Link Share Publik') : 'Dashboard Data RT' }}
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $isSingleRtShare ? ($rts->first()?->label ?? 'Rekap RT') : 'Rekap Suara' }}</h1>
            <p class="mt-1 text-sm text-slate-600">{{ $isPublicShare ? 'Tampilan read-only. Data hanya dapat dilihat, tidak dapat diubah.' : 'Ringkasan koordinator dan anggota di setiap RT, lengkap dengan analisis data.' }}</p>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
            @auth
                @unless($isPublicShare)
                <a href="{{ route('anggota.import.form') }}" class="btn-ghost !w-full sm:!w-auto">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 12 4-4m-4 4-4-4M4 20h16"/></svg>
                    Import Excel
                </a>
                @endunless
            @endauth
            <button type="button" onclick="prepareRekapPrint(); window.print();" class="btn-ghost !w-full sm:!w-auto {{ auth()->check() && !($isPublicShare ?? false) ? '' : 'col-span-2' }}">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V3h12v6M6 18H4a1 1 0 0 1-1-1v-5a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v5a1 1 0 0 1-1 1h-2M6 14h12v7H6v-7Z"/></svg>
                Cetak
            </button>
        </div>
    </div>

    <div class="hidden print:block">
        <h1 class="text-xl font-bold text-black">{{ $isSingleRtShare ? ($rts->first()?->label ?? 'Rekap RT') : 'Rekap Suara' }}</h1>
    </div>

    <div class="hidden print:block print-summary">
        <h2 class="print-summary-title">Rekap per RT</h2>
        <table class="print-table print-summary-table">
            <thead>
                <tr>
                    <th>RT</th>
                    <th>DPT</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rts as $rt)
                    <tr>
                        <td>{{ $rt->label }}</td>
                        <td>{{ number_format($rt->dpt) }}</td>
                        <td>{{ number_format($rt->anggota_count) }}</td>
                    </tr>
                @endforeach
                <tr class="print-summary-total">
                    <th>Total keseluruhan ({{ number_format($summary['rt']) }} RT)</th>
                    <td>{{ number_format($summary['dpt']) }}</td>
                    <td>{{ number_format($summary['anggota']) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    @auth
    @if(!($publicShare ?? false) && isset($globalShareUrl))
    <div class="card p-4 sm:p-5 print:hidden">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <div class="flex items-center gap-2 text-sm font-semibold text-slate-900">
                    <div class="rounded-lg bg-red-50 p-2 text-red-700"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg></div>
                    Link Share Publik (Read-Only)
                </div>
                <p class="mt-1 text-sm text-slate-500">Bagikan link ini agar orang lain bisa melihat semua RT tanpa bisa mengubah data.</p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <input type="text" readonly value="{{ $globalShareUrl }}" class="input !bg-slate-50 !text-xs sm:!w-[360px]" onclick="this.select()">
                <div class="grid grid-cols-2 gap-2 sm:flex">
                    <button type="button" class="btn-ghost !text-xs" data-copy-link="{{ $globalShareUrl }}">Salin</button>
                    <form action="{{ route('rt.share.regenerate') }}" method="POST" onsubmit="return confirm('Perbarui link share semua RT? Link lama tidak akan bisa dibuka.');">
                        @csrf
                        <button type="submit" class="btn-ghost !w-full !text-xs !border-amber-200 !text-amber-700 hover:!bg-amber-50">Perbarui</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endauth

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4 print:hidden">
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

    <div class="card overflow-hidden print:hidden">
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
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data RT.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

        @if ($rts->isNotEmpty())
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between print:hidden">
                <div class="relative w-full sm:max-w-md">
                    <label for="cariAnggota" class="sr-only">Cari nama anggota</label>
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    </div>
                    <input type="search" id="cariAnggota" placeholder="Cari nama anggota..." class="block w-full rounded-xl border-slate-300 py-2.5 pl-10 pr-3 text-sm shadow-sm focus:border-red-500 focus:ring-red-500">
                </div>
                <p id="hasilCari" class="shrink-0 text-sm text-slate-500"></p>
            </div>
            @unless($isSingleRtShare)
            <div class="flex gap-2 overflow-x-auto pb-1 print:hidden" id="rtTabs" role="tablist" aria-label="Pilih RT">
                @foreach ($rts as $rt)
                    <button type="button" role="tab" data-rt-tab="{{ $rt->id }}" data-active="{{ $loop->first ? '1' : '0' }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" class="rt-tab inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-xl border px-3.5 py-2.5 text-sm font-semibold transition {{ $loop->first ? 'border-red-700 bg-red-700 text-white shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:border-red-200 hover:bg-red-50 hover:text-red-800' }}">
                        <span>{{ $rt->label }}</span>
                        <span class="rt-tab-count rounded-md px-1.5 py-0.5 text-[11px] font-bold {{ $loop->first ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $rt->anggota_count }}</span>
                    </button>
                @endforeach
            </div>
            @endunless
        @endif

        @forelse ($rts as $rt)
            <section class="rt-card {{ $loop->first ? '' : 'hidden' }} print:!block" data-rt-panel="{{ $rt->id }}" data-rt-label="{{ $rt->label }}">
                <div class="card overflow-hidden print:hidden">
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
                    @unless($isPublicShare)
                    <div class="grid grid-cols-2 gap-2 print:hidden sm:flex sm:flex-wrap">
                        <button type="button" class="btn-ghost !w-full sm:!w-auto" data-select-mode-toggle="{{ $rt->id }}" aria-pressed="false">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            <span data-select-mode-label>Pilih Anggota</span>
                        </button>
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
                    @endunless
                    @endauth
                </div>

                <div class="space-y-4 p-4 sm:p-5">
                    @auth
                    @unless($isPublicShare)
                    <div class="flex flex-col gap-2 rounded-xl border border-slate-200 bg-slate-50/70 p-3 print:hidden sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-slate-700">Link share {{ $rt->label }} (read-only)</p>
                            <p class="truncate text-[11px] text-slate-500">{{ route('share.rt', ['token' => $rt->share_token]) }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0">
                            <button type="button" class="btn-ghost !min-h-[34px] !px-2.5 !py-1.5 !text-xs" data-copy-link="{{ route('share.rt', ['token' => $rt->share_token]) }}">Salin Link</button>
                            <form action="{{ route('rt.share.regenerate.single', $rt) }}" method="POST" onsubmit="return confirm('Perbarui link share {{ $rt->label }}? Link lama tidak akan bisa dibuka.');">
                                @csrf
                                <button type="submit" class="btn-ghost !min-h-[34px] !w-full !px-2.5 !py-1.5 !text-xs !border-amber-200 !text-amber-700 hover:!bg-amber-50">Perbarui</button>
                            </form>
                        </div>
                    </div>
                    <div class="hidden rounded-xl border border-red-200 bg-red-50/60 p-3 print:hidden" data-bulk-bar="{{ $rt->id }}">
                        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900"><span data-bulk-count>0</span> anggota dipilih</p>
                                <p class="text-xs text-slate-500">Pilih anggota dalam {{ $rt->label }}, lalu pindahkan ke koordinator tujuan.</p>
                                <div class="mt-2">
                                    <label class="sr-only" for="bulk-search-{{ $rt->id }}">Cari anggota di {{ $rt->label }}</label>
                                    <input id="bulk-search-{{ $rt->id }}" type="search" class="input !py-2 !text-sm" placeholder="Cari anggota di {{ $rt->label }}..." data-bulk-search>
                                    <p class="mt-1 text-xs text-slate-500" aria-live="polite" data-bulk-search-results></p>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                <label class="sr-only" for="bulk-target-{{ $rt->id }}">Pindahkan ke</label>
                                <select id="bulk-target-{{ $rt->id }}" class="input !py-2 !text-sm sm:!w-64" data-bulk-target>
                                    <option value="">Pindah ke...</option>
                                    <option value="__none__">Tanpa koordinator</option>
                                    @foreach ($rt->daftarKoordinator as $koordinator)
                                        <option value="{{ $koordinator->id }}">{{ $koordinator->nama }}</option>
                                    @endforeach
                                </select>
                                <div class="grid grid-cols-2 gap-2 sm:flex">
                                    <button type="button" class="btn-primary !min-h-[40px] !px-3 !py-2 !text-xs" data-bulk-apply disabled>Pindahkan</button>
                                    <button type="button" class="btn-ghost !min-h-[40px] !px-3 !py-2 !text-xs" data-bulk-cancel>Batal</button>
                                </div>
                            </div>
                        </div>
                        <p class="mt-2 hidden text-xs" data-bulk-status></p>
                    </div>
                    @endunless
                    @endauth
                    @forelse ($rt->daftarKoordinator as $koordinator)
                        <div class="rounded-xl border border-red-100 bg-red-50/30" data-collapse-container data-group-container data-group-id="{{ $koordinator->id }}">
                            <div class="flex flex-col gap-3 border-b border-red-100 px-4 py-4 sm:flex-row sm:items-start sm:justify-between">
                                <button type="button" class="group flex min-w-0 flex-1 items-start gap-3 text-left" data-collapse-toggle aria-expanded="false" aria-controls="koordinator-{{ $koordinator->id }}">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 19.5a7.5 7.5 0 0 1 15 0"/></svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="break-words font-semibold text-slate-900" data-group-name>{{ $koordinator->nama }}</h3>
                                            <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">Koordinator</span>
                                            <span class="text-xs text-slate-500" data-group-count>{{ $koordinator->anggota->count() }} anggota</span>
                                        </div>
                                        <p class="mt-1 text-xs text-slate-400 print:hidden">Klik untuk lihat/sembunyikan anggota</p>
                                    </div>
                                    <svg class="mt-1 h-5 w-5 shrink-0 text-slate-400 transition-transform print:hidden" data-collapse-icon fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                                </button>
                                @auth
                                @unless($isPublicShare)
                                <div class="grid grid-cols-4 gap-2 print:hidden sm:flex sm:flex-wrap sm:items-center">
                                    <label class="hidden items-center gap-1.5 rounded-lg border border-red-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-600 sm:min-h-[38px]" data-select-control>
                                        <input type="checkbox" class="rounded border-slate-300 text-red-700 focus:ring-red-500" data-select-all>
                                        <span>Pilih grup</span>
                                    </label>
                                    <a href="{{ route('anggota.create', ['rt_id' => $rt->id, 'koordinator_id' => $koordinator->id]) }}" class="btn-ghost !min-h-[38px] !px-2 !py-1.5 !text-xs">Tambah</a>
                                    <a href="{{ route('koordinator.edit', $koordinator) }}" class="btn-ghost !min-h-[38px] !px-2 !py-1.5 !text-xs">Ubah</a>
                                    <form action="{{ route('koordinator.destroy', $koordinator) }}" method="POST" onsubmit="return confirm('Hapus koordinator {{ e($koordinator->nama) }}? {{ $koordinator->anggota->count() }} anggota akan dipindahkan ke Tanpa koordinator.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger !min-h-[38px] !w-full !px-2 !py-1.5 !text-xs">Hapus</button>
                                    </form>
                                </div>
                                @endunless
                                @endauth
                            </div>
                            <div id="koordinator-{{ $koordinator->id }}" class="hidden px-3 py-3 print:!block sm:px-4 sm:py-4" data-collapse-content>
                                <ul class="space-y-2" data-group-list>
                                    @foreach ($koordinator->anggota as $item)
                                        <li class="anggota-item flex flex-col gap-2 rounded-lg border border-red-100 bg-white px-3 py-2.5 sm:flex-row sm:items-center sm:justify-between" data-anggota-id="{{ $item->id }}" data-group-id="{{ $koordinator->id }}" data-nama="{{ strtolower($item->nama) }}">
                                            <div class="flex min-w-0 items-center gap-2 text-sm text-slate-800">
                                                <label class="hidden shrink-0 items-center" data-select-control>
                                                    <input type="checkbox" class="anggota-select rounded border-slate-300 text-red-700 focus:ring-red-500" value="{{ $item->id }}" aria-label="Pilih {{ $item->nama }}">
                                                </label>
                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-red-400"></span>
                                                <span class="break-words">{{ $item->nama }}</span>
                                            </div>
                                            @auth
                                            @unless($isPublicShare)
                                            <div class="grid grid-cols-2 gap-2 print:hidden sm:flex">
                                                <a href="{{ route('anggota.edit', $item) }}" class="btn-ghost !min-h-[36px] !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                                <form action="{{ route('anggota.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus anggota {{ e($item->nama) }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-danger !min-h-[36px] !w-full !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                                </form>
                                            </div>
                                            @endunless
                                            @endauth
                                        </li>
                                    @endforeach
                                </ul>
                                <p class="text-sm text-slate-500 {{ $koordinator->anggota->isNotEmpty() ? 'hidden' : '' }}" data-empty-group>Belum ada anggota.</p>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                            Belum ada koordinator.
                        </div>
                    @endforelse

                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 {{ $rt->anggotaTanpaKoordinator->isEmpty() ? 'hidden' : '' }}" data-collapse-container data-group-container data-group-id="" data-tanpa-koordinator-group>
                        <div class="flex flex-col gap-3 border-b border-slate-200 px-4 py-4 sm:flex-row sm:items-start sm:justify-between">
                            <button type="button" class="flex min-w-0 flex-1 items-center gap-3 text-left" data-collapse-toggle aria-expanded="false" aria-controls="tanpa-koordinator-{{ $rt->id }}">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-semibold text-slate-900" data-group-name>Tanpa koordinator</h3>
                                        <span class="text-xs text-slate-500" data-group-count>{{ $rt->anggotaTanpaKoordinator->count() }} anggota</span>
                                    </div>
                                    <p class="text-xs text-slate-500">Klik untuk lihat/sembunyikan</p>
                                </div>
                                <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform print:hidden" data-collapse-icon fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                            </button>
                            @auth
                            @unless($isPublicShare)
                            <label class="hidden items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs font-medium text-slate-600 print:hidden sm:min-h-[38px]" data-select-control>
                                <input type="checkbox" class="rounded border-slate-300 text-red-700 focus:ring-red-500" data-select-all>
                                <span>Pilih grup</span>
                            </label>
                            @endunless
                            @endauth
                        </div>
                        <div id="tanpa-koordinator-{{ $rt->id }}" class="hidden px-3 py-3 print:!block sm:px-4 sm:py-4" data-collapse-content>
                            <ul class="space-y-2" data-group-list>
                                @foreach ($rt->anggotaTanpaKoordinator as $item)
                                    <li class="anggota-item flex flex-col gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2.5 sm:flex-row sm:items-center sm:justify-between" data-anggota-id="{{ $item->id }}" data-group-id="" data-nama="{{ strtolower($item->nama) }}">
                                        <div class="flex min-w-0 items-center gap-2 text-sm text-slate-800">
                                            <label class="hidden shrink-0 items-center" data-select-control>
                                                <input type="checkbox" class="anggota-select rounded border-slate-300 text-red-700 focus:ring-red-500" value="{{ $item->id }}" aria-label="Pilih {{ $item->nama }}">
                                            </label>
                                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-slate-400"></span>
                                            <span class="break-words">{{ $item->nama }}</span>
                                        </div>
                                        @auth
                                        @unless($isPublicShare)
                                        <div class="grid grid-cols-2 gap-2 print:hidden sm:flex">
                                            <a href="{{ route('anggota.edit', $item) }}" class="btn-ghost !min-h-[36px] !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                            <form action="{{ route('anggota.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus anggota {{ e($item->nama) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger !min-h-[36px] !w-full !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                            </form>
                                        </div>
                                        @endunless
                                        @endauth
                                    </li>
                                @endforeach
                            </ul>
                            <p class="text-sm text-slate-500 {{ $rt->anggotaTanpaKoordinator->isNotEmpty() ? 'hidden' : '' }}" data-empty-group>Belum ada anggota.</p>
                        </div>
                    </div>
                </div>

                <div class="hidden print:block print-report {{ $loop->first ? '' : 'print-rt-new-page' }}">
                    <div class="print-rt">
                        <table class="print-table">
                            <thead>
                                <tr>
                                    <th colspan="3" class="print-table-rt-title">{{ $rt->label }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rt->daftarKoordinator as $koordinator)
                                    <tr class="print-group-row">
                                            <th colspan="3">Koordinator: {{ $koordinator->nama }}</th>
                                    </tr>
                                    @foreach ($koordinator->anggota->chunk(3) as $anggotaRow)
                                            <tr class="print-member-row">
                                                @foreach ($anggotaRow as $item)
                                                    <td>{{ $item->nama }}</td>
                                                @endforeach
                                                @for ($column = $anggotaRow->count(); $column < 3; $column++)
                                                    <td></td>
                                                @endfor
                                            </tr>
                                    @endforeach
                                @endforeach

                                @if ($rt->anggotaTanpaKoordinator->isNotEmpty())
                                    @foreach ($rt->anggotaTanpaKoordinator->chunk(3) as $anggotaRow)
                                            <tr class="print-member-row">
                                                @foreach ($anggotaRow as $item)
                                                    <td>{{ $item->nama }}</td>
                                                @endforeach
                                                @for ($column = $anggotaRow->count(); $column < 3; $column++)
                                                    <td></td>
                                                @endfor
                                            </tr>
                                    @endforeach
                                @endif

                                @if ($rt->anggota_count === 0)
                                    <tr>
                                        <td colspan="3" class="print-empty">Belum ada anggota di RT ini.</td>
                                    </tr>
                                @endif
                                <tr class="print-rt-summary">
                                    <td colspan="3">
                                        <strong>Rekap {{ $rt->label }}</strong>
                                        · DPT: {{ number_format($rt->dpt) }}
                                        · Total: {{ number_format($rt->anggota_count) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @empty
            <div class="card px-4 py-14 text-center sm:px-6 print:hidden">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/></svg>
                </div>
                <h3 class="mt-4 text-base font-semibold text-slate-900">Belum ada data RT</h3>
                <p class="mt-1 text-sm text-slate-500">Mulai dengan menambahkan RT, lalu isi koordinator dan anggotanya.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const csrf = @json(csrf_token());
        const bulkMoveUrl = @json(route('anggota.bulk-move'));

        document.querySelectorAll('[data-copy-link]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const url = btn.dataset.copyLink;
                try { await navigator.clipboard.writeText(url); btn.textContent = 'Tersalin'; }
                catch (_) { const i = document.createElement('input'); i.value = url; document.body.appendChild(i); i.select(); document.execCommand('copy'); i.remove(); btn.textContent = 'Tersalin'; }
                setTimeout(() => { btn.textContent = btn.closest('[data-rt-panel]') ? 'Salin Link' : 'Salin'; }, 1400);
            });
        });

        const input = document.getElementById('cariAnggota');
        const hasil = document.getElementById('hasilCari');
        const tabs = Array.from(document.querySelectorAll('[data-rt-tab]'));
        const panels = Array.from(document.querySelectorAll('[data-rt-panel]'));
        const normalize = (s) => (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

        function setActiveRt(rtId) {
            tabs.forEach((t) => {
                const active = t.dataset.rtTab === String(rtId);
                t.dataset.active = active ? '1' : '0';
                t.setAttribute('aria-selected', active ? 'true' : 'false');
                t.classList.toggle('border-red-700', active);
                t.classList.toggle('bg-red-700', active);
                t.classList.toggle('text-white', active);
                t.classList.toggle('shadow-sm', active);
                t.classList.toggle('border-slate-200', !active);
                t.classList.toggle('bg-white', !active);
                t.classList.toggle('text-slate-700', !active);
                const count = t.querySelector('.rt-tab-count');
                if (count) {
                    count.classList.toggle('bg-white/20', active);
                    count.classList.toggle('text-white', active);
                    count.classList.toggle('bg-slate-100', !active);
                    count.classList.toggle('text-slate-600', !active);
                }
            });
            panels.forEach((p) => p.classList.toggle('hidden', p.dataset.rtPanel !== String(rtId)));
        }

        tabs.forEach((t) => t.addEventListener('click', () => setActiveRt(t.dataset.rtTab)));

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

        function visibleItems(panel) {
            return Array.from(panel.querySelectorAll('.anggota-item')).filter((i) => i.style.display !== 'none');
        }

        function updateGroupCounts(panel) {
            panel.querySelectorAll('[data-group-container]').forEach((group) => {
                const count = group.querySelectorAll('.anggota-item').length;
                const countEl = group.querySelector('[data-group-count]');
                if (countEl) countEl.textContent = count + ' anggota';
            });
        }

        function syncBulkState(panel) {
            const bar = panel.querySelector('[data-bulk-bar]');
            const toggle = panel.querySelector('[data-select-mode-toggle]');
            if (!bar || !toggle) return;
            const active = toggle.getAttribute('aria-pressed') === 'true';
            bar.classList.toggle('hidden', !active);
            panel.querySelectorAll('[data-select-control]').forEach((el) => {
                el.classList.toggle('hidden', !active);
                el.classList.toggle('inline-flex', active);
            });
            panel.querySelectorAll('[data-select-all]').forEach((all) => {
                const group = all.closest('[data-group-container]');
                const items = Array.from(group.querySelectorAll('.anggota-select')).filter((c) => c.closest('.anggota-item').style.display !== 'none');
                const checked = items.filter((c) => c.checked);
                all.checked = items.length > 0 && checked.length === items.length;
                all.indeterminate = checked.length > 0 && checked.length < items.length;
            });
            const selected = panel.querySelectorAll('.anggota-select:checked');
            bar.querySelector('[data-bulk-count]').textContent = selected.length;
            const target = bar.querySelector('[data-bulk-target]');
            bar.querySelector('[data-bulk-apply]').disabled = selected.length === 0 || !target.value;
        }

        function clearBulkSelection(panel) {
            panel.querySelectorAll('.anggota-select').forEach((c) => { c.checked = false; });
            const bar = panel.querySelector('[data-bulk-bar]');
            if (bar) {
                bar.querySelector('[data-bulk-target]').value = '';
                bar.querySelector('[data-bulk-search]').value = '';
                setBulkStatus(bar);
            }
            applyFilter(true);
        }

        function setBulkStatus(bar, message, type) {
            const el = bar.querySelector('[data-bulk-status]');
            if (!el) return;
            if (!message) { el.textContent = ''; el.className = 'mt-2 hidden text-xs'; return; }
            el.textContent = message;
            el.className = 'mt-2 text-xs ' + (type === 'error' ? 'text-rose-700' : 'text-emerald-700');
        }

        function applyFilter(preserveCollapse = false) {
            const q = normalize(input ? input.value : '');
            let visibleTotal = 0;
            let firstMatchRt = null;
            const activeRt = (tabs.find((t) => t.dataset.active === '1') || tabs[0])?.dataset.rtTab;

            panels.forEach((panel) => {
                const items = Array.from(panel.querySelectorAll('.anggota-item'));
                const panelQuery = normalize(panel.querySelector('[data-bulk-search]')?.value || '');
                const isSearching = Boolean(q || panelQuery);
                let visibleInPanel = 0;
                items.forEach((item) => {
                    const normalizedName = normalize(item.dataset.nama || item.textContent);
                    const match = (!q || normalizedName.includes(q)) && (!panelQuery || normalizedName.includes(panelQuery));
                    item.style.display = match ? '' : 'none';
                    if (match) visibleInPanel++;
                });
                visibleTotal += visibleInPanel;
                if (q && visibleInPanel > 0 && !firstMatchRt) firstMatchRt = panel.dataset.rtPanel;
                const tab = tabs.find((t) => t.dataset.rtTab === panel.dataset.rtPanel);
                const count = tab?.querySelector('.rt-tab-count');
                if (count) count.textContent = isSearching ? visibleInPanel : items.length;

                panel.querySelectorAll('[data-collapse-container]').forEach((container) => {
                    const hasVisible = Array.from(container.querySelectorAll('.anggota-item')).some((i) => i.style.display !== 'none');
                    if (isSearching) setCollapse(container, hasVisible);
                    else if (!preserveCollapse && container.querySelector('[data-bulk-bar]')?.dataset.keepOpen !== '1') setCollapse(container, false);
                });
                const searchResults = panel.querySelector('[data-bulk-search-results]');
                if (searchResults) searchResults.textContent = panelQuery ? `${visibleInPanel} anggota ditemukan` : '';
                syncBulkState(panel);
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

        document.querySelectorAll('[data-select-mode-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const panel = btn.closest('[data-rt-panel]');
                const active = btn.getAttribute('aria-pressed') === 'true';
                btn.setAttribute('aria-pressed', active ? 'false' : 'true');
                btn.classList.toggle('!border-red-300', !active);
                btn.classList.toggle('!bg-red-50', !active);
                btn.classList.toggle('!text-red-800', !active);
                btn.querySelector('[data-select-mode-label]').textContent = active ? 'Pilih Anggota' : 'Selesai Pilih';
                if (active) clearBulkSelection(panel); else syncBulkState(panel);
            });
        });

        document.querySelectorAll('[data-select-all]').forEach((all) => {
            all.addEventListener('change', () => {
                const panel = all.closest('[data-rt-panel]');
                const group = all.closest('[data-group-container]');
                group.querySelectorAll('.anggota-select').forEach((c) => {
                    if (c.closest('.anggota-item').style.display !== 'none') c.checked = all.checked;
                });
                syncBulkState(panel);
            });
        });

        document.querySelectorAll('.anggota-select').forEach((c) => {
            c.addEventListener('change', () => syncBulkState(c.closest('[data-rt-panel]')));
        });

        document.querySelectorAll('[data-bulk-cancel]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const panel = btn.closest('[data-rt-panel]');
                clearBulkSelection(panel);
                const toggle = panel.querySelector('[data-select-mode-toggle]');
                if (toggle && toggle.getAttribute('aria-pressed') === 'true') toggle.click();
            });
        });

        document.querySelectorAll('[data-bulk-target]').forEach((sel) => {
            sel.addEventListener('change', () => syncBulkState(sel.closest('[data-rt-panel]')));
        });

        document.querySelectorAll('[data-bulk-search]').forEach((search) => {
            search.addEventListener('input', applyFilter);
        });

        async function bulkMove(panel) {
            const bar = panel.querySelector('[data-bulk-bar]');
            const target = bar.querySelector('[data-bulk-target]').value;
            const ids = Array.from(panel.querySelectorAll('.anggota-select:checked')).map((c) => c.value);
            if (!target || ids.length === 0) return;
            const targetName = bar.querySelector('[data-bulk-target] option:checked').textContent;
            if (!confirm(`Pindahkan ${ids.length} anggota ke ${targetName}?`)) return;

            const applyBtn = bar.querySelector('[data-bulk-apply]');
            applyBtn.disabled = true; applyBtn.textContent = 'Memindahkan...'; setBulkStatus(bar);
            try {
                const res = await fetch(bulkMoveUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ rt_id: panel.dataset.rtPanel, koordinator_id: target === '__none__' ? '' : target, anggota_ids: ids })
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) throw new Error(data.message || 'Gagal memindahkan anggota.');
                const destId = target === '__none__' ? '' : String(target);
                const destGroup = panel.querySelector(`[data-group-container][data-group-id="${destId}"]`);
                if (destGroup) {
                    destGroup.classList.remove('hidden');
                    const list = destGroup.querySelector('[data-group-list]');
                    ids.forEach((id) => {
                        const item = panel.querySelector(`.anggota-item[data-anggota-id="${id}"]`);
                        if (!item || !list) return;
                        item.dataset.groupId = destId;
                        const checkbox = item.querySelector('.anggota-select');
                        if (checkbox) checkbox.checked = false;
                        list.appendChild(item);
                    });
                    setCollapse(destGroup, true);
                }

                panel.querySelectorAll('[data-group-container]').forEach((group) => {
                    const items = group.querySelectorAll('.anggota-item').length;
                    const empty = group.querySelector('[data-empty-group]');
                    if (empty) empty.classList.toggle('hidden', items > 0);
                    if (group.hasAttribute('data-tanpa-koordinator-group')) group.classList.toggle('hidden', items === 0);
                });

                updateGroupCounts(panel);
                clearBulkSelection(panel);
                setBulkStatus(bar, data.message || 'Anggota berhasil dipindahkan.', 'success');
            } catch (e) {
                setBulkStatus(bar, e.message || 'Gagal memindahkan anggota.', 'error');
            } finally {
                applyBtn.textContent = 'Pindahkan';
                syncBulkState(panel);
            }
        }

        document.querySelectorAll('[data-bulk-apply]').forEach((btn) => {
            btn.addEventListener('click', () => bulkMove(btn.closest('[data-rt-panel]')));
        });

        if (input) input.addEventListener('input', applyFilter);
        if (tabs[0]) setActiveRt(tabs[0].dataset.rtTab);
        panels.forEach(syncBulkState);

        const data = @json($chart);
        const grid = 'rgba(148,163,184,0.18)';
        const common = { responsive: true, maintainAspectRatio: false, plugins: { legend: { labels: { boxWidth: 12, usePointStyle: true, color: '#334155' } } }, scales: { x: { grid: { display: false }, ticks: { color: '#64748b' } }, y: { beginAtZero: true, ticks: { precision: 0, color: '#64748b' }, grid: { color: grid } } } };

        const d = document.getElementById('chartDptSuara');
        if (d) new Chart(d, { type: 'bar', data: { labels: data.labels, datasets: [
            { label: 'DPT', data: data.dpt, backgroundColor: 'rgba(148,163,184,0.25)', borderColor: '#94a3b8', borderWidth: 1.5, borderRadius: 6 },
            { label: 'Suara', data: data.suara, backgroundColor: 'rgba(22,163,74,0.2)', borderColor: '#16a34a', borderWidth: 1.5, borderRadius: 6 },
            { label: 'Suara Lawan', data: data.suara_lawan, backgroundColor: 'rgba(220,38,38,0.2)', borderColor: '#dc2626', borderWidth: 1.5, borderRadius: 6 }
        ] }, options: common });
    })();
</script>
@endpush
