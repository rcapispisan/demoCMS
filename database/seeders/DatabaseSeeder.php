<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageBlock;
use App\Models\PageVersion;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default admin user: use "Forgot password" to set the real password.
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Str::random(64)]
        );

        // Default "home" page with a starter version.
        $home = Page::query()->firstOrCreate(
            ['slug' => 'home'],
            ['title' => 'Home', 'nav_order' => 0, 'hide_in_navigation' => false]
        );

        if (! $home->current_version_id) {
            $v = PageVersion::create([
                'page_id' => $home->id,
                'title' => 'Home',
                'display_title' => 'Home',
                'created_by_user_id' => $admin->id,
            ]);

            PageBlock::create([
                'page_version_id' => $v->id,
                'position' => 0,
                'type' => 'paragraph',
                'data' => ['text' => 'Welcome! Edit this page in the admin panel.'],
            ]);

            $home->forceFill(['current_version_id' => $v->id])->save();
        }
    }
}
