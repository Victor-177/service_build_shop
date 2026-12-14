<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description',
        'description', 'fixed_price', 'duration', 'attributes',
        'is_active', 'rating_avg', 'reviews_count'
    ];

    protected $casts = [
        'attributes' => 'array',
        'is_active' => 'boolean',
        'fixed_price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ServiceImage::class);
    }

    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'service_materials');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function recalculateRating(): void
    {
        $approvedReviews = $this->reviews()->where('is_approved', true);

        $this->update([
            'rating_avg' => $approvedReviews->avg('rating'),
            'reviews_count' => $approvedReviews->count(),
        ]);
    }
}