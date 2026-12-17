@extends('layouts.admin')
@section('title', 'Reviews')
@section('content')
<h1>Reviews</h1>
<div class="panel table-wrap">
    <table class="admin-table">
        <thead><tr><th>App</th><th>Review</th><th>When</th><th></th></tr></thead>
        <tbody>
        @forelse ($reviews as $r)
            <tr class="{{ $r->is_hidden ? 'muted-row' : '' }}">
                <td>{{ $r->app?->name }}</td>
                <td><strong>{{ $r->name }}</strong> · {{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }} @if ($r->is_hidden)<span class="pill">Hidden</span>@endif<br>{{ $r->comment }}</td>
                <td class="meta">{{ $r->created_at->diffForHumans() }}</td>
                <td class="actions">
                    <form method="post" action="{{ route('admin.reviews.toggle', $r) }}">@csrf @method('PATCH')<button class="linkish">{{ $r->is_hidden ? 'Show' : 'Hide' }}</button></form>
                    <form method="post" action="{{ route('admin.reviews.destroy', $r) }}" onsubmit="return confirm('Delete this review for good?')">@csrf @method('DELETE')<button class="linkish danger">Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="meta">No reviews yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $reviews->links('store._pager') }}
@endsection
