<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['title' => 'Penerimaan Rapor Semester Genap', 'description' => 'Pembagian rapor semester genap untuk seluruh kelas.', 'location' => 'Ruang Kelas Masing-masing', 'starts_at' => now()->addDays(7)->setTime(8, 0), 'ends_at' => now()->addDays(7)->setTime(11, 0)],
            ['title' => 'Class Meeting Akhir Tahun', 'description' => 'Lomba olahraga dan seni antar kelas.', 'location' => 'Lapangan SMP Pancasila', 'starts_at' => now()->addDays(14)->setTime(7, 30), 'ends_at' => now()->addDays(16)->setTime(12, 0)],
            ['title' => 'Masa Pengenalan Lingkungan Sekolah', 'description' => 'Kegiatan pengenalan lingkungan sekolah bagi peserta didik baru.', 'location' => 'Aula SMP Pancasila', 'starts_at' => now()->addDays(30)->setTime(7, 0), 'ends_at' => now()->addDays(32)->setTime(13, 0)],
        ];

        foreach ($events as $event) {
            Event::query()->updateOrCreate(
                ['slug' => Str::slug($event['title'])],
                $event + ['slug' => Str::slug($event['title']), 'is_published' => true]
            );
        }
    }
}
