@extends('layouts.app')

@section('title', 'Daftar RT')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Daftar RT</h1>
            <p class="mt-1 text-sm text-slate-600">Kelola data RT, ubah nama/nomor, atau hapus RT.</p>
        </div>
        @auth
        <a href="{{ route('rt.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Tambah RT
        </a>
        @endauth
    </div>

    <div class="hidden overflow-hidden card md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">RT</th>
                        <th class="px-5 py-3 font-semibold">Keterangan</th>
                        <th class="px-5 py-3 font-semibold">Koordinator</th>
                        <th class="px-5 py-3 font-semibold">Suara</th>
                        <th class="px-5 py-3 font-semibold">Suara Lawan</th>
                        <th class="px-5 py-3 font-semibold">DPT</th>
                        <th class="px-5 py-3 font-semibold">Cakupan</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($rts as $rt)
                        <tr class="hover:bg-red-50/20">
                            <td class="px-5 py-3 font-medium text-slate-900">{{ $rt->label }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $rt->keterangan ?: '-' }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $rt->daftar_koordinator_count }}</td>
                            <td class="px-5 py-3 font-medium text-emerald-700">{{ $rt->anggota_count }}</td>
                            <td class="px-5 py-3 font-medium text-red-700">{{ $rt->suara_lawan }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $rt->dpt }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $rt->dpt > 0 ? number_format($rt->anggota_count / $rt->dpt * 100, 1) . '%' : '-' }}</td>
                            <td class="px-5 py-3">
                                @auth
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('rt.edit', $rt) }}" class="btn-ghost !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                    <form action="{{ route('rt.kosongkan', $rt) }}" method="POST" onsubmit="return confirm('Hapus semua data di {{ $rt->label }}? Semua koordinator dan anggota akan dihapus, tetapi RT tetap ada.');">
                                        @csrf
                                        <button type="submit" class="btn-ghost !px-2.5 !py-1.5 !text-xs !border-amber-200 !text-amber-700 hover:!bg-amber-50">Kosongkan</button>
                                    </form>
                                    <form action="{{ route('rt.destroy', $rt) }}" method="POST" onsubmit="return confirm('Hapus {{ $rt->label }}? Semua koordinator dan anggota di RT ini akan ikut terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger !px-2.5 !py-1.5 !text-xs">Hapus</button>
                                    </form>
                                </div>
                                @else
                                <span class="text-xs text-slate-400">Lihat saja</span>
                                @endauth
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-10 text-center text-slate-500">Belum ada data RT.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-3 md:hidden">
        @forelse ($rts as $rt)
            <div class="card p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $rt->label }}</p>
                        <p class="text-sm text-slate-500">{{ $rt->keterangan ?: 'Tanpa keterangan' }}</p>
                    </div>
                    <div class="text-right text-xs text-slate-500">
                        <div><span class="font-semibold text-emerald-700">{{ $rt->anggota_count }}</span> suara</div>
                        <div><span class="font-semibold text-red-700">{{ $rt->suara_lawan }}</span> lawan</div>
                        <div><span class="font-semibold text-slate-700">{{ $rt->dpt }}</span> DPT</div>
                    </div>
                </div>
                @auth
                <div class="mt-3 grid grid-cols-3 gap-2">
                    <a href="{{ route('rt.edit', $rt) }}" class="btn-ghost !w-full !text-xs">Ubah</a>
                    <form action="{{ route('rt.kosongkan', $rt) }}" method="POST" onsubmit="return confirm('Hapus semua data di {{ $rt->label }}? Semua koordinator dan anggota akan dihapus, tetapi RT tetap ada.');">
                        @csrf
                        <button type="submit" class="btn-ghost !w-full !text-xs !border-amber-200 !text-amber-700 hover:!bg-amber-50">Kosongkan</button>
                    </form>
                    <form action="{{ route('rt.destroy', $rt) }}" method="POST" onsubmit="return confirm('Hapus {{ $rt->label }}? Semua koordinator dan anggota di RT ini akan ikut terhapus.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger !w-full !text-xs">Hapus RT</button>
                    </form>
                </div>
                @endauth
            </div>
        @empty
            <div class="card px-4 py-10 text-center text-sm text-slate-500">Belum ada data RT.</div>
        @endforelse
    </div>
</div>
@endsection
