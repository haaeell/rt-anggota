<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\AppSetting;
use App\Models\Koordinator;
use App\Models\Rt;
use Illuminate\View\View;

class PublicShareController extends Controller
{
    public function all(string $token): View
    {
        abort_unless(hash_equals(AppSetting::globalShareToken(), $token), 404);

        $rts = Rt::query()
            ->with(['daftarKoordinator.anggota', 'anggotaTanpaKoordinator'])
            ->withCount(['daftarKoordinator', 'anggota'])
            ->orderByRaw('CAST(nomor AS INTEGER), nomor')
            ->get();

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

        return view('rt.index', [
            'rts' => $rts,
            'summary' => $summary,
            'chart' => $chart,
            'publicShare' => true,
            'singleRtShare' => false,
            'shareTitle' => 'Rekap Suara - Read Only',
        ]);
    }

    public function rt(string $token): View
    {
        $rt = Rt::query()
            ->where('share_token', $token)
            ->with(['daftarKoordinator.anggota', 'anggotaTanpaKoordinator'])
            ->withCount(['daftarKoordinator', 'anggota'])
            ->firstOrFail();

        $rts = collect([$rt]);

        $summary = [
            'rt' => 1,
            'koordinator' => $rt->daftar_koordinator_count,
            'anggota' => $rt->anggota_count,
            'dpt' => $rt->dpt,
            'suara_lawan' => $rt->suara_lawan,
            'rt_tanpa_koordinator' => $rt->daftar_koordinator_count === 0 ? 1 : 0,
        ];

        $chart = [
            'labels' => [$rt->label],
            'dpt' => [$rt->dpt],
            'suara' => [$rt->anggota_count],
            'suara_lawan' => [$rt->suara_lawan],
        ];

        return view('rt.index', [
            'rts' => $rts,
            'summary' => $summary,
            'chart' => $chart,
            'publicShare' => true,
            'singleRtShare' => true,
            'shareTitle' => $rt->label.' - Read Only',
        ]);
    }
}
