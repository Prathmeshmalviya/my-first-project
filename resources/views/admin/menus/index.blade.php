@extends('admin.layout')

@section('title', 'Menus')
@section('heading', 'Navigation and footer menus')

@section('content')
    <section class="admin-panel">
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Menu</th><th>Location</th><th>Items</th><th>Visible</th><th>Action</th></tr></thead><tbody>
            @foreach ($menus as $menu)
                <tr><td>{{ $menu->name }}</td><td>{{ $menu->location }}</td><td>{{ $menu->all_items_count }}</td><td>{{ $menu->is_visible ? 'Yes' : 'No' }}</td><td><a href="{{ route('admin.menus.edit', $menu) }}">Manage</a></td></tr>
            @endforeach
        </tbody></table></div>
    </section>
@endsection
