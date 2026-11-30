@extends('admin.layout')

@section('title', 'Edit '.$section->label)
@section('heading', 'Edit '.$section->label)

@section('content')
    <section class="admin-panel">
        <form id="homepage-section-edit" method="POST" action="{{ route('admin.homepage-sections.update', $section) }}" class="admin-login-form">
            @csrf
            @method('PUT')
            <label for="eyebrow">Eyebrow</label>
            <input id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $section->eyebrow) }}" maxlength="255">
            @error('eyebrow')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label for="heading">Heading</label>
            <input id="heading" name="heading" value="{{ old('heading', $section->heading) }}" maxlength="255">
            @error('heading')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label for="heading_level">Semantic heading level</label>
            <select id="heading_level" name="heading_level">
                @foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $level)
                    <option value="{{ $level }}" @selected(old('heading_level', $section->heading_level) === $level)>{{ strtoupper($level) }}</option>
                @endforeach
            </select>
            @error('heading_level')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label for="button_label">Button label</label>
            <input id="button_label" name="button_label" value="{{ old('button_label', $section->button_label) }}" maxlength="100">
            <label for="button_url">Button URL</label>
            <input id="button_url" name="button_url" value="{{ old('button_url', $section->button_url) }}" maxlength="2048">
            @error('button_url')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label for="secondary_button_label">Secondary button label</label>
            <input id="secondary_button_label" name="secondary_button_label" value="{{ old('secondary_button_label', $section->secondary_button_label) }}" maxlength="100">
            <label for="secondary_button_url">Secondary button URL</label>
            <input id="secondary_button_url" name="secondary_button_url" value="{{ old('secondary_button_url', $section->secondary_button_url) }}" maxlength="2048">
            @error('secondary_button_url')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label for="body">Body copy</label>
            <textarea id="body" name="body" rows="10" maxlength="50000" data-rich-text-editor>{{ old('body', $section->body) }}</textarea>
            <p>Images are inserted by URL only (no upload or media picker). Use descriptive alt text. Suggested content image dimensions: 1200 × 800 px.</p>
            @error('body')<p class="admin-field-error">{{ $message }}</p>@enderror
            <label><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $section->is_visible))> Show this section</label>
            <button class="admin-primary-button" type="submit">Save section</button>
        </form>
        <form id="homepage-section-preview" method="POST" action="{{ route('admin.homepage-sections.preview-draft', $section) }}" target="_blank">@csrf</form>
        <button type="button" data-preview-draft>Preview unsaved changes</button>
    </section>
@endsection
