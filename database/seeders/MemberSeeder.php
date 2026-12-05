<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Isi data anggota contoh (minimal 5 anggota).
     */
    public function run(): void
    {
        $members = [
            [
                'nama'    => 'Andi Saputra',
                'nis_nim' => '2024001',
                'no_hp'   => '081234567890',
            ],
            [
                'nama'    => 'Bunga Lestari',
                'nis_nim' => '2024002',
                'no_hp'   => '081234567891',
            ],
            [
                'nama'    => 'Citra Dewi',
                'nis_nim' => '2024003',
                'no_hp'   => '081234567892',
            ],
            [
                'nama'    => 'Dimas Pratama',
                'nis_nim' => '2024004',
                'no_hp'   => '081234567893',
            ],
            [
                'nama'    => 'Eka Putri',
                'nis_nim' => '2024005',
                'no_hp'   => '081234567894',
            ],
            [
                'nama'    => 'Fajar Nugroho',
                'nis_nim' => '2024006',
                'no_hp'   => '081234567895',
            ],
        ];

        foreach ($members as $member) {
            // updateOrCreate agar seeder aman dijalankan berulang tanpa duplikat
            Member::updateOrCreate(
                ['nis_nim' => $member['nis_nim']],
                $member
            );
        }
    }
}
