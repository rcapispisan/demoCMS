<?php

namespace App\Support;

/**
 * Lightweight Markdown-like renderer for page blocks (not raw HTML).
 * Supports paragraphs (blank line), line breaks (single newline), **bold**, *italic* / _italic_,
 * [label](url) links, headings (#/##/###), horizontal rules (---, ***, ___), blockquotes (> ),
 * inline code (`code`), and lists ("- " / "* " / "+ " / "1. "). Output is sanitized (safe tags only).
 */
final class PageMarkdown
{
    public static function toHtml(string $source): string
    {
        $source = str_replace(["\r\n", "\r"], "\n", $source);
        $source = str_replace(['[[br]]'], ["\n"], $source);
        $source = preg_replace('/\[\[p\]\]/i', "\n\n", $source) ?? $source;
        $source = preg_replace('/\[\[\/p\]\]/i', "\n\n", $source) ?? $source;

        $blocks = preg_split('/\n{2,}/', trim($source)) ?: [];
        $html = '';
        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }

            if (self::isHorizontalRule($block)) {
                $html .= '<hr>';
                continue;
            }

            if ($h = self::renderHeading($block)) {
                $html .= $h;
                continue;
            }

            if (self::isBlockquoteBlock($block)) {
                $html .= self::renderBlockquote($block);
                continue;
            }

