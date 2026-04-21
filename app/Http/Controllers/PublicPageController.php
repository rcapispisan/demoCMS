<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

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

        return view('public.page', [
            'page' => $page,
            'version' => $page->currentVersion,
            'navPages' => $navPages,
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

