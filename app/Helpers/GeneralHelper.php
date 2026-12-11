<?php

if (! function_exists('randomColor')) {
    function randomColor()
    {
        $colors = explode(', ', 'red, orange, amber, yellow, lime, green, emerald, teal, cyan, sky, blue, indigo, violet, purple, fuchsia, pink, rose, auto');

        return $colors[rand(0, count($colors) - 1)];
    }
}

if (! function_exists('generate_slug')) {
    function generate_slug($string, $model)
    {
        $slug = str($string)->slug();
        $count = $model::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-'.($count + 1);
        }

        return $slug;
    }
}

if (! function_exists('format_currency')) {
    function format_currency($amount, $currency = 'USD', $locale = 'en_US')
    {
        $fmt = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);

        return $fmt->formatCurrency($amount, $currency);
    }
}

if (! function_exists('ratingStar')) {
    function ratingStar($rating, $max = 5)
    {
        $full = floor($rating);
        $half = ($rating - $full >= 0.5) ? 1 : 0;
        $empty = $max - ($full + $half);

        return compact('full', 'half', 'empty');
    }
}

if (! function_exists('word_to_colors')) {
    function word_to_colors($text)
    {
        $words = explode(' ', $text);
        $result = [];

        foreach ($words as $word) {
            $result[] = [
                'text' => $word,
                'color' => 'text-'.randomColor().'-500',
            ];
        }

        return $result;
    }
}

if (! function_exists('initials')) {
    function initials($name)
    {
        $words = explode(' ', $name);
        $result = '';

        foreach ($words as $word) {
            $result .= $word[0];
        }

        return $result;
    }
}
