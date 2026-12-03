<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_placeholder_project_displays_details_based_on_its_image(): void
    {
        $this->get(route('project.image', ['number' => 10]))
            ->assertOk()
            ->assertSee('Sistem Informasi Inventaris')
            ->assertSee('images/project10.jpg', false)
            ->assertSee('Aplikasi inventaris untuk mencatat dan mengelola data barang')
            ->assertSee('PHP & MySQLi')
            ->assertDontSee('Detail project ini belum tersedia.');
    }

    public function test_placeholder_project_details_match_the_restaurant_pos_image(): void
    {
        $this->get(route('project.image', ['number' => 7]))
            ->assertOk()
            ->assertSee('Sistem Kasir Restoran (POS)')
            ->assertSee('meja dine-in')
            ->assertSee('desktop, tablet, dan ponsel');
    }

    public function test_placeholder_project_details_for_images_six_eight_and_nine_match_their_screenshots(): void
    {
        $detailsByImage = [
            6 => [
                'Website Perumahan Subsidi',
                'simulasi KPR, uang muka, dan estimasi cicilan bulanan',
            ],
            8 => [
                'Website Layanan Plumbing',
                'analitik untuk memantau trafik, pengunjung, serta performa halaman',
            ],
            9 => [
                'Aplikasi Keuangan Digital',
                'melihat saldo, mengirim uang, melakukan top up',
            ],
        ];

        foreach ($detailsByImage as $number => [$title, $description]) {
            $this->get(route('project.image', ['number' => $number]))
                ->assertOk()
                ->assertSee($title)
                ->assertSee($description);
        }
    }

    public function test_existing_project_image_uses_saved_project_details(): void
    {
        $project = Project::query()->create([
            'title' => 'Project One',
            'description' => 'Project description',
            'teknologi' => 'Laravel',
            'image' => 'project1.jpg',
            'status' => 'active',
        ]);

        $this->get(route('project.image', ['number' => 1]))
            ->assertOk()
            ->assertSee('Project One')
            ->assertSee('Project description')
            ->assertSee('Laravel');
    }

    public function test_image_number_outside_gallery_returns_not_found(): void
    {
        $this->get(route('project.image', ['number' => 11]))
            ->assertNotFound();
    }
}
