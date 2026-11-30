<?php

namespace Tests\Feature;

use App\Models\HomepageContentItem;
use App\Models\HomepageSection;
use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\Concerns\InteractsWithDatabase;
use Tests\TestCase;

class HomepageSectionManagementTest extends TestCase
{
    use InteractsWithDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_editor_can_update_heading_content_and_visibility(): void
    {
        $section = HomepageSection::query()->create([
            'slug' => 'test-about', 'label' => 'About', 'heading' => 'About us', 'sort_order' => 1,
        ]);
        $editor = $this->userWithRole(Role::EDITOR);

        $this->actingAs($editor)->put(route('admin.homepage-sections.update', $section), [
            'heading' => 'Our story',
            'heading_level' => 'h2',
            'body' => 'Approved copy.',
            'is_visible' => false,
        ])->assertRedirectToRoute('admin.homepage-sections.index');

        $this->assertDatabaseHas('homepage_sections', [
            'id' => $section->id, 'heading' => 'Our story', 'body' => 'Approved copy.', 'is_visible' => false,
        ]);
    }

    public function test_invalid_heading_level_is_rejected(): void
    {
        $section = HomepageSection::query()->create(['slug' => 'test-about', 'label' => 'About']);

        $this->actingAs($this->userWithRole(Role::EDITOR))
            ->put(route('admin.homepage-sections.update', $section), [
                'heading' => 'About', 'heading_level' => 'script', 'body' => '',
            ])
            ->assertSessionHasErrors('heading_level');
    }

