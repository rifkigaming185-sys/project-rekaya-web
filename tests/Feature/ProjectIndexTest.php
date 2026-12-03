<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_see_six_projects_per_page_by_default(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 10) as $number) {
            Project::query()->create([
                'title' => "Project {$number}",
                'teknologi' => 'Laravel',
                'image' => "project{$number}.jpg",
            ]);
        }

        $this->actingAs($user)
            ->get(route('project.index'))
            ->assertOk()
            ->assertSee('Project 1')
            ->assertSee('Project 6')
            ->assertDontSee('Project 7')
            ->assertSeeText('Showing 1 to 6 of 10 results')
            ->assertSee(route('project.index', ['page' => 2]), false);
    }

    public function test_users_can_select_six_projects_per_page(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 7) as $number) {
            Project::query()->create([
                'title' => "Project {$number}",
                'teknologi' => 'Laravel',
                'image' => "project{$number}.jpg",
            ]);
        }

        $this->actingAs($user)
            ->get(route('project.index', ['per_page' => 6]))
            ->assertOk()
            ->assertSee('Project 6')
            ->assertDontSee('Project 7')
            ->assertSeeText('Showing 1 to 6 of 10 results');
    }

    public function test_gallery_shows_all_ten_images_across_two_pages_when_six_have_no_project_data(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 4) as $number) {
            Project::query()->create([
                'title' => "Project {$number}",
                'image' => "project{$number}.jpg",
            ]);
        }

        $this->actingAs($user)
            ->get(route('project.index'))
            ->assertOk()
            ->assertSee('Sistem Informasi Perpustakaan')
            ->assertSee('Dashboard perpustakaan')
            ->assertSeeText('Showing 1 to 6 of 10 results')
            ->assertSee(route('project.image', ['number' => 5]), false)
            ->assertSee(route('project.index', ['page' => 2]), false);

        $this->get(route('project.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Sistem Informasi Inventaris')
            ->assertSee('images/project10.jpg', false)
            ->assertSeeText('Showing 7 to 10 of 10 results');
    }

    public function test_search_filters_projects_by_title(): void
    {
        $user = User::factory()->create();
        Project::query()->create(['title' => 'ERP inventory', 'teknologi' => 'Laravel', 'image' => 'project1.jpg']);
        Project::query()->create(['title' => 'Student portal', 'teknologi' => 'React', 'image' => 'project2.jpg']);

        $this->actingAs($user)
            ->get(route('project.index', ['search' => 'ERP']))
            ->assertOk()
            ->assertSee('ERP inventory')
            ->assertDontSee('Student portal');
    }

    public function test_invalid_page_size_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('project.index', ['per_page' => 5]))
            ->assertRedirect()
            ->assertSessionHasErrors('per_page');
    }
}
