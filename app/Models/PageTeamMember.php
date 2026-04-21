<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PageTeamMember extends Model
{
    protected static function booted(): void
    {
        static::deleting(function (PageTeamMember $m): void {
            if ($m->photo_path && Storage::disk('public')->exists($m->photo_path)) {
                Storage::disk('public')->delete($m->photo_path);
            }
        });
    }

    protected $fillable = [
        'page_id',
        'sort_order',
        'name',
        'position',
        'photo_path',
        'body_text',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function photoPublicUrl(): ?string
    {
        $path = $this->photo_path;
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    public function deletePhotoIfPresent(): void
    {
        $path = $this->photo_path;
        if (! $path) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        $this->photo_path = null;
    }
}
