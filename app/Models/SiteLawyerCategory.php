<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SiteLawyerCategory extends Model
{
    protected $table = 'site_lawyer_categories';

    protected $fillable = [
        'name',
        'slug',
        'sort_order',
    ];

    public function lawyers(): HasMany
    {
        return $this->hasMany(SiteLawyer::class, 'category_id');
    }

    public static function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $n = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
                ->exists()
        ) {
            $slug = $base.'-'.$n;
            $n++;
        }

        return $slug;
    }
}
