<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function profile(): View
    {
        return view('profile');
    }

    public function home(): View
    {
        $heroSlides = [
            [
                'eyebrow' => 'Kampus Riset & Teknologi Masa Depan',
                'title' => 'Mendorong Batas Sains, Teknologi, dan Inovasi Semesta',
                'description' => 'Institut Teknologi Alam Semesta 3 memadukan pendidikan teknik berstandar internasional dengan riset terapan di bidang komputasi, dirgantara, dan energi berkelanjutan.',
                'image' => asset('images/hero_campus.jpg'),
                'primary' => ['label' => 'Jelajahi Riset & Publikasi', 'url' => route('research.index'), 'icon' => 'science'],
                'secondary' => ['label' => 'Lihat Program Studi', 'url' => route('programs.index')],
            ],
            [
                'eyebrow' => 'Kolaborasi Akademik & Industri',
                'title' => 'Riset Berdampak untuk Masyarakat dan Peradaban',
                'description' => 'Dosen dan mahasiswa ITAS 3 berkolaborasi menghasilkan publikasi ilmiah, inovasi teknologi, dan solusi nyata bagi tantangan nasional.',
                'image' => asset('images/news_quantum_lab.jpg'),
                'primary' => ['label' => 'Lihat Berita Kampus', 'url' => route('posts.index'), 'icon' => 'newspaper'],
                'secondary' => ['label' => 'Kenali Fasilitas', 'url' => route('facilities.index')],
            ],
        ];

        $latestPublications = Publication::query()
            ->with('researcher')
            ->latest('year')
            ->latest('id')
            ->take(3)
            ->get();

        $latestPosts = Post::query()
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $featuredPrograms = StudyProgram::query()->orderBy('id')->take(4)->get();
        $featuredFacilities = Facility::query()->orderBy('id')->take(3)->get();

        return view('home', compact('heroSlides', 'latestPublications', 'latestPosts', 'featuredPrograms', 'featuredFacilities'));
    }

    public function postsIndex(Request $request): View
    {
        $category = $request->query('kategori', 'semua');
        $allowed = ['berita', 'pengumuman'];
        if (!in_array($category, $allowed, true)) {
            $category = 'semua';
        }

        $posts = Post::query()
            ->whereNotNull('published_at')
            ->when($category !== 'semua', fn ($q) => $q->where('category', $category))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
            'activeCategory' => $category,
        ]);
    }

    public function postsShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->firstOrFail();

        $related = Post::query()
            ->where('id', '!=', $post->id)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(2)
            ->get();

        return view('posts.show', compact('post', 'related'));
    }

    public function programsIndex(): View
    {
        $programs = StudyProgram::query()->orderBy('id')->get();
        return view('programs.index', compact('programs'));
    }

    public function facilitiesIndex(): View
    {
        $facilities = Facility::query()->orderBy('id')->get();
        return view('facilities.index', compact('facilities'));
    }

    public function researchIndex(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $year = $request->query('tahun', '');
        $type = $request->query('jenis', '');
        $tab = $request->query('tab', 'publikasi');
        $tab = in_array($tab, ['publikasi', 'peneliti'], true) ? $tab : 'publikasi';

        $allowedTypes = ['jurnal', 'prosiding', 'buku', 'hki'];
        if (!in_array($type, $allowedTypes, true)) {
            $type = '';
        }

        $publicationsQuery = Publication::query()->with('researcher');

        if ($q !== '') {
            $like = $publicationsQuery->getModel()->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $term = "%{$q}%";

            $publicationsQuery->where(function ($query) use ($term, $like) {
                $query->where('title', $like, $term)
                    ->orWhere('abstract', $like, $term)
                    ->orWhereHas('researcher', function ($r) use ($term, $like) {
                        $r->where('name', $like, $term);
                    });
            });
        }

        if ($year !== '' && ctype_digit((string) $year)) {
            $publicationsQuery->where('year', (int) $year);
        }

        if ($type !== '') {
            $publicationsQuery->where('type', $type);
        }

        $publications = $publicationsQuery
            ->latest('year')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $researchers = Researcher::query()->withCount('publications')->orderBy('name')->get();
        $years = Publication::query()->select('year')->distinct()->orderByDesc('year')->pluck('year');

        return view('research.index', compact('publications', 'researchers', 'years', 'q', 'year', 'type', 'tab'));
    }

    public function researchShow(string $slug): View
    {
        $publication = Publication::query()->with('researcher')->where('slug', $slug)->firstOrFail();

        $related = Publication::query()
            ->with('researcher')
            ->where('id', '!=', $publication->id)
            ->where(function ($query) use ($publication) {
                $query->where('researcher_id', $publication->researcher_id)
                    ->orWhere('type', $publication->type);
            })
            ->latest('year')
            ->take(2)
            ->get();

        return view('research.show', compact('publication', 'related'));
    }
}