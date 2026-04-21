<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('header_brand_title', 255)->nullable()->after('header_bottom_text');
            $table->string('header_brand_subtitle', 500)->nullable()->after('header_brand_title');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['header_brand_title', 'header_brand_subtitle']);
        });
    }
};
