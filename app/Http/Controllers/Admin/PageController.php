<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageBlock;
use App\Models\PageTeamMember;
use App\Models\PageVersion;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'nav_order' => ['nullable', 'integer', 'min:0'],
            'hide_in_navigation' => ['nullable', 'boolean'],
            'hide_page_title' => ['nullable', 'boolean'],
            'page_template' => ['required', 'string', Rule::in(['standard', 'lawyers'])],
            'add_initial_spacer' => ['nullable', 'boolean'],
            'initial_spacer_size' => ['nullable', 'string', 'in:br,8,12,16,24,32,48,64,96,128,200'],
            'team_rows' => ['nullable', 'array'],
            'team_rows.*.name' => ['nullable', 'string', 'max:255'],
            'team_rows.*.position' => ['nullable', 'string', 'max:255'],
            'team_rows.*.body_text' => ['nullable', 'string', 'max:8000'],
            'team_rows.*.photo' => ['nullable', 'file', 'max:12288', 'mimes:jpg,jpeg,png,gif,webp,svg'],
        ];

        $data = $request->validate($rules);

        $slug = Str::slug($data['slug'] ?: $data['title']);

        $page = Page::create([
            'title' => $data['title'],
            'slug' => $slug,
            'nav_order' => (int) ($data['nav_order'] ?? 0),
            'hide_in_navigation' => (bool) ($data['hide_in_navigation'] ?? false),
            'hide_page_title' => (bool) ($data['hide_page_title'] ?? false),
            'page_template' => $data['page_template'],
        ]);

        $version = PageVersion::create([
            'page_id' => $page->id,
            'title' => $page->title,
            'display_title' => $page->title,
            'created_by_user_id' => Auth::id(),
        ]);

        $page->forceFill(['current_version_id' => $version->id])->save();

        $blockPosition = 0;

        if ($data['page_template'] === 'lawyers' && Schema::hasTable('page_team_members')) {
            $order = 0;
            $teamInputs = $request->input('team_rows', []);
            foreach (array_keys($teamInputs) as $idx) {
                $name = trim((string) data_get($teamInputs, $idx.'.name', ''));
                $position = trim((string) data_get($teamInputs, $idx.'.position', ''));
                $text = trim((string) data_get($teamInputs, $idx.'.body_text', ''));
                $file = $request->file('team_rows.'.$idx.'.photo');
                if ($name === '' && $position === '' && $text === '' && ! $file) {
                    continue;
                }
                $path = $file ? $this->storeTeamMemberPhoto($file) : null;
                PageTeamMember::create([
                    'page_id' => $page->id,
                    'sort_order' => $order++,
                    'name' => $name === '' ? null : $name,
                    'position' => $position === '' ? null : $position,
                    'photo_path' => $path,
                    'body_text' => $text === '' ? null : $text,
                ]);
            }
        }

        if ($request->boolean('add_initial_spacer')) {
            $size = $data['initial_spacer_size'] ?? '24';
            PageBlock::create([
                'page_version_id' => $version->id,
                'position' => $blockPosition,
                'type' => 'spacer',
                'data' => ['size' => $size],
            ]);
            $blockPosition++;
        }

        app(AuditLogger::class)->log('page.created', $page, 'created page', [
            'slug' => $page->slug,
            'page_template' => $page->page_template,
            'hide_page_title' => (bool) $page->hide_page_title,
            'initial_blocks' => $blockPosition,
        ]);

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page created.');
    }

    public function edit(Page $page)
    {
        $page->load(['currentVersion.blocks', 'teamMembers', 'versions' => fn ($q) => $q->latest()]);

        return view('admin.pages.edit', [
            'page' => $page,
            'currentVersion' => $page->currentVersion,
            'versions' => $page->versions,
            'mediaItems' => MediaController::recentItems(60),
            'pageTemplateEnabled' => Schema::hasColumn('pages', 'page_template'),
        ]);
    }

    public function updatePageTemplate(Request $request, Page $page)
    {
        if (! Schema::hasColumn('pages', 'page_template')) {
            return redirect()->route('admin.pages.edit', $page)
                ->withErrors([
                    'page_template' => 'The database is missing the page_template column. On the server run: php artisan migrate --force',
                ]);
        }

        $data = $request->validate([
            'page_template' => ['required', 'string', Rule::in(['standard', 'lawyers'])],
        ]);

        $page->forceFill(['page_template' => $data['page_template']])->save();

        app(AuditLogger::class)->log('page.template.updated', $page, 'updated page template', [
            'page_template' => $data['page_template'],
        ]);

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page content type saved.');
    }

    public function updateTeam(Request $request, Page $page)
    {
        if (! $page->isLawyersTemplate()) {
            return redirect()->route('admin.pages.edit', $page)
                ->withErrors(['team' => 'This page is not a lawyers / team profile page.']);
        }

        if (! Schema::hasTable('page_team_members')) {
            return redirect()->route('admin.pages.edit', $page)
                ->withErrors(['team' => 'Run migrations: php artisan migrate --force']);
        }

        if (! $request->has('members')) {
            return redirect()->route('admin.pages.edit', $page)
                ->withErrors(['team' => 'No team rows were submitted. Use "Add person" and try again.']);
        }

        $data = $request->validate([
            'members' => ['required', 'array'],
            'members.*.id' => ['nullable', 'integer', Rule::exists('page_team_members', 'id')->where('page_id', $page->id)],
            'members.*.name' => ['nullable', 'string', 'max:255'],
            'members.*.position' => ['nullable', 'string', 'max:255'],
            'members.*.body_text' => ['nullable', 'string', 'max:8000'],
            'members.*.photo' => ['nullable', 'file', 'max:12288', 'mimes:jpg,jpeg,png,gif,webp,svg'],
        ]);

        $members = $data['members'];

        if ($members === []) {
            return redirect()->route('admin.pages.edit', $page)
                ->withErrors(['team' => 'Add at least one person row before saving (use "Add person").']);
        }

        DB::transaction(function () use ($request, $page, $members): void {
            $keptIds = [];
            $sort = 0;

            foreach ($members as $index => $row) {
                $remove = $request->boolean('members.'.$index.'.remove');
                $id = $row['id'] ?? null;
                $name = trim((string) ($row['name'] ?? ''));
                $position = trim((string) ($row['position'] ?? ''));
                $text = trim((string) ($row['body_text'] ?? ''));
                $file = $request->file('members.'.$index.'.photo');

                if ($remove && $id) {
                    $member = PageTeamMember::query()
                        ->where('page_id', $page->id)
                        ->whereKey($id)
                        ->first();
                    if ($member) {
                        $member->delete();
                    }

                    continue;
                }

                if ($remove) {
                    continue;
                }

                if ($id) {
                    $member = PageTeamMember::query()
                        ->where('page_id', $page->id)
                        ->whereKey($id)
                        ->firstOrFail();
                    $member->sort_order = $sort++;
                    $member->name = $name === '' ? null : $name;
                    $member->position = $position === '' ? null : $position;
                    $member->body_text = $text === '' ? null : $text;
                    if ($file) {
                        $member->deletePhotoIfPresent();
                        $member->photo_path = $this->storeTeamMemberPhoto($file);
                    }
                    $member->save();
                    $keptIds[] = (int) $member->id;

                    continue;
                }

                if ($name === '' && $position === '' && $text === '' && ! $file) {
                    continue;
                }

                $path = $file ? $this->storeTeamMemberPhoto($file) : null;
                $created = PageTeamMember::create([
                    'page_id' => $page->id,
                    'sort_order' => $sort++,
                    'name' => $name === '' ? null : $name,
                    'position' => $position === '' ? null : $position,
                    'photo_path' => $path,
                    'body_text' => $text === '' ? null : $text,
                ]);
                $keptIds[] = (int) $created->id;
            }

            $orphanQuery = PageTeamMember::query()->where('page_id', $page->id);
            if ($keptIds !== []) {
                $orphanQuery->whereNotIn('id', $keptIds);
            }
            foreach ($orphanQuery->get() as $orphan) {
                $orphan->delete();
            }
        });

        app(AuditLogger::class)->log('page.team.updated', $page, 'updated page team listing');

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Team listing saved.');
    }

    public function storeVersion(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'display_title' => ['nullable', 'string', 'max:255'],
            'nav_order' => ['nullable', 'integer', 'min:0'],
            'hide_in_navigation' => ['nullable', 'boolean'],
            'hide_page_title' => ['nullable', 'boolean'],
            'blocks' => ['nullable', 'array'],
            'blocks.*.type' => ['required_with:blocks', 'string', 'in:paragraph,image,carousel,markdown,html,spacer,banner,button'],
            'blocks.*.data' => ['nullable', 'array'],
        ]);

        $page->forceFill([
            'title' => $data['title'],
            'nav_order' => (int) ($data['nav_order'] ?? $page->nav_order),
            'hide_in_navigation' => (bool) ($data['hide_in_navigation'] ?? false),
            'hide_page_title' => (bool) ($data['hide_page_title'] ?? false),
        ])->save();

        $version = PageVersion::create([
            'page_id' => $page->id,
            'title' => $data['title'],
            'display_title' => $data['display_title'] ?? null,
            'created_by_user_id' => Auth::id(),
        ]);

        $blocks = $data['blocks'] ?? [];
        $blockTypeCounts = [];
        foreach (array_values($blocks) as $i => $block) {
            $t = (string) ($block['type'] ?? '');
            if ($t !== '') {
                $blockTypeCounts[$t] = ($blockTypeCounts[$t] ?? 0) + 1;
            }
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

        app(AuditLogger::class)->log('page.version.saved', $page, 'saved new page version', [
            'page_version_id' => $version->id,
            'blocks_total' => count($blocks),
            'block_types' => $blockTypeCounts,
            'hide_page_title' => (bool) $page->hide_page_title,
        ]);

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Saved as new version.');
    }

    public function destroy(Request $request, Page $page)
    {
        $data = $request->validate([
            'confirm_title' => ['required', 'string', 'max:255'],
        ]);

        $typed = mb_strtolower(trim((string) $data['confirm_title']));
        $expected = mb_strtolower(trim((string) $page->title));
        if ($typed !== $expected) {
            return back()
                ->withErrors(['confirm_title' => 'Type the exact page title to confirm deletion.'])
                ->withInput();
        }

        $page->delete();

        app(AuditLogger::class)->log('page.deleted', null, 'deleted page '.$page->title, [
            'page_id' => $page->getKey(),
            'slug' => $page->slug,
            'title' => $page->title,
        ]);

        return redirect()->route('admin.pages.index')->with('status', 'Page deleted.');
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

    private function storeTeamMemberPhoto(\Illuminate\Http\UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        if ($ext === '') {
            $ext = 'jpg';
        }

        $filename = 'team-'.Str::lower(Str::random(10)).'.'.$ext;
        $file->storeAs('uploads', $filename, 'public');

        return 'uploads/'.$filename;
    }
}

