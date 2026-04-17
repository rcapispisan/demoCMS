<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageBlock;
use App\Models\PageVersion;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (config('fajardo.seed_dev_user')) {
            $email = strtolower((string) config('fajardo.dev_user_email'));
            $password = (string) config('fajardo.dev_user_password');

            User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Dev',
                    'password' => $password,
                ]
            );
        }

        // Default admin user: use "Forgot password" to set the real password.
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Str::random(64)]
        );

        // Optional dev login (OFF by default). Enable only on your dev server by setting:
        // SEED_DEV_USER=true
        // DEV_USER_EMAIL=you@example.com
        // DEV_USER_PASSWORD=choose-a-password
        if (filter_var(env('SEED_DEV_USER', false), FILTER_VALIDATE_BOOL)) {
            $email = strtolower((string) env('DEV_USER_EMAIL', 'lordxromel@gmail.com'));
            $password = (string) env('DEV_USER_PASSWORD', '123123');

            User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Dev',
                    'password' => Hash::make($password),
                ]
            );
        }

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
