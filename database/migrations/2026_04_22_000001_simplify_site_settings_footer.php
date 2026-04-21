<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'footer_location_text')) {
                $table->text('footer_location_text')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'footer_phone_text')) {
                $table->text('footer_phone_text')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'footer_email_text')) {
                $table->text('footer_email_text')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'footer_map_page_slug')) {
                $table->string('footer_map_page_slug', 255)->nullable();
            }
        });

        $legacy = ['footer_column_1', 'footer_column_2', 'footer_column_3', 'footer_column_layout', 'footer_alignment'];
        $drops = array_values(array_filter($legacy, static fn (string $c): bool => Schema::hasColumn('site_settings', $c)));
        if ($drops !== []) {
            Schema::table('site_settings', function (Blueprint $table) use ($drops) {
                $table->dropColumn($drops);
            });
        }
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (Schema::hasColumn('site_settings', 'footer_map_page_slug')) {
                $table->dropColumn('footer_map_page_slug');
            }
            if (Schema::hasColumn('site_settings', 'footer_email_text')) {
                $table->dropColumn('footer_email_text');
            }
            if (Schema::hasColumn('site_settings', 'footer_phone_text')) {
                $table->dropColumn('footer_phone_text');
            }
            if (Schema::hasColumn('site_settings', 'footer_location_text')) {
                $table->dropColumn('footer_location_text');
            }
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->text('footer_column_1')->nullable();
            $table->text('footer_column_2')->nullable();
            $table->text('footer_column_3')->nullable();
            $table->string('footer_column_layout', 8)->default('all');
            $table->string('footer_alignment', 10)->default('left');
        });
    }
};
