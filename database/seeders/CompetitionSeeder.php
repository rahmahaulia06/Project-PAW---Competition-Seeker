<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Competition;

class CompetitionSeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = [
            'Teknologi',
            'Bisnis',
            'Akademik',
            'Seni & Desain',
            'Olahraga',
            'Sosial',
        ];

        foreach ($categoryNames as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['description' => 'Kategori ' . $name]
            );
        }

        $competitions = [
            [
                'category' => 'Teknologi',
                'title' => 'Hackathon Nasional 2026',
                'description' => 'Kompetisi pengembangan solusi digital.',
                'requirements' => 'Peserta mahasiswa.',
                'organizer' => 'Universitas Indonesia',
                'prize' => 'Rp10.000.000',
                'start_date' => '2026-12-10',
                'deadline' => '2026-12-05',
                'registration_link' => 'https://example.com',
            ],
            [
                'category' => 'Bisnis',
                'title' => 'Business Plan Competition',
                'description' => 'Kompetisi inovasi dan perencanaan bisnis.',
                'requirements' => 'Peserta mahasiswa.',
                'organizer' => 'BINUS University',
                'prize' => 'Rp5.000.000',
                'start_date' => '2026-12-18',
                'deadline' => '2026-12-10',
                'registration_link' => 'https://example.com',
            ],
            [
                'category' => 'Seni & Desain',
                'title' => 'Lomba Desain Poster Nasional',
                'description' => 'Kompetisi desain poster kreatif.',
                'requirements' => 'Terbuka untuk umum.',
                'organizer' => 'Institut Teknologi Bandung',
                'prize' => 'Rp3.000.000',
                'start_date' => '2027-01-08',
                'deadline' => '2027-01-02',
                'registration_link' => 'https://example.com',
            ],
            [
                'category' => 'Olahraga',
                'title' => 'National Volleyball Championship',
                'description' => 'Kompetisi bola voli tingkat nasional.',
                'requirements' => 'Tim mahasiswa.',
                'organizer' => 'Universitas Gadjah Mada',
                'prize' => 'Rp8.000.000',
                'start_date' => '2027-01-22',
                'deadline' => '2027-01-15',
                'registration_link' => 'https://example.com',
            ],
            [
                'category' => 'Akademik',
                'title' => 'Olimpiade Sains Mahasiswa',
                'description' => 'Kompetisi sains tingkat mahasiswa.',
                'requirements' => 'Mahasiswa aktif.',
                'organizer' => 'Universitas Airlangga',
                'prize' => 'Rp4.000.000',
                'start_date' => '2027-01-30',
                'deadline' => '2027-01-20',
                'registration_link' => 'https://example.com',
            ],
            [
                'category' => 'Akademik',
                'title' => 'Kompetisi Debat Nasional',
                'description' => 'Kompetisi debat antaruniversitas.',
                'requirements' => 'Tim mahasiswa.',
                'organizer' => 'Universitas Brawijaya',
                'prize' => 'Rp5.000.000',
                'start_date' => '2027-02-05',
                'deadline' => '2027-01-28',
                'registration_link' => 'https://example.com',
            ],
            [
                'category' => 'Seni & Desain',
                'title' => 'Lomba Video Pendek Kampus',
                'description' => 'Kompetisi video kreatif bertema kampus.',
                'requirements' => 'Terbuka untuk mahasiswa.',
                'organizer' => 'Universitas Negeri Malang',
                'prize' => 'Rp2.000.000',
                'start_date' => '2027-02-14',
                'deadline' => '2027-02-07',
                'registration_link' => 'https://example.com',
            ],
            [
                'category' => 'Sosial',
                'title' => 'Social Innovation Challenge',
                'description' => 'Kompetisi inovasi untuk permasalahan sosial.',
                'requirements' => 'Terbuka untuk umum.',
                'organizer' => 'Institut Teknologi Sepuluh Nopember',
                'prize' => 'Rp7.000.000',
                'start_date' => '2027-02-27',
                'deadline' => '2027-02-20',
                'registration_link' => 'https://example.com',
            ],
        ];

        foreach ($competitions as $data) {
            $category = Category::where('name', $data['category'])->first();

            Competition::firstOrCreate(
                ['title' => $data['title']],
                [
                    'category_id' => $category->id,
                    'description' => $data['description'],
                    'requirements' => $data['requirements'],
                    'organizer' => $data['organizer'],
                    'prize' => $data['prize'],
                    'start_date' => $data['start_date'],
                    'deadline' => $data['deadline'],
                    'registration_link' => $data['registration_link'],
                ]
            );
        }
    }
}