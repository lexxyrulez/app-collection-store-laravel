@extends('layouts.admin')
@section('title', $app->exists ? 'Edit '.$app->name : 'Add app')
@section('content')
<h1>{{ $app->exists ? 'Edit '.$app->name : 'Add a new app' }}</h1>
<form method="post" enctype="multipart/form-data" action="{{ $app->exists ? route('admin.apps.update', $app) : route('admin.apps.store') }}" class="panel form-grid">
    @csrf
    @if ($app->exists) @method('PUT') @endif

    @if ($errors->any())
        <div class="error full"><strong>Please fix:</strong><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <label>App name <input name="name" value="{{ old('name', $app->name) }}" required maxlength="80"></label>
    <label>Category <input name="category" value="{{ old('category', $app->category) }}" list="cats" required maxlength="60" placeholder="e.g. Money"></label>
    <datalist id="cats">@foreach (['Money', 'Personal', 'Business', 'Education', 'Health', 'Tools', 'Games'] as $c)<option value="{{ $c }}">@endforeach</datalist>

    <label class="full">App link (where the PWA lives) <input type="url" name="url" value="{{ old('url', $app->url) }}" required placeholder="https://diary.yoursite.co.tz"></label>
    <label class="full">Short tagline <input name="tagline" value="{{ old('tagline', $app->tagline) }}" required maxlength="160" placeholder="One line that says what it's for"></label>
    <label class="full">Description <textarea name="description" rows="6" required>{{ old('description', $app->description) }}</textarea></label>
    <label class="full">Features (one per line) <textarea name="features" rows="4" placeholder="Works offline&#10;Free account">{{ old('features', $app->features) }}</textarea></label>

    <div class="icon-field">
        <span class="label">Icon</span>
        <img src="{{ $app->exists ? $app->iconUrl() : asset('images/app-placeholder.svg') }}" alt="" class="logo-lg" data-icon-preview>
        <input type="file" name="icon" accept=".png,.jpg,.jpeg,.webp,.svg" @required(! $app->exists) data-icon-input>
        <span class="meta">Square PNG, JPG, WebP or SVG, up to 1 MB. 512×512 works best.</span>
    </div>
    <div class="stack-sm">
        <label>Accent colour <input type="color" name="color" value="{{ old('color', $app->color) }}"></label>
        <label>Address on the store <input name="slug" value="{{ old('slug', $app->slug) }}" placeholder="made from the name" maxlength="80"></label>
        <label>Order (lower shows first) <input type="number" name="sort_order" value="{{ old('sort_order', $app->sort_order ?? 0) }}"></label>
        <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $app->is_published))> Show in the store</label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $app->is_featured))> Featured (shown first)</label>
    </div>

    <div class="row full">
        <button class="btn-main" type="submit">{{ $app->exists ? 'Save changes' : 'Add to store' }}</button>
        <a href="{{ route('admin.apps.index') }}">Cancel</a>
    </div>
</form>

@if ($app->exists)
<form method="post" action="{{ route('admin.apps.destroy', $app) }}" class="danger-zone" onsubmit="return confirm('Remove {{ $app->name }} and all its reviews from the store? This cannot be undone.')">
    @csrf @method('DELETE')
    <button class="btn-danger" type="submit">Remove app from store</button>
</form>
@endif
<script>
document.querySelector('[data-icon-input]')?.addEventListener('change', e => {
    const f = e.target.files[0]; if (f) document.querySelector('[data-icon-preview]').src = URL.createObjectURL(f)
})
</script>
@endsection
