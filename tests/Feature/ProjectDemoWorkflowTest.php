<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectDemoWorkflowTest extends TestCase
{
    private const TEST_PASSKEY = 'TestStudioPass#2026';

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.demo_manager.passkey', self::TEST_PASSKEY);

        if (!Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('project_name');
                $table->string('slug')->unique();
                $table->text('description');
                $table->longText('project_details')->nullable();
                $table->string('category', 120)->index();
                $table->string('thumbnail_image')->nullable();
                $table->json('gallery_images')->nullable();
                $table->string('demo_url', 2048);
                $table->json('technology_stack')->nullable();
                $table->boolean('is_featured')->default(false)->index();
                $table->string('status', 32)->default('draft')->index();
                $table->timestamps();
            });
        }
    }

    public function test_unauthorized_users_see_unlock_screen_and_cannot_hit_demo_studio_apis(): void
    {
        $this->get('/demo-studio')
            ->assertOk()
            ->assertSee('Unlock Demo Studio')
            ->assertDontSee('Manage MLM');

        $this->getJson('/demo-studio/list')
            ->assertStatus(401)
            ->assertJson(['success' => false]);

        $this->postJson('/demo-studio/projects', [
            'project_name' => 'Unauthorized Injection',
        ])->assertStatus(401);

        $dummy = Project::create([
            'project_name' => 'Guard Check Project',
            'slug' => 'guard-check-project',
            'description' => 'Testing authorization checks for edit and delete endpoints.',
            'category' => 'Binary MLM Software',
            'demo_url' => 'https://www.mlmsoftwares.org/',
            'status' => Project::STATUS_DRAFT,
        ]);

        $this->putJson("/demo-studio/projects/{$dummy->id}", [
            'project_name' => 'Tampered',
        ])->assertStatus(401);

        $this->patchJson("/demo-studio/projects/{$dummy->id}/toggle-status")
            ->assertStatus(401);

        $this->deleteJson("/demo-studio/projects/{$dummy->id}")
            ->assertStatus(401);
    }

    public function test_public_navigation_exposes_projects_and_hides_demo_studio(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Projects')
            ->assertSee(route('frontend.projects'), false)
            ->assertDontSee('/demo-studio', false)
            ->assertDontSee('/admin/demo-manager', false);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Explore Our MLM')
            ->assertDontSee('/demo-studio', false)
            ->assertDontSee('/admin/demo-manager', false);
    }

    public function test_one_step_passkey_unlock_and_lock_workflow(): void
    {
        $this->post('/demo-studio/unlock', ['password' => 'WrongPass'])
            ->assertSessionHasErrors('password');

        $this->get('/demo-studio')->assertSee('Unlock Demo Studio');

        $this->followingRedirects()
            ->post('/demo-studio/unlock', ['password' => self::TEST_PASSKEY])
            ->assertOk()
            ->assertSee('Manage MLM');

        $this->followingRedirects()
            ->post('/demo-studio/lock')
            ->assertOk()
            ->assertSee('Unlock Demo Studio');

        $this->getJson('/demo-studio/list')->assertStatus(401);
    }

    public function test_complete_demo_studio_crud_publish_unpublish_upload_and_delete_workflow(): void
    {
        Storage::fake('public');

        $session = [
            'DEMO_STUDIO_AUTHORIZED' => true,
        ];

        $this->withSession($session)
            ->get('/demo-studio')
            ->assertOk()
            ->assertSee('Manage MLM');

        // Reject invalid (non-HTTPS) demo URL & non-image upload
        $this->withSession($session)
            ->postJson('/demo-studio/projects', [
                'project_name' => 'Bad URL Test',
                'description' => 'Testing validation for unsafe non-HTTPS demo URLs.',
                'category' => 'Binary MLM Software',
                'demo_url' => 'http://insecure.example.com',
                'thumbnail_image' => UploadedFile::fake()->create('script.php', 10, 'application/x-php'),
                'status' => 'published',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['demo_url', 'thumbnail_image']);

        // Create published + featured project with thumbnail & gallery upload
        $thumb = UploadedFile::fake()->image('cover.png', 1200, 750);
        $gal1 = UploadedFile::fake()->image('screen1.webp', 1200, 750);
        $gal2 = UploadedFile::fake()->image('screen2.jpg', 1200, 750);

        $createRes = $this->withSession($session)
            ->postJson('/demo-studio/projects', [
                'project_name' => 'Hybrid AI Payout Matrix',
                'description' => 'End-to-end hybrid matrix payout engine with AI anomaly detection and live ledger.',
                'project_details' => "Architecture Overview\n- Supports 3x9 spillover\n- Double-entry payout ledger",
                'category' => 'Hybrid MLM Software',
                'demo_url' => 'https://demo.mlmsoftwares.org/hybrid-matrix',
                'technology_stack' => ['Laravel 12', 'MySQL 8', 'AI Anomaly'],
                'thumbnail_image' => $thumb,
                'gallery_images' => [$gal1, $gal2],
                'is_featured' => '1',
                'status' => 'published',
            ])
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('stats.total', 1)
            ->assertJsonPath('stats.published', 1)
            ->assertJsonPath('stats.featured', 1);

        $projectData = $createRes->json('project');
        $projectId = $projectData['id'];
        $projectSlug = $projectData['slug'];

        Storage::disk('public')->assertExists($projectData['thumbnail_image']);
        foreach ($projectData['gallery_images'] as $galPath) {
            Storage::disk('public')->assertExists($galPath);
        }

        // Published project appears on /projects & /projects/{slug}
        $this->get('/projects')
            ->assertOk()
            ->assertSee('Hybrid AI Payout Matrix')
            ->assertSee('https://demo.mlmsoftwares.org/hybrid-matrix', false);

        $this->get("/projects/{$projectSlug}")
            ->assertOk()
            ->assertSee('Hybrid AI Payout Matrix')
            ->assertSee('Supports 3x9 spillover')
            ->assertSee('target="_blank" rel="noopener noreferrer"', false);

        // Category & search filtering works cleanly
        $this->getJson('/projects?category=' . urlencode('Hybrid MLM Software') . '&partial=1')
            ->assertOk()
            ->assertJsonPath('count', 1);

        $this->getJson('/projects?category=' . urlencode('Investment MLM') . '&partial=1')
            ->assertOk()
            ->assertJsonPath('count', 0);

        // Update project & remove first gallery image
        $removedGallery = $projectData['gallery_images'][0];
        $updateRes = $this->withSession($session)
            ->postJson("/demo-studio/projects/{$projectId}", [
                '_method' => 'PUT',
                'project_name' => 'Hybrid AI Payout Matrix V2',
                'description' => 'Updated hybrid matrix payout platform with multi-currency settlement wallets.',
                'category' => 'Custom MLM Solutions',
                'demo_url' => 'https://demo.mlmsoftwares.org/hybrid-v2',
                'technology_stack' => ['Laravel 12', 'Redis', 'Ledger V2'],
                'removed_gallery_paths' => [$removedGallery],
                'is_featured' => '0',
                'status' => 'published',
            ])
            ->assertOk()
            ->assertJsonPath('stats.featured', 0);

        $updatedSlug = $updateRes->json('project.slug');
        Storage::disk('public')->assertMissing($removedGallery);

        $this->get("/projects/{$updatedSlug}")
            ->assertOk()
            ->assertSee('Hybrid AI Payout Matrix V2')
            ->assertSee('https://demo.mlmsoftwares.org/hybrid-v2', false);

        // Unpublish -> disappears from /projects and returns 404
        $this->withSession($session)
            ->patchJson("/demo-studio/projects/{$projectId}/toggle-status")
            ->assertOk()
            ->assertJsonPath('project.status', 'draft')
            ->assertJsonPath('stats.published', 0)
            ->assertJsonPath('stats.draft', 1);

        $this->get('/projects')
            ->assertOk()
            ->assertDontSee('Hybrid AI Payout Matrix V2');

        $this->get("/projects/{$updatedSlug}")
            ->assertNotFound();

        // Delete -> DB row and remaining storage files are deleted
        $remainingThumb = $updateRes->json('project.thumbnail_image');
        $remainingGal = $updateRes->json('project.gallery_images.0');

        $this->withSession($session)
            ->deleteJson("/demo-studio/projects/{$projectId}")
            ->assertOk()
            ->assertJsonPath('stats.total', 0);

        Storage::disk('public')->assertMissing($remainingThumb);
        Storage::disk('public')->assertMissing($remainingGal);
    }
}
