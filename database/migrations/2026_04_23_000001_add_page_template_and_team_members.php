<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (! Schema::hasColumn('pages', 'page_template')) {
                $table->string('page_template', 32)->default('standard')->after('hide_in_navigation');
            }
        });

        if (! Schema::hasTable('page_team_members')) {
            Schema::create('page_team_members', function (Blueprint $table) {
                $table->id();
                $table->foreignId('page_id')->constrained()->cascadeOnDelete();
                $table->unsignedInteger('sort_order')->default(0);
                $table->string('photo_path')->nullable();
                $table->text('body_text')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('page_team_members');

        Schema::table('pages', function (Blueprint $table) {
            if (Schema::hasColumn('pages', 'page_template')) {
                $table->dropColumn('page_template');
            }
        });
    }
};
