<?php

namespace Tests\Feature;

use App\Models\Kendaraan;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaketBTest extends TestCase
{
    use RefreshDatabase;

    private User $pemohon;
    private User $admin;
    private array $data;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->pemohon = User::where('name', 'pemohon_1')->firstOrFail();
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->data = [
            'kendaraan_id' => Kendaraan::where('kode', 'KD02')->firstOrFail()->id,
            'catatan' => 'Angkut peralatan laboratorium',
        ];
        $this->actingAs($this->pemohon);
    }

    public function test_pengajuan_dan_daftar_pribadi(): void
    {
        $this->post('/permintaan', $this->data + [
            'user_id' => $this->admin->id, 'status' => 'disetujui', 'catatan_admin' => 'Palsu',
        ])->assertRedirect('/permintaan');
        $this->assertDatabaseHas('permintaans', $this->data + [
            'kode' => 'PJ03', 'user_id' => $this->pemohon->id, 'status' => 'menunggu', 'catatan_admin' => null,
        ]);
        $this->get('/permintaan')->assertOk()->assertSee(['PJ01', 'PJ03', 'Mobil Bak', $this->data['catatan']])->assertDontSee('PJ02');
        $this->actingAs($this->admin)->get('/permintaan')->assertSee(['PJ01', 'PJ02', 'PJ03', 'pemohon_1', 'pemohon_2']);
        $this->post('/permintaan', $this->data)->assertForbidden();
    }

    public function test_admin_memutuskan_dua_permintaan(): void
    {
        $this->actingAs($this->admin);
        foreach ([1 => 'disetujui', 2 => 'ditolak'] as $id => $status) {
            $data = ['status' => $status, 'catatan_admin' => "Keputusan $id"];
            $this->patch("/permintaan/$id/putusan", $data)->assertRedirect('/permintaan');
            $this->assertDatabaseHas('permintaans', ['id' => $id] + $data);
            $this->get("/permintaan/$id")->assertSee(array_values($data));
        }
        $this->actingAs($this->pemohon)->get('/permintaan')->assertSee('Keputusan 1')->assertDontSee('Keputusan 2');
    }

    public function test_detail_dan_pembatalan_orang_lain_ditolak(): void
    {
        $this->get('/permintaan/2')->assertForbidden()->assertDontSee(Permintaan::findOrFail(2)->catatan);
        $this->delete('/permintaan/2')->assertForbidden();
        $this->assertDatabaseHas('permintaans', ['kode' => 'PJ02', 'status' => 'menunggu']);
    }

    public function test_pemohon_tidak_bisa_menyetujui_langsung(): void
    {
        $this->patch('/permintaan/1/putusan', ['status' => 'disetujui', 'catatan_admin' => 'Coba'])->assertForbidden();
        $this->assertDatabaseHas('permintaans', ['kode' => 'PJ01', 'status' => 'menunggu', 'catatan_admin' => null]);
    }

    public function test_validasi_kendaraan_catatan_dan_status(): void
    {
        foreach ([['kendaraan_id', 999], ['catatan', ' '], ['catatan', str_repeat('a', 201)]] as [$key, $value]) {
            $this->post('/permintaan', [$key => $value] + $this->data)->assertSessionHasErrors($key);
        }
        $this->assertDatabaseCount('permintaans', 2);
        $this->post('/permintaan', ['catatan' => str_repeat('b', 200)] + $this->data)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('permintaans', 3);
        $this->actingAs($this->admin);
        foreach (['', str_repeat('c', 201)] as $catatan) {
            $this->patch('/permintaan/1/putusan', ['status' => 'ditolak', 'catatan_admin' => $catatan])->assertSessionHasErrors('catatan_admin');
        }
        $this->patch('/permintaan/1/putusan', ['status' => 'menunggu', 'catatan_admin' => 'Uji'])->assertSessionHasErrors('status');
        $this->assertDatabaseHas('permintaans', ['kode' => 'PJ01', 'status' => 'menunggu']);
    }

    public function test_pembatalan_dan_status_final(): void
    {
        $this->post('/permintaan', $this->data);
        $this->delete('/permintaan/3')->assertRedirect('/permintaan');
        $this->assertDatabaseMissing('permintaans', ['kode' => 'PJ03']);
        $data = ['status' => 'disetujui', 'catatan_admin' => str_repeat('a', 200)];
        $this->actingAs($this->admin)->patch('/permintaan/1/putusan', $data)->assertRedirect('/permintaan');
        $this->patch('/permintaan/1/putusan', ['status' => 'ditolak', 'catatan_admin' => 'Ulang'])->assertForbidden();
        $this->actingAs($this->pemohon)->delete('/permintaan/1')->assertForbidden();
        $this->assertDatabaseHas('permintaans', ['kode' => 'PJ01'] + $data);
    }

    public function test_tag_html_tampil_sebagai_teks(): void
    {
        $tag = '<b>Peralatan</b>';
        $this->post('/permintaan', ['catatan' => $tag] + $this->data);
        $this->actingAs($this->admin)->get('/permintaan/3')->assertSee($tag)->assertDontSee($tag, false);
        $this->patch('/permintaan/3/putusan', ['status' => 'ditolak', 'catatan_admin' => '<i>Servis</i>']);
        $this->actingAs($this->pemohon)->get('/permintaan')->assertSee([$tag, '<i>Servis</i>'])->assertDontSee('<i>Servis</i>', false);
    }
}
