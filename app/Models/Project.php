<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_DRAFT = 'draft';

    public const CATEGORIES = [
        'Binary MLM Software',
        'Matrix MLM Software',
        'Unilevel MLM Software',
        'Hybrid MLM Software',
        'E-Commerce MLM',
        'Investment MLM',
        'MLM Mobile Applications',
        'Custom MLM Solutions',
    ];

    protected $table = 'projects';

    protected $fillable = [
        'project_name',
        'slug',
        'description',
        'project_details',
        'category',
        'thumbnail_image',
        'gallery_images',
        'demo_url',
        'technology_stack',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'technology_stack' => 'array',
        'is_featured' => 'boolean',
    ];

    protected $appends = [
        'thumbnail_url',
        'gallery_urls',
        'gallery_items',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public static function generateUniqueSlug(string $projectName, ?int $ignoreId = null): string
    {
        $base = Str::slug($projectName);
        if ($base === '') {
            $base = 'mlm-project-demo';
        }

        $slug = $base;
        $counter = 2;

        while (static::query()
            ->when($ignoreId !== null, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public static function resolveStorageUrl(?string $path): ?string
    {
        if (!is_string($path)) {
            return null;
        }

        $clean = ltrim(str_replace('\\', '/', trim($path)), '/');
        if ($clean === '' || str_contains($clean, '..')) {
            return null;
        }

        if (!Storage::disk('public')->exists($clean)) {
            return null;
        }

        return asset('storage/' . $clean);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return self::resolveStorageUrl($this->thumbnail_image);
    }

    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery_items)
            ->pluck('url')
            ->values()
            ->all();
    }

    public function getGalleryItemsAttribute(): array
    {
        $items = is_array($this->gallery_images) ? $this->gallery_images : [];

        return collect($items)
            ->filter(fn ($path) => is_string($path) && trim($path) !== '')
            ->map(function (string $path) {
                $clean = ltrim(str_replace('\\', '/', trim($path)), '/');
                $url = self::resolveStorageUrl($clean);

                return $url ? ['path' => $clean, 'url' => $url] : null;
            })
            ->filter()
            ->values()
            ->all();
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }
}
