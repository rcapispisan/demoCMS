<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\PageVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::query()
            ->orderBy('nav_order')
            ->orderBy('title')
            ->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'nav_order' => ['nullable', 'integer', 'min:0'],
            'hide_in_navigation' => ['nullable', 'boolean'],
            'add_initial_spacer' => ['nullable', 'boolean'],
            'initial_spacer_size' => ['nullable', 'string', 'in:br,8,12,16,24,32,48,64,96,128,200'],
        ]);

        $slug = Str::slug($data['slug'] ?: $data['title']);

        $page = Page::create([
            'title' => $data['title'],
            'slug' => $slug,
            'nav_order' => (int) ($data['nav_order'] ?? 0),
            'hide_in_navigation' => (bool) ($data['hide_in_navigation'] ?? false),
        ]);

        $version = PageVersion::create([
            'page_id' => $page->id,
            'title' => $page->title,
            'display_title' => $page->title,
            'created_by_user_id' => Auth::id(),
        ]);

        $page->forceFill(['current_version_id' => $version->id])->save();

        if ($request->boolean('add_initial_spacer')) {
            $size = $data['initial_spacer_size'] ?? '24';
            PageBlock::create([
                'page_version_id' => $version->id,
                'position' => 0,
                'type' => 'spacer',
                'data' => ['size' => $size],
            ]);
        }

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page created.');
    }

    public function edit(Page $page)
    {
        $page->load(['currentVersion.blocks', 'versions' => fn ($q) => $q->latest()]);

        return view('admin.pages.edit', [
            'page' => $page,
            'currentVersion' => $page->currentVersion,
            'versions' => $page->versions,
            'mediaItems' => MediaController::recentItems(60),
        ]);
    }

    public function storeVersion(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'display_title' => ['nullable', 'string', 'max:255'],
            'nav_order' => ['nullable', 'integer', 'min:0'],
            'hide_in_navigation' => ['nullable', 'boolean'],
            'blocks' => ['nullable', 'array'],
            'blocks.*.type' => ['required_with:blocks', 'string', 'in:paragraph,image,carousel,html,spacer'],
            'blocks.*.data' => ['nullable', 'array'],
        ]);

        $page->forceFill([
            'title' => $data['title'],
            'nav_order' => (int) ($data['nav_order'] ?? $page->nav_order),
            'hide_in_navigation' => (bool) ($data['hide_in_navigation'] ?? false),
        ])->save();

        $version = PageVersion::create([
            'page_id' => $page->id,
            'title' => $data['title'],
            'display_title' => $data['display_title'] ?? null,
            'created_by_user_id' => Auth::id(),
        ]);

        $blocks = $data['blocks'] ?? [];
        foreach (array_values($blocks) as $i => $block) {
            $blockData = $block['data'] ?? [];
            foreach ($blockData as $key => $value) {
                if (is_string($value)) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $blockData[$key] = $decoded;
                    }
                }
            }

            PageBlock::create([
                'page_version_id' => $version->id,
                'position' => $i,
                'type' => $block['type'],
                'data' => $blockData,
            ]);
        }

        $page->forceFill(['current_version_id' => $version->id])->save();

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Saved as new version.');
    }

    public function setCurrentVersion(Request $request, Page $page)
    {
        $data = $request->validate([
            'page_version_id' => ['required', 'integer', 'exists:page_versions,id'],
        ]);

        $version = PageVersion::query()
            ->where('page_id', $page->id)
            ->where('id', $data['page_version_id'])
            ->firstOrFail();

        $page->forceFill(['current_version_id' => $version->id])->save();

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Undone: current version updated.');
    }
}

