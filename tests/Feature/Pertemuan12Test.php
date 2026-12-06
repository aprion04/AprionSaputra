<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class Pertemuan12Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // APP_URL proyek memuat subfolder (http://localhost/AprionSaputra/public),
        // yang membuat URL request pengujian tidak cocok dengan definisi route.
        URL::forceRootUrl('http://localhost');
    }

    private function buatPeminjaman(string $jatuhTempo, int $stok = 5): array
    {
        $book = Book::create([
            'kode_buku' => 'B-001',
            'judul' => 'Buku Uji',
            'pengarang' => 'Penulis',
            'stok' => $stok,
        ]);

        $member = Member::create([
            'nama' => 'Anggota Uji',
            'nis_nim' => 'NIM-001',
        ]);

        $loan = Loan::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'tanggal_pinjam' => now()->subDays(7)->toDateString(),
            'tanggal_kembali_rencana' => $jatuhTempo,
            'status' => 'dipinjam',
        ]);

        return [$book, $loan];
    }

    public function test_pengembalian_tepat_waktu_tanpa_denda(): void
    {
        [$book, $loan] = $this->buatPeminjaman(today()->toDateString());
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/loans')
            ->patch('/loans/'.$loan->id.'/kembalikan');

        $response->assertRedirect('/loans');
        $response->assertSessionHas('success', 'Buku berhasil dikembalikan. Stok buku bertambah 1.');

        $loan->refresh();
        $this->assertSame('dikembalikan', $loan->status);
        $this->assertSame(today()->toDateString(), $loan->tanggal_kembali);
        $this->assertSame(0, $loan->denda);
        $this->assertSame(6, $book->fresh()->stok);
    }

    public function test_pengembalian_terlambat_lima_hari_den_denda_5000(): void
    {
        [$book, $loan] = $this->buatPeminjaman(now()->subDays(5)->toDateString());
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/loans')
            ->patch('/loans/'.$loan->id.'/kembalikan');

        $response->assertRedirect('/loans');
        $response->assertSessionHas('success', function ($pesan) {
            return str_contains($pesan, 'Terlambat 5 Hari, denda Rp5.000.');
        });

        $loan->refresh();
        $this->assertSame('dikembalikan', $loan->status);
        $this->assertSame(5000, $loan->denda);
        $this->assertSame(6, $book->fresh()->stok);
    }

    public function test_pengembalian_ganda_ditolak_dan_stok_tidak_bertambah_dua_kali(): void
    {
        [$book, $loan] = $this->buatPeminjaman(now()->subDays(2)->toDateString());
        $user = User::factory()->create();

        $this->actingAs($user)->from('/loans')
            ->patch('/loans/'.$loan->id.'/kembalikan')
            ->assertSessionHasNoErrors();

        $kedua = $this->actingAs($user)->from('/loans')
            ->patch('/loans/'.$loan->id.'/kembalikan');

        $kedua->assertSessionHasErrors(['loan' => 'Buku ini sudah dikembalikan sebelumnya.']);
        $this->assertSame(6, $book->fresh()->stok);
        $this->assertSame(2000, $loan->fresh()->denda);
    }

    public function test_atribut_virtual_ikut_terkirim_ke_json(): void
    {
        [$book, $loan] = $this->buatPeminjaman(now()->subDays(5)->toDateString());

        $json = $loan->fresh()->toArray();

        $this->assertSame(5, $json['hari_terlambat']);
        $this->assertSame(5000, $json['perkiraan_denda']);
    }

    public function test_dashboard_menampilkan_ringkasan_dan_data_grafik(): void
    {
        $this->buatPeminjaman(now()->addDays(7)->toDateString(), 5);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('statistik.total_buku', 1)
            ->where('statistik.total_stok', 5)
            ->where('statistik.total_anggota', 1)
            ->where('statistik.sedang_dipinjam', 1)
            ->where('statistik.terlambat', 0)
            ->where('statistik.total_denda', 0)
            ->has('grafik.label', 6)
            ->has('grafik.jumlah', 6)
        );
    }
}
