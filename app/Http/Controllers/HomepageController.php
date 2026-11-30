<?php

namespace App\Http\Controllers;

use App\Models\HomepageContentItem;
use App\Models\HomepageSection;
use App\Models\Menu;
use App\Services\RichTextSanitizer;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function __invoke(RichTextSanitizer $richTextSanitizer): View
    {
        $sections = HomepageSection::query()->get()->keyBy('slug');
        foreach ($sections as $section) {
            $section->body = $richTextSanitizer->sanitize($section->body);
        }

        return view('welcome', [
            'cmsSections' => $sections,
            'cmsItems' => HomepageContentItem::query()->where('is_visible', true)->orderBy('sort_order')->get()->each(function (HomepageContentItem $item) use ($richTextSanitizer): void {
                $item->body = $richTextSanitizer->sanitize($item->body);
            })->groupBy('type'),
            'menus' => Menu::query()->with([
                'items' => fn ($query) => $query->where('is_visible', true)->with([
                    'children' => fn ($children) => $children->where('is_visible', true),
                ]),
            ])->get()->keyBy('location'),
        ]);
    }
}
