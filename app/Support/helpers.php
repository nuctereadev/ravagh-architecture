<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('fa_number')) {
    function fa_number(int|string $number): string
    {
        return strtr((string) $number, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
    }
}

if (! function_exists('en_num')) {
    /**
     * Convert Persian / Arabic digits to English digits.
     */
    function en_num(?string $value): string
    {
        return strtr((string) $value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}

if (! function_exists('hl_em')) {
    /**
     * Turn **highlighted** parts of a heading into the theme's <em> highlight.
     */
    function hl_em(?string $text): string
    {
        $safe = e((string) $text);

        return preg_replace('/\*\*(.+?)\*\*/u', '<em>$1</em>', $safe);
    }
}

if (! function_exists('hero_title')) {
    /**
     * Hero title: **highlighted** part gets the hand-drawn underline SVG.
     */
    function hero_title(?string $text): string
    {
        $safe = e((string) $text);
        $svg = '<svg viewBox="0 0 120 10" preserveAspectRatio="none"><path d="M2 7 Q 32 1 62 6 T 118 5" fill="none" stroke="#f27a12" stroke-width="3" stroke-linecap="round"/></svg>';

        return preg_replace('/\*\*(.+?)\*\*/u', '<span class="u">$1'.$svg.'</span>', $safe);
    }
}

if (! function_exists('image_url')) {
    function image_url(?string $file, string $fallback = 'hero.jpg'): string
    {
        $file = $file ?: $fallback;
        if (str_starts_with($file, 'http') || str_starts_with($file, '/')) {
            return $file;
        }

        return asset('images/'.$file);
    }
}
