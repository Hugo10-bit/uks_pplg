<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

        // 1. Create Siswa
        $storeResponse = $this->actingAs($user)->post(route('siswas.store'), [
            'nis' => '99990001',
            'nama' => 'Test Siswa Pra PKL',
            'jenis_kelamin' => 'Laki-laki',
            'kelas' => 'XII PPLG 1',
            'jurusan' => 'Pengembangan Perangkat Lunak dan Gim',
            'tanggal_lahir' => '2008-01-01',
            'no_telepon' => '081299998888',
            'golongan_darah' => 'B',
            'alergi' => 'Tidak Ada',
            'alamat' => 'Banjarbaru Kota',
        ]);
        $storeResponse->assertRedirect(route('siswas.index'));
        $this->assertDatabaseHas('siswas', ['nis' => '99990001', 'nama' => 'Test Siswa Pra PKL']);

        $siswa = Siswa::where('nis', '99990001')->first();

        // 2. Read Siswa
        $showResponse = $this->actingAs($user)->get(route('siswas.show', $siswa));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Test Siswa Pra PKL');

        // 3. Update Siswa
        $updateResponse = $this->actingAs($user)->put(route('siswas.update', $siswa), [
            'nis' => '99990001',
            'nama' => 'Test Siswa Updated',
            'jenis_kelamin' => 'Laki-laki',
            'kelas' => 'XII PPLG 1',
            'jurusan' => 'Pengembangan Perangkat Lunak dan Gim',
        ]);
        $updateResponse->assertRedirect(route('siswas.index'));
        $this->assertDatabaseHas('siswas', ['nama' => 'Test Siswa Updated']);

        // 4. Delete Siswa
        $deleteResponse = $this->actingAs($user)->delete(route('siswas.destroy', $siswa));
        $deleteResponse->assertRedirect(route('siswas.index'));
        $this->assertDatabaseMissing('siswas', ['id' => $siswa->id]);
    }

    public function test_crud_obat(): void
    {
        $user = User::where('role', 'admin')->first();

        // 1. Create Obat
        $storeResponse = $this->actingAs($user)->post(route('obats.store'), [
            'kode_obat' => 'TEST-OBT-99',
            'nama_obat' => 'Vitamin C 500mg Test',
            'jenis_obat' => 'Tablet Hisap',
            'stok' => 50,
            'satuan' => 'Tablet',
            'tanggal_kadaluarsa' => '2028-12-31',
            'indikasi' => 'Menjaga daya tahan tubuh',
        ]);
        $storeResponse->assertRedirect(route('obats.index'));
        $this->assertDatabaseHas('obats', ['kode_obat' => 'TEST-OBT-99']);

        $obat = Obat::where('kode_obat', 'TEST-OBT-99')->first();

        // 2. Read Obat
        $showResponse = $this->actingAs($user)->get(route('obats.show', $obat));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Vitamin C 500mg Test');

        // 3. Update Obat
        $updateResponse = $this->actingAs($user)->put(route('obats.update', $obat), [
            'kode_obat' => 'TEST-OBT-99',
            'nama_obat' => 'Vitamin C 1000mg Updated',
            'jenis_obat' => 'Tablet Hisap',
            'stok' => 40,
            'satuan' => 'Tablet',
        ]);
        $updateResponse->assertRedirect(route('obats.index'));
        $this->assertDatabaseHas('obats', ['nama_obat' => 'Vitamin C 1000mg Updated']);

        // 4. Delete Obat
        $deleteResponse = $this->actingAs($user)->delete(route('obats.destroy', $obat));
        $deleteResponse->assertRedirect(route('obats.index'));
        $this->assertDatabaseMissing('obats', ['id' => $obat->id]);
    }

    public function test_crud_kunjungan_and_stock_deduction(): void
    {
        $user = User::where('role', 'petugas')->first();
        $siswa = Siswa::first();
        $obat = Obat::where('stok', '>=', 10)->first();
        $initialStock = $obat->stok;

        // 1. Catat Kunjungan (Mengurangi stok)
        $storeResponse = $this->actingAs($user)->post(route('kunjungans.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->format('Y-m-d H:i:s'),
            'keluhan' => 'Demam dan meriang setelah olahraga',
            'diagnosa' => 'Febris Akut',
            'tindakan' => 'Kompres hangat dan minum obat',
            'jumlah_obat' => 2,
            'keterangan_dosis' => '1 tablet tiap 8 jam',
            'status' => 'Istirahat di UKS',
        ]);

        $storeResponse->assertRedirect(route('kunjungans.index'));

        // Cek stok berkurang 2
        $obat->refresh();
        $this->assertEquals($initialStock - 2, $obat->stok);

        $kunjungan = Kunjungan::where('keluhan', 'Demam dan meriang setelah olahraga')->first();
        $this->assertNotNull($kunjungan);

        // 2. Cetak PDF Surat Resep UKS
        $pdfResponse = $this->actingAs($user)->get(route('kunjungans.cetak-pdf', $kunjungan));
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('Content-Type'));

        // 3. Delete Kunjungan (Stok harus otomatis kembali bertambah 2)
        $deleteResponse = $this->actingAs($user)->delete(route('kunjungans.destroy', $kunjungan));
        $deleteResponse->assertRedirect(route('kunjungans.index'));

        $obat->refresh();
        $this->assertEquals($initialStock, $obat->stok);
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

        // Filter Siswa (search, kelas, jurusan)
        $this->actingAs($user)->get(route('siswas.index', [
            'search' => $siswa->nama,
            'kelas' => $siswa->kelas,
            'jurusan' => $siswa->jurusan,
        ]))->assertStatus(200)->assertSee($siswa->nama);

        // Filter Obat (search, jenis_obat, status_stok)
        $this->actingAs($user)->get(route('obats.index', [
            'search' => $obat->nama_obat,
            'jenis_obat' => $obat->jenis_obat,
        ]))->assertStatus(200)->assertSee($obat->nama_obat);

        // Filter Kunjungan (status & date range)
        $this->actingAs($user)->get(route('kunjungans.index', [
            'status' => 'Kembali ke Kelas',
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->toDateString(),
        ]))->assertStatus(200);

        // Filter Laporan (periode + status)
        $this->actingAs($user)->get(route('laporan.index', [
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->toDateString(),
            'status' => 'Kembali ke Kelas',
        ]))->assertStatus(200);

        // Filter Pengguna (search + role)
        $this->actingAs($user)->get(route('users.index', [
            'search' => $user->name,
            'role' => 'admin',
        ]))->assertStatus(200)->assertSee($user->name);
    }
}
