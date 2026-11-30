@extends('admin.layout')

@section('title', 'Edit '.$menu->name)
@section('heading', 'Edit '.$menu->name)

@section('content')
    <section class="admin-panel">
        <form method="POST" action="{{ route('admin.menus.update', $menu) }}" class="admin-login-form">
            @csrf @method('PUT')
            <label for="name">Menu name</label><input id="name" name="name" value="{{ old('name', $menu->name) }}" maxlength="100" required>
            <label><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $menu->is_visible))> Visible</label>
            <label for="items_json">Menu items (JSON list)</label>
            <textarea id="items_json" name="items_json" rows="16" required>{{ old('items_json', json_encode($menu->allItems->map(fn ($item) => ['label' => $item->label, 'url' => $item->url, 'opens_new_tab' => $item->opens_new_tab, 'is_visible' => $item->is_visible, 'sort_order' => $item->sort_order])->values(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) }}</textarea>
            <p>Each item needs label, URL, and sort_order. Allowed URL types are http, https, mailto, site paths, and anchors.</p>
            @error('items_json')<p class="admin-field-error">{{ $message }}</p>@enderror
            <button class="admin-primary-button" type="submit">Save menu</button>
        </form>
    </section>
@endsection
