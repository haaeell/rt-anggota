@extends('layouts.app')

@section('title', 'Import Anggota Excel')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <a href="{{ route('rt.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-red-700 hover:text-red-800"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>Kembali ke rekap</a>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Import Anggota dari Excel</h1>
        <p class="mt-1 text-sm text-slate-600">Unggah file Excel untuk menambah banyak anggota sekaligus.</p>
    </div>

    <div class="card p-6">
        <form action="{{ route('anggota.import') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="file" class="label">File Excel</label>
                <input type="file" id="file" name="file" accept=".xlsx,.xls,.csv" class="input" required>
                <p class="mt-1 text-xs text-slate-500">Format: .xlsx, .xls, atau .csv. Maksimal 5 MB.</p>
                @error('file') <p class="err">{{ $message }}</p> @enderror
            </div>

            @if (session('import_errors'))
                <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-800">Detail error impor:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                        @foreach (session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-2 pt-2 sm:flex sm:flex-wrap sm:gap-3">
                <button type="submit" class="btn-primary !w-full sm:!w-auto">Import anggota</button>
                <a href="{{ route('anggota.import.template') }}" class="btn-ghost !w-full sm:!w-auto">Unduh template</a>
                <a href="{{ route('rt.index') }}" class="btn-ghost !w-full sm:!w-auto">Batal</a>
            </div>
        </form>
    </div>

    <div class="card p-6">
        <h2 class="text-base font-semibold text-slate-900">Format kolom</h2>
        <p class="mt-2 text-sm text-slate-600">Baris pertama harus berisi header berikut:</p>
        <div class="mt-3 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-2 font-semibold">rt</th>
                        <th class="px-4 py-2 font-semibold">koordinator</th>
                        <th class="px-4 py-2 font-semibold">nama</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-4 py-2 text-slate-700">01</td>
                        <td class="px-4 py-2 text-slate-700">Ahmad Fauzi</td>
                        <td class="px-4 py-2 text-slate-700">Budi Santoso</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-slate-700">01</td>
                        <td class="px-4 py-2 text-slate-400">(kosong)</td>
                        <td class="px-4 py-2 text-slate-700">Siti Aminah</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <ul class="mt-4 list-disc space-y-1 pl-5 text-sm text-slate-600">
            <li><strong>rt</strong>: nomor RT yang sudah ada, misalnya <code>01</code>, <code>1</code>, atau <code>RT 01</code>.</li>
            <li><strong>koordinator</strong>: nama koordinator di RT tersebut. Jika kosong, anggota masuk ke "Tanpa koordinator".</li>
            <li><strong>nama</strong>: nama anggota (wajib).</li>
            <li>Jika koordinator belum ada di RT tersebut, sistem akan membuat koordinator baru otomatis.</li>
            <li>Nama anggota boleh duplikat.</li>
        </ul>
    </div>
</div>
@endsection
