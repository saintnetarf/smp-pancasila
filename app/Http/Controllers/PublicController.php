<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function home(): View
    {
        $sambutan = Page::query()->where('key', 'sambutan')->first();

        return view('home', [
            'title' => 'Beranda',
            'slides' => $this->slides(),
            'principal' => $this->principal($sambutan),
            'posts' => $this->publishedPosts()->limit(3)->get(),
            'announcements' => $this->publishedAnnouncements()->limit(3)->get(),
            'testimonials' => Testimonial::query()->where('is_active', true)->latest()->get(),
            'footerLinks' => $this->footerLinks(),
        ]);
    }

    public function profil(): View
    {
        $sambutan = Page::query()->where('key', 'sambutan')->first();
        $visiMisi = Page::query()->where('key', 'visi-misi')->first();

        return view('profil', [
            'title' => 'Profil Sekolah',
            'profile' => $this->profile($visiMisi),
            'principal' => $this->principal($sambutan),
            'footerLinks' => $this->footerLinks(),
        ]);
    }

    public function jurusan(): View
    {
        return view('jurusan', [
            'title' => 'Jurusan & Peminatan',
            'programs' => StudyProgram::query()->orderBy('name')->get(),
            'footerLinks' => $this->footerLinks(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('fasilitas', [
            'title' => 'Fasilitas Sekolah',
            'facilities' => Facility::query()->orderBy('name')->get(),
            'footerLinks' => $this->footerLinks(),
        ]);
    }

    public function beritaIndex(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $query = $this->publishedPosts();

        if ($q !== '') {
            $query->where(function ($builder) use ($q): void {
                $builder->whereLike('title', "%{$q}%")
                    ->orWhereLike('excerpt', "%{$q}%");
            });
        }

        return view('berita.index', [
            'title' => 'Berita',
            'posts' => $query->paginate(9)->withQueryString(),
            'q' => $q,
            'footerLinks' => $this->footerLinks(),
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $post = Post::query()
            ->where('slug', $slug)
            ->where('type', 'berita')
            ->where('is_published', true)
            ->firstOrFail();

        $related = $this->publishedPosts()
            ->where('id', '!=', $post->id)
            ->limit(2)
            ->get();

        return view('berita.show', [
            'title' => $post->title,
            'post' => $post,
            'related' => $related,
            'footerLinks' => $this->footerLinks(),
        ]);
    }

    public function agendaIndex(): View
    {
        return view('agenda.index', [
            'title' => 'Agenda Kegiatan',
            'events' => Event::query()->where('is_published', true)->orderBy('starts_at')->paginate(9),
            'footerLinks' => $this->footerLinks(),
        ]);
    }

    public function agendaShow(string $slug): View
    {
        $event = Event::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('agenda.show', [
            'title' => $event->title,
            'event' => $event,
            'footerLinks' => $this->footerLinks(),
        ]);
    }

    private function publishedPosts()
    {
        return Post::query()
            ->with('user')
            ->where('type', 'berita')
            ->where('is_published', true)
            ->latest('published_at')
            ->latest('id');
    }

    private function publishedAnnouncements()
    {
        return Post::query()
            ->where('type', 'pengumuman')
            ->where('is_published', true)
            ->latest('published_at')
            ->latest('id');
    }

    private function slides(): array
    {
        $slides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($slides->isEmpty()) {
            return [[
                'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9a1?auto=format&fit=crop&w=1600&q=80',
                'eyebrow' => 'Selamat Datang di SMP Pancasila',
                'title' => 'Membentuk Generasi Unggul, Berkarakter, dan Berprestasi',
                'description' => 'Portal resmi SMP Pancasila.',
                'primary' => ['label' => 'Lihat Profil Sekolah', 'url' => route('profil')],
                'secondary' => ['label' => 'Baca Berita', 'url' => route('berita.index')],
            ]];
        }

        return $slides->map(fn (HeroSlide $slide): array => [
            'image' => Media::url($slide->image) ?? $slide->image,
            'eyebrow' => 'SMP Pancasila',
            'title' => $slide->title,
            'description' => $slide->description ?? '',
            'primary' => [
                'label' => $slide->button_text ?: 'Selengkapnya',
                'url' => $this->safeUrl($slide->button_url, route('profil')),
            ],
            'secondary' => ['label' => 'Hubungi Kami', 'url' => route('profil')],
        ])->all();
    }

    private function principal(?Page $sambutan): array
    {
        $content = $sambutan?->content ?? '';
        $parts = preg_split("/\n\s*\n/", trim($content), 2);
        $quote = trim($parts[0] ?? 'Pendidikan adalah menumbuhkan akhlak, kecerdasan, dan keberanian berkarya.');
        $message = trim($parts[1] ?? $quote);

        return [
            'name' => 'Drs. H. Bambang Sutrisno, M.Pd.',
            'title' => 'Kepala SMP Pancasila',
            'photo' => Media::url($sambutan?->image) ?: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=80',
            'quote' => Str::limit($quote, 220),
            'message' => $message,
        ];
    }

    private function profile(?Page $visiMisi): array
    {
        $content = trim((string) ($visiMisi?->content ?? ''));
        $vision = 'Terwujudnya peserta didik yang unggul dalam prestasi, berlandaskan nilai-nilai Pancasila, berakhlak mulia, cerdas, dan berwawasan global.';
        $missions = [
            'Menanamkan nilai-nilai Pancasila dan akhlak mulia dalam seluruh kegiatan sekolah.',
            'Menyelenggarakan pembelajaran aktif, kreatif, dan menyenangkan yang berpusat pada peserta didik.',
            'Mengembangkan potensi akademik dan nonakademik siswa secara seimbang.',
            'Membudayakan literasi, disiplin, dan kepedulian terhadap lingkungan.',
            'Membangun kerja sama harmonis antara sekolah, orang tua, dan masyarakat.',
        ];

        if ($content !== '') {
            if (preg_match('/Visi\s*:\s*(.+?)(?:\n\s*Misi\s*:|$)/si', $content, $m)) {
                $vision = trim($m[1]);
            }
            if (preg_match('/Misi\s*:\s*(.+)$/si', $content, $m)) {
                $lines = preg_split('/\r?\n/', trim($m[1]));
                $parsed = [];
                foreach ($lines as $line) {
                    $line = trim(preg_replace('/^\d+[\.\)]\s*/', '', (string) $line));
                    if ($line !== '') {
                        $parsed[] = $line;
                    }
                }
                if ($parsed !== []) {
                    $missions = $parsed;
                }
            }
        }

        return [
            'name' => 'SMP Pancasila',
            'npsn' => '20401234',
            'accreditation' => 'A (Unggul)',
            'about' => 'SMP Pancasila adalah sekolah menengah pertama yang berkomitmen menyelenggarakan pendidikan berkualitas, berkarakter, dan berwawasan kebangsaan. Kami menumbuhkan peserta didik yang cerdas, berakhlak mulia, serta siap melanjutkan pendidikan ke jenjang berikutnya.',
            'vision' => $vision,
            'missions' => $missions,
        ];
    }

    private function footerLinks()
    {
        return SiteLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get();
    }

    private function safeUrl(?string $url, string $fallback): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }
        if (str_starts_with($url, '/') || str_starts_with($url, 'https://') || str_starts_with($url, 'http://')) {
            return $url;
        }

        return $fallback;
    }
}
