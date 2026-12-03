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
                    && trim($project->teknologi) !== '');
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

        foreach (range(1, 10) as $number) {
            $response->assertSee("project{$number}.jpg");
        }
    }

    public function test_pdf_report_fills_invisible_technology_values_for_the_first_four_saved_projects(): void
    {
        $user = User::factory()->create();
        $expectedTechnologies = [
            1 => 'Laravel',
            2 => 'PHP, Laravel',
            3 => 'JavaScript, React',
            4 => 'Python, Django',
        ];

        foreach (array_keys($expectedTechnologies) as $number) {
            Project::query()->create([
                'title' => "Saved project {$number}",
                'teknologi' => "\u{00A0}\u{200B}",
                'image' => "project{$number}.jpg",
            ]);
        }

        $this->actingAs($user)
            ->get(route('project.pdf'))
            ->assertOk()
            ->assertViewHas('projects', static function (Collection $projects) use ($expectedTechnologies): bool {
                foreach ($expectedTechnologies as $number => $technology) {
                    $project = $projects->firstWhere('title', "Saved project {$number}");

                    if (! $project instanceof Project || $project->teknologi !== $technology) {
                        return false;
                    }
                }

                return true;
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
