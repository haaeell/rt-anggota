<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rekap Suara') - Rekap Suara</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] } } }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @layer base {
            body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
            [x-cloak] { display: none !important; }
        }
        @layer components {
            .btn-primary { @apply inline-flex items-center justify-center gap-2 rounded-xl bg-red-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2; }
            .btn-ghost { @apply inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2; }
            .btn-danger { @apply inline-flex items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2; }
            .input { @apply block w-full rounded-xl border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-red-500 focus:ring-red-500; }
            .label { @apply mb-1.5 block text-sm font-medium text-slate-700; }
            .err { @apply mt-1.5 text-xs text-rose-600; }
            .card { @apply rounded-2xl border border-slate-200 bg-white shadow-sm; }
        }
    </style>
    <style>
        @media print {
            @page { margin: 12mm; }
            body { background: #fff !important; color: #000 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            nav { display: none !important; }
            header { display: none !important; }
            aside { display: none !important; }
            .print\:hidden { display: none !important; }
            main { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
            .rt-card { display: block !important; height: auto !important; overflow: visible !important; }
            .print-report { display: block !important; height: auto !important; min-height: 1px !important; overflow: visible !important; }
            .print-rt { height: auto !important; min-height: 1px !important; overflow: visible !important; }
            .card { box-shadow: none !important; border: 1px solid #9ca3af !important; border-radius: 0 !important; background: #fff !important; }
            .print-report { font-size: 12px; line-height: 1.4; color: #000; }
            .print-rt { break-inside: auto; page-break-inside: auto; margin-bottom: 18px; }
            .print-rt-new-page .print-rt { break-before: page; page-break-before: always; }
            .print-table { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 11px; }
            .print-table thead { display: table-header-group; }
            .print-table th, .print-table td { border: 1px solid #9ca3af; padding: 3px 5px; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
            .print-table thead .print-table-rt-title { border: 0; border-bottom: 2px solid #111; padding: 0 0 4px; background: #fff; font-size: 13px; }
            .print-table .print-group-row { break-inside: avoid; page-break-inside: avoid; break-after: avoid; page-break-after: avoid; }
            .print-table .print-group-row th { background: #f3f4f6; font-weight: 700; }
            .print-table .print-member-row { break-inside: avoid; page-break-inside: avoid; }
            .print-table .print-empty { color: #4b5563; font-style: italic; }
            .print-summary { break-after: page; page-break-after: always; margin: 12px 0 18px; }
            .print-summary-title { font-size: 13px; font-weight: 700; margin: 0 0 5px; }
            .print-summary-table { font-size: 10px; }
            .print-summary-table td { text-align: center; font-weight: 700; }
            .print-summary-table .print-summary-total th, .print-summary-table .print-summary-total td { border-top: 2px solid #111; background: #e5e7eb; font-weight: 700; }
            .print-table .print-rt-summary { break-inside: avoid; page-break-inside: avoid; border-top: 2px solid #111; background: #f3f4f6; font-size: 10px; font-weight: 600; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
@php($isPublicShare = $publicShare ?? false)
<div class="min-h-screen">
    <nav class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ $isPublicShare ? '#' : route('rt.index') }}" class="group flex items-center gap-3" @if($isPublicShare) onclick="return false" @endif>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-700 text-white shadow-sm transition group-hover:bg-red-800">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/></svg>
                    </span>
                    <div class="leading-tight">
                        <div class="text-sm font-bold tracking-tight text-slate-900 sm:text-base">Rekap Suara</div>
                        <div class="text-[11px] font-medium text-slate-500 sm:text-xs">{{ $isPublicShare ? 'Tampilan Read-Only' : 'Data RT & Anggota' }}</div>
                    </div>
                </a>

                @unless($isPublicShare)
                <div class="hidden items-center gap-1 md:flex">
                    <a href="{{ route('rt.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('rt.index') ? 'bg-red-50 text-red-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Rekap</a>
                    <a href="{{ route('rt.daftar') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('rt.daftar') ? 'bg-red-50 text-red-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Daftar RT</a>
                    <a href="{{ route('koordinator.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('koordinator.index') ? 'bg-red-50 text-red-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">Koordinator</a>
                </div>

                <div class="hidden items-center gap-2 md:flex">
                    @auth
                        <a href="{{ route('anggota.import.form') }}" class="btn-ghost !px-3 !py-2">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                            Import
                        </a>
                        <span class="hidden max-w-[140px] truncate text-sm text-slate-500 lg:block">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-ghost !px-3 !py-2 !text-slate-600">
                                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3.25h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21.25h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost !px-3 !py-2">
                            <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3.25h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21.25h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                            Login Admin
                        </a>
                    @endauth
                </div>

                <button id="mobile-nav-toggle" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 md:hidden" aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>
                @else
                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                    Read Only
                </div>
                @endunless
            </div>

            @unless($isPublicShare)
            <div id="mobile-nav" class="hidden border-t border-slate-100 py-3 md:hidden">
                <div class="flex flex-col gap-1">
                    <a href="{{ route('rt.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('rt.index') ? 'bg-red-50 text-red-700' : 'text-slate-700 hover:bg-slate-50' }}">Rekap</a>
                    <a href="{{ route('rt.daftar') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('rt.daftar') ? 'bg-red-50 text-red-700' : 'text-slate-700 hover:bg-slate-50' }}">Daftar RT</a>
                    <a href="{{ route('koordinator.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('koordinator.index') ? 'bg-red-50 text-red-700' : 'text-slate-700 hover:bg-slate-50' }}">Koordinator</a>
                    <div class="my-1 border-t border-slate-100"></div>
                    @auth
                        <a href="{{ route('anggota.import.form') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Import Excel</a>
                        <div class="px-3 py-2 text-xs text-slate-500">Masuk sebagai {{ Auth::user()->name }}</div>
                        <form action="{{ route('logout') }}" method="POST" class="px-1">
                            @csrf
                            <button type="submit" class="w-full rounded-lg px-2 py-2.5 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Login Admin</a>
                    @endauth
                </div>
            </div>
            @endunless
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 print:hidden">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @yield('content')
    </main>
</div>
@unless($isPublicShare)
<script>
    document.getElementById('mobile-nav-toggle')?.addEventListener('click', function () {
        const menu = document.getElementById('mobile-nav');
        const expanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        menu.classList.toggle('hidden', expanded);
    });
</script>
@endunless
<script>
    let rekapPrintOriginal = null;

    function prepareRekapPrint() {
        if (rekapPrintOriginal !== null) {
            return;
        }

        const main = document.querySelector('main');
        const summary = document.querySelector('.print-summary');
        const reports = [...document.querySelectorAll('.print-report')];

        if (!main || reports.length === 0) {
            return;
        }

        rekapPrintOriginal = main.innerHTML;
        main.innerHTML = `
            <div class="print-report">
                <h1 class="text-xl font-bold text-black">Rekap Suara</h1>
            </div>
        `;

        if (summary) {
            main.appendChild(summary.cloneNode(true));
        }

        reports.forEach((report) => {
            main.appendChild(report.cloneNode(true));
        });
    }

    function restoreRekapPrint() {
        if (rekapPrintOriginal === null) {
            return;
        }

        const main = document.querySelector('main');
        if (main) {
            main.innerHTML = rekapPrintOriginal;
        }
        rekapPrintOriginal = null;
    }

    window.addEventListener('beforeprint', prepareRekapPrint);
    window.addEventListener('afterprint', restoreRekapPrint);
</script>
@stack('scripts')
</body>
</html>
