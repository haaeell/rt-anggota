<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Koordinator;
use App\Models\Rt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnggotaController extends Controller
{
    public function create(Request $request): View
    {
        $rts = $this->rts();
        $koordinators = $this->koordinators();
        $anggota = new Anggota([
            'rt_id' => $request->integer('rt_id') ?: null,
            'koordinator_id' => $request->integer('koordinator_id') ?: null,
        ]);

        return view('anggota.form', compact('anggota', 'rts', 'koordinators'));
    }

    public function store(Request $request): RedirectResponse
    {
        $base = $this->validatedBase($request);
        $names = $this->parseNames($request->input('nama'));

        if (empty($names)) {
            return back()->withErrors(['nama' => 'Nama anggota wajib diisi.'])->withInput();
        }

        foreach ($names as $name) {
            if (mb_strlen($name) > 100) {
                return back()->withErrors(['nama' => "Nama \"{$name}\" melebihi 100 karakter."])->withInput();
            }
        }

        DB::transaction(function () use ($base, $names) {
            foreach ($names as $name) {
                Anggota::create($base + ['nama' => $name]);
            }
        });

        $count = count($names);
        $message = $count === 1 ? 'Anggota berhasil ditambahkan.' : "Berhasil menambahkan {$count} anggota.";

        if ($request->input('action') === 'save_add') {
            return redirect()->route('anggota.create', [
                'rt_id' => $base['rt_id'],
                'koordinator_id' => $base['koordinator_id'],
            ])->with('success', $message.' Silakan tambah lagi.');
        }

        return redirect()->route('rt.index')->with('success', $message);
    }

    public function edit(Anggota $anggota): View
    {
        $rts = $this->rts();
        $koordinators = $this->koordinators();

        return view('anggota.form', compact('anggota', 'rts', 'koordinators'));
    }

    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $base = $this->validatedBase($request);
        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
        ], [], [
            'nama' => 'nama anggota',
        ]);

        $anggota->update($base + ['nama' => trim((string) $request->input('nama'))]);

        return redirect()->route('rt.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        $nama = $anggota->nama;
        $anggota->delete();

        return redirect()->route('rt.index')->with('success', 'Anggota '.$nama.' berhasil dihapus.');
    }

    public function bulkMove(Request $request)
    {
        $data = $request->validate([
            'rt_id' => ['required', 'exists:rts,id'],
            'koordinator_id' => [
                'nullable',
                Rule::exists('koordinator', 'id')->where(fn ($q) => $q->where('rt_id', $request->input('rt_id'))),
            ],
            'anggota_ids' => ['required', 'array', 'min:1'],
            'anggota_ids.*' => ['distinct', 'integer', Rule::exists('anggota', 'id')->where(fn ($q) => $q->where('rt_id', $request->input('rt_id')))],
        ], [], [
            'rt_id' => 'RT',
            'koordinator_id' => 'koordinator',
            'anggota_ids' => 'anggota',
            'anggota_ids.*' => 'anggota',
        ]);

        $koordinatorId = $data['koordinator_id'] ?: null;
        $ids = collect($data['anggota_ids'])->map(fn ($id) => (int) $id)->unique()->values();

        $updated = Anggota::query()
            ->where('rt_id', $data['rt_id'])
            ->whereIn('id', $ids)
            ->update(['koordinator_id' => $koordinatorId]);

        $target = 'Tanpa koordinator';
        if ($koordinatorId) {
            $target = Koordinator::query()->where('rt_id', $data['rt_id'])->find($koordinatorId)?->nama ?? $target;
        }

        $message = $updated.' anggota dipindahkan ke '.$target.'.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'updated' => $updated,
                'koordinator_id' => $koordinatorId,
                'anggota_ids' => $ids->all(),
            ]);
        }

        return redirect()->route('rt.index')->with('success', $message);
    }

    public function importForm(): View
    {
        return view('anggota.import');
    }

    public function template(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Anggota');
        $sheet->fromArray([['rt', 'koordinator', 'nama']], null, 'A1');
        $sheet->fromArray([
            ['01', 'Ahmad Fauzi', 'Budi Santoso'],
            ['01', '', 'Siti Aminah'],
            ['02', 'Nur Hidayat', 'Rina Wati'],
        ], null, 'A2');
        $sheet->getColumnDimension('A')->setWidth(12);
        $sheet->getColumnDimension('B')->setWidth(28);
        $sheet->getColumnDimension('C')->setWidth(28);

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'template-import-anggota.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ], [], [
            'file' => 'file Excel',
        ]);

        $path = $request->file('file')->getRealPath();
        $spreadsheet = IOFactory::load($path);
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

        if (count($rows) < 2) {
            return back()->withErrors(['file' => 'File Excel kosong atau tidak memiliki data.']);
        }

        $header = array_map(fn ($v) => strtolower(trim((string) $v)), $rows[0] ?? []);
        $idx = [
            'rt' => array_search('rt', $header, true),
            'koordinator' => array_search('koordinator', $header, true),
            'nama' => array_search('nama', $header, true),
        ];

        if ($idx['rt'] === false || $idx['nama'] === false) {
            return back()->withErrors(['file' => 'Format kolom tidak valid. Gunakan kolom: rt, koordinator, nama.']);
        }

        $rts = Rt::all()->keyBy(fn ($rt) => $this->normalizeRt($rt->nomor));
        $koordinators = Koordinator::all();
        $errors = [];
        $prepared = [];

        foreach (array_slice($rows, 1) as $i => $row) {
            $line = $i + 2;
            $rtValue = trim((string) ($row[$idx['rt']] ?? ''));
            $koordinatorValue = $idx['koordinator'] === false ? '' : trim((string) ($row[$idx['koordinator']] ?? ''));
            $nama = trim((string) ($row[$idx['nama']] ?? ''));

            if ($rtValue === '' && $koordinatorValue === '' && $nama === '') {
                continue;
            }

            if ($rtValue === '') {
                $errors[] = "Baris {$line}: kolom RT wajib diisi.";

                continue;
            }
            if ($nama === '') {
                $errors[] = "Baris {$line}: kolom nama wajib diisi.";

                continue;
            }
            if (mb_strlen($nama) > 100) {
                $errors[] = "Baris {$line}: nama maksimal 100 karakter.";

                continue;
            }

            $rt = $rts->get($this->normalizeRt($rtValue));
            if (! $rt) {
                $errors[] = "Baris {$line}: RT {$rtValue} tidak ditemukan.";

                continue;
            }

            $prepared[] = [
                'line' => $line,
                'rt' => $rt,
                'koordinator_nama' => $koordinatorValue,
                'nama' => $nama,
            ];
        }

        if (empty($prepared) && empty($errors)) {
            return back()->withErrors(['file' => 'Tidak ada data anggota yang dapat diimpor.']);
        }

        if (! empty($errors)) {
            return back()->withErrors(['file' => 'Impor gagal. Perbaiki data berikut:'])->with('import_errors', $errors);
        }

        $createdKoordinators = 0;
        $createdAnggota = 0;

        DB::transaction(function () use ($prepared, $koordinators, &$createdKoordinators, &$createdAnggota) {
            $koordinatorMap = [];
            foreach ($koordinators as $k) {
                $koordinatorMap[$k->rt_id.'|'.$this->normalizeName($k->nama)] = $k;
            }

            foreach ($prepared as $row) {
                $koordinatorId = null;
                if ($row['koordinator_nama'] !== '') {
                    $key = $row['rt']->id.'|'.$this->normalizeName($row['koordinator_nama']);
                    if (! isset($koordinatorMap[$key])) {
                        $koordinator = Koordinator::create([
                            'rt_id' => $row['rt']->id,
                            'nama' => $row['koordinator_nama'],
                        ]);
                        $koordinatorMap[$key] = $koordinator;
                        $koordinators->push($koordinator);
                        $createdKoordinators++;
                    }
                    $koordinatorId = $koordinatorMap[$key]->id;
                }

                Anggota::create([
                    'rt_id' => $row['rt']->id,
                    'koordinator_id' => $koordinatorId,
                    'nama' => $row['nama'],
                ]);
                $createdAnggota++;
            }
        });

        $message = "Berhasil mengimpor {$createdAnggota} anggota.";
        if ($createdKoordinators > 0) {
            $message .= " {$createdKoordinators} koordinator baru dibuat otomatis.";
        }

        return redirect()->route('rt.index')->with('success', $message);
    }

    private function normalizeRt(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('/^RT\s*/i', '', $value) ?? $value;
        $value = trim($value);

        if (ctype_digit($value)) {
            return str_pad($value, 2, '0', STR_PAD_LEFT);
        }

        return strtoupper($value);
    }

    private function normalizeName(string $value): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $value) ?? $value));
    }

    private function validatedBase(Request $request): array
    {
        $data = $request->validate([
            'rt_id' => ['required', 'exists:rts,id'],
            'koordinator_id' => [
                'nullable',
                Rule::exists('koordinator', 'id')->where(fn ($q) => $q->where('rt_id', $request->input('rt_id'))),
            ],
        ], [], [
            'rt_id' => 'RT',
            'koordinator_id' => 'koordinator',
        ]);

        $data['koordinator_id'] = $data['koordinator_id'] ?: null;

        return $data;
    }

    private function parseNames(mixed $value): array
    {
        $names = preg_split('/,/', (string) $value) ?: [];

        return collect($names)
            ->map(fn ($n) => trim(preg_replace('/\s+/', ' ', $n) ?? ''))
            ->filter(fn ($n) => $n !== '')
            ->values()
            ->all();
    }

    private function rts()
    {
        return Rt::query()->orderByRaw('CAST(nomor AS INTEGER), nomor')->get();
    }

    private function koordinators()
    {
        return Koordinator::query()->orderBy('nama')->get(['id', 'rt_id', 'nama']);
    }
}
