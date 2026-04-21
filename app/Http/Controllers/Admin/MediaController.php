<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * @return list<string>
     */
    public static function recentPublicUrls(int $limit = 50): array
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
            ->map(static fn (string $path): string => $disk->url($path))
            ->values()
            ->all();
    }

    public function index()
    {
        $urls = self::recentPublicUrls(60);

        return view('admin.media.index', [
            'urls' => $urls,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:12288', 'mimes:jpg,jpeg,png,gif,webp,svg'],
        ]);

        $path = $request->file('file')->store('uploads', 'public');
        $url = Storage::disk('public')->url($path);

        return redirect()
            ->route('admin.media.index')
            ->with('status', 'Uploaded successfully. Copy the URL below into an image block.')
            ->with('uploaded_url', $url);
    }
}
