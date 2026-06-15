<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'category_id',
        'image_path',
        'is_active',
        'tags',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the image URL for the product dynamically when accessing image_path.
     */
    public function getImagePathAttribute($value): string
    {
        if ($value) {
            if (filter_var($value, FILTER_VALIDATE_URL) || str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                return $value;
            }
            if (str_starts_with($value, 'storage/')) {
                return asset($value);
            }
            return asset('storage/' . $value);
        }
        
        // Return a colored placeholder based on product ID
        $colors = ['3B82F6', 'EF4444', '10B981', 'F59E0B', '8B5CF6', 'EC4899'];
        $color = $colors[$this->id % count($colors)];
        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='400'%3E%3Crect fill='%23{$color}' width='400' height='400'/%3E%3Ctext x='50%' y='50%' font-size='48' fill='white' text-anchor='middle' dy='.3em' font-family='Arial'%3E" . htmlspecialchars(substr($this->name, 0, 3)) . "%3C/text%3E%3C/svg%3E";
    }

    /**
     * Get the image URL for the product (backward compatibility).
     */
    public function getImageUrlAttribute(): string
    {
        return $this->image_path;
    }
}
