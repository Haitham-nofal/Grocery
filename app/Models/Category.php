<?php

namespace App\Models;

// use Attribute;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


use Laravel\Scout\Searchable;


class Category extends Model
{
    use Searchable;
    protected $fillable = ['parent_id', 'name_en', 'name_ar'];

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

    protected function name(): Attribute
{
    return Attribute::make(
        get: fn () => app()->getLocale() == 'ar' ? $this->name_ar : $this->name_en
    );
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

        static::updated(function (Category $category) {
            if ($category->wasChanged('parent_id') && $category->parent_id !== null) {
                $uncategorized = Category::firstOrCreate(
                    ['name_en' => 'Uncategorized'],
                    ['name_ar' => 'غير مصنف', 'parent_id' => null]
                );

                if ($category->id !== $uncategorized->id) {
                    $category->children()->update(['parent_id' => $uncategorized->id]);
                }
            }
        });
    }
}
