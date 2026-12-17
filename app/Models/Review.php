<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = ['app_id', 'name', 'rating', 'comment', 'visitor_hash', 'is_hidden'];

    protected function casts(): array
    {
        return ['is_hidden' => 'boolean', 'rating' => 'integer'];
    }

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }
}
