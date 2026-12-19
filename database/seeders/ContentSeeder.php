<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', 'admin')->first();

        $pages = [
            [
                'key' => 'sambutan',
                'title' => 'Sambutan Kepala Sekolah',
                'content' => "Kami berkomitmen menghadirkan pendidikan yang menumbuhkan akhlak, kecerdasan, dan keberanian berkarya. Setiap anak adalah pribadi istimewa yang layak mendapat lingkungan belajar terbaik.\n\nSelamat datang di portal resmi SMP Pancasila. Melalui laman ini kami menghadirkan informasi tepercaya bagi siswa, orang tua, dan masyarakat.",
                'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'key' => 'visi-misi',
                'title' => 'Visi dan Misi',
                'content' => "Visi:\nTerwujudnya peserta didik yang unggul dalam prestasi, berlandaskan nilai-nilai Pancasila, berakhlak mulia, cerdas, dan berwawasan global.\n\nMisi:\n1. Menanamkan nilai-nilai Pancasila dan akhlak mulia dalam seluruh kegiatan sekolah.\n2. Menyelenggarakan pembelajaran aktif, kreatif, dan menyenangkan yang berpusat pada peserta didik.\n3. Mengembangkan potensi akademik dan nonakademik siswa secara seimbang.\n4. Membudayakan literasi, disiplin, dan kepedulian terhadap lingkungan.\n5. Membangun kerja sama harmonis antara sekolah, orang tua, dan masyarakat.",
                'image' => null,
            ],
        ];
        foreach ($pages as $page) {
            Page::query()->updateOrCreate(['key' => $page['key']], $page);
        }

        $slides = [
            ['title' => 'Membentuk Generasi Unggul, Berkarakter, dan Berprestasi', 'description' => 'Pendidikan menengah pertama yang memadukan keimanan, kecerdasan, dan kepedulian.', 'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9a1?auto=format&fit=crop&w=1600&q=80', 'button_text' => 'Lihat Profil Sekolah', 'button_url' => '/profil', 'sort_order' => 1, 'is_active' => true],
            ['title' => 'Guru Berdedikasi, Fasilitas Lengkap', 'description' => 'Kami mendorong siswa aktif belajar, berkolaborasi, dan berani berkarya.', 'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80', 'button_text' => 'Lihat Fasilitas', 'button_url' => '/fasilitas', 'sort_order' => 2, 'is_active' => true],
            ['title' => 'Berprestasi di Bidang Akademik dan Nonakademik', 'description' => 'Membimbing siswa meraih prestasi dengan nilai-nilai Pancasila.', 'image' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1600&q=80', 'button_text' => 'Jelajahi Berita', 'button_url' => '/berita', 'sort_order' => 3, 'is_active' => true],
        ];
        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(['title' => $slide['title']], $slide);
        }

        $programs = [
            ['name' => 'MIPA Unggulan', 'description' => 'Pendalaman Matematika dan IPA dengan pembinaan olimpiade serta praktikum laboratorium.'],
            ['name' => 'Bahasa & Literasi', 'description' => 'Penguatan Bahasa Indonesia dan Inggris melalui literasi, debat, dan karya tulis siswa.'],
            ['name' => 'Seni & Budaya', 'description' => 'Pengembangan bakat seni musik, tari, dan rupa dengan apresiasi karya berkala.'],
            ['name' => 'Olahraga & Kesehatan', 'description' => 'Pembinaan fisik, sportivitas, dan gaya hidup sehat melalui kegiatan olahraga terarah.'],
            ['name' => 'Prakarya & Teknologi', 'description' => 'Belajar membuat karya dan memanfaatkan teknologi digital secara kreatif.'],
            ['name' => 'Tahfiz & Karakter', 'description' => 'Pembiasaan nilai keagamaan, akhlak, dan kepemimpinan untuk membentuk karakter Pancasila.'],
        ];
        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(['name' => $program['name']], $program);
        }

        $facilities = [
            ['name' => 'Ruang Kelas Nyaman', 'description' => 'Ruang belajar terang, bersih, dan dilengkapi media pembelajaran.', 'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Perpustakaan', 'description' => 'Koleksi buku pelajaran dan bacaan pengayaan untuk budaya literasi.', 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Laboratorium IPA', 'description' => 'Fasilitas praktikum untuk memperkuat pemahaman sains.', 'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Laboratorium Komputer', 'description' => 'Perangkat komputer untuk pembelajaran TIK dan literasi digital.', 'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Lapangan Olahraga', 'description' => 'Area multifungsi untuk basket, futsal, voli, dan upacara.', 'image' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Masjid Sekolah', 'description' => 'Tempat ibadah yang bersih dan nyaman untuk pembinaan karakter.', 'image' => 'https://images.unsplash.com/photo-1542816417-0983c9c9ad53?auto=format&fit=crop&w=1200&q=80'],
        ];
        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(['name' => $facility['name']], $facility);
        }

        $posts = [
            ['title' => 'Siswa SMP Pancasila Raih Medali Emas Olimpiade Sains Nasional 2026', 'type' => 'berita', 'excerpt' => 'Prestasi membanggakan diraih peserta didik SMP Pancasila pada ajang OSN tingkat nasional bidang IPA.', 'body' => "SMP Pancasila kembali mengukir prestasi pada ajang Olimpiade Sains Nasional (OSN) 2026.\n\nKepala sekolah menyampaikan apresiasi kepada siswa, guru pembina, dan orang tua.", 'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=80', 'published_at' => now()->subDays(5)],
            ['title' => 'Peringatan Hari Pendidikan Nasional Berlangsung Khidmat', 'type' => 'berita', 'excerpt' => 'Upacara dan pentas seni siswa digelar untuk memaknai perjuangan pendidikan.', 'body' => "SMP Pancasila memperingati Hari Pendidikan Nasional dengan upacara bendera dan pentas seni.\n\nPembina upacara mengajak warga sekolah meneladani semangat Ki Hadjar Dewantara.", 'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80', 'published_at' => now()->subDays(12)],
            ['title' => 'Kerja Bakti Wujudkan Lingkungan Sekolah yang Sehat', 'type' => 'berita', 'excerpt' => 'Warga sekolah bergotong royong membersihkan ruang kelas, taman, dan lapangan.', 'body' => "Kegiatan kerja bakti rutin dilaksanakan untuk menjaga kebersihan lingkungan SMP Pancasila.\n\nSiswa bersama guru membersihkan ruang kelas, taman, perpustakaan, dan lapangan.", 'image' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1200&q=80', 'published_at' => now()->subDays(20)],
            ['title' => 'Pengambilan Rapor Semester Genap', 'type' => 'pengumuman', 'excerpt' => 'Orang tua/wali diharapkan hadir sesuai jadwal yang dibagikan wali kelas.', 'body' => "Pengambilan rapor semester genap dilaksanakan di kelas masing-masing.\n\nOrang tua/wali dimohon hadir sesuai undangan wali kelas.", 'image' => null, 'published_at' => now()->subDays(2)],
            ['title' => 'Ujian Sekolah Kelas IX', 'type' => 'pengumuman', 'excerpt' => 'Ujian sekolah dilaksanakan 18–23 Mei 2026. Siswa wajib hadir 15 menit sebelum ujian.', 'body' => "Ujian sekolah kelas IX dilaksanakan sesuai jadwal.\n\nSiswa wajib hadir tepat waktu dan membawa perlengkapan ujian.", 'image' => null, 'published_at' => now()->subDays(6)],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'user_id' => $admin?->id,
                    'title' => $post['title'],
                    'slug' => Str::slug($post['title']),
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'image' => $post['image'],
                    'type' => $post['type'],
                    'is_published' => true,
                    'published_at' => $post['published_at'],
                ]
            );
        }

        $testimonials = [
            ['name' => 'Ratna Sari Dewi', 'role' => 'Orang Tua Siswa Kelas VIII', 'content' => 'Kedisiplinan dan perhatian para guru sangat terasa. Anak saya menjadi lebih percaya diri dan semangat belajar.'],
            ['name' => 'Bagas Pratama', 'role' => 'Ketua OSIS', 'content' => 'Lingkungan belajarnya nyaman dan kami didorong aktif berkarya melalui ekstrakurikuler serta kegiatan OSIS.'],
            ['name' => 'Nadia Hapsari', 'role' => 'Alumni Angkatan 2024', 'content' => 'Bekal karakter dan kebiasaan literasi di SMP Pancasila sangat membantu saat melanjutkan ke SMA unggulan.'],
        ];
        foreach ($testimonials as $t) {
            Testimonial::query()->updateOrCreate(['name' => $t['name']], $t + ['is_active' => true]);
        }

        $links = [
            ['label' => 'SIAKAD (Akademik Siswa)', 'url' => 'https://siakad.example.sch.id', 'sort_order' => 1],
            ['label' => 'PPDB Online', 'url' => 'https://ppdb.example.sch.id', 'sort_order' => 2],
            ['label' => 'E-Learning Pancasila', 'url' => 'https://elearning.example.sch.id', 'sort_order' => 3],
            ['label' => 'Perpustakaan Digital', 'url' => 'https://perpus.example.sch.id', 'sort_order' => 4],
        ];
        foreach ($links as $link) {
            SiteLink::query()->updateOrCreate(['label' => $link['label']], $link + ['category' => 'sistem-informasi', 'is_active' => true]);
        }
    }
}
