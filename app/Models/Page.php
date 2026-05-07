<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'nav_order',
        'hide_in_navigation',
        'hide_page_title',
        'page_template',
        'current_version_id',
    ];

    protected function casts(): array
    {
        return [
            'hide_in_navigation' => 'boolean',
            'hide_page_title' => 'boolean',
        ];
    }

    public function versions(): HasMany
    {
        return $this->hasMany(PageVersion::class);
    }

    public function currentVersion(): BelongsTo
    {
        return $this->belongsTo(PageVersion::class, 'current_version_id');
    }

    public function teamMembers(): HasMany
    {
        return $this->hasMany(PageTeamMember::class)->orderBy('sort_order');
    }

    public function isLawyersTemplate(): bool
    {
        return ($this->page_template ?? 'standard') === 'lawyers';
    }
}

