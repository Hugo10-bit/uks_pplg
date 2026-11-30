<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Tests\TestCase;

class UksApplicationTest extends TestCase
{
    public function test_guest_is_redirected_to_login_page(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');

        $loginResponse = $this->get('/login');
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('Sistem Informasi UKS');
        $loginResponse->assertSee('Forgot Password?');
    }

    public function test_user_can_login_with_name_and_receives_notification(): void
    {
        $response = $this->post('/login', [
            'name' => 'Administrator UKS',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
        $this->assertAuthenticated();
    }

    public function test_login_requires_minimum_8_char_password(): void
    {
        $response = $this->post('/login', [
            'name' => 'Administrator UKS',
            'password' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_user_can_logout_and_receives_notification(): void
    {
        $user = User::where('role', 'admin')->first();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();
    }

    public function test_forgot_password_page_is_accessible(): void
    {
        $response = $this->get(route('password.request'));
        $response->assertStatus(200);
        $response->assertSee('Atur Ulang Password');
    }

    public function test_user_can_sign_up_and_redirect_to_login(): void
    {
        User::where('email', 'petugas.baru@uks.sch.id')->delete();

        $page = $this->get(route('register'));
        $page->assertStatus(200);
        $page->assertSee('Sign Up');

        $response = $this->post(route('register.post'), [
            'name' => 'Petugas Baru Test',
            'email' => 'petugas.baru@uks.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'name' => 'Petugas Baru Test',
            'email' => 'petugas.baru@uks.sch.id',
            'role' => 'petugas',
        ]);

        User::where('email', 'petugas.baru@uks.sch.id')->delete();
    }

    public function test_authenticated_user_can_view_dashboard_with_statistics(): void
    {
        $user = User::where('role', 'admin')->first();

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Statistik UKS');
        $response->assertSee('Kunjungan Hari Ini');
    }

    public function test_crud_siswa(): void
    {
        $user = User::where('role', 'admin')->first();

        $storeResponse = $this->actingAs($user)->post(route('siswas.store'), [
            'nama' => 'Test Siswa Pra PKL',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081299998888',
        ]);
        $storeResponse->assertRedirect(route('siswas.index'));
        $this->assertDatabaseHas('siswa', ['nama' => 'Test Siswa Pra PKL']);

        $siswa = Siswa::where('nama', 'Test Siswa Pra PKL')->first();

        $showResponse = $this->actingAs($user)->get(route('siswas.show', $siswa));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Test Siswa Pra PKL');

        $updateResponse = $this->actingAs($user)->put(route('siswas.update', $siswa), [
            'nama' => 'Test Siswa Updated',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081299998889',
        ]);
        $updateResponse->assertRedirect(route('siswas.index'));
        $this->assertDatabaseHas('siswa', ['nama' => 'Test Siswa Updated']);

        $deleteResponse = $this->actingAs($user)->delete(route('siswas.destroy', $siswa));
        $deleteResponse->assertRedirect(route('siswas.index'));
        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
    }

    public function test_crud_obat(): void
    {
        $user = User::where('role', 'admin')->first();

        $storeResponse = $this->actingAs($user)->post(route('obats.store'), [
            'nama_obat' => 'Vitamin C 500mg Test',
            'kategori' => 'Vitamin',
            'jumlah_stok' => 50,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2028-12-31',
        ]);
        $storeResponse->assertRedirect(route('obats.index'));
        $this->assertDatabaseHas('obat', ['nama_obat' => 'Vitamin C 500mg Test']);

        $obat = Obat::where('nama_obat', 'Vitamin C 500mg Test')->first();

        $showResponse = $this->actingAs($user)->get(route('obats.show', $obat));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Vitamin C 500mg Test');

        $updateResponse = $this->actingAs($user)->put(route('obats.update', $obat), [
            'nama_obat' => 'Vitamin C 1000mg Updated',
            'kategori' => 'Vitamin',
            'jumlah_stok' => 40,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2028-12-31',
        ]);
        $updateResponse->assertRedirect(route('obats.index'));
        $this->assertDatabaseHas('obat', ['nama_obat' => 'Vitamin C 1000mg Updated']);

        $deleteResponse = $this->actingAs($user)->delete(route('obats.destroy', $obat));
        $deleteResponse->assertRedirect(route('obats.index'));
        $this->assertDatabaseMissing('obat', ['id' => $obat->id]);
    }

    public function test_crud_kunjungan_and_stock_deduction(): void
    {
        $user = User::where('role', 'petugas')->first();
        $siswa = Siswa::first();
        $obat = Obat::where('jumlah_stok', '>=', 10)->first();
        $initialStock = $obat->jumlah_stok;

        $storeResponse = $this->actingAs($user)->post(route('kunjungans.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->format('Y-m-d H:i:s'),
            'keluhan' => 'Demam dan meriang setelah olahraga',
            'jumlah_obat' => 2,
        ]);

        $storeResponse->assertRedirect(route('kunjungans.index'));

        $obat->refresh();
        $this->assertEquals($initialStock - 2, $obat->jumlah_stok);

        $kunjungan = Kunjungan::where('keluhan', 'Demam dan meriang setelah olahraga')->first();
        $this->assertNotNull($kunjungan);

        $pdfResponse = $this->actingAs($user)->get(route('kunjungans.cetak-pdf', $kunjungan));
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('Content-Type'));

        $deleteResponse = $this->actingAs($user)->delete(route('kunjungans.destroy', $kunjungan));
        $deleteResponse->assertRedirect(route('kunjungans.index'));

        $obat->refresh();
        $this->assertEquals($initialStock, $obat->jumlah_stok);
    }

    public function test_laporan_pdf_export(): void
    {
        $user = User::where('role', 'admin')->first();

        $response = $this->actingAs($user)->get(route('laporan.export-pdf', [
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_export_excel_csv(): void
    {
        $user = User::where('role', 'admin')->first();

        $responseSiswa = $this->actingAs($user)->get(route('siswas.export-excel'));
        $responseSiswa->assertStatus(200);
        $this->assertStringContainsString('text/csv', $responseSiswa->headers->get('Content-Type'));

        $responseKunjungan = $this->actingAs($user)->get(route('kunjungans.export-excel'));
        $responseKunjungan->assertStatus(200);
        $this->assertStringContainsString('text/csv', $responseKunjungan->headers->get('Content-Type'));
    }

    public function test_all_filters_work_properly(): void
    {
        $user = User::where('role', 'admin')->first();
        $siswa = Siswa::first();
        $obat = Obat::first();

        $this->actingAs($user)->get(route('siswas.index', [
            'search' => $siswa->nama,
            'kelas' => $siswa->kelas,
            'jurusan' => $siswa->jurusan,
        ]))->assertStatus(200)->assertSee($siswa->nama);

        $this->actingAs($user)->get(route('obats.index', [
            'search' => $obat->nama_obat,
            'kategori' => $obat->kategori,
        ]))->assertStatus(200)->assertSee($obat->nama_obat);

        $this->actingAs($user)->get(route('kunjungans.index', [
            'siswa_id' => $siswa->id,
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->toDateString(),
        ]))->assertStatus(200);

        $this->actingAs($user)->get(route('laporan.index', [
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->toDateString(),
        ]))->assertStatus(200);

        $this->actingAs($user)->get(route('users.index', [
            'search' => $user->name,
            'role' => 'admin',
        ]))->assertStatus(200)->assertSee($user->name);
    }
}
