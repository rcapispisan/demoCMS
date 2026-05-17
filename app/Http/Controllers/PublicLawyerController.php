<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\SiteLawyer;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicLawyerController extends Controller
{
    public function show(Request $request, string $pageSlug, string $lawyerSlug)
    {
        $lawyersPageSlug = $this->lawyersPageSlug();

        if ($pageSlug !== $lawyersPageSlug) {
            abort(404);
        }

        if (! Schema::hasTable('site_lawyers') || ! Schema::hasColumn('site_lawyers', 'slug')) {
            abort(404);
        }

        $lawyer = SiteLawyer::query()
            ->with('category')
            ->where('slug', $lawyerSlug)
            ->first();

        if (! $lawyer) {
            abort(404);
        }

        $navPages = Page::query()
            ->where('hide_in_navigation', false)
            ->orderBy('nav_order')
            ->orderBy('title')
            ->get();

        $rosterUrl = route('public.page.slug', ['slug' => $lawyersPageSlug]);

        return view('public.lawyer', [
            'lawyer' => $lawyer,
            'navPages' => $navPages,
            'lawyersPageSlug' => $lawyersPageSlug,
            'rosterUrl' => $rosterUrl,
            'title' => trim((string) ($lawyer->name ?? 'Lawyer')),
        ]);
    }

    private function lawyersPageSlug(): string
    {
        if (Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'lawyers_page_slug')) {
            return SiteSetting::current()->lawyersPageSlug();
        }

        return (string) config('fajardo.lawyers_page_slug', 'our-lawyers');
    }
}
