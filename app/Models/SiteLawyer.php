<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteLawyer extends Model
{
    protected $table = 'site_lawyers';

    protected static function booted(): void
    {
        static::deleting(function (SiteLawyer $m): void {
            if ($m->photo_path && Storage::disk('public')->exists($m->photo_path)) {
                Storage::disk('public')->delete($m->photo_path);
            }
        });
    }

    protected $fillable = [
        'sort_order',
        'name',
        'position',
        'photo_path',
        'body_text',
    ];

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
