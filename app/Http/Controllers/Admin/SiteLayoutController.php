<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteLayoutController extends Controller
{
    public function editHeader()
    {
        return view('admin.site.header', [
            'settings' => SiteSetting::current(),
        ]);
    }

    public function updateHeader(Request $request)
    {
        $data = $request->validate([
            'header_top_text' => ['nullable', 'string', 'max:5000'],
            'header_bottom_text' => ['nullable', 'string', 'max:5000'],
            'header_brand_title' => ['nullable', 'string', 'max:255'],
            'header_brand_subtitle' => ['nullable', 'string', 'max:500'],
            'header_logo' => ['nullable', 'file', 'max:4096', 'mimes:jpg,jpeg,png,gif,webp,svg'],
            'remove_header_logo' => ['nullable', 'boolean'],
        ]);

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

        $settings->save();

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
            'footer_location_text' => $emptyToNull($data['footer_location_text'] ?? null),
            'footer_phone_text' => $emptyToNull($data['footer_phone_text'] ?? null),
            'footer_email_text' => $emptyToNull($data['footer_email_text'] ?? null),
            'footer_map_page_slug' => $emptyToNull($data['footer_map_page_slug'] ?? null),
        ])->save();

        return redirect()->route('admin.site.footer')->with('status', 'Footer settings saved.');
    }
}
