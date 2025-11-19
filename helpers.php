<?php

/*
 * This file is part of the Zion PHP Framework.
 *
 * (c) Georgijs Kļaviņš <georgijs.klavins@gmail.com
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

if (!function_exists('env')) {
    function env(string $name, mixed $default = null): mixed
    {
        return false === ($env = getenv($name)) ? $default : $env;
    }
}

if (!function_exists('path')) {
    function path(string $path): string
    {
        $path = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $path);

        return file_exists($path) && str_contains($path, '..') ? realpath($path) : $path;
    }
}

if (!function_exists('snake')) {
    function snake(string $value): string
    {
        return preg_replace_callback('/[A-Z]/', fn (array $m): string => '_' . strtolower($m[0]), lcfirst($value));
    }
}

if (!function_exists('camel')) {
    function camel(string $value): string
    {
        return preg_replace_callback('/_([a-z])/', fn (array $m): string => strtoupper($m[1]), strtolower($value));
    }
}