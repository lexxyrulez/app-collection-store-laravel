<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AppController extends Controller
{
    public function index()
    {
        $apps = App::withRatings()->orderBy('sort_order')->orderBy('name')->get();
        $stats = [
            'apps' => $apps->count(),
            'installs' => $apps->sum('installs'),
            'reviews' => Review::count(),
            'hidden' => Review::where('is_hidden', true)->count(),
        ];

        return view('admin.apps.index', compact('apps', 'stats'));
    }

    public function create()
    {
        return view('admin.apps.form', ['app' => new App(['color' => '#0b5d3b', 'is_published' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);
        $data['icon_path'] = $request->file('icon')->store('icons', 'public');
        $app = App::create($data);

        return redirect()->route('admin.apps.index')->with('status', "{$app->name} has been added to the store.");
    }

    public function edit(App $app)
    {
        return view('admin.apps.form', compact('app'));
    }

    public function update(Request $request, App $app)
    {
        $data = $this->validated($request, $app);
        $data['slug'] = $data['slug'] ? $this->uniqueSlug($data['slug'], $app->id) : $app->slug;
        if ($request->hasFile('icon')) {
            if ($app->icon_path) Storage::disk('public')->delete($app->icon_path);
            $data['icon_path'] = $request->file('icon')->store('icons', 'public');
        }
        $app->update($data);

        return redirect()->route('admin.apps.index')->with('status', "{$app->name} has been updated.");
    }

    public function destroy(App $app)
    {
        if ($app->icon_path) Storage::disk('public')->delete($app->icon_path);
        $app->delete();

        return redirect()->route('admin.apps.index')->with('status', "{$app->name} has been removed from the store.");
    }

    private function validated(Request $request, ?App $app = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'alpha_dash', 'max:80'],
            'tagline' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:60'],
            'url' => ['required', 'url:https,http', 'max:500'],
            'icon' => [Rule::requiredIf(! $app?->exists), 'nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:1024'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'features' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer'],
        ], ['icon.required' => 'Please upload an icon for the app.']);

        unset($data['icon']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'app';
        $slug = $base;
        for ($i = 2; App::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
