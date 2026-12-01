@extends('layouts.app')

@section('title', ($anggota->exists ? 'Ubah Anggota' : 'Tambah Anggota'))

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('rt.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-red-700 hover:text-red-800"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>Kembali ke rekap</a>
        <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $anggota->exists ? 'Ubah Anggota' : 'Tambah Anggota' }}</h1>
                <p class="mt-1 text-sm text-slate-600">Anggota dapat ditempatkan di bawah koordinator atau langsung di bawah RT.</p>
            </div>
            @unless ($anggota->exists)
                <a href="{{ route('anggota.import.form') }}" class="btn-ghost print:hidden">Import Excel</a>
            @endunless
        </div>
    </div>

    <div class="card p-6">
        @if ($rts->isEmpty())
            <p class="text-sm text-slate-600">Belum ada data RT. Tambahkan RT terlebih dahulu sebelum menambah anggota.</p>
            <a href="{{ route('rt.create') }}" class="btn-primary mt-4">Tambah RT</a>
        @else
            <form action="{{ $anggota->exists ? route('anggota.update', $anggota) : route('anggota.store') }}" method="POST" class="space-y-5">
                @csrf
                @if ($anggota->exists)
                    @method('PUT')
                @endif

                <div>
                    <label for="rt_id" class="label">RT</label>
                    <select id="rt_id" name="rt_id" class="input" required>
                        <option value="">Pilih RT</option>
                        @foreach ($rts as $rt)
                            <option value="{{ $rt->id }}" @selected((string) old('rt_id', $anggota->rt_id) === (string) $rt->id)>{{ $rt->label }}</option>
                        @endforeach
                    </select>
                    @error('rt_id') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="koordinator_id" class="label">Koordinator <span class="font-normal text-slate-400">(opsional)</span></label>
                    <select id="koordinator_id" name="koordinator_id" class="input">
                        <option value="" data-rt="">Tanpa koordinator</option>
                        @foreach ($koordinators as $koordinator)
                            <option value="{{ $koordinator->id }}" data-rt="{{ $koordinator->rt_id }}" @selected((string) old('koordinator_id', $anggota->koordinator_id) === (string) $koordinator->id)>
                                {{ $koordinator->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('koordinator_id') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nama" class="label">{{ $anggota->exists ? 'Nama anggota' : 'Nama anggota' }}</label>
                    @if ($anggota->exists)
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $anggota->nama) }}" class="input" maxlength="100" required placeholder="Nama anggota">
                    @else
                        <textarea id="nama" name="nama" rows="3" class="input" required placeholder="Contoh: haikal, dafa, firdah">{{ old('nama') }}</textarea>
                        <p class="mt-1 text-xs text-slate-500">Pisahkan beberapa nama dengan koma untuk menambah sekaligus.</p>
                    @endif
                    @error('nama') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-2 pt-2 sm:flex sm:flex-wrap sm:gap-3">
                    <button type="submit" class="btn-primary !w-full sm:!w-auto">{{ $anggota->exists ? 'Simpan perubahan' : 'Simpan anggota' }}</button>
                    @unless ($anggota->exists)
                        <button type="submit" name="action" value="save_add" class="btn-ghost !w-full sm:!w-auto">Simpan &amp; tambah lagi</button>
                    @endunless
                    <a href="{{ route('rt.index') }}" class="btn-ghost !w-full sm:!w-auto">Batal</a>
                </div>
            </form>

            <script>
                (function () {
                    const rtSelect = document.getElementById('rt_id');
                    const koordinatorSelect = document.getElementById('koordinator_id');
                    if (!rtSelect || !koordinatorSelect) return;

                    function filterKoordinator() {
                        const rtId = rtSelect.value;
                        let selectedStillValid = false;

                        Array.from(koordinatorSelect.options).forEach((option) => {
                            if (!option.value) {
                                option.hidden = false;
                                option.disabled = false;
                                if (option.selected) selectedStillValid = true;
                                return;
                            }

                            const match = rtId && option.dataset.rt === rtId;
                            option.hidden = !match;
                            option.disabled = !match;
                            if (match && option.selected) selectedStillValid = true;
                        });

                        if (!selectedStillValid) {
                            koordinatorSelect.value = '';
                        }
                    }

                    rtSelect.addEventListener('change', filterKoordinator);
                    filterKoordinator();
                })();
            </script>
        @endif
    </div>
</div>
@endsection
