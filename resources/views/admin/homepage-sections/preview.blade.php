@extends('admin.layout')

@section('title', 'Preview '.$section->label)
@section('heading', 'Preview '.$section->label)

@section('content')
    <section class="admin-panel">
        <p>{{ $isDraft ?? false ? 'Draft preview (unsaved).' : 'Preview of saved section content.' }} Visibility: {{ ($visible ?? $section->is_visible) ? 'shown' : 'hidden' }}.</p>
        @if (($eyebrow ?? $section->eyebrow) !== null)<p>{{ $eyebrow ?? $section->eyebrow }}</p>@endif
        @php($previewLevel = in_array($headingLevel ?? $section->heading_level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? ($headingLevel ?? $section->heading_level) : 'h2')
        <{{ $previewLevel }}>{{ $heading ?? $section->heading }}</{{ $previewLevel }}>
        <div>{!! $previewBody !!}</div>
        @if ($buttonLabel ?? $section->button_label)<a href="{{ $buttonUrl ?? $section->button_url }}">{{ $buttonLabel ?? $section->button_label }}</a>@endif
        @if ($secondaryButtonLabel ?? $section->secondary_button_label)<a href="{{ $secondaryButtonUrl ?? $section->secondary_button_url }}">{{ $secondaryButtonLabel ?? $section->secondary_button_label }}</a>@endif
    </section>
@endsection
