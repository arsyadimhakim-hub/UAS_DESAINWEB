<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\Startup;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'heroSlides' => $this->heroSlides(),
            'programs' => Program::query()->latest()->take(3)->get(),
            'facilities' => Facility::query()->latest()->take(3)->get(),
            'news' => News::query()
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->latest('published_at')
                ->latest()
                ->take(3)
                ->get(),
            'announcements' => Announcement::query()
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->latest('published_at')
                ->latest()
                ->take(3)
                ->get(),
            'startups' => Startup::query()
                ->orderByDesc('is_featured')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    public function profil(): View
    {
        return view('pages.profil', [
            'values' => [
                ['icon' => 'school', 'title' => 'Pendidikan Berkualitas', 'description' => 'Kurikulum relevan yang memadukan teori bisnis dan praktik industri terkini.'],
                ['icon' => 'handshake', 'title' => 'Kolaborasi Industri', 'description' => 'Kemitraan strategis dengan dunia usaha untuk pengalaman belajar nyata.'],
                ['icon' => 'rocket_launch', 'title' => 'Jiwa Kewirausahaan', 'description' => 'Pembinaan inkubator bisnis untuk melahirkan wirausaha muda yang tangguh.'],
                ['icon' => 'workspace_premium', 'title' => 'Integritas & Profesionalisme', 'description' => 'Menjunjung etika, tanggung jawab, dan standar profesional di setiap langkah.'],
            ],
        ]);
    }

    public function programStudi(Request $request): View
    {
        $search = $request->string('q')->toString();

        $programs = Program::query()
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.program-studi', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    public function fasilitas(Request $request): View
    {
        $search = $request->string('q')->toString();

        $facilities = Facility::query()
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.fasilitas', [
            'facilities' => $facilities,
            'search' => $search,
        ]);
    }

    public function beritaIndex(Request $request): View
    {
        $search = $request->string('q')->toString();

        $news = News::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('title', "%{$search}%")
                        ->orWhereLike('excerpt', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.berita.index', [
            'news' => $news,
            'search' => $search,
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $article = News::query()->where('slug', $slug)->firstOrFail();

        $related = News::query()
            ->whereKeyNot($article->id)
            ->latest('published_at')
            ->latest()
            ->take(2)
            ->get();

        return view('pages.berita.show', [
            'article' => $article,
            'related' => $related,
        ]);
    }

    public function pengumuman(Request $request): View
    {
        $search = $request->string('q')->toString();

        $announcements = Announcement::query()
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%"))
            ->latest('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.pengumuman', [
            'announcements' => $announcements,
            'search' => $search,
        ]);
    }

    public function inkubator(Request $request): View
    {
        $search = $request->string('q')->toString();
        $category = $request->string('category')->toString();
        $status = $request->string('status')->toString();

        $startups = Startup::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('name', "%{$search}%")
                        ->orWhereLike('product_name', "%{$search}%")
                        ->orWhereLike('founder', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.inkubator', [
            'startups' => $startups,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'categories' => ['Kuliner', 'Fashion', 'Teknologi', 'Jasa', 'Kerajinan'],
            'statuses' => ['Ide', 'Berjalan', 'Berkembang'],
        ]);
    }

    public function inkubatorShow(string $slug): View
    {
        $startup = Startup::query()->where('slug', $slug)->firstOrFail();

        $related = Startup::query()
            ->whereKeyNot($startup->id)
            ->where('category', $startup->category)
            ->latest()
            ->take(3)
            ->get();

        return view('pages.inkubator-show', [
            'startup' => $startup,
            'related' => $related,
        ]);
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function heroSlides(): array
    {
        return [
            [
                'image' => asset('images/campus_hero.jpg'),
                'eyebrow' => 'Sekolah Tinggi Bisnis STIBIS',
                'title' => 'Membangun Pemimpin Bisnis Masa Depan',
                'description' => 'Pendidikan bisnis berkualitas yang memadukan teori, praktik, dan semangat kewirausahaan untuk mencetak lulusan yang siap bersaing.',
                'primary_label' => 'Daftar Sekarang',
                'primary_url' => '#sambutan',
                'secondary_label' => 'Lihat Program Studi',
                'secondary_url' => route('program-studi'),
            ],
            [
                'image' => asset('images/facility_incubator.jpg'),
                'eyebrow' => 'Inkubator Bisnis Kampus',
                'title' => 'Wadah Inovasi dan Startup Mahasiswa',
                'description' => 'Dari ide menjadi usaha nyata. STIBIS mendampingi mahasiswa membangun startup melalui mentoring, jejaring, dan pendanaan awal.',
                'primary_label' => 'Lihat Inkubator',
                'primary_url' => route('inkubator'),
                'secondary_label' => 'Jelajahi Fasilitas',
                'secondary_url' => route('fasilitas'),
            ],
            [
                'image' => asset('images/news_expo.jpg'),
                'eyebrow' => 'Kegiatan & Prestasi',
                'title' => 'Belajar, Berkarya, dan Berprestasi Bersama',
                'description' => 'Lingkungan kampus yang kolaboratif mendorong mahasiswa mengasah kompetensi melalui expo, seminar, dan kemitraan industri.',
                'primary_label' => 'Baca Berita',
                'primary_url' => route('berita.index'),
                'secondary_label' => 'Tentang STIBIS',
                'secondary_url' => route('profil'),
            ],
        ];
    }
}
