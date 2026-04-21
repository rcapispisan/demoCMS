<?php

use App\Models\Page;
use App\Models\PageBlock;
use App\Models\PageVersion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_lawyers')) {
            Schema::create('site_lawyers', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('sort_order')->default(0);
                $table->string('photo_path')->nullable();
                $table->text('body_text')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'lawyers_page_slug')) {
                $table->string('lawyers_page_slug', 255)->nullable()->after('footer_map_page_slug');
            }
        });

        if (! Schema::hasTable('pages')) {
            return;
        }

        if (Page::query()->where('slug', 'our-lawyers')->exists()) {
            return;
        }

        $attrs = [
            'slug' => 'our-lawyers',
            'title' => 'Our Lawyers',
            'nav_order' => 15,
            'hide_in_navigation' => false,
        ];
        if (Schema::hasColumn('pages', 'page_template')) {
            $attrs['page_template'] = 'standard';
        }

        $page = Page::query()->create($attrs);

        $version = PageVersion::query()->create([
            'page_id' => $page->id,
            'title' => 'Our Lawyers',
            'display_title' => 'Our Lawyers',
            'created_by_user_id' => null,
        ]);

        $page->forceFill(['current_version_id' => $version->id])->save();

        PageBlock::query()->create([
            'page_version_id' => $version->id,
            'position' => 0,
            'type' => 'paragraph',
            'data' => [
                'text' => 'Add lawyer photos and bios in Admin → Our lawyers (like Header/Footer). They appear in the grid above this text.',
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (Schema::hasColumn('site_settings', 'lawyers_page_slug')) {
                $table->dropColumn('lawyers_page_slug');
            }
        });

        Schema::dropIfExists('site_lawyers');
    }
};
