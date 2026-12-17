<?php

namespace App\Http\Controllers;

use App\Models\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $category = (string) $request->query('category', '');

        $apps = App::published()->withRatings()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('tagline', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('installs')
            ->get();

        $categories = App::published()->distinct()->orderBy('category')->pluck('category');
        $totalInstalls = App::published()->sum('installs');

        return view('store.index', compact('apps', 'categories', 'q', 'category', 'totalInstalls'));
    }

    public function show(Request $request, App $app)
    {
        abort_unless($app->is_published || $request->user()?->is_admin, 404);

        $app->loadAvg(['reviews as rating_avg' => fn ($q) => $q->where('is_hidden', false)], 'rating')
            ->loadCount(['reviews as rating_count' => fn ($q) => $q->where('is_hidden', false)]);
        $reviews = $app->visibleReviews()->paginate(10);
        $breakdown = $app->reviews()->where('is_hidden', false)
            ->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $alreadyReviewed = $app->reviews()->where('visitor_hash', self::visitor($request))->exists();

        return view('store.show', compact('app', 'reviews', 'breakdown', 'alreadyReviewed'));
    }

    /** Counts an install (once per visitor per app per day), then sends them to the app. */
    public function install(Request $request, App $app)
    {
        abort_unless($app->is_published, 404);

        $key = 'installed:'.$app->id.':'.self::visitor($request);
        if (Cache::add($key, true, now()->addDay())) {
            $app->increment('installs');
        }

        if ($request->expectsJson()) {
            return response()->json(['installs' => $app->fresh()->installs, 'url' => $app->url]);
        }

        return redirect()->away($app->url);
    }

    public function review(Request $request, App $app)
    {
        abort_unless($app->is_published, 404);

        // Honeypot: real people leave this hidden field empty.
        if ($request->filled('website')) {
            return back();
        }

        $limiterKey = 'review:'.self::visitor($request);
        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            return back()->withErrors(['comment' => 'Too many reviews from you right now. Please try again later.']);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], ['rating.required' => 'Please tap a star to rate the app.']);

        RateLimiter::hit($limiterKey, 3600);

        // One review per visitor per app: a second one replaces the first.
        $app->reviews()->updateOrCreate(
            ['visitor_hash' => self::visitor($request)],
            $data + ['is_hidden' => false],
        );

        return redirect()->to(route('apps.show', $app).'#reviews')->with('status', 'Thank you! Your review has been added.');
    }

    public static function visitor(Request $request): string
    {
        return hash('sha256', $request->ip().'|'.$request->userAgent().'|'.config('app.key'));
    }
}
