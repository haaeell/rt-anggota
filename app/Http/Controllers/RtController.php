<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\AppSetting;
use App\Models\Koordinator;
use App\Models\Rt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RtController extends Controller
{
    public function index(): View
    {
        $rts = Rt::query()
            ->with(['daftarKoordinator.anggota', 'anggotaTanpaKoordinator'])
            ->withCount(['daftarKoordinator', 'anggota'])
            ->orderByRaw('CAST(nomor AS INTEGER), nomor')
            ->get();

        $rts->each->ensureShareToken();

        $summary = [
            'rt' => $rts->count(),
            'koordinator' => Koordinator::count(),
            'anggota' => Anggota::count(),
            'dpt' => $rts->sum('dpt'),
            'suara_lawan' => $rts->sum('suara_lawan'),
            'rt_tanpa_koordinator' => $rts->where('daftar_koordinator_count', 0)->count(),
        ];

        $chart = [
            'labels' => $rts->pluck('label')->values(),
            'dpt' => $rts->pluck('dpt')->values(),
            'suara' => $rts->pluck('anggota_count')->values(),
            'suara_lawan' => $rts->pluck('suara_lawan')->values(),
        ];

        $globalShareUrl = route('share.all', ['token' => AppSetting::globalShareToken()]);

        return view('rt.index', compact('rts', 'summary', 'chart', 'globalShareUrl'));
    }

    public function daftar(): View
    {
        $rts = Rt::query()
            ->withCount(['daftarKoordinator', 'anggota'])
            ->orderByRaw('CAST(nomor AS INTEGER), nomor')
            ->get();

        $rts->each->ensureShareToken();

        return view('rt.daftar', compact('rts'));
    }

    public function create(): View
    {
        return view('rt.form', ['rt' => new Rt]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $rt = Rt::create($data);
        $rt->ensureShareToken();

        return redirect()->route('rt.index')->with('success', 'RT berhasil ditambahkan.');
    }

    public function edit(Rt $rt): View
    {
        return view('rt.form', compact('rt'));
    }

    public function update(Request $request, Rt $rt): RedirectResponse
    {
        $data = $this->validated($request, $rt);
        $rt->update($data);

        return redirect()->route('rt.index')->with('success', 'RT berhasil diperbarui.');
    }

    public function destroy(Rt $rt): RedirectResponse
    {
        $label = $rt->label;
        $rt->delete();

        return redirect()->route('rt.index')->with('success', $label.' berhasil dihapus.');
    }

    public function kosongkan(Rt $rt): RedirectResponse
    {
        $label = $rt->label;
        $rt->anggota()->delete();
        $rt->daftarKoordinator()->delete();

        return redirect()->route('rt.index')->with('success', 'Data anggota dan koordinator di '.$label.' berhasil dihapus. RT tetap ada.');
    }

    public function regenerateGlobalShare(): RedirectResponse
    {
        AppSetting::regenerateGlobalShareToken();

        return back()->with('success', 'Link share semua RT berhasil diperbarui. Link lama tidak berlaku.');
    }

    public function regenerateShare(Rt $rt): RedirectResponse
    {
        $rt->regenerateShareToken();

        return back()->with('success', 'Link share '.$rt->label.' berhasil diperbarui. Link lama tidak berlaku.');
    }

    private function validated(Request $request, ?Rt $rt = null): array
    {
        return $request->validate([
            'nomor' => ['required', 'string', 'max:10', Rule::unique('rts', 'nomor')->ignore($rt?->id)],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'dpt' => ['nullable', 'integer', 'min:0'],
            'suara_lawan' => ['nullable', 'integer', 'min:0'],
        ], [], [
            'nomor' => 'nomor RT',
            'keterangan' => 'keterangan',
            'dpt' => 'DPT',
            'suara_lawan' => 'Suara Lawan',
        ]);
    }
}
