<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Advertisement extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = ['title', 'summary', 'link_label', 'image', 'target_url', 'placement', 'is_active', 'starts_at', 'ends_at', 'sort_order'];

    protected $translatable = ['title', 'summary', 'link_label'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    public function scopeVisible($query)
    {
        return $query->where('is_active', true)->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }
}
