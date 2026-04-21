<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('header_logo_path', 500)->nullable();
            $table->text('header_top_text')->nullable();
            $table->text('header_bottom_text')->nullable();
            $table->text('footer_column_1')->nullable();
            $table->text('footer_column_2')->nullable();
            $table->text('footer_column_3')->nullable();
            $table->string('footer_column_layout', 8)->default('all');
            $table->string('footer_alignment', 10)->default('left');
            $table->timestamps();
        });

        if (DB::table('site_settings')->count() === 0) {
            DB::table('site_settings')->insert([
                'header_logo_path' => null,
                'header_top_text' => null,
                'header_bottom_text' => null,
                'footer_column_1' => "<p class=\"footer-title\">Contact</p>\n<h2 class=\"footer-heading\">Fajardo Law Offices</h2>\n<p class=\"footer-muted\">Update these details in Admin → Footer.</p>",
                'footer_column_2' => "<p class=\"footer-title\">Get in touch</p>\n<ul class=\"contact-list\">\n<li><strong>Phone:</strong> (000) 000-0000</li>\n<li><strong>Email:</strong> office@fajardolawoffices.com</li>\n</ul>",
                'footer_column_3' => "<p class=\"footer-title\">Hours</p>\n<ul class=\"contact-list\">\n<li><strong>Hours:</strong> Monday–Friday, 9:00am–5:00pm</li>\n<li><strong>Address:</strong> Your office address</li>\n</ul>",
                'footer_column_layout' => 'all',
                'footer_alignment' => 'left',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
