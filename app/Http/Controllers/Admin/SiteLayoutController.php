<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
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
        ]);
    }

    public function updateFooter(Request $request)
    {
        $data = $request->validate([
            'footer_column_1' => ['nullable', 'string', 'max:20000'],
            'footer_column_2' => ['nullable', 'string', 'max:20000'],
            'footer_column_3' => ['nullable', 'string', 'max:20000'],
            'footer_column_layout' => ['required', 'string', 'in:all,1,2,3'],
            'footer_alignment' => ['required', 'string', 'in:left,center,right'],
        ]);

        $settings = SiteSetting::current();
        $settings->fill([
            'footer_column_1' => $data['footer_column_1'] ?? null,
            'footer_column_2' => $data['footer_column_2'] ?? null,
            'footer_column_3' => $data['footer_column_3'] ?? null,
            'footer_column_layout' => $data['footer_column_layout'],
            'footer_alignment' => $data['footer_alignment'],
        ])->save();

        return redirect()->route('admin.site.footer')->with('status', 'Footer settings saved.');
    }
}
