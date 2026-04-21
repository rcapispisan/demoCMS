<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\SiteLawyer;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicPageController extends Controller
{
    public function home(Request $request)
    {
        return $this->show($request, 'home');
    }

    public function show(Request $request, ?string $slug = null)
    {
        $slug = $slug ?: 'home';

        $page = Page::query()
            ->where('slug', $slug)
            ->with(['currentVersion.blocks', 'teamMembers'])
            ->first();

        if (! $page || ! $page->currentVersion) {
            abort(404);
        }

        $navPages = Page::query()
            ->where('hide_in_navigation', false)
            ->orderBy('nav_order')
            ->orderBy('title')
            ->get();

        $lawyersPageSlug = 'our-lawyers';
        $siteTeamMembers = collect();
        if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'lawyers_page_slug')) {
            $lawyersPageSlug = SiteSetting::current()->lawyersPageSlug();
        } elseif (Schema::hasTable('site_settings')) {
            $lawyersPageSlug = (string) config('fajardo.lawyers_page_slug', 'our-lawyers');
        }
        if ($page->slug === $lawyersPageSlug && Schema::hasTable('site_lawyers')) {
            $siteTeamMembers = SiteLawyer::query()->orderBy('sort_order')->get();
        }

        return view('public.page', [
            'page' => $page,
            'version' => $page->currentVersion,
            'navPages' => $navPages,
            'lawyersPageSlug' => $lawyersPageSlug,
            'siteTeamMembers' => $siteTeamMembers,
        ]);
    }

    public static function renderHtmlBlock(string $html): string
    {
        // Minimal placeholder support: [[p]]...[[/p]] and [[br]]
        $html = str_replace(['[[br]]'], ['<br>'], $html);

        $html = preg_replace('/\\[\\[p\\]\\]/i', '<p>', $html) ?? $html;
        $html = preg_replace('/\\[\\[\\/p\\]\\]/i', '</p>', $html) ?? $html;

        return $html;
    }
}

