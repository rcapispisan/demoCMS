<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'header_logo_path',
        'header_top_text',
        'header_bottom_text',
        'header_brand_title',
        'header_brand_subtitle',
        'footer_column_1',
        'footer_column_2',
        'footer_column_3',
        'footer_column_layout',
        'footer_alignment',
    ];

    public static function current(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'footer_column_layout' => 'all',
            'footer_alignment' => 'left',
        ]);
    }

    public function headerLogoPublicUrl(): ?string
    {
        $path = $this->header_logo_path;
        if (! $path) {
            return null;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
    }
}
