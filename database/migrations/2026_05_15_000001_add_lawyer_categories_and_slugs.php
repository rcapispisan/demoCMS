<?php

use App\Models\SiteLawyer;
use App\Models\SiteLawyerCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_lawyer_categories')) {
            Schema::create('site_lawyer_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('site_lawyers')) {
            Schema::table('site_lawyers', function (Blueprint $table) {
                if (! Schema::hasColumn('site_lawyers', 'category_id')) {
                    $table->foreignId('category_id')
                        ->nullable()
                        ->after('sort_order')
                        ->constrained('site_lawyer_categories')
                        ->nullOnDelete();
                }
                if (! Schema::hasColumn('site_lawyers', 'slug')) {
                    $table->string('slug', 255)->nullable()->unique()->after('category_id');
                }
            });
        }

        if (! Schema::hasTable('site_lawyer_categories') || ! Schema::hasTable('site_lawyers')) {
            return;
        }

        $default = SiteLawyerCategory::query()->firstOrCreate(
            ['slug' => 'lawyers'],
            ['name' => 'Lawyers', 'sort_order' => 0]
        );

        $usedSlugs = [];

        foreach (SiteLawyer::query()->orderBy('sort_order')->orderBy('id')->get() as $lawyer) {
            if ($lawyer->category_id === null) {
                $lawyer->category_id = $default->id;
            }

            if (! $lawyer->slug) {
                $lawyer->slug = $this->uniqueLawyerSlug(
                    (string) ($lawyer->name ?? 'lawyer'),
                    $usedSlugs,
                    (int) $lawyer->id
                );
                $usedSlugs[] = $lawyer->slug;
            } else {
                $usedSlugs[] = $lawyer->slug;
            }

            $lawyer->saveQuietly();
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_lawyers')) {
            Schema::table('site_lawyers', function (Blueprint $table) {
                if (Schema::hasColumn('site_lawyers', 'category_id')) {
                    $table->dropConstrainedForeignId('category_id');
                }
                if (Schema::hasColumn('site_lawyers', 'slug')) {
                    $table->dropColumn('slug');
                }
            });
        }

        Schema::dropIfExists('site_lawyer_categories');
    }

    private function uniqueLawyerSlug(string $name, array $used, int $id): string
    {
        $base = Str::slug($name) ?: 'lawyer-'.$id;
        $slug = $base;
        $n = 2;

        while (in_array($slug, $used, true) || SiteLawyer::query()->where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $base.'-'.$n;
            $n++;
        }

        return $slug;
    }
};
