<?php

namespace App\Support;

final class LimitedHtml
{
    /**
     * Allow a small subset of HTML for CMS-managed snippets (footer, etc.).
     * Strips all attributes except a safe href on <a>.
     */
    public static function sanitize(string $html): string
    {
        // Normalize newlines to <br> before stripping tags so plain-text line breaks survive.
        $html = str_replace(["\r\n", "\r", "\n"], '<br>', $html);

        $allowed = '<a><br><p><strong><em><ul><ol><li><span>';
        $html = strip_tags($html, $allowed);

        // Strip attributes from all tags except anchors (we'll rebuild anchors below).
        $html = preg_replace('/<(\/?)(br|p|strong|em|ul|ol|li|span)([^>]*)>/i', '<$1$2>', $html) ?? $html;

        // Rebuild anchors with only a safe href.
        $html = preg_replace_callback(
            '/<a\b([^>]*)>(.*?)<\/a>/is',
            static function (array $m): string {
                $attrs = $m[1] ?? '';
                $inner = $m[2] ?? '';

                if (! preg_match('/href\s*=\s*(\"|\')(.*?)\1/i', $attrs, $hm)) {
                    return $inner;
                }

                $href = trim((string) ($hm[2] ?? ''));
                if ($href === '') {
                    return $inner;
                }

                $lower = strtolower($href);
                if (str_starts_with($lower, 'javascript:') || str_starts_with($lower, 'data:')) {
                    return $inner;
                }

                return '<a href="'.e($href).'">'.$inner.'</a>';
            },
            $html
        ) ?? $html;

        return $html;
    }
}
