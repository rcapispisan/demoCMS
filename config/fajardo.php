<?php

return [
    /*
    | Default slug for the page that shows the site-wide lawyer grid (Admin → Our lawyers).
    | Overridden by Site settings → "Page slug" when set. The page must exist under Pages.
    */
    'lawyers_page_slug' => env('FAJARDO_LAWYERS_PAGE_SLUG', 'our-lawyers'),

    /*
    |--------------------------------------------------------------------------
    | Temporary dev seeding
    |--------------------------------------------------------------------------
    |
    | These values are read via config() so they work even when config is cached.
    | Keep SEED_DEV_USER=false in production.
    |
    */

    'seed_dev_user' => filter_var((string) env('SEED_DEV_USER', ''), FILTER_VALIDATE_BOOL),
    'dev_user_email' => env('DEV_USER_EMAIL', 'lordxromel@gmail.com'),
    'dev_user_password' => env('DEV_USER_PASSWORD', '123123'),
];
