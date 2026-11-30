@extends('admin.layout')

@section('title', ($item->exists ? 'Edit ' : 'Add ').$label)
@section('heading', ($item->exists ? 'Edit ' : 'Add ').$label)

@section('content')
    <section class="admin-panel">
        <form method="POST" action="{{ $item->exists ? route('admin.content-items.update', [$type, $item]) : route('admin.content-items.store', $type) }}" class="admin-login-form">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            <label for="title">{{ $type === 'faqs' ? 'Question' : 'Title' }}</label>
            <input id="title" name="title" value="{{ old('title', $item->title) }}" maxlength="255" required>
            @error('title')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label for="heading_level">Heading level</label>
            <select id="heading_level" name="heading_level">@foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $level)<option value="{{ $level }}" @selected(old('heading_level', $item->heading_level) === $level)>{{ strtoupper($level) }}</option>@endforeach</select>
            @error('heading_level')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label for="body">{{ $type === 'faqs' ? 'Answer' : 'Description' }}</label>
            <textarea id="body" name="body" rows="10" maxlength="50000" data-rich-text-editor>{{ old('body', $item->body) }}</textarea>
            @error('body')<p class="admin-field-error">{{ $message }}</p>@enderror
            @if ($type === 'services')
                <label for="items_text">Service details (one item per line)</label>
                <textarea id="items_text" name="items_text" rows="6">{{ old('items_text', implode("\n", $item->details['items'] ?? [])) }}</textarea>
            @endif
            <label for="button_label">Button label</label><input id="button_label" name="button_label" value="{{ old('button_label', $item->button_label) }}" maxlength="100">
            <label for="button_url">Button URL</label><input id="button_url" name="button_url" value="{{ old('button_url', $item->button_url) }}" maxlength="2048">
            @error('button_url')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label for="sort_order">Order</label><input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" required>
            <label><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $item->is_visible ?? true))> Visible on homepage</label>
            <button class="admin-primary-button" type="submit">Save</button>
        </form>
    </section>
@endsection
