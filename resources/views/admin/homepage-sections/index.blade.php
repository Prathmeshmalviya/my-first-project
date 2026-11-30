@extends('admin.layout')

@section('title', 'Homepage sections')
@section('heading', 'Homepage sections')

@section('content')
    @if ($multipleH1)
        <p class="admin-alert" role="status">More than one homepage heading is set to H1. Review the heading hierarchy.</p>
    @endif
    <section class="admin-panel" aria-labelledby="sections-heading">
        <div class="admin-panel-heading">
            <h2 id="sections-heading">Content sections</h2>
            <p>Edit headings, body copy, visibility and ordering. Rich-text editing is pending the approved sanitizer installation.</p>
        </div>
        <form method="POST" action="{{ route('admin.homepage-sections.reorder') }}">
            @csrf
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Section</th><th>Heading</th><th>Heading tag</th><th>Visible</th><th>Order</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse ($sections as $section)
                            <tr>
                                <td>{{ $section->label }}</td>
                                <td>{{ $section->heading }}</td>
                                <td>{{ strtoupper($section->heading_level) }}</td>
                                <td>{{ $section->is_visible ? 'Yes' : 'No' }}</td>
                                <td>
                                    <input type="hidden" name="sections[{{ $loop->index }}][id]" value="{{ $section->id }}">
                                    <label class="sr-only" for="section-order-{{ $section->id }}">{{ $section->label }} order</label>
                                    <input id="section-order-{{ $section->id }}" type="number" min="0" name="sections[{{ $loop->index }}][sort_order]" value="{{ $section->sort_order }}">
                                </td>
                                <td>
                                    <a href="{{ route('admin.homepage-sections.edit', $section) }}">Edit</a>
                                    <a href="{{ route('admin.homepage-sections.preview', $section) }}">Preview</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">No homepage sections have been registered yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($sections->isNotEmpty())
                <button class="admin-primary-button" type="submit">Save order</button>
            @endif
        </form>
    </section>
@endsection