            if (self::isBulletBlock($block)) {
                $html .= self::renderBulletList($block);
            } elseif (self::isOrderedListBlock($block)) {
                $html .= self::renderOrderedList($block);
            } else {
                $html .= self::renderParagraph($block);
            }
        }

        return self::sanitize($html);
    }

    private static function isHorizontalRule(string $block): bool
    {
        if (str_contains($block, "\n")) {
            return false;
        }

        $s = trim($block);
        return $s === '---' || $s === '***' || $s === '___';
    }

    private static function renderHeading(string $block): ?string
    {
        if (! preg_match('/^(#{1,3})\s+(.+)$/', $block, $m)) {
            return null;
        }

        // Only treat as heading if it's a single-line block.
        if (str_contains($block, "\n")) {
            return null;
        }

        $level = strlen($m[1]);
        $text = trim((string) $m[2]);
        if ($text === '') {
            return null;
        }

        $tag = $level === 1 ? 'h1' : ($level === 2 ? 'h2' : 'h3');

        return '<'.$tag.'>'.self::inlineMarkdown($text).'</'.$tag.'>';
    }

    private static function isBulletBlock(string $block): bool
    {
        $lines = preg_split("/\n/", $block) ?: [];
        $nonEmpty = array_values(array_filter(array_map('trim', $lines), static fn (string $l): bool => $l !== ''));
        if ($nonEmpty === []) {
            return false;
        }
        foreach ($nonEmpty as $line) {
            if (! (str_starts_with($line, '- ') || str_starts_with($line, '* ') || str_starts_with($line, '+ '))) {
                return false;
            }
        }

        return true;
    }

    private static function isBlockquoteBlock(string $block): bool
    {
        $lines = preg_split("/\n/", $block) ?: [];
        $nonEmpty = array_values(array_filter(array_map('trim', $lines), static fn (string $l): bool => $l !== ''));
        if ($nonEmpty === []) {
            return false;
        }
        foreach ($nonEmpty as $line) {
            if (! str_starts_with($line, '> ')) {
                return false;
            }
        }

        return true;
    }

    private static function isOrderedListBlock(string $block): bool
    {
        $lines = preg_split("/\n/", $block) ?: [];
        $nonEmpty = array_values(array_filter(array_map('trim', $lines), static fn (string $l): bool => $l !== ''));
        if ($nonEmpty === []) {
            return false;
        }
        foreach ($nonEmpty as $line) {
            if (! preg_match('/^\d+\.\s+/', $line)) {
                return false;
            }
        }

        return true;
    }

    private static function renderBulletList(string $block): string
    {
        $lines = preg_split("/\n/", $block) ?: [];
        $html = '<ul>';
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            foreach (['- ', '* ', '+ '] as $prefix) {
                if (str_starts_with($line, $prefix)) {
                    $inner = self::inlineMarkdown(substr($line, 2));
                    $html .= '<li>'.$inner.'</li>';
                    break;
                }
            }
        }
        $html .= '</ul>';

        return $html;
    }

    private static function renderOrderedList(string $block): string
    {
        $lines = preg_split("/\n/", $block) ?: [];
        $html = '<ol>';
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (preg_match('/^\d+\.\s+(.+)$/', $line, $m)) {
                $inner = self::inlineMarkdown($m[1]);
                $html .= '<li>'.$inner.'</li>';
            }
        }
        $html .= '</ol>';

        return $html;
    }

    private static function renderBlockquote(string $block): string
    {
        $lines = preg_split("/\n/", $block) ?: [];
        $inner = '';
        $first = true;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (str_starts_with($line, '> ')) {
                $content = substr($line, 2);
                if (! $first) {
                    $inner .= '<br>';
                }
                $inner .= self::inlineMarkdown($content);
                $first = false;
            }
        }

        return '<blockquote><p>'.$inner.'</p></blockquote>';
    }

    private static function renderParagraph(string $block): string
    {
        $parts = preg_split("/\n/", $block) ?: [];
        $inner = '';
        foreach ($parts as $i => $part) {
            if ($i > 0) {
                $inner .= '<br>';
            }
            $inner .= self::inlineMarkdown($part);
        }

        return '<p>'.$inner.'</p>';
    }

    private static function inlineMarkdown(string $text): string
    {
        // Extract links first (so we can apply emphasis inside labels later).
        $links = [];
        $text = preg_replace_callback(
            '/\[([^\]\n]{1,500})\]\(([^\s)"\']{1,2000})\)/u',
            static function (array $m) use (&$links): string {
                $href = trim($m[2]);
                if ($href === '' || ! self::safeHref($href)) {
                    return $m[0];
                }
                $id = count($links);
                $links[] = ['href' => $href, 'label' => $m[1]];

                return '{{{PL'.$id.'}}}';
            },
            $text
        ) ?? $text;

        // Inline code segments
        $codes = [];
        $text = preg_replace_callback(
            '/`([^`\n]{1,2000})`/u',
            static function (array $m) use (&$codes): string {
                $id = count($codes);
                $codes[] = $m[1];

                return '{{{PC'.$id.'}}}';
            },
            $text
        ) ?? $text;

        $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $text = self::applyEmStrong($text);

        for ($i = count($codes) - 1; $i >= 0; $i--) {
            $codeEscaped = htmlspecialchars($codes[$i], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $text = str_replace('{{{PC'.$i.'}}}', '<code>'.$codeEscaped.'</code>', $text);
        }

        for ($i = count($links) - 1; $i >= 0; $i--) {
            $link = $links[$i];
            $labelEscaped = htmlspecialchars($link['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $labelHtml = self::applyEmStrong($labelEscaped);
            $replacement = '<a href="'.e($link['href']).'">'.$labelHtml.'</a>';
            $text = str_replace('{{{PL'.$i.'}}}', $replacement, $text);
        }

        return $text;
    }

    private static function applyEmStrong(string $escapedText): string
    {
        $text = preg_replace_callback(
            '/\*\*(.+?)\*\*/s',
            static fn (array $m): string => '<strong>'.$m[1].'</strong>',
            $escapedText
        ) ?? $escapedText;

        $text = preg_replace_callback(
            '/(?<!\*)\*(?!\*)([^*]+?)(?<!\*)\*(?!\*)/s',
            static fn (array $m): string => '<em>'.$m[1].'</em>',
            $text
        ) ?? $text;

        return preg_replace_callback(
            '/_([^_\n]+?)_/s',
            static fn (array $m): string => '<em>'.$m[1].'</em>',
            $text
        ) ?? $text;
    }

    private static function safeHref(string $href): bool
    {
        $lower = strtolower($href);
        if (str_starts_with($lower, 'javascript:') || str_starts_with($lower, 'data:')) {
            return false;
        }

        return true;
    }

    private static function sanitize(string $html): string
    {
        // No newline normalization needed; we generate explicit tags.
        $allowed = '<a><br><p><strong><em><ul><ol><li><span><h1><h2><h3><hr><blockquote><code>';
        $html = strip_tags($html, $allowed);

        // Strip attributes from all tags except anchors (we rebuild anchors).
        $html = preg_replace('/<(\/?)(br|p|strong|em|ul|ol|li|span|h1|h2|h3|hr|blockquote|code)([^>]*)>/i', '<$1$2>', $html) ?? $html;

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

