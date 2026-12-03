<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ProjectController extends Controller
{
    private const DEFAULT_PROJECT_TECHNOLOGY = 'HTML, CSS, JavaScript';

    private const DEFAULT_PROJECT_DESCRIPTION = 'Deskripsi proyek belum ditambahkan.';

    private const IMAGE_PROJECT_TECHNOLOGIES = [
        1 => 'Laravel',
        2 => 'PHP, Laravel',
        3 => 'JavaScript, React',
        4 => 'Python, Django',
        5 => 'PHP, MySQL, Bootstrap',
        6 => 'HTML, CSS, JavaScript',
        7 => 'PHP, MySQL, Bootstrap',
        8 => 'HTML, CSS, JavaScript',
        9 => 'Flutter, Dart',
        10 => 'PHP & MySQLi',
    ];

    private const IMAGE_PROJECT_DETAILS = [
        1 => [
            'description' => 'Sistem informasi akademik untuk mengelola data mahasiswa, dosen, program studi, kurikulum, jadwal kuliah, KRS, serta memantau statistik akademik dari dashboard.',
        ],
        2 => [
            'description' => 'Website toko online yang menampilkan katalog produk, keranjang belanja, grafik penjualan, dan analitik pelanggan untuk memantau transaksi.',
        ],
        3 => [
            'description' => 'Gambar menampilkan buku Clean Code, panduan tentang praktik menulis kode yang rapi, mudah dibaca, dan mudah dipelihara.',
        ],
        4 => [
            'description' => 'Portal berita responsif yang menyajikan artikel, video, informasi umum, serta lowongan kerja dan dapat diakses melalui desktop, tablet, maupun ponsel.',
        ],
        5 => [
            'title' => 'Sistem Informasi Perpustakaan',
            'description' => 'Dashboard perpustakaan untuk mengelola data buku, anggota, peminjaman, pengembalian, dan sirkulasi koleksi.',
        ],
        6 => [
            'title' => 'Website Perumahan Subsidi',
            'description' => 'Halaman promosi perumahan dengan informasi unit, simulasi KPR, uang muka, dan estimasi cicilan bulanan.',
        ],
        7 => [
            'title' => 'Sistem Kasir Restoran (POS)',
            'description' => 'Aplikasi kasir untuk mengelola meja dine-in, pesanan, menu dan kategori produk, transaksi, serta layanan restoran melalui desktop, tablet, dan ponsel.',
        ],
        8 => [
            'title' => 'Website Layanan Plumbing',
            'description' => 'Website jasa plumbing dengan informasi layanan dan tampilan analitik untuk memantau trafik, pengunjung, serta performa halaman.',
        ],
        9 => [
            'title' => 'Aplikasi Keuangan Digital',
            'description' => 'Antarmuka aplikasi keuangan mobile untuk melihat saldo, mengirim uang, melakukan top up, serta meninjau riwayat transaksi.',
        ],
        10 => [
            'title' => 'Sistem Informasi Inventaris',
            'description' => 'Aplikasi inventaris untuk mencatat dan mengelola data barang, stok, kategori, pemasok, peminjaman, serta laporan persediaan.',
        ],
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'in:6,10,25,50,100'],
        ]);
        $search = $filters['search'] ?? '';
        $perPage = (int) ($filters['per_page'] ?? 6);

        $allProjects = $this->galleryProjects();

        $matchingProjects = $allProjects
            ->filter(function (Project $project) use ($search): bool {
                if ($search === '') {
                    return true;
                }

                $searchableContent = implode(' ', array_filter([
                    $project->title,
                    $project->description,
                    $project->teknologi,
                    $project->status,
                ]));

                return stripos($searchableContent, $search) !== false;
            })
            ->values();

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $projects = (new LengthAwarePaginator(
            $matchingProjects->forPage($currentPage, $perPage)->values(),
            $matchingProjects->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()],
        ))->withQueryString();

        return view('page.project', compact('projects', 'search', 'perPage'))
            ->with('hideLayoutShell', true);
    }

    public function pdf(): View
    {
        $galleryProjects = $this->galleryProjects();
        $galleryProjectIds = $galleryProjects->pluck('id')->filter()->values();
        $additionalProjects = Project::query()
            ->whereNotIn('id', $galleryProjectIds)
            ->orderBy('id')
            ->get();
        $additionalProjects->each(function (Project $project): void {
            if (! $this->hasVisibleText($project->teknologi)) {
                $project->setAttribute('teknologi', self::DEFAULT_PROJECT_TECHNOLOGY);
            }

            if (! $this->hasVisibleText($project->description)) {
                $project->setAttribute('description', self::DEFAULT_PROJECT_DESCRIPTION);
            }
        });
        $projects = $galleryProjects->concat($additionalProjects)->values();

        return view('page.project-pdf', compact('projects'))->with('hideLayoutShell', true);
    }

    public function create(): View
    {
        return view('page.project-create')->with('hideLayoutShell', true);
    }

    public function show(int $id): View
    {
        $project = Project::findOrFail($id);

        return view('page.project-detail', compact('project'));
    }

    public function showImage(int $number): View
    {
        abort_unless($number >= 1 && $number <= 10, 404);

        $image = "project{$number}.jpg";
        $project = Project::query()->where('image', $image)->first()
            ?? $this->placeholderProject($number, $image);

        return view('page.project-detail', compact('project'));
    }

    /**
     * @return Collection<int, Project>
     */
    private function galleryProjects(): Collection
    {
        $imageNames = array_map(
            static fn (int $number): string => "project{$number}.jpg",
            range(1, 10),
        );
        $projectsByImage = Project::query()
            ->whereIn('image', $imageNames)
            ->get()
            ->keyBy('image');

        return collect($imageNames)
            ->map(function (string $image, int $index) use ($projectsByImage): Project {
                $project = $projectsByImage->get($image)
                    ?? $this->placeholderProject($index + 1, $image);
                $details = self::IMAGE_PROJECT_DETAILS[$index + 1];

                if (! $this->hasVisibleText($project->teknologi)) {
                    $project->setAttribute('teknologi', self::IMAGE_PROJECT_TECHNOLOGIES[$index + 1]);
                }

                if (! $this->hasVisibleText($project->description)) {
                    $project->setAttribute('description', $details['description']);
                }

                $project->setAttribute('gallery_number', $index + 1);

                return $project;
            });
    }

    private function placeholderProject(int $number, string $image): Project
    {
        $details = array_merge(
            ['title' => 'Project '.$number],
            self::IMAGE_PROJECT_DETAILS[$number] ?? [],
        );

        return new Project([...$details, 'image' => $image]);
    }

    private function hasVisibleText(mixed $text): bool
    {
        return is_string($text)
            && preg_match('/[^\p{Z}\s\p{C}]/u', $text) === 1;
    }
}
