<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'header_logo_size_percent')) {
                $table->unsignedSmallInteger('header_logo_size_percent')->default(100);
            }
            if (! Schema::hasColumn('site_settings', 'header_logo_crop_top')) {
                $table->unsignedTinyInteger('header_logo_crop_top')->default(0);
            }
            if (! Schema::hasColumn('site_settings', 'header_logo_crop_right')) {
                $table->unsignedTinyInteger('header_logo_crop_right')->default(0);
            }
            if (! Schema::hasColumn('site_settings', 'header_logo_crop_bottom')) {
                $table->unsignedTinyInteger('header_logo_crop_bottom')->default(0);
            }
            if (! Schema::hasColumn('site_settings', 'header_logo_crop_left')) {
                $table->unsignedTinyInteger('header_logo_crop_left')->default(0);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            foreach ([
                'header_logo_crop_left',
                'header_logo_crop_bottom',
                'header_logo_crop_right',
                'header_logo_crop_top',
                'header_logo_size_percent',
            ] as $col) {
                if (Schema::hasColumn('site_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
