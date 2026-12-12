<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentUpdateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_panel_renders_with_saved_content_helpers(): void
    {
        Storage::fake('local');

        $this->get(route('Admin.PainelAdmPainel'))
            ->assertOk()
            ->assertSee('Painel do site')
            ->assertSee('Pedro Diaz');
    }

    public function test_it_does_not_write_values_that_match_their_defaults(): void
    {
        Storage::fake('local');

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'content' => [
                'brand' => ['name' => 'Pedro Diaz'],
            ],
        ])->assertRedirect(route('Admin.PainelAdmPainel'));

        Storage::disk('local')->assertMissing('site-content/content.json');
    }

    public function test_it_persists_only_changed_fields_and_leaves_matching_fields_unchanged(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('site-content/content.json', json_encode([
            'brand' => ['role' => 'Psicólogo Clínico'],
        ], JSON_THROW_ON_ERROR));

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'content' => [
                'brand' => [
                    'name' => 'Pedro Diaz',
                    'role' => 'Psicólogo Clínico',
                ],
                'hero' => ['text' => 'Texto atualizado'],
            ],
        ])->assertRedirect(route('Admin.PainelAdmPainel'));

        $path = 'site-content/content.json';
        $disk = Storage::disk('local');
        $saved = json_decode($disk->get($path), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame([
            'brand' => ['role' => 'Psicólogo Clínico'],
            'hero' => ['text' => 'Texto atualizado'],
        ], $saved);

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'content' => [
                'brand' => [
                    'name' => 'Pedro Diaz',
                    'role' => 'Psicólogo Clínico',
                ],
                'hero' => ['text' => 'Texto atualizado'],
            ],
        ])->assertRedirect(route('Admin.PainelAdmPainel'));

        $this->assertSame(
            json_encode($saved, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $disk->get($path),
        );
    }

    public function test_saved_values_are_displayed_on_the_public_page(): void
    {
        Storage::fake('local');

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'content' => [
                'brand' => ['name' => 'Consultório Exemplo'],
                'hero' => ['title_before' => 'Novo título'],
            ],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Consultório Exemplo')
            ->assertSee('Novo título');
    }

    public function test_saved_phone_number_updates_whatsapp_links(): void
    {
        Storage::fake('local');

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'content' => [
                'contato' => ['phone' => '(11) 91234-5678'],
            ],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('https://wa.me/5511912345678');
    }

    public function test_it_saves_replaces_and_removes_uploaded_images(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'files' => [
                'hero' => [
                    'image' => UploadedFile::fake()->image('profile.jpg'),
                ],
            ],
        ])->assertRedirect(route('Admin.PainelAdmPainel'));

        $path = 'site-content/content.json';
        $disk = Storage::disk('local');
        $saved = json_decode($disk->get($path), true, 512, JSON_THROW_ON_ERROR);
        $imagePath = $saved['hero']['image'];

        Storage::disk('public')->assertExists($imagePath);

        $this->put(route('Admin.UpdateUpdateAdmin'), [
            'remove' => [
                'hero' => ['image' => '1'],
            ],
        ])->assertRedirect(route('Admin.PainelAdmPainel'));

        Storage::disk('public')->assertMissing($imagePath);
        $this->assertSame([], json_decode($disk->get($path), true, 512, JSON_THROW_ON_ERROR));
    }
}
