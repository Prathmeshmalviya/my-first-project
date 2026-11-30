@extends('admin.layout')

@section('title', $label.' content')
@section('heading', $label.' content')

@section('content')
    <section class="admin-panel">
        <div class="admin-panel-heading"><h2>{{ $label }} items</h2><a class="admin-primary-button" href="{{ route('admin.content-items.create', $type) }}">Add item</a></div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Title</th><th>Heading</th><th>Visible</th><th>Order</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->title }}</td><td>{{ strtoupper($item->heading_level) }}</td><td>{{ $item->is_visible ? 'Yes' : 'No' }}</td><td>{{ $item->sort_order }}</td>
                            <td><a href="{{ route('admin.content-items.edit', [$type, $item]) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.content-items.destroy', [$type, $item]) }}" onsubmit="return confirm('Delete this content item?')">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No {{ strtolower($label) }} items have been added.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
