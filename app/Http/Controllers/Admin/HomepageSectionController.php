<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomepageSectionRequest;
use App\Models\HomepageContentItem;
use App\Models\HomepageSection;
use App\Services\ActivityLogger;
use App\Services\RichTextSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomepageSectionController extends Controller
{
    public function index(): View
    {
        $sections = HomepageSection::query()->orderBy('sort_order')->get();
        $h1Count = $sections->where('heading_level', 'h1')->count()
            + HomepageContentItem::query()->where('heading_level', 'h1')->count();

        return view('admin.homepage-sections.index', [
            'sections' => $sections,
            'multipleH1' => $h1Count > 1,
        ]);
    }

    public function edit(HomepageSection $homepageSection): View
    {
        return view('admin.homepage-sections.edit', ['section' => $homepageSection]);
    }

    public function update(
        UpdateHomepageSectionRequest $request,
        HomepageSection $homepageSection,
        ActivityLogger $activityLogger,
        RichTextSanitizer $richTextSanitizer,
    ): RedirectResponse {
        $changes = $request->validated();
        if (array_key_exists('body', $changes)) {
            $changes['body'] = $richTextSanitizer->sanitize($changes['body']);
        }
        if (array_key_exists('blocks', $changes)) {
            $changes['blocks'] = $changes['blocks'] === null ? null : json_decode($changes['blocks'], true, flags: JSON_THROW_ON_ERROR);
        }

        $homepageSection->update($changes + [
            'is_visible' => $request->boolean('is_visible'),
        ]);

        $activityLogger->record($request, 'homepage_section.updated', 'Updated homepage section: '.$homepageSection->label);

        return to_route('admin.homepage-sections.index')->with('status', 'Homepage section saved.');
    }

    public function reorder(Request $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $data = $request->validate([
            'sections' => ['required', 'array', 'min:1'],
            'sections.*.id' => ['required', 'integer', 'distinct', 'exists:homepage_sections,id'],
            'sections.*.sort_order' => ['required', 'integer', 'min:0', 'distinct'],
        ]);

        abort_unless(count($data['sections']) === HomepageSection::query()->count(), 422);

        DB::transaction(function () use ($data): void {
            foreach ($data['sections'] as $section) {
                HomepageSection::query()->whereKey($section['id'])->update(['sort_order' => $section['sort_order']]);
            }
        });

        $activityLogger->record($request, 'homepage_sections.reordered', 'Reordered homepage sections.');

        return to_route('admin.homepage-sections.index')->with('status', 'Homepage section order saved.');
    }

    public function preview(HomepageSection $homepageSection, RichTextSanitizer $richTextSanitizer): View
    {
        return view('admin.homepage-sections.preview', [
            'section' => $homepageSection,
            'previewBody' => $richTextSanitizer->sanitize($homepageSection->body),
        ]);
    }

    public function previewDraft(
        UpdateHomepageSectionRequest $request,
        HomepageSection $homepageSection,
        RichTextSanitizer $richTextSanitizer,
    ): View {
        $draft = $request->validated();

        return view('admin.homepage-sections.preview', [
            'section' => $homepageSection,
            'eyebrow' => $draft['eyebrow'] ?? '',
            'heading' => $draft['heading'] ?? '',
            'headingLevel' => $draft['heading_level'],
            'previewBody' => $richTextSanitizer->sanitize($draft['body'] ?? null),
            'buttonLabel' => $draft['button_label'] ?? '',
            'buttonUrl' => $draft['button_url'] ?? '',
            'secondaryButtonLabel' => $draft['secondary_button_label'] ?? '',
            'secondaryButtonUrl' => $draft['secondary_button_url'] ?? '',
            'visible' => $request->boolean('is_visible'),
            'isDraft' => true,
        ]);
    }
}
