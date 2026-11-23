<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'description',
        'client', 'location', 'surface', 'year', 'duration', 'cover_image',
        'is_featured', 'status', 'order'
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('order');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /** Path de couverture, ou première photo de galerie en secours. */
    public function resolvedCoverPath(): ?string
    {
        if ($this->cover_image) {
            return $this->cover_image;
        }

        $first = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->orderBy('order')->first();

        return $first?->image_path;
    }

    public function getCoverUrlAttribute(): ?string
    {
        $path = $this->resolvedCoverPath();

        return $path ? Storage::url($path) : null;
    }
}
