<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * پاک‌سازی HTML ویرایشگر (جلوگیری از XSS و حذف لینک‌های localhost/loopback که باعث
 * نمایش پنجره مجوز "access other apps and services" در مرورگر می‌شوند).
 */
class HtmlSanitizer
{
    /**
     * تگ‌های مجاز در محتوای ویرایشگر.
     *
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'strong', 'b', 'em', 'i', 'u', 's', 'del', 'ins', 'mark', 'small', 'sub', 'sup',
        'ul', 'ol', 'li',
        'blockquote', 'pre', 'code',
        'a', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
        'div', 'span',
    ];

    /**
     * صفات مجاز برای هر تگ.
     *
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_ATTRIBUTES = [
        '*' => ['dir', 'lang', 'title'],
        'a' => ['href', 'target', 'rel', 'title'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'td' => ['colspan', 'rowspan'],
        'ol' => ['start', 'type'],
        'p' => ['style'],
        'span' => ['style'],
        'div' => ['style'],
        'h1' => ['style'],
        'h2' => ['style'],
        'h3' => ['style'],
        'h4' => ['style'],
        'table' => ['style'],
        'td_extra' => [],
    ];

    /**
     * پاک‌سازی HTML و تبدیل امن لینک‌های محلی (/uploads) به مسیر نسبی.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // ابتدا URLهای لوکال‌هاست مربوط به آپلودها را به مسیر نسبی تبدیل می‌کنیم
        $html = self::normalizeLocalUploadUrls($html);

        $previousState = libxml_use_internal_errors(true);

        $doc = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__sanitizer_root__">'.$html.'</div></body></html>';

        $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $root = $doc->getElementById('__sanitizer_root__');
        if (! $root) {
            return e(strip_tags($html));
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $doc->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * تبدیل URLهای localhost / 127.0.0.1 / [::1] که به /uploads/ اشاره دارند به مسیر نسبی /uploads/
     */
    public static function normalizeLocalUploadUrls(string $content): string
    {
        return (string) preg_replace(
            '#https?://(?:localhost|127\.0\.0\.1|0\.0\.0\.0|\[::1\])(?::\d+)?(/uploads/[^\s"\'<>)]+)#i',
            '$1',
            $content
        );
    }

    /**
     * بررسی اینکه آیا URL به شبکه محلی یا loopback اشاره دارد یا خیر.
     */
    public static function isLoopbackOrPrivateUrl(string $url): bool
    {
        $parsed = parse_url($url);
        if (! is_array($parsed) || empty($parsed['host'])) {
            return false;
        }

        $host = strtolower(trim($parsed['host'], '[]'));

        if (in_array($host, ['localhost', '127.0.0.1', '0.0.0.0', '::1'], true) || str_ends_with($host, '.local')) {
            return true;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $isPublic = filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            );

            return $isPublic === false;
        }

        return false;
    }

    private static function sanitizeNode(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);

                continue;
            }

            if ($node->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }

            /** @var DOMElement $node */
            $tag = strtolower($node->tagName);

            // حذف کامل تگ‌های خطرناک همراه با محتوا
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'applet', 'form', 'input', 'button', 'textarea', 'select', 'meta', 'link', 'base', 'svg', 'math'], true)) {
                $parent->removeChild($node);

                continue;
            }

            // اگر تگ مجاز نیست، فرزندانش را پاک‌سازی کرده و جایگزین خود تگ می‌کنیم
            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                self::sanitizeNode($node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);

                continue;
            }

            self::sanitizeAttributes($node, $tag);
            self::sanitizeNode($node);
        }
    }

    private static function sanitizeAttributes(DOMElement $node, string $tag): void
    {
        $allowed = array_merge(
            self::ALLOWED_ATTRIBUTES['*'] ?? [],
            self::ALLOWED_ATTRIBUTES[$tag] ?? []
        );

        $attrs = [];
        foreach ($node->attributes as $attr) {
            $attrs[] = $attr->name;
        }

        foreach ($attrs as $attrName) {
            $lower = strtolower($attrName);

            if (str_starts_with($lower, 'on') || ! in_array($lower, $allowed, true)) {
                $node->removeAttribute($attrName);

                continue;
            }

            $value = trim($node->getAttribute($attrName));

            if ($lower === 'href' || $lower === 'src') {
                $safeUrl = self::sanitizeUrl($value, $lower === 'src');
                if ($safeUrl === null) {
                    $node->removeAttribute($attrName);
                } else {
                    $node->setAttribute($attrName, $safeUrl);
                }

                continue;
            }

            if ($lower === 'style') {
                $safeStyle = self::sanitizeStyle($value);
                if ($safeStyle === '') {
                    $node->removeAttribute($attrName);
                } else {
                    $node->setAttribute($attrName, $safeStyle);
                }

                continue;
            }

            if ($lower === 'target') {
                if (! in_array($value, ['_blank', '_self'], true)) {
                    $node->removeAttribute($attrName);
                }
            }
        }

        if ($tag === 'a' && $node->getAttribute('target') === '_blank') {
            $node->setAttribute('rel', 'noopener noreferrer nofollow');
        }

        if ($tag === 'img' && ! $node->hasAttribute('loading')) {
            $node->setAttribute('loading', 'lazy');
        }
    }

    private static function sanitizeUrl(string $url, bool $isMediaSource): ?string
    {
        if ($url === '') {
            return null;
        }

        // حذف کاراکترهای کنترلی و فاصله‌های مخفی که برای دور زدن فیلتر پروتکل استفاده می‌شوند
        $normalized = preg_replace('/[\x00-\x20\x7f]+/', '', $url) ?? '';

        // اجازه مسیرهای نسبی امن (به جز // که protocol-relative است)
        if (str_starts_with($normalized, '/') && ! str_starts_with($normalized, '//')) {
            return $url;
        }

        if (! $isMediaSource && str_starts_with($normalized, '#')) {
            return $url;
        }

        $parsed = parse_url($normalized);
        if (! is_array($parsed) || empty($parsed['scheme'])) {
            return null;
        }

        $scheme = strtolower($parsed['scheme']);
        $allowedSchemes = $isMediaSource ? ['http', 'https'] : ['http', 'https', 'mailto', 'tel'];

        if (! in_array($scheme, $allowedSchemes, true)) {
            return null;
        }

        // جلوگیری از بارگذاری منابع از localhost / 127.0.0.1 / شبکه محلی
        if (in_array($scheme, ['http', 'https'], true) && self::isLoopbackOrPrivateUrl($normalized)) {
            $path = $parsed['path'] ?? '';
            if (str_starts_with($path, '/uploads/')) {
                return $path;
            }

            return null;
        }

        return $url;
    }

    private static function sanitizeStyle(string $style): string
    {
        $allowedProperties = ['text-align', 'direction'];
        $safeDeclarations = [];

        foreach (explode(';', $style) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }

            [$prop, $val] = array_map('trim', explode(':', $declaration, 2));
            $prop = strtolower($prop);
            $val = strtolower($val);

            if (! in_array($prop, $allowedProperties, true)) {
                continue;
            }

            if ($prop === 'text-align' && in_array($val, ['right', 'left', 'center', 'justify'], true)) {
                $safeDeclarations[] = "{$prop}: {$val}";
            } elseif ($prop === 'direction' && in_array($val, ['rtl', 'ltr'], true)) {
                $safeDeclarations[] = "{$prop}: {$val}";
            }
        }

        return implode('; ', $safeDeclarations);
    }
}
