<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContentItemRequest;
use App\Models\HomepageContentItem;
use App\Models\HomepageSection;
use App\Services\ActivityLogger;
use App\Services\RichTextSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentItemController extends Controller
{
    private const TYPES = [
        'about' => ['about', 'about_story', 'About story'],
        'about-pillars' => ['about', 'about_pillar', 'About differentiator'],
        'capabilities' => ['capabilities', 'capability', 'Capability'],
        'services' => ['services', 'service', 'Service'],
        'why-us' => ['why-us', 'why_us', 'Why Us item'],
        'process' => ['process', 'process_step', 'Process step'],
        'faqs' => ['faqs', 'faq', 'FAQ'],
    ];

    public function index(string $type): View
    {
        [$sectionSlug, $itemType, $label] = $this->type($type);
        $section = HomepageSection::query()->where('slug', $sectionSlug)->firstOrFail();
        $items = $section->contentItems()->where('type', $itemType)->orderBy('sort_order')->get();

        return view('admin.content-items.index', compact('items', 'type', 'label'));
    }

    public function create(string $type): View
    {
        [, , $label] = $this->type($type);

        return view('admin.content-items.edit', [
            'type' => $type,
            'label' => $label,
            'item' => new HomepageContentItem(['heading_level' => 'h3', 'is_visible' => true]),
        ]);
    }

    public function store(ContentItemRequest $request, string $type, RichTextSanitizer $sanitizer, ActivityLogger $activityLogger): RedirectResponse
    {
        [$sectionSlug, $itemType] = $this->type($type);
        $section = HomepageSection::query()->where('slug', $sectionSlug)->firstOrFail();
        $data = $this->safeData($request->validated(), $sanitizer);
        $section->contentItems()->create($data + ['type' => $itemType, 'is_visible' => $request->boolean('is_visible')]);
        $activityLogger->record($request, 'homepage_content.created', 'Created '.$itemType.' content.');

        return to_route('admin.content-items.index', $type)->with('status', 'Content item created.');
    }

    public function edit(string $type, HomepageContentItem $contentItem): View
    {
        [$sectionSlug, $itemType, $label] = $this->type($type);
        abort_unless($contentItem->type === $itemType && $contentItem->section->slug === $sectionSlug, 404);

        return view('admin.content-items.edit', ['type' => $type, 'label' => $label, 'item' => $contentItem]);
    }

    public function update(ContentItemRequest $request, string $type, HomepageContentItem $contentItem, RichTextSanitizer $sanitizer, ActivityLogger $activityLogger): RedirectResponse
    {
        [$sectionSlug, $itemType] = $this->type($type);
        abort_unless($contentItem->type === $itemType && $contentItem->section->slug === $sectionSlug, 404);
        $contentItem->update($this->safeData($request->validated(), $sanitizer) + ['is_visible' => $request->boolean('is_visible')]);
        $activityLogger->record($request, 'homepage_content.updated', 'Updated '.$itemType.' content.');

        return to_route('admin.content-items.index', $type)->with('status', 'Content item saved.');
    }

    public function destroy(Request $request, string $type, HomepageContentItem $contentItem, ActivityLogger $activityLogger): RedirectResponse
    {
        [$sectionSlug, $itemType] = $this->type($type);
        abort_unless($contentItem->type === $itemType && $contentItem->section->slug === $sectionSlug, 404);
        $contentItem->delete();
        $activityLogger->record($request, 'homepage_content.deleted', 'Deleted '.$itemType.' content.');

        return to_route('admin.content-items.index', $type)->with('status', 'Content item deleted.');
    }

    private function type(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        return self::TYPES[$type];
    }

    private function safeData(array $data, RichTextSanitizer $sanitizer): array
    {
        $data['body'] = $sanitizer->sanitize($data['body'] ?? null);
        $items = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", '', $data['items_text'] ?? '')))));
        $data['details'] = $items === [] ? null : ['items' => $items];
        unset($data['items_text']);

        return $data;
    }
}
