@extends('layouts.app')

@section('title', ($rt->exists ? 'Ubah RT' : 'Tambah RT'))

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('rt.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-red-700 hover:text-red-800"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>Kembali ke rekap</a>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $rt->exists ? 'Ubah RT' : 'Tambah RT' }}</h1>
        <p class="mt-1 text-sm text-slate-600">Isi data RT dengan lengkap.</p>
    </div>

    <div class="card p-6">
        <form action="{{ $rt->exists ? route('rt.update', $rt) : route('rt.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($rt->exists)
                @method('PUT')
            @endif

            <div>
                <label for="nomor" class="label">Nomor RT</label>
                <input type="text" id="nomor" name="nomor" value="{{ old('nomor', $rt->nomor) }}" class="input" maxlength="10" required placeholder="Contoh: 01">
                @error('nomor') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="keterangan" class="label">Keterangan <span class="font-normal text-slate-400">(opsional)</span></label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $rt->keterangan) }}" class="input" maxlength="255" placeholder="Contoh: RW 05">
                @error('keterangan') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="dpt" class="label">DPT <span class="font-normal text-slate-400">(Daftar Pemilih Tetap)</span></label>
                <input type="number" id="dpt" name="dpt" value="{{ old('dpt', $rt->dpt ?? 0) }}" class="input" min="0" step="1" placeholder="Contoh: 300">
                @error('dpt') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="suara_lawan" class="label">Suara Lawan</label>
                <input type="number" id="suara_lawan" name="suara_lawan" value="{{ old('suara_lawan', $rt->suara_lawan ?? 0) }}" class="input" min="0" step="1" placeholder="Contoh: 28">
                @error('suara_lawan') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">{{ $rt->exists ? 'Simpan perubahan' : 'Simpan RT' }}</button>
                <a href="{{ route('rt.index') }}" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
