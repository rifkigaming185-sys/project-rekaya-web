<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class ProjectPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_before_opening_the_project_pdf_report(): void
    {
        $this->get(route('project.pdf'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_print_all_projects_in_the_pdf_report(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 8) as $number) {
            Project::query()->create([
                'title' => "Project {$number}",
                'description' => "Description {$number}",
                'teknologi' => 'Laravel',
                'image' => "project{$number}.jpg",
                'status' => 'active',
            ]);
        }

        $this->actingAs($user)
            ->get(route('project.pdf'))
            ->assertOk()
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('Project 8')
            ->assertSee('Description 8')
            ->assertSee('project8.jpg');
    }

    public function test_pdf_report_includes_all_gallery_projects_when_the_database_is_empty(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('project.pdf'));

        $response->assertOk()
            ->assertSee('Sistem Informasi Perpustakaan')
            ->assertSee('Sistem Informasi Inventaris')
            ->assertViewHas('projects', static function (Collection $projects): bool {
                return $projects->every(static fn (Project $project): bool => is_string($project->teknologi)
                    && trim($project->teknologi) !== ''
                    && is_string($project->description)
                    && trim($project->description) !== '');
            });

        foreach ([
            'Laravel',
            'PHP, Laravel',
            'JavaScript, React',
            'Python, Django',
            'PHP, MySQL, Bootstrap',
            'HTML, CSS, JavaScript',
            'Flutter, Dart',
            'PHP & MySQLi',
        ] as $technology) {
            $response->assertSee($technology);
        }

        foreach ([
            'Sistem informasi akademik untuk mengelola data mahasiswa, dosen, program studi, kurikulum, jadwal kuliah, KRS, serta memantau statistik akademik dari dashboard.',
            'Website toko online yang menampilkan katalog produk, keranjang belanja, grafik penjualan, dan analitik pelanggan untuk memantau transaksi.',
            'Gambar menampilkan buku Clean Code, panduan tentang praktik menulis kode yang rapi, mudah dibaca, dan mudah dipelihara.',
            'Portal berita responsif yang menyajikan artikel, video, informasi umum, serta lowongan kerja dan dapat diakses melalui desktop, tablet, maupun ponsel.',
        ] as $description) {
            $response->assertSee($description);
        }

        foreach (range(1, 10) as $number) {
            $response->assertSee("project{$number}.jpg");
        }
    }

    public function test_pdf_report_fills_invisible_technology_values_for_the_first_four_saved_projects(): void
    {
        $user = User::factory()->create();
        $expectedProjects = [
            1 => [
                'technology' => 'Laravel',
                'description' => 'Sistem informasi akademik untuk mengelola data mahasiswa, dosen, program studi, kurikulum, jadwal kuliah, KRS, serta memantau statistik akademik dari dashboard.',
            ],
            2 => [
                'technology' => 'PHP, Laravel',
                'description' => 'Website toko online yang menampilkan katalog produk, keranjang belanja, grafik penjualan, dan analitik pelanggan untuk memantau transaksi.',
            ],
            3 => [
                'technology' => 'JavaScript, React',
                'description' => 'Gambar menampilkan buku Clean Code, panduan tentang praktik menulis kode yang rapi, mudah dibaca, dan mudah dipelihara.',
            ],
            4 => [
                'technology' => 'Python, Django',
                'description' => 'Portal berita responsif yang menyajikan artikel, video, informasi umum, serta lowongan kerja dan dapat diakses melalui desktop, tablet, maupun ponsel.',
            ],
        ];

        foreach (array_keys($expectedProjects) as $number) {
            Project::query()->create([
                'title' => "Saved project {$number}",
                'teknologi' => "\u{00A0}\u{200B}",
                'description' => "\u{00A0}\u{200B}",
                'image' => "project{$number}.jpg",
            ]);
        }

        $this->actingAs($user)
            ->get(route('project.pdf'))
            ->assertOk()
            ->assertViewHas('projects', static function (Collection $projects) use ($expectedProjects): bool {
                foreach ($expectedProjects as $number => $details) {
                    $project = $projects->firstWhere('title', "Saved project {$number}");

                    if (! $project instanceof Project
                        || $project->teknologi !== $details['technology']
                        || $project->description !== $details['description']) {
                        return false;
                    }
                }

                return true;
            });
    }

    public function test_pdf_report_fills_missing_description_for_custom_projects(): void
    {
        $user = User::factory()->create();
        Project::query()->create([
            'title' => 'Custom project without description',
            'teknologi' => 'Laravel',
            'description' => "\u{00A0}\u{200B}",
            'image' => 'custom-project.jpg',
        ]);

        $this->actingAs($user)
            ->get(route('project.pdf'))
            ->assertOk()
            ->assertViewHas('projects', static function (Collection $projects): bool {
                $project = $projects->firstWhere('title', 'Custom project without description');

                return $project instanceof Project
                    && $project->description === 'Deskripsi proyek belum ditambahkan.';
            });
    }

    public function test_pdf_report_keeps_database_projects_outside_the_image_gallery(): void
    {
        $user = User::factory()->create();
        Project::query()->create([
            'title' => 'Custom project',
            'description' => 'Custom project description',
            'teknologi' => null,
            'image' => 'custom-project.jpg',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('project.pdf'))
            ->assertOk()
            ->assertSee('Custom project')
            ->assertSee('Custom project description')
            ->assertViewHas('projects', static function (Collection $projects): bool {
                $project = $projects->firstWhere('title', 'Custom project');

                return $project instanceof Project && $project->teknologi === 'HTML, CSS, JavaScript';
            });
    }
}
