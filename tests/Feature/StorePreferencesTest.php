<?php

namespace Tests\Feature;

use App\Models\App;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Arr;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class StorePreferencesTest extends TestCase
{
    use LazilyRefreshDatabase;

    /** @return array<string, array{string, string}> */
    public static function themeDates(): array
    {
        return [
            'day before Christmas theme' => ['2026-12-09', 'tanzania'],
            'first day of Christmas theme' => ['2026-12-10', 'christmas'],
            'last day of Christmas theme' => ['2026-12-26', 'christmas'],
            'New Year theme before midnight' => ['2026-12-31', 'new_year'],
            'New Year theme after midnight' => ['2027-01-01', 'new_year'],
            'day after New Year theme' => ['2027-01-08', 'classic'],
            'Valentine' => ['2027-02-14', 'valentine'],
            'Eid al-Fitr' => ['2027-03-09', 'eid'],
            'Easter Sunday' => ['2027-03-28', 'easter'],
            'Halloween' => ['2027-10-31', 'halloween'],
            'Eid wins when it falls on Valentine' => ['2029-02-14', 'eid'],
        ];
    }

    #[DataProvider('themeDates')]
    public function test_automatic_theme_follows_the_calendar(string $date, string $theme): void
    {
        $this->travelTo("{$date} 09:00:00");

        $this->get('/')->assertOk()->assertSee('data-season="'.$theme.'"', false);
    }

    public function test_automatic_theme_uses_the_date_in_tanzania(): void
    {
        $this->travelTo('2026-12-09 22:00:00');

        $this->get('/')->assertSee('data-season="christmas"', false);
    }

    public function test_chosen_theme_replaces_the_seasonal_one(): void
    {
        $this->travelTo('2026-12-17 09:00:00');

        $this->withCookie('store_theme', 'halloween')->get('/')
            ->assertSee('data-season="halloween"', false)
            ->assertSee('Happy Halloween!');
    }

    public function test_unknown_saved_choices_fall_back_to_automatic_and_english(): void
    {
        $this->travelTo('2026-12-17 09:00:00');

        $this->withCookies(['store_theme' => 'removed', 'store_locale' => 'xx'])->get('/')
            ->assertOk()
            ->assertSee('data-season="christmas"', false)
            ->assertSee('<html lang="en"', false);
    }

    #[TestWith(['en', 'Merry Christmas!', 'How it works'])]
    #[TestWith(['sw', 'Heri ya Krismasi!', 'Jinsi inavyofanya kazi'])]
    #[TestWith(['fr', 'Joyeux Noël !', 'Comment ça marche'])]
    public function test_store_renders_in_the_saved_language(string $locale, string $greeting, string $heading): void
    {
        $this->travelTo('2026-12-17 09:00:00');

        $this->withCookie('store_locale', $locale)->get('/')
            ->assertSee('<html lang="'.$locale.'"', false)
            ->assertSee($greeting)
            ->assertSee($heading);
    }

    public function test_first_visit_uses_the_language_of_the_phone(): void
    {
        $this->get('/', ['Accept-Language' => 'sw-TZ,sw;q=0.9,en;q=0.8'])->assertSee('<html lang="sw"', false);
    }

    public function test_saving_preferences_returns_to_the_page_and_remembers_both(): void
    {
        $this->from('/?q=diary')->put('/preferences', ['locale' => 'fr', 'theme' => 'eid'])
            ->assertRedirect('/?q=diary')
            ->assertCookie('store_locale', 'fr')
            ->assertCookie('store_theme', 'eid');
    }

    public function test_preferences_reject_unsupported_values(): void
    {
        $this->from('/')->put('/preferences', ['locale' => 'de', 'theme' => 'party'])
            ->assertSessionHasErrors(['locale', 'theme'])
            ->assertCookieMissing('store_locale')
            ->assertCookieMissing('store_theme');
    }

    public function test_app_page_translates_known_categories_and_review_errors(): void
    {
        $app = $this->createApp('Money');

        $this->withCookie('store_locale', 'sw')->from("/apps/{$app->slug}")
            ->followingRedirects()
            ->post("/apps/{$app->slug}/reviews", ['rating' => 5])
            ->assertSee('Fedha')
            ->assertSee('Tafadhali jaza jina.');
    }

    public function test_app_page_shows_untranslated_categories_as_typed(): void
    {
        $app = $this->createApp('Farming v2.0');

        $this->withCookie('store_locale', 'fr')->get("/apps/{$app->slug}")->assertOk()->assertSee('Farming v2.0');
    }

    public function test_admin_sign_in_stays_in_english(): void
    {
        $this->withCookie('store_locale', 'sw')->from('/admin/login')
            ->post('/admin/login', ['email' => 'owner@example.com'])
            ->assertSessionHasErrors(['password' => 'The password field is required.']);
    }

    #[TestWith(['sw'])]
    #[TestWith(['fr'])]
    public function test_language_has_every_store_text(string $locale): void
    {
        $english = Arr::dot(Arr::except(require lang_path('en/store.php'), 'categories'));
        $translated = Arr::dot(Arr::except(require lang_path("{$locale}/store.php"), 'categories'));

        $this->assertSame([], array_diff_key($english, array_filter($translated)));
    }

    private function createApp(string $category): App
    {
        return App::create([
            'name' => 'Budget', 'slug' => 'budget', 'tagline' => 'Plan your money', 'description' => 'A budget app.',
            'category' => $category, 'url' => 'https://example.com', 'is_published' => true,
        ]);
    }
}
