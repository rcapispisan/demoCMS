<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * @return list<array{path: string, url: string, basename: string}>
     */
    public static function recentItems(int $limit = 60): array
    {
        $disk = Storage::disk('public');
        $dir = 'uploads';

        if (! is_dir(storage_path('app/public/'.$dir))) {
            return [];
        }

        $files = $disk->files($dir);
        usort($files, static fn (string $a, string $b): int => $disk->lastModified($b) <=> $disk->lastModified($a));

        return collect($files)
            ->take($limit)
            ->map(static function (string $path) use ($disk): array {
                return [
                    'path' => $path,
                    'url' => $disk->url($path),
                    'basename' => basename($path),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<string>
     */
    public static function recentPublicUrls(int $limit = 50): array
    {
        return collect(self::recentItems($limit))
            ->pluck('url')
            ->values()
            ->all();
    }

    public function index()
    {
        return view('admin.media.index', [
            'items' => self::recentItems(80),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:12288', 'mimes:jpg,jpeg,png,gif,webp,svg'],
            'optional_basename' => ['nullable', 'string', 'max:120'],
        ]);

        $disk = Storage::disk('public');
        $file = $request->file('file');

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        if ($ext === '') {
            $ext = 'bin';
        }

        $fromOptional = trim((string) $request->input('optional_basename', ''));
        $fromOriginal = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $baseStem = Str::slug($fromOptional !== '' ? $fromOptional : $fromOriginal);
        if ($baseStem === '') {
            $baseStem = Str::lower(Str::random(10));
        }

        $candidateStem = $baseStem;
        $filename = $candidateStem.'.'.$ext;
        $relativePath = 'uploads/'.$filename;

        $guard = 0;
        while ($disk->exists($relativePath)) {
            $candidateStem = $baseStem.'-'.Str::lower(Str::random(6));
            $filename = $candidateStem.'.'.$ext;
            $relativePath = 'uploads/'.$filename;
            $guard++;
            if ($guard > 40) {
                $filename = Str::lower(Str::random(16)).'.'.$ext;
                $relativePath = 'uploads/'.$filename;
                break;
            }
        }

        $file->storeAs('uploads', $filename, 'public');
        $url = $disk->url($relativePath);

        return redirect()
            ->route('admin.media.index')
            ->with('status', 'Uploaded successfully as '.$filename.'. Copy the URL below into an image block.')
            ->with('uploaded_url', $url);
    }

    public function destroy(Request $request)
    {
        $data = $request->validate([
            'path' => ['required', 'string', 'max:500'],
        ]);

        $path = str_replace('\\', '/', $data['path']);
        if (str_contains($path, '..') || ! str_starts_with($path, 'uploads/')) {
            abort(400, 'Invalid path');
        }

        $uploadsRoot = realpath(storage_path('app/public/uploads'));
        $targetFull = storage_path('app/public/'.$path);
        $targetReal = realpath($targetFull);

        if ($uploadsRoot === false || $targetReal === false || ! str_starts_with($targetReal, $uploadsRoot.DIRECTORY_SEPARATOR)) {
            abort(400, 'Invalid path');
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            return redirect()->route('admin.media.index')->with('status', 'File not found (already deleted?).');
        }

        $disk->delete($path);

        return redirect()->route('admin.media.index')->with('status', 'File deleted.');
    }
}
