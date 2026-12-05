<?php
date_default_timezone_set('Africa/Cairo');

function e($value)
{
    return htmlspecialchars((string) $value);
}

function redirect($url)
{
    header("Location: $url");
    exit;
}

function post($name)
{
    return $_POST[$name] ?? '';
}

function query($name)
{
    return trim($_GET[$name] ?? '');
}

function positive_int($value)
{
    return ctype_digit((string) $value) ? (int) $value : 0;
}

function image_src($path, $base)
{
    if (!$path) return $base . 'assets/images/default.svg';
    return str_starts_with($path, 'http') ? $path : $base . $path;
}

function trip_image($path, $base, $class)
{
    return '<img class="' . $class . '" alt="Trip" src="' . e(image_src($path, $base)) . '">';
}

function badge($text)
{
    $colors = ['Upcoming' => 'primary', 'Ongoing' => 'warning', 'Completed' => 'secondary',
               'confirmed' => 'success', 'unpaid' => 'danger', 'paid' => 'success'];
    return '<span class="badge text-bg-' . ($colors[$text] ?? 'dark') . '">' . e($text) . '</span>';
}