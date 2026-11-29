@extends('admin.layout')

@section('title', 'Activity logs')
@section('heading', 'Activity logs')

@section('content')
    <section class="admin-panel" aria-labelledby="activity-heading">
        <div class="admin-panel-heading">
            <div>
                <p class="admin-eyebrow">Security</p>
                <h2 id="activity-heading">Recent administrator activity</h2>
            </div>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                <tr><th scope="col">Time</th><th scope="col">Administrator</th><th scope="col">Action</th><th scope="col">Description</th><th scope="col">IP address</th></tr>
                </thead>
                <tbody>
                @forelse ($activityLogs as $activityLog)
                    <tr>
                        <td>{{ $activityLog->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $activityLog->user?->name ?? 'Deleted account' }}</td>
                        <td><span class="admin-action-tag">{{ $activityLog->action }}</span></td>
                        <td>{{ $activityLog->description }}</td>
                        <td>{{ $activityLog->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty-state">No administrator activity has been recorded yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination">{{ $activityLogs->links() }}</div>
    </section>
@endsection
