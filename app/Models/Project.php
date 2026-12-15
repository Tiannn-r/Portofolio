<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'thumbnail',
        'gallery',
        'tech_stack',
        'url_demo',
        'url_repo',
        'is_featured',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'tech_stack' => 'array',
            'is_featured' => 'boolean',
            'order' => 'integer',
        ];
    }

    protected $appends = ['thumbnail_url', 'gallery_urls'];

    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        return filter_var($this->thumbnail, FILTER_VALIDATE_URL)
            ? $this->thumbnail
            : asset('storage/' . ltrim($this->thumbnail, '/'));
    }

    public function getGalleryUrlsAttribute(): array
    {
        $items = is_array($this->gallery) ? $this->gallery : [];

        return collect($items)
            ->filter(fn ($path) => is_string($path) && trim($path) !== '')
            ->map(fn ($path) => filter_var($path, FILTER_VALIDATE_URL)
                ? $path
                : asset('storage/' . ltrim($path, '/')))
            ->values()
            ->all();
    }
}
