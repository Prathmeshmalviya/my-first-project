<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('admin.menus.index', ['menus' => Menu::query()->withCount('allItems')->orderBy('name')->get()]);
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', ['menu' => $menu->load('allItems')]);
    }

    public function update(Request $request, Menu $menu, ActivityLogger $activityLogger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'is_visible' => ['sometimes', 'boolean'],
            'items_json' => ['required', 'json', 'max:30000'],
        ]);
        $items = json_decode($data['items_json'], true, flags: JSON_THROW_ON_ERROR);
        abort_unless(is_array($items) && array_is_list($items) && count($items) <= 100, 422);
        $validatedItems = [];
        $sortOrders = [];
        foreach ($items as $item) {
            abort_unless(is_array($item), 422);
            $validatedItems[] = Validator::make($item, [
                'label' => ['required', 'string', 'max:100'],
                'url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                    if (preg_match('/[\x00-\x20\\\\]/', $value) || str_starts_with($value, '//')) {
                        $fail('Menu URLs must be safe web URLs or site-relative paths.');

                        return;
                    }
                    if (str_starts_with($value, '/') || str_starts_with($value, '#')) {
                        return;
                    }
                    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
                    if (! in_array($scheme, ['http', 'https', 'mailto'], true)) {
                        $fail('Menu URLs must use http, https, mailto, or a site-relative URL.');
                    } elseif (in_array($scheme, ['http', 'https'], true) && filter_var($value, FILTER_VALIDATE_URL) === false) {
                        $fail('Menu URLs must be valid URLs.');
                    } elseif ($scheme === 'mailto' && filter_var(substr($value, 7), FILTER_VALIDATE_EMAIL) === false) {
                        $fail('Menu URLs must contain a valid email address.');
                    }
                }],
                'opens_new_tab' => ['sometimes', 'boolean'],
                'is_visible' => ['sometimes', 'boolean'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ])->validate();
            $sortOrders[] = (int) $validatedItems[array_key_last($validatedItems)]['sort_order'];
        }
        abort_unless(count(array_unique($sortOrders)) === count($sortOrders), 422);

        DB::transaction(function () use ($data, $menu, $request, $validatedItems): void {
            $menu->update(['name' => $data['name'], 'is_visible' => $request->boolean('is_visible')]);
            $menu->allItems()->delete();
            foreach ($validatedItems as $item) {
                $menu->allItems()->create($item + ['is_visible' => true, 'opens_new_tab' => false]);
            }
        });

        $activityLogger->record($request, 'menu.updated', 'Updated menu: '.$menu->name);

        return to_route('admin.menus.index')->with('status', 'Menu and menu items saved.');
    }
}