    public function test_invalid_button_scheme_is_rejected(): void
    {
        $section = HomepageSection::query()->where('slug', 'hero')->firstOrFail();

        $this->actingAs($this->userWithRole(Role::EDITOR))
            ->put(route('admin.homepage-sections.update', $section), [
                'heading' => 'Hero',
                'heading_level' => 'h1',
                'button_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('button_url');
    }

    public function test_rich_text_is_sanitized_before_storage(): void
    {
        $section = HomepageSection::query()->where('slug', 'about')->firstOrFail();
        $maliciousHtml = '<p>Safe <a href="javascript:alert(1)" onclick="run()">link</a></p><script>alert(2)</script><img src="javascript:bad" onerror="run()">';

        $this->actingAs($this->userWithRole(Role::EDITOR))
            ->put(route('admin.homepage-sections.update', $section), [
                'heading' => $section->heading,
                'heading_level' => $section->heading_level,
                'body' => $maliciousHtml,
            ])
            ->assertRedirectToRoute('admin.homepage-sections.index');

        $stored = $section->fresh()->body;
        $this->assertStringContainsString('Safe', $stored);
        $this->assertStringNotContainsString('javascript:', $stored);
        $this->assertStringNotContainsString('<script', $stored);
        $this->assertStringNotContainsString('onerror', $stored);
        $this->assertStringNotContainsString('onclick', $stored);
        $this->assertStringNotContainsString('<img', $stored);
    }

    public function test_images_require_alt_text_and_safe_image_urls(): void
    {
        $section = HomepageSection::query()->where('slug', 'about')->firstOrFail();

        $this->actingAs($this->userWithRole(Role::EDITOR))
            ->put(route('admin.homepage-sections.update', $section), [
                'heading' => $section->heading,
                'heading_level' => $section->heading_level,
                'body' => '<p><img src="/storage/approved.png" alt="Approved visual"><img src="/storage/no-alt.png"><img src="javascript:bad" alt="Invalid image"></p>',
            ])
            ->assertRedirectToRoute('admin.homepage-sections.index');

        $stored = $section->fresh()->body;
        $this->assertStringContainsString('alt="Approved visual"', $stored);
        $this->assertStringNotContainsString('no-alt.png', $stored);
        $this->assertStringNotContainsString('javascript:', $stored);
    }

    public function test_editor_can_manage_service_content_and_safe_rich_text(): void
    {
        $editor = $this->userWithRole(Role::EDITOR);

        $this->actingAs($editor)->post(route('admin.content-items.store', 'services'), [
            'title' => 'New service',
            'heading_level' => 'h3',
            'body' => '<p>Service description</p>',
            'items_text' => "First detail\nSecond detail",
            'sort_order' => 50,
            'is_visible' => true,
        ])->assertRedirectToRoute('admin.content-items.index', 'services');

        $item = HomepageContentItem::query()->where('type', 'service')->where('title', 'New service')->firstOrFail();
        $this->assertSame(['items' => ['First detail', 'Second detail']], $item->details);
        $this->assertStringContainsString('Service description', $item->body);
    }

    public function test_editor_can_delete_a_repeatable_homepage_item(): void
    {
        $item = HomepageContentItem::query()->where('type', 'faq')->firstOrFail();

        $this->actingAs($this->userWithRole(Role::EDITOR))
            ->delete(route('admin.content-items.destroy', ['faqs', $item]))
            ->assertRedirectToRoute('admin.content-items.index', 'faqs');

        $this->assertDatabaseMissing('homepage_content_items', ['id' => $item->id]);
    }

    public function test_editor_can_update_menu_items_and_unsafe_urls_are_rejected(): void
    {
        $menu = Menu::query()->where('location', 'primary')->firstOrFail();
        $item = $menu->allItems()->firstOrFail();
        $editor = $this->userWithRole(Role::EDITOR);
        $payload = $menu->allItems->map(fn ($row): array => [
            'label' => $row->label,
            'url' => $row->url,
            'opens_new_tab' => $row->opens_new_tab,
            'is_visible' => $row->is_visible,
            'sort_order' => $row->sort_order,
        ])->values()->all();
        $payload[0]['url'] = 'javascript:alert(1)';

        $this->actingAs($editor)->put(route('admin.menus.update', $menu), [
            'name' => $menu->name,
            'is_visible' => true,
            'items_json' => json_encode($payload),
        ])->assertSessionHasErrors();

        $this->assertSame('#home', $item->fresh()->url);
    }

    public function test_enquiry_manager_cannot_manage_homepage_content(): void
    {
        $manager = $this->userWithRole(Role::ENQUIRY_MANAGER);

        $this->actingAs($manager)
            ->get(route('admin.homepage-sections.index'))
            ->assertForbidden();

        $this->actingAs($manager)
            ->get(route('admin.content-items.index', 'services'))
            ->assertForbidden();

        $menu = Menu::query()->where('location', 'primary')->firstOrFail();
        $this->actingAs($manager)
            ->get(route('admin.menus.edit', $menu))
            ->assertForbidden();
    }

    public function test_editor_can_save_a_complete_validated_order(): void
    {
        $sections = HomepageSection::query()->orderBy('sort_order')->get()->reverse()->values();

        $this->actingAs($this->userWithRole(Role::EDITOR))
            ->post(route('admin.homepage-sections.reorder'), [
                'sections' => $sections->map(fn (HomepageSection $section, int $position): array => [
                    'id' => $section->id,
                    'sort_order' => $position,
                ])->all(),
            ])
            ->assertRedirectToRoute('admin.homepage-sections.index');

        $this->assertSame($sections->first()->id, HomepageSection::query()->orderBy('sort_order')->value('id'));
    }

    public function test_public_homepage_uses_saved_copy_escaped_and_hides_disabled_sections(): void
    {
        $about = HomepageSection::query()->where('slug', 'about')->firstOrFail();
        $about->update(['body' => '<script>alert(1)</script>', 'is_visible' => false]);
        HomepageSection::query()->where('slug', 'hero')->update(['heading' => 'A database-backed headline']);

        $response = $this->get(route('home'))->assertOk();

        $response->assertSee('A database-backed headline');
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertDontSee('id="about"', false);
        $response->assertDontSee('data-rich-text-editor', false);
    }

    public function test_editor_page_contains_tiptap_mount_point(): void
    {
        $section = HomepageSection::query()->where('slug', 'about')->firstOrFail();

        $this->actingAs($this->userWithRole(Role::EDITOR))
            ->get(route('admin.homepage-sections.edit', $section))
            ->assertOk()
            ->assertSee('data-rich-text-editor', false);
    }

    public function test_section_draft_preview_does_not_save_changes(): void
    {
        $section = HomepageSection::query()->where('slug', 'about')->firstOrFail();
        $originalHeading = $section->heading;

        $this->actingAs($this->userWithRole(Role::EDITOR))
            ->post(route('admin.homepage-sections.preview-draft', $section), [
                'heading' => 'Unsaved preview heading',
                'heading_level' => 'h2',
                'body' => '<p>Unsaved preview body</p>',
                'is_visible' => false,
            ])
            ->assertOk()
            ->assertSee('Draft preview (unsaved).')
            ->assertSee('Unsaved preview heading')
            ->assertSee('Unsaved preview body');

        $this->assertSame($originalHeading, $section->fresh()->heading);
    }

    private function userWithRole(string $name): User
    {
        $user = User::factory()->create();
        $role = Role::query()->where('name', $name)->firstOrFail();
        $user->roles()->attach($role);

        return $user;
    }
}
