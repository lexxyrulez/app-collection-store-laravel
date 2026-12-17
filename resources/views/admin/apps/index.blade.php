@extends('layouts.admin')
@section('title', 'Apps')
@section('content')
<div class="row space">
    <h1>Apps</h1>
    <a class="btn-main" href="{{ route('admin.apps.create') }}">+ Add app</a>
</div>
<div class="stat-row">
    <div class="panel stat"><strong>{{ $stats['apps'] }}</strong><span>Apps</span></div>
    <div class="panel stat"><strong>{{ number_format($stats['installs']) }}</strong><span>Installs</span></div>
    <div class="panel stat"><strong>{{ $stats['reviews'] }}</strong><span>Reviews</span></div>
    <div class="panel stat"><strong>{{ $stats['hidden'] }}</strong><span>Hidden reviews</span></div>
</div>
<div class="panel table-wrap">
    <table class="admin-table">
        <thead><tr><th>App</th><th>Status</th><th>Installs</th><th>Rating</th><th></th></tr></thead>
        <tbody>
        @forelse ($apps as $a)
            <tr>
                <td><div class="row"><img src="{{ $a->iconUrl() }}" alt="" class="logo-sm"><div><strong>{{ $a->name }}</strong><br><span class="meta">{{ $a->category }}</span></div></div></td>
                <td>{!! $a->is_published ? '<span class="pill ok">Live</span>' : '<span class="pill">Hidden</span>' !!} @if ($a->is_featured)<span class="pill star">Featured</span>@endif</td>
                <td>{{ number_format($a->installs) }}</td>
                <td>{{ $a->rating_count ? number_format($a->rating_avg, 1).' ★ ('.$a->rating_count.')' : '–' }}</td>
                <td class="actions">
                    <a href="{{ route('apps.show', $a) }}" target="_blank">View</a>
                    <a href="{{ route('admin.apps.edit', $a) }}">Edit</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="meta">No apps yet. Click "Add app" to put the first one in the store.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
