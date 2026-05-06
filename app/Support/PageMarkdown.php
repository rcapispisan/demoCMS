<?php

namespace App\Support;

/**
 * Lightweight Markdown-like renderer for page blocks (not raw HTML).
 * Supports paragraphs (blank line), line breaks (single newline), **bold**, *italic* / _italic_,
 * [label](url) links, and "- " bullet lists. Output is sanitized via LimitedHtml.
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
            if (self::isBulletBlock($block)) {
                $html .= self::renderBulletList($block);
            } else {
                $html .= self::renderParagraph($block);
            }
        }

        return LimitedHtml::sanitize($html);
    }

    private static function isBulletBlock(string $block): bool
    {
        $lines = preg_split("/\n/", $block) ?: [];
        $nonEmpty = array_values(array_filter(array_map('trim', $lines), static fn (string $l): bool => $l !== ''));
        if ($nonEmpty === []) {
            return false;
        }
        foreach ($nonEmpty as $line) {
            if (! str_starts_with($line, '- ')) {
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
            if (str_starts_with($line, '- ')) {
                $inner = self::inlineMarkdown(substr($line, 2));
                $html .= '<li>'.$inner.'</li>';
            }
        }
        $html .= '</ul>';

        return $html;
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

        $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $text = self::applyEmStrong($text);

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
}

