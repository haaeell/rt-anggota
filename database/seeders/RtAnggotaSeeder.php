<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Koordinator;
use App\Models\Rt;
use Illuminate\Database\Seeder;

class RtAnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $rt1 = Rt::create(['nomor' => '01', 'keterangan' => 'RW 05']);
        $k1 = Koordinator::create(['rt_id' => $rt1->id, 'nama' => 'Ahmad Fauzi']);
        $k2 = Koordinator::create(['rt_id' => $rt1->id, 'nama' => 'Siti Rahma']);

        foreach (['Budi Santoso', 'Dewi Lestari', 'Rina Wati', 'Andi Pratama'] as $nama) {
            Anggota::create(['rt_id' => $rt1->id, 'koordinator_id' => $k1->id, 'nama' => $nama]);
        }
        foreach (['Eko Saputra', 'Fitri Handayani', 'Gilang Ramadhan'] as $nama) {
            Anggota::create(['rt_id' => $rt1->id, 'koordinator_id' => $k2->id, 'nama' => $nama]);
        }

        $rt2 = Rt::create(['nomor' => '02', 'keterangan' => 'RW 05']);
        $k3 = Koordinator::create(['rt_id' => $rt2->id, 'nama' => 'Nur Hidayat']);
        foreach (['Hendra Wijaya', 'Intan Permata', 'Joko Susilo'] as $nama) {
            Anggota::create(['rt_id' => $rt2->id, 'koordinator_id' => $k3->id, 'nama' => $nama]);
        }
        foreach (['Kartika Sari', 'Lukman Hakim'] as $nama) {
            Anggota::create(['rt_id' => $rt2->id, 'koordinator_id' => null, 'nama' => $nama]);
        }

        $rt3 = Rt::create(['nomor' => '03', 'keterangan' => null]);
        foreach (['Maya Putri', 'Nanda Prasetyo', 'Oki Firmansyah'] as $nama) {
            Anggota::create(['rt_id' => $rt3->id, 'koordinator_id' => null, 'nama' => $nama]);
        }
    }
}
