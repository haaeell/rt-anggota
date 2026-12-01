<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rekap Suara')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer base {
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            [x-cloak] { display: none !important; }
        }
        @layer components {
            .btn-primary { @apply inline-flex min-h-[42px] items-center justify-center gap-2 rounded-lg bg-red-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2; }
            .btn-ghost { @apply inline-flex min-h-[42px] items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2; }
            .btn-danger { @apply inline-flex min-h-[42px] items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-sm font-medium text-red-700 transition hover:bg-red-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2; }
            .input { @apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-base text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100 sm:text-sm; }
            .label { @apply mb-1.5 block text-sm font-medium text-slate-700; }
            .err { @apply mt-1 text-sm text-red-600; }
            .card { @apply rounded-xl border border-slate-200 bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04)]; }
        }
    </style>
    @stack('head')
</head>
<body class="min-w-0 bg-slate-50 text-slate-800 antialiased">
    <header class="sticky top-0 z-30 border-b border-red-100 bg-white/95 backdrop-blur print:hidden">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex items-center justify-between gap-3 py-3 sm:py-4">
                <a href="{{ route('rt.index') }}" class="flex min-w-0 items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-700 text-white shadow-sm sm:h-11 sm:w-11">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-5H9v5H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-base font-bold leading-tight text-slate-900 sm:text-lg">Rekap Suara</p>
                        <p class="truncate text-xs text-slate-500 sm:text-sm">Pendataan koordinator dan anggota</p>
                    </div>
                </a>
                <button type="button" id="menu-toggle" class="btn-ghost !min-h-[40px] !px-3 md:hidden" aria-expanded="false" aria-controls="mobile-nav">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                    <span class="sr-only">Menu</span>
                </button>
                <nav class="hidden items-center gap-2 md:flex">
                    <a href="{{ route('rt.daftar') }}" class="btn-ghost">Daftar RT</a>
                    <a href="{{ route('koordinator.index') }}" class="btn-ghost">Daftar Koordinator</a>
                    <a href="{{ route('anggota.import.form') }}" class="btn-ghost"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 12 4-4m-4 4-4-4M4 20h16"/></svg>Import</a>
                    <a href="{{ route('anggota.create') }}" class="btn-primary"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-6 8v-1a6 6 0 0 1 12 0v1"/></svg>Tambah anggota</a>
                </nav>
            </div>
            <nav id="mobile-nav" class="hidden border-t border-slate-100 pb-4 pt-3 md:hidden">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('rt.daftar') }}" class="btn-ghost !w-full">Daftar RT</a>
                    <a href="{{ route('koordinator.index') }}" class="btn-ghost !w-full">Koordinator</a>
                    <a href="{{ route('anggota.import.form') }}" class="btn-ghost !w-full">Import Excel</a>
                    <a href="{{ route('anggota.create') }}" class="btn-primary !w-full">Tambah anggota</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-5 sm:px-6 sm:py-8">
        @if (session('success'))
            <div class="mb-5 flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 print:hidden sm:mb-6">
                <svg class="mt-0.5 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
    <script>
        (function () {
            const btn = document.getElementById('menu-toggle');
            const nav = document.getElementById('mobile-nav');
            if (!btn || !nav) return;
            btn.addEventListener('click', () => {
                const open = nav.classList.toggle('hidden') === false;
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
