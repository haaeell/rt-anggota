@extends('layouts.app')

@section('title', 'Daftar Koordinator')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Daftar Koordinator</h1>
            <p class="mt-1 text-sm text-slate-600">Kelola koordinator, ubah nama, atau hapus koordinator.</p>
        </div>
        @auth
        <a href="{{ route('koordinator.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Tambah Koordinator
        </a>
        @endauth
    </div>

    <div class="card p-4">
        <form method="GET" action="{{ route('koordinator.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="w-full sm:max-w-xs">
                <label for="rt_id" class="label">Filter RT</label>
                <select name="rt_id" id="rt_id" class="input">
                    <option value="">Semua RT</option>
                    @foreach ($rts as $rt)
                        <option value="{{ $rt->id }}" @selected((string) $selectedRt === (string) $rt->id)>{{ $rt->label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-ghost">Filter</button>
                @if ($selectedRt)
                    <a href="{{ route('koordinator.index') }}" class="btn-ghost">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="hidden overflow-hidden card md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Koordinator</th>
                        <th class="px-5 py-3 font-semibold">RT</th>
                        <th class="px-5 py-3 font-semibold">Jumlah Anggota</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($koordinators as $koordinator)
                        <tr class="hover:bg-red-50/20">
                            <td class="px-5 py-3 font-medium text-slate-900">{{ $koordinator->nama }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $koordinator->rt?->label ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $koordinator->anggota_count }}</td>
                            <td class="px-5 py-3">
                                @auth
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('koordinator.edit', $koordinator) }}" class="btn-ghost !px-2.5 !py-1.5 !text-xs">Ubah</a>
                                    <form action="{{ route('koordinator.destroy', $koordinator) }}" method="POST" onsubmit="return confirm('Hapus koordinator {{ e($koordinator->nama) }}? {{ $koordinator->anggota_count }} anggota akan dipindahkan ke Tanpa koordinator.');">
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
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Belum ada data koordinator.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-3 md:hidden">
        @forelse ($koordinators as $koordinator)
            <div class="card p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="break-words font-semibold text-slate-900">{{ $koordinator->nama }}</p>
                        <p class="text-sm text-slate-500">{{ $koordinator->rt?->label ?? '-' }} · {{ $koordinator->anggota_count }} anggota</p>
                    </div>
                </div>
                @auth
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('koordinator.edit', $koordinator) }}" class="btn-ghost !w-full !text-xs">Ubah</a>
                    <form action="{{ route('koordinator.destroy', $koordinator) }}" method="POST" onsubmit="return confirm('Hapus koordinator {{ e($koordinator->nama) }}? {{ $koordinator->anggota_count }} anggota akan dipindahkan ke Tanpa koordinator.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger !w-full !text-xs">Hapus</button>
                    </form>
                </div>
                @endauth
            </div>
        @empty
            <div class="card px-4 py-10 text-center text-sm text-slate-500">Belum ada data koordinator.</div>
        @endforelse
    </div>
</div>
@endsection
