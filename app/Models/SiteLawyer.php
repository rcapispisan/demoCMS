<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        'category_id',
        'slug',
        'name',
        'position',
        'photo_path',
        'body_text',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(SiteLawyerCategory::class, 'category_id');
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

    public function profileUrl(string $lawyersPageSlug): string
    {
        return route('public.lawyer.show', [
            'pageSlug' => $lawyersPageSlug,
            'lawyerSlug' => $this->slug,
        ]);
    }

    public static function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = Str::slug($name) ?: 'lawyer';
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

    public function bodyHtml(): string
    {
        $raw = trim((string) ($this->body_text ?? ''));
        if ($raw === '') {
            return '';
        }

        if (! preg_match('/<[a-z][^>]*>/i', $raw)) {
            return nl2br(e($raw));
        }

        return $raw;
    }
}
