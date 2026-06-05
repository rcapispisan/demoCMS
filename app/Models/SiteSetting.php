<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'header_logo_path',
        'header_logo_size_percent',
        'header_logo_crop_top',
        'header_logo_crop_right',
        'header_logo_crop_bottom',
        'header_logo_crop_left',
        'header_top_text',
        'header_bottom_text',
        'header_brand_title',
        'header_brand_subtitle',
        'footer_top_text',
        'footer_location_text',
        'footer_phone_text',
        'footer_email_text',
        'footer_map_page_slug',
        'lawyers_page_slug',
    ];

    public static function current(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([]);
    }

    public function lawyersPageSlug(): string
    {
        $s = trim((string) ($this->lawyers_page_slug ?? ''));
        if ($s !== '') {
            return $s;
        }

        return (string) config('fajardo.lawyers_page_slug', 'our-lawyers');
    }

    public function footerMapPageUrl(): ?string
    {
        $slug = trim((string) ($this->footer_map_page_slug ?? ''));
        if ($slug === '') {
            return null;
        }

        if (! Page::query()->where('slug', $slug)->exists()) {
            return null;
        }

        return route('public.page.slug', ['slug' => $slug]);
    }

    public function headerLogoPublicUrl(): ?string
    {
        $path = $this->header_logo_path;
        if (! $path) {
            return null;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
    }

    public function headerLogoSizePercent(): int
    {
        $n = (int) ($this->header_logo_size_percent ?? 100);

        return max(25, min(400, $n > 0 ? $n : 100));
    }

    /** @return array{width: int, height: int}|null */
    public function headerLogoDimensions(): ?array
    {
        $path = $this->header_logo_path;
        if (! $path) {
            return null;
        }

        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        if (! $disk->exists($path)) {
            return null;
        }

        $fullPath = $disk->path($path);
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            return null;
        }

        $size = @getimagesize($fullPath);
        if ($size === false) {
            return null;
        }

        return [
            'width' => (int) $size[0],
            'height' => (int) $size[1],
        ];
    }
}
