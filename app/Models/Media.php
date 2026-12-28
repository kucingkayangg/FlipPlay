<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Media extends Model
{
    protected $table = 'media';
    protected $fillable = ['title', 'type', 'genre', 'synopsis', 'rating', 'extra_value', 'thumbnail_path'];
    protected function casts(): array
    {
        return ['rating' => 'decimal:1', 'extra_value' => 'integer'];
    }
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }
    public function scopeSearchTitle($query, ?string $search)
    {
        if ($search !== null && trim($search) !== '') {
            return $query->where('title', 'like', '%' . trim($search) . '%');
        }
        return $query;
    }
}
