@extends('layouts.app')

@section('title', ($koordinator->exists ? 'Ubah Koordinator' : 'Tambah Koordinator'))

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('rt.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-red-700 hover:text-red-800"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>Kembali ke rekap</a>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">{{ $koordinator->exists ? 'Ubah Koordinator' : 'Tambah Koordinator' }}</h1>
        <p class="mt-1 text-sm text-slate-600">Satu RT dapat memiliki lebih dari satu koordinator.</p>
    </div>

    <div class="card p-6">
        @if ($rts->isEmpty())
            <p class="text-sm text-slate-600">Belum ada data RT. Tambahkan RT terlebih dahulu sebelum menambah koordinator.</p>
            <a href="{{ route('rt.create') }}" class="btn-primary mt-4">Tambah RT</a>
        @else
            <form action="{{ $koordinator->exists ? route('koordinator.update', $koordinator) : route('koordinator.store') }}" method="POST" class="space-y-5">
                @csrf
                @if ($koordinator->exists)
                    @method('PUT')
                @endif

                <div>
                    <label for="rt_id" class="label">RT</label>
                    <select id="rt_id" name="rt_id" class="input" required>
                        <option value="">Pilih RT</option>
                        @foreach ($rts as $rt)
                            <option value="{{ $rt->id }}" @selected((string) old('rt_id', $koordinator->rt_id) === (string) $rt->id)>{{ $rt->label }}</option>
                        @endforeach
                    </select>
                    @error('rt_id') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nama" class="label">Nama koordinator</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $koordinator->nama) }}" class="input" maxlength="100" required placeholder="Nama koordinator">
                    @error('nama') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-2 pt-2 sm:flex sm:flex-wrap sm:gap-3">
                    <button type="submit" class="btn-primary !w-full sm:!w-auto">{{ $koordinator->exists ? 'Simpan perubahan' : 'Simpan koordinator' }}</button>
                    <a href="{{ route('rt.index') }}" class="btn-ghost !w-full sm:!w-auto">Batal</a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
