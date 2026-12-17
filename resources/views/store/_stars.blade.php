@php($value = round(($rating ?? 0) * 2) / 2)
<span class="stars" aria-label="{{ number_format($rating ?? 0, 1) }} out of 5 stars">
    @for ($i = 1; $i <= 5; $i++)
        <span class="{{ $value >= $i ? 'full' : ($value >= $i - 0.5 ? 'half' : '') }}">★</span>
    @endfor
</span>
