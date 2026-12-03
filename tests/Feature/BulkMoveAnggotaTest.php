<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Koordinator;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulkMoveAnggotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_search_for_bulk_member_selection(): void
    {
        $user = User::factory()->create();
        Rt::create(['nomor' => '01']);

        $response = $this->actingAs($user)->get(route('rt.index'));

        $response->assertOk()
            ->assertSee('data-bulk-search', false)
            ->assertSee('Cari anggota di RT 01...', false);
    }

    public function test_can_bulk_move_anggota_to_koordinator_in_same_rt(): void
    {
        $user = User::factory()->create();
        $rt = Rt::create(['nomor' => '01']);
        $k1 = Koordinator::create(['rt_id' => $rt->id, 'nama' => 'K1']);
        $k2 = Koordinator::create(['rt_id' => $rt->id, 'nama' => 'K2']);
        $a1 = Anggota::create(['rt_id' => $rt->id, 'koordinator_id' => $k1->id, 'nama' => 'A1']);
        $a2 = Anggota::create(['rt_id' => $rt->id, 'koordinator_id' => $k1->id, 'nama' => 'A2']);

        $response = $this->actingAs($user)->postJson(route('anggota.bulk-move'), [
            'rt_id' => $rt->id,
            'koordinator_id' => $k2->id,
            'anggota_ids' => [$a1->id, $a2->id],
        ]);

        $response->assertOk()->assertJson(['updated' => 2]);
        $this->assertDatabaseHas('anggota', ['id' => $a1->id, 'koordinator_id' => $k2->id]);
        $this->assertDatabaseHas('anggota', ['id' => $a2->id, 'koordinator_id' => $k2->id]);
    }

    public function test_can_bulk_move_anggota_to_tanpa_koordinator(): void
    {
        $user = User::factory()->create();
        $rt = Rt::create(['nomor' => '01']);
        $k1 = Koordinator::create(['rt_id' => $rt->id, 'nama' => 'K1']);
        $a1 = Anggota::create(['rt_id' => $rt->id, 'koordinator_id' => $k1->id, 'nama' => 'A1']);

        $response = $this->actingAs($user)->postJson(route('anggota.bulk-move'), [
            'rt_id' => $rt->id,
            'koordinator_id' => null,
            'anggota_ids' => [$a1->id],
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('anggota', ['id' => $a1->id, 'koordinator_id' => null]);
    }

    public function test_rejects_koordinator_from_different_rt(): void
    {
        $user = User::factory()->create();
        $rt1 = Rt::create(['nomor' => '01']);
        $rt2 = Rt::create(['nomor' => '02']);
        $k2 = Koordinator::create(['rt_id' => $rt2->id, 'nama' => 'K2']);
        $a1 = Anggota::create(['rt_id' => $rt1->id, 'nama' => 'A1']);

        $response = $this->actingAs($user)->postJson(route('anggota.bulk-move'), [
            'rt_id' => $rt1->id,
            'koordinator_id' => $k2->id,
            'anggota_ids' => [$a1->id],
        ]);

        $response->assertUnprocessable();
        $this->assertDatabaseHas('anggota', ['id' => $a1->id, 'koordinator_id' => null]);
    }
}
