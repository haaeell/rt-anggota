<?php

namespace App\Http\Controllers;

use App\Models\Koordinator;
use App\Models\Rt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KoordinatorController extends Controller
{
    public function index(Request $request): View
    {
        $rts = $this->rts();
        $selectedRt = $request->integer('rt_id');

        $koordinators = Koordinator::query()
            ->with('rt')
            ->withCount('anggota')
            ->when($selectedRt, fn ($q) => $q->where('rt_id', $selectedRt))
            ->orderBy(Rt::select('nomor')->whereColumn('rts.id', 'koordinator.rt_id'))
            ->orderBy('nama')
            ->get();

        return view('koordinator.index', compact('koordinators', 'rts', 'selectedRt'));
    }

    public function create(Request $request): View
    {
        $rts = $this->rts();
        $koordinator = new Koordinator(['rt_id' => $request->integer('rt_id') ?: null]);

        return view('koordinator.form', compact('koordinator', 'rts'));
    }

    public function store(Request $request): RedirectResponse
    {
        Koordinator::create($this->validated($request));

        return redirect()->route('rt.index')->with('success', 'Koordinator berhasil ditambahkan.');
    }

    public function edit(Koordinator $koordinator): View
    {
        $rts = $this->rts();

        return view('koordinator.form', compact('koordinator', 'rts'));
    }

    public function update(Request $request, Koordinator $koordinator): RedirectResponse
    {
        $koordinator->update($this->validated($request));

        return redirect()->route('rt.index')->with('success', 'Koordinator berhasil diperbarui.');
    }

    public function destroy(Koordinator $koordinator): RedirectResponse
    {
        $nama = $koordinator->nama;
        $jumlahAnggota = $koordinator->anggota()->count();
        $koordinator->delete();

        $pesan = 'Koordinator '.$nama.' berhasil dihapus.';
        if ($jumlahAnggota > 0) {
            $pesan .= ' '.$jumlahAnggota.' anggota dipindahkan ke Tanpa koordinator.';
        }

        return redirect()->route('rt.index')->with('success', $pesan);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'rt_id' => ['required', 'exists:rts,id'],
            'nama' => ['required', 'string', 'max:100'],
        ], [], [
            'rt_id' => 'RT',
            'nama' => 'nama koordinator',
        ]);
    }

    private function rts()
    {
        return Rt::query()->orderByRaw('CAST(nomor AS INTEGER), nomor')->get();
    }
}
