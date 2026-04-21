<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_lawyers')) {
            Schema::table('site_lawyers', function (Blueprint $table) {
                if (! Schema::hasColumn('site_lawyers', 'name')) {
                    $table->string('name', 255)->nullable()->after('sort_order');
                }
                if (! Schema::hasColumn('site_lawyers', 'position')) {
                    $table->string('position', 255)->nullable()->after('name');
                }
            });
        }

        if (Schema::hasTable('page_team_members')) {
            Schema::table('page_team_members', function (Blueprint $table) {
                if (! Schema::hasColumn('page_team_members', 'name')) {
                    $table->string('name', 255)->nullable()->after('sort_order');
                }
                if (! Schema::hasColumn('page_team_members', 'position')) {
                    $table->string('position', 255)->nullable()->after('name');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_lawyers')) {
            Schema::table('site_lawyers', function (Blueprint $table) {
                $drops = [];
                if (Schema::hasColumn('site_lawyers', 'position')) {
                    $drops[] = 'position';
                }
                if (Schema::hasColumn('site_lawyers', 'name')) {
                    $drops[] = 'name';
                }
                if ($drops !== []) {
                    $table->dropColumn($drops);
                }
            });
        }

        if (Schema::hasTable('page_team_members')) {
            Schema::table('page_team_members', function (Blueprint $table) {
                $drops = [];
                if (Schema::hasColumn('page_team_members', 'position')) {
                    $drops[] = 'position';
                }
                if (Schema::hasColumn('page_team_members', 'name')) {
                    $drops[] = 'name';
                }
                if ($drops !== []) {
                    $table->dropColumn($drops);
                }
            });
        }
    }
};

