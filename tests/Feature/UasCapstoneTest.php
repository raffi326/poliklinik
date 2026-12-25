<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UasCapstoneTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $dokter;
    private User $pasien;
    private User $pasienLain;
    private JadwalPeriksa $jadwal;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $poli = Poli::create(['nama_poli' => 'Poli Umum', 'keterangan' => '-']);

        $this->admin = $this->buatUser('admin', 'admin@test.com');
        $this->dokter = $this->buatUser('dokter', 'dokter@test.com', ['id_poli' => $poli->id]);
        $this->pasien = $this->buatUser('pasien', 'pasien@test.com', ['no_rm' => '202612-001']);
        $this->pasienLain = $this->buatUser('pasien', 'lain@test.com', ['no_rm' => '202612-002']);

        $this->jadwal = JadwalPeriksa::create([
            'id_dokter' => $this->dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);
    }

    private function buatUser(string $role, string $email, array $extra = []): User
    {
        return User::create(array_merge([
            'nama' => ucfirst($role) . ' Test',
            'alamat' => 'Semarang',
            'no_ktp' => (string) random_int(1000000000000000, 9999999999999999),
            'no_hp' => '081234567890',
            'role' => $role,
            'email' => $email,
            'password' => Hash::make('password'),
        ], $extra));
    }

    // ================= RIWAYAT PENDAFTARAN POLI =================

    public function test_riwayat_pasien_hanya_menampilkan_milik_sendiri_terbaru_dulu(): void
    {
        $lama = DaftarPoli::create(['id_pasien' => $this->pasien->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => 'Keluhan Lama', 'no_antrian' => 1]);
        $lama->created_at = now()->subDay();
        $lama->save();
        DaftarPoli::create(['id_pasien' => $this->pasien->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => 'Keluhan Baru', 'no_antrian' => 2]);
        DaftarPoli::create(['id_pasien' => $this->pasienLain->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => 'Punya Orang', 'no_antrian' => 3]);

        $response = $this->actingAs($this->pasien)->get(route('pasien.riwayat.index'));

        $response->assertOk()
            ->assertSee('Poli Umum')
            ->assertSee('Dokter Test')
            ->assertSee('Senin')
            ->assertSee('Belum Diperiksa')
            ->assertDontSee('Punya Orang');

        $riwayats = $response->viewData('riwayats');
        $this->assertCount(2, $riwayats);
        $this->assertEquals(2, $riwayats->first()->no_antrian);
    }

    public function test_detail_riwayat_menampilkan_catatan_obat_dan_total_biaya(): void
    {
        $daftar = DaftarPoli::create(['id_pasien' => $this->pasien->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => 'Pusing', 'no_antrian' => 1]);
        $obat = Obat::create(['nama_obat' => 'Paracetamol', 'kemasan' => 'Strip', 'harga' => 5000, 'stok' => 10]);
        $periksa = Periksa::create(['id_daftar_poli' => $daftar->id, 'tgl_periksa' => now(), 'catatan' => 'Istirahat cukup', 'biaya_periksa' => 155000]);
        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obat->id]);

        $this->actingAs($this->pasien)->get(route('pasien.riwayat.index'))
            ->assertSee('Sudah Diperiksa')
            ->assertSee(route('pasien.riwayat.show', $daftar->id));

        $this->actingAs($this->pasien)->get(route('pasien.riwayat.show', $daftar->id))
            ->assertOk()
            ->assertSee('Istirahat cukup')
            ->assertSee('Paracetamol')
            ->assertSee('Rp 155.000');
    }

    public function test_detail_riwayat_tidak_bisa_dibuka_pasien_lain_atau_jika_belum_diperiksa(): void
    {
        $daftar = DaftarPoli::create(['id_pasien' => $this->pasien->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => 'Pusing', 'no_antrian' => 1]);

        $this->actingAs($this->pasienLain)->get(route('pasien.riwayat.show', $daftar->id))->assertNotFound();
        $this->actingAs($this->pasien)->get(route('pasien.riwayat.show', $daftar->id))
            ->assertRedirect(route('pasien.riwayat.index'))
            ->assertSessionHas('error');
    }

    // ================= EXPORT EXCEL & PDF =================

    public function test_admin_bisa_export_excel_dan_pdf(): void
    {
        Obat::create(['nama_obat' => 'Amoxicillin', 'kemasan' => 'Strip', 'harga' => 12000, 'stok' => 7]);

        foreach (['dokter', 'pasien', 'obat'] as $data) {
            $excel = $this->actingAs($this->admin)->get(route("$data.export.excel"));
            $excel->assertOk();
            $this->assertStringContainsString('.xlsx', $excel->headers->get('content-disposition'));

            $pdf = $this->actingAs($this->admin)->get(route("$data.export.pdf"));
            $pdf->assertOk();
            $this->assertStringContainsString('.pdf', $pdf->headers->get('content-disposition'));
            $this->assertStringStartsWith('%PDF', $pdf->getContent());
        }
    }

    public function test_export_hanya_untuk_admin(): void
    {
        $this->actingAs($this->pasien)->get(route('obat.export.excel'))->assertForbidden();
        $this->actingAs($this->dokter)->get(route('dokter.export.pdf'))->assertForbidden();
    }

    // ================= GANTI PASSWORD =================

    public function test_semua_role_bisa_membuka_profile_dan_ganti_password(): void
    {
        foreach ([$this->admin, $this->dokter, $this->pasien] as $user) {
            $this->actingAs($user)->get(route($user->role . '.profile'))
                ->assertOk()
                ->assertSee('Password Lama')
                ->assertSee('Konfirmasi Password Baru');

            $this->actingAs($user)->put(route($user->role . '.profile.password'), [
                'current_password' => 'password',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])->assertRedirect(route($user->role . '.profile'))
                ->assertSessionHas('success', 'Password berhasil diganti.');

            $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
        }
    }

    public function test_validasi_ganti_password_menampilkan_error_per_kolom(): void
    {
        $this->actingAs($this->pasien)->put(route('pasien.profile.password'), [
            'current_password' => 'salah',
            'password' => '123',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['current_password', 'password', 'password_confirmation']);

        $this->assertTrue(Hash::check('password', $this->pasien->fresh()->password));
    }

    // ================= STOK OBAT =================

    public function test_periksa_pasien_mengurangi_stok_dan_menolak_obat_habis(): void
    {
        $daftar = DaftarPoli::create(['id_pasien' => $this->pasien->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => 'Batuk', 'no_antrian' => 1]);
        $ada = Obat::create(['nama_obat' => 'OBH', 'kemasan' => 'Botol', 'harga' => 10000, 'stok' => 3]);
        $habis = Obat::create(['nama_obat' => 'Vitamin C', 'kemasan' => 'Strip', 'harga' => 2000, 'stok' => 0]);

        $this->actingAs($this->dokter)->post(route('periksa-pasien.store'), [
            'id_daftar_poli' => $daftar->id,
            'obat_json' => json_encode([$ada->id, $habis->id]),
            'biaya_periksa' => 12000,
        ])->assertSessionHasErrors('obat_json');

        $this->assertEquals(3, $ada->fresh()->stok);
        $this->assertDatabaseCount('periksa', 0);

        $this->actingAs($this->dokter)->post(route('periksa-pasien.store'), [
            'id_daftar_poli' => $daftar->id,
            'obat_json' => json_encode([$ada->id]),
            'catatan' => 'Minum air hangat',
            'biaya_periksa' => 10000,
        ])->assertRedirect(route('periksa-pasien.index'));

        $this->assertEquals(2, $ada->fresh()->stok);
        $this->assertDatabaseHas('periksa', ['id_daftar_poli' => $daftar->id, 'biaya_periksa' => 160000]);
    }

    public function test_crud_obat_dengan_stok(): void
    {
        $this->actingAs($this->admin)->post(route('obat.store'), [
            'nama_obat' => 'Antasida', 'kemasan' => 'Strip', 'harga' => 4000, 'stok' => 20,
        ])->assertRedirect(route('obat.index'));

        $obat = Obat::where('nama_obat', 'Antasida')->firstOrFail();
        $this->assertEquals(20, $obat->stok);

        $this->actingAs($this->admin)->get(route('obat.edit', $obat->id))->assertOk()->assertSee('Antasida');

        $this->actingAs($this->admin)->put(route('obat.update', $obat->id), [
            'nama_obat' => 'Antasida Doen', 'kemasan' => 'Strip', 'harga' => 4500, 'stok' => 15,
        ])->assertRedirect(route('obat.index'));

        $this->assertDatabaseHas('obat', ['id' => $obat->id, 'nama_obat' => 'Antasida Doen', 'stok' => 15]);

        $this->actingAs($this->admin)->get(route('obat.index'))->assertOk()->assertSee('Export Excel')->assertSee('15');
    }

    // ================= PERBAIKAN SESUAI SOAL =================

    public function test_pesan_sukses_crud_tampil_di_halaman(): void
    {
        $this->actingAs($this->admin)
            ->followingRedirects()
            ->post(route('obat.store'), ['nama_obat' => 'Ibuprofen', 'kemasan' => 'Strip', 'harga' => 3000, 'stok' => 5])
            ->assertSee('Data Obat Berhasil dibuat');
    }

    public function test_header_menampilkan_nama_user(): void
    {
        $this->actingAs($this->dokter)->get(route('dokter.dashboard'))->assertSee('Dokter Test');
    }

    public function test_login_gagal_menampilkan_pesan_error_yang_jelas(): void
    {
        $this->post('/login', ['email' => 'pasien@test.com', 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email atau password salah']);
    }

    public function test_tanggal_jadwal_dihitung_dari_hari_praktik(): void
    {
        $daftar = DaftarPoli::create(['id_pasien' => $this->pasien->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => '-', 'no_antrian' => 1]);
        $daftar->created_at = \Carbon\Carbon::parse('2026-12-23 10:00'); // Rabu
        $daftar->save();

        // Jadwal hari Senin -> Senin berikutnya 28/12/2026
        $this->assertEquals('28/12/2026', $daftar->fresh()->tanggal_jadwal->format('d/m/Y'));
        $this->actingAs($this->pasien)->get(route('pasien.riwayat.index'))->assertSee('Senin, 28/12/2026');
    }

    public function test_dokter_tidak_bisa_akses_data_dokter_lain(): void
    {
        $dokterLain = $this->buatUser('dokter', 'dokter2@test.com', ['id_poli' => $this->dokter->id_poli]);
        $daftar = DaftarPoli::create(['id_pasien' => $this->pasien->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => '-', 'no_antrian' => 1]);

        $this->actingAs($dokterLain)->get(route('jadwal-periksa.edit', $this->jadwal->id))->assertNotFound();
        $this->actingAs($dokterLain)->delete(route('jadwal-periksa.destroy', $this->jadwal->id))->assertNotFound();
        $this->actingAs($dokterLain)->get(route('periksa-pasien.create', $daftar->id))->assertNotFound();
        $this->assertDatabaseHas('jadwal_periksa', ['id' => $this->jadwal->id]);
    }

    public function test_pasien_tidak_bisa_diperiksa_dua_kali(): void
    {
        $daftar = DaftarPoli::create(['id_pasien' => $this->pasien->id, 'id_jadwal' => $this->jadwal->id, 'keluhan' => '-', 'no_antrian' => 1]);
        Periksa::create(['id_daftar_poli' => $daftar->id, 'tgl_periksa' => now(), 'biaya_periksa' => 150000]);

        $this->actingAs($this->dokter)->get(route('periksa-pasien.create', $daftar->id))
            ->assertRedirect(route('periksa-pasien.index'))
            ->assertSessionHas('error');
    }

    public function test_pasien_mendaftar_atas_nama_akun_sendiri(): void
    {
        $this->actingAs($this->pasien)->post(route('pasien.daftar.submit'), [
            'id_poli' => $this->dokter->id_poli,
            'id_jadwal' => $this->jadwal->id,
            'keluhan' => 'Demam',
            'id_pasien' => $this->pasienLain->id, // dicoba dimanipulasi
        ]);

        $this->assertDatabaseHas('daftar_poli', ['keluhan' => 'Demam', 'id_pasien' => $this->pasien->id]);
    }
}
