<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Isi data buku contoh (minimal 5 buku).
     */
    public function run(): void
    {
        $books = [
            [
                'kode_buku' => 'BK-001',
                'judul'     => 'Laskar Pelangi',
                'pengarang' => 'Andrea Hirata',
                'penerbit'  => 'Bentang Pustaka',
                'tahun'     => 2005,
                'stok'      => 5,
            ],
            [
                'kode_buku' => 'BK-002',
                'judul'     => 'Bumi Manusia',
                'pengarang' => 'Pramoedya Ananta Toer',
                'penerbit'  => 'Hasta Mitra',
                'tahun'     => 1980,
                'stok'      => 3,
            ],
            [
                'kode_buku' => 'BK-003',
                'judul'     => 'Negeri 5 Menara',
                'pengarang' => 'Ahmad Fuadi',
                'penerbit'  => 'Gramedia Pustaka Utama',
                'tahun'     => 2009,
                'stok'      => 4,
            ],
            [
                'kode_buku' => 'BK-004',
                'judul'     => 'Filosofi Teras',
                'pengarang' => 'Henry Manampiring',
                'penerbit'  => 'Kompas',
                'tahun'     => 2018,
                'stok'      => 6,
            ],
            [
                'kode_buku' => 'BK-005',
                'judul'     => 'Atomic Habits',
                'pengarang' => 'James Clear',
                'penerbit'  => 'Gramedia Pustaka Utama',
                'tahun'     => 2019,
                'stok'      => 2,
            ],
            [
                'kode_buku' => 'BK-006',
                'judul'     => 'Sapiens: Riwayat Singkat Umat Manusia',
                'pengarang' => 'Yuval Noah Harari',
                'penerbit'  => 'Kepustakaan Populer Gramedia',
                'tahun'     => 2011,
                'stok'      => 3,
            ],
        ];

        foreach ($books as $book) {
            // updateOrCreate agar seeder aman dijalankan berulang tanpa duplikat
            Book::updateOrCreate(
                ['kode_buku' => $book['kode_buku']],
                $book
            );
        }
    }
}
