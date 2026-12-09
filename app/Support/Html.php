<?php

namespace App\Support;

use Illuminate\Support\Str;

final class Html
{
    public static function clean(?string $value): string
    {
        $value = trim($value ?? '');

        if ($value === '') {
            return '';
        }

        if (! str_contains($value, '<')) {
            return collect(preg_split("/\n\s*\n/", $value) ?: [])
                ->map(fn (string $paragraph) => '<p>'.e(trim($paragraph)).'</p>')
                ->implode('');
        }

        $stripped = preg_replace('#<(script|style|iframe|object|embed|form)\b[^>]*>.*?</\1>#is', '', $value) ?? $value;
        $clean = strip_tags($stripped, '<p><br><strong><b><em><i><ul><ol><li><a><h2><h3><h4><blockquote><details><summary>');
        $clean = preg_replace('/\s+on\w+\s*=\s*("|\').*?\1/i', '', $clean) ?? $clean;
        $clean = preg_replace('/href\s*=\s*("|\')\s*javascript:[^"\']*\1/i', 'href=$1#$1', $clean) ?? $clean;

        return $clean;
    }

    public static function plain(?string $html, int $limit = 160): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($html ?? '')) ?? ''), $limit);
    }
}
