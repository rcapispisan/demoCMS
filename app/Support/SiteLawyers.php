<?php

namespace App\Support;

use App\Models\SiteLawyer;
use App\Models\SiteLawyerCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class SiteLawyers
{
    /**
     * All categories in admin order (including empty groups).
     *
     * @return Collection<int, SiteLawyerCategory>
     */
    public static function categoriesForPublic(): Collection
    {
        if (! Schema::hasTable('site_lawyer_categories') || ! Schema::hasTable('site_lawyers')) {
            return collect();
        }

        return SiteLawyerCategory::query()
            ->with(['lawyers' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /** @return Collection<int, SiteLawyerCategory> */
    public static function categoriesWithMembers(): Collection
    {
        return static::categoriesForPublic()
            ->filter(fn (SiteLawyerCategory $cat) => $cat->lawyers->isNotEmpty())
            ->values();
    }

    /**
     * @return Collection<int, SiteLawyer>
     */
    public static function flatMembers(): Collection
    {
        if (! Schema::hasTable('site_lawyers')) {
            return collect();
        }

        return SiteLawyer::query()->orderBy('sort_order')->orderBy('id')->get();
    }
}
