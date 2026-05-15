<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\SiteLawyer;
use App\Models\SiteSetting;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SiteLayoutController extends Controller
{
    public function editHeader()
    {
        return view('admin.site.header', [
            'settings' => SiteSetting::current(),
            'headerLogoLayoutReady' => Schema::hasColumn('site_settings', 'header_logo_size_percent'),
        ]);
    }

    public function updateHeader(Request $request)
    {
        $rules = [
            'header_top_text' => ['nullable', 'string', 'max:5000'],
            'header_bottom_text' => ['nullable', 'string', 'max:5000'],
            'header_brand_title' => ['nullable', 'string', 'max:255'],
            'header_brand_subtitle' => ['nullable', 'string', 'max:500'],
            'header_logo' => ['nullable', 'file', 'max:4096', 'mimes:jpg,jpeg,png,gif,webp,svg'],
            'remove_header_logo' => ['nullable', 'boolean'],
        ];

        if (Schema::hasColumn('site_settings', 'header_logo_size_percent')) {
            $rules['header_logo_size_percent'] = ['nullable', 'integer', 'min:25', 'max:200'];
            $rules['header_logo_crop_top'] = ['nullable', 'integer', 'min:0', 'max:49'];
            $rules['header_logo_crop_right'] = ['nullable', 'integer', 'min:0', 'max:49'];
            $rules['header_logo_crop_bottom'] = ['nullable', 'integer', 'min:0', 'max:49'];
            $rules['header_logo_crop_left'] = ['nullable', 'integer', 'min:0', 'max:49'];
        }

        $data = $request->validate($rules);

        if (! Schema::hasColumn('site_settings', 'header_brand_title')) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'schema' => 'The database is missing new header columns. On the server run: php artisan migrate --force',
                ]);
        }

        $settings = SiteSetting::current();

        $emptyToNull = static function (?string $v): ?string {
            $v = $v === null ? '' : trim($v);

            return $v === '' ? null : $v;
        };

        $settings->header_top_text = $emptyToNull($data['header_top_text'] ?? null);
        $settings->header_bottom_text = $emptyToNull($data['header_bottom_text'] ?? null);
        $settings->header_brand_title = $emptyToNull($data['header_brand_title'] ?? null);
        $settings->header_brand_subtitle = $emptyToNull($data['header_brand_subtitle'] ?? null);

        if ($request->boolean('remove_header_logo')) {
            if ($settings->header_logo_path && Storage::disk('public')->exists($settings->header_logo_path)) {
                Storage::disk('public')->delete($settings->header_logo_path);
            }
            $settings->header_logo_path = null;
        }

        if ($request->hasFile('header_logo')) {
            $file = $request->file('header_logo');
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
            $filename = 'header-logo-'.Str::lower(Str::random(8)).'.'.$ext;
            $relativePath = 'uploads/'.$filename;
            $file->storeAs('uploads', $filename, 'public');

            if ($settings->header_logo_path && Storage::disk('public')->exists($settings->header_logo_path)) {
                Storage::disk('public')->delete($settings->header_logo_path);
            }

            $settings->header_logo_path = $relativePath;
        }

        if (Schema::hasColumn('site_settings', 'header_logo_size_percent')) {
            $settings->header_logo_size_percent = max(25, min(200, (int) ($data['header_logo_size_percent'] ?? $settings->header_logo_size_percent ?? 100)));
            $settings->header_logo_crop_top = max(0, min(49, (int) ($data['header_logo_crop_top'] ?? 0)));
            $settings->header_logo_crop_right = max(0, min(49, (int) ($data['header_logo_crop_right'] ?? 0)));
            $settings->header_logo_crop_bottom = max(0, min(49, (int) ($data['header_logo_crop_bottom'] ?? 0)));
            $settings->header_logo_crop_left = max(0, min(49, (int) ($data['header_logo_crop_left'] ?? 0)));
        }

        $settings->save();

        app(AuditLogger::class)->log(
            'site.header.updated',
            null,
            'updated header',
            ['fields' => array_keys($data)]
        );

        return redirect()->route('admin.site.header')->with('status', 'Header settings saved.');
    }

    public function editFooter()
    {
        return view('admin.site.footer', [
            'settings' => SiteSetting::current(),
            'mapPageChoices' => Page::query()->orderBy('title')->get(['id', 'slug', 'title']),
        ]);
    }

    public function updateFooter(Request $request)
    {
        if (! Schema::hasColumn('site_settings', 'footer_location_text')) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'schema' => 'The database is missing new footer columns. On the server run: php artisan migrate --force',
                ]);
        }

        $data = $request->validate([
            'footer_top_text' => ['nullable', 'string', 'max:2000'],
            'footer_location_text' => ['nullable', 'string', 'max:5000'],
            'footer_phone_text' => ['nullable', 'string', 'max:2000'],
            'footer_email_text' => ['nullable', 'string', 'max:2000'],
            'footer_map_page_slug' => ['nullable', 'string', 'max:255', Rule::exists('pages', 'slug')],
        ]);

        $emptyToNull = static function (?string $v): ?string {
            $v = $v === null ? '' : trim($v);

            return $v === '' ? null : $v;
        };

        $settings = SiteSetting::current();
        $settings->fill([
            'footer_top_text' => $emptyToNull($data['footer_top_text'] ?? null),
            'footer_location_text' => $emptyToNull($data['footer_location_text'] ?? null),
            'footer_phone_text' => $emptyToNull($data['footer_phone_text'] ?? null),
            'footer_email_text' => $emptyToNull($data['footer_email_text'] ?? null),
            'footer_map_page_slug' => $emptyToNull($data['footer_map_page_slug'] ?? null),
        ])->save();

        app(AuditLogger::class)->log(
            'site.footer.updated',
            null,
            'updated footer',
            ['fields' => array_keys($data)]
        );

        return redirect()->route('admin.site.footer')->with('status', 'Footer settings saved.');
    }

    public function editLawyers()
    {
        return view('admin.site.lawyers', [
            'settings' => SiteSetting::current(),
            'members' => Schema::hasTable('site_lawyers')
                ? SiteLawyer::query()->orderBy('sort_order')->get()
                : collect(),
            'pageChoices' => Page::query()->orderBy('title')->get(['id', 'slug', 'title']),
            'lawyersTableReady' => Schema::hasTable('site_lawyers'),
            'lawyersSlugColumnReady' => Schema::hasColumn('site_settings', 'lawyers_page_slug'),
        ]);
    }

    public function updateLawyers(Request $request)
    {
        if (! Schema::hasTable('site_lawyers')) {
            return redirect()->back()
                ->withErrors(['schema' => 'Run php artisan migrate --force to enable Our lawyers.']);
        }

        if (! Schema::hasColumn('site_settings', 'lawyers_page_slug')) {
            return redirect()->back()
                ->withErrors(['schema' => 'Run php artisan migrate --force (missing lawyers_page_slug on site_settings).']);
        }

        if (! $request->has('members')) {
            return redirect()->route('admin.site.lawyers')
                ->withErrors(['lawyers' => 'No team rows were submitted. Use "Add person" and try again.']);
        }

        $data = $request->validate([
            'lawyers_page_slug' => ['nullable', 'string', 'max:255', Rule::exists('pages', 'slug')],
            'members' => ['required', 'array'],
            'members.*.id' => ['nullable', 'integer', Rule::exists('site_lawyers', 'id')],
            'members.*.name' => ['nullable', 'string', 'max:255'],
            'members.*.position' => ['nullable', 'string', 'max:255'],
            'members.*.body_text' => ['nullable', 'string', 'max:8000'],
            'members.*.photo' => ['nullable', 'file', 'max:12288', 'mimes:jpg,jpeg,png,gif,webp,svg'],
        ]);

        $members = $data['members'];

        if ($members === []) {
            return redirect()->route('admin.site.lawyers')
                ->withErrors(['lawyers' => 'Add at least one person row before saving (use "Add person").']);
        }

        $emptyToNull = static function (?string $v): ?string {
            $v = $v === null ? '' : trim($v);

            return $v === '' ? null : $v;
        };

        DB::transaction(function () use ($request, $members, $emptyToNull, $data): void {
            $settings = SiteSetting::current();
            $settings->lawyers_page_slug = $emptyToNull($data['lawyers_page_slug'] ?? null);
            $settings->save();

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
                    $member = SiteLawyer::query()->whereKey($id)->first();
                    if ($member) {
                        $member->delete();
                    }

                    continue;
                }

                if ($remove) {
                    continue;
                }

                if ($id) {
                    $member = SiteLawyer::query()->whereKey($id)->firstOrFail();
                    $member->sort_order = $sort++;
                    $member->name = $name === '' ? null : $name;
                    $member->position = $position === '' ? null : $position;
                    $member->body_text = $text === '' ? null : $text;
                    if ($file) {
                        $member->deletePhotoIfPresent();
                        $member->photo_path = $this->storeSiteLawyerPhoto($file);
                    }
                    $member->save();
                    $keptIds[] = (int) $member->id;

                    continue;
                }

                if ($text === '' && ! $file) {
                    continue;
                }

                $path = $file ? $this->storeSiteLawyerPhoto($file) : null;
                $created = SiteLawyer::query()->create([
                    'sort_order' => $sort++,
                    'name' => $name === '' ? null : $name,
                    'position' => $position === '' ? null : $position,
                    'photo_path' => $path,
                    'body_text' => $text === '' ? null : $text,
                ]);
                $keptIds[] = (int) $created->id;
            }

            $orphanQuery = SiteLawyer::query();
            if ($keptIds !== []) {
                $orphanQuery->whereNotIn('id', $keptIds);
            }
            foreach ($orphanQuery->get() as $orphan) {
                $orphan->delete();
            }
        });

        return redirect()->route('admin.site.lawyers')->with('status', 'Our lawyers saved.');
    }

    private function storeSiteLawyerPhoto(\Illuminate\Http\UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        if ($ext === '') {
            $ext = 'jpg';
        }

        $filename = 'sitelawyer-'.Str::lower(Str::random(10)).'.'.$ext;
        $file->storeAs('uploads', $filename, 'public');

        return 'uploads/'.$filename;
    }
}
