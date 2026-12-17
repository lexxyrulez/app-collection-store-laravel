@php($value = round(($rating ?? 0) * 2) / 2)
<span class="stars" aria-label="{{ __('store.stars_of_five', ['rating' => number_format($rating ?? 0, 1)]) }}">
    @for ($i = 1; $i <= 5; $i++)
        <span class="{{ $value >= $i ? 'full' : ($value >= $i - 0.5 ? 'half' : '') }}">★</span>
    @endfor
</span>
