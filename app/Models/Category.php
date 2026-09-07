<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['parent_id', 'name_en', 'name_ar'])]
class Category extends Model
{
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSubcategories($query)
    {
        return $query->whereNotNull('parent_id');
    }

    protected static function booted()
    {
        static::deleting(function (Category $category) {
            $uncategorized = Category::firstOrCreate(
                ['name_en' => 'Uncategorized'],
                ['name_ar' => 'غير مصنف', 'parent_id' => null]
            );

            if ($category->id !== $uncategorized->id) {
                $category->children()->update(['parent_id' => $uncategorized->id]);
                $category->products()->update(['category_id' => $uncategorized->id]);
            }
        });
    }
}
