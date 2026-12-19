<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Berita', 'value' => Post::query()->where('type', 'berita')->count()],
                ['label' => 'Pengumuman', 'value' => Post::query()->where('type', 'pengumuman')->count()],
                ['label' => 'Hero Slide', 'value' => HeroSlide::query()->count()],
                ['label' => 'Jurusan', 'value' => StudyProgram::query()->count()],
                ['label' => 'Fasilitas', 'value' => Facility::query()->count()],
                ['label' => 'Testimoni', 'value' => Testimonial::query()->count()],
                ['label' => 'Tautan', 'value' => SiteLink::query()->count()],
                ['label' => 'Pengguna', 'value' => User::query()->count()],
            ],
            'latestPosts' => Post::query()->latest()->limit(5)->get(),
        ]);
    }
}
