<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('site_settings', 'header_brand_title')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('header_brand_title', 255)->nullable()->after('header_bottom_text');
            });
        }

        if (! Schema::hasColumn('site_settings', 'header_brand_subtitle')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->string('header_brand_subtitle', 500)->nullable()->after('header_brand_title');
            });
        }
    }

    public function down(): void
    {
        $drops = [];
        if (Schema::hasColumn('site_settings', 'header_brand_subtitle')) {
            $drops[] = 'header_brand_subtitle';
        }
        if (Schema::hasColumn('site_settings', 'header_brand_title')) {
            $drops[] = 'header_brand_title';
        }
        if ($drops !== []) {
            Schema::table('site_settings', function (Blueprint $table) use ($drops) {
                $table->dropColumn($drops);
            });
        }
    }
};
