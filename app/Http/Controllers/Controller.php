<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    public const PER_PAGE_OPTIONS = [5, 10, 25, 50, 100];

    protected function resolvePerPage(Request $request, int $default = 10, string $param = 'per_page'): int
    {
        $requested = (int) $request->input($param, $default);

        return in_array($requested, self::PER_PAGE_OPTIONS, true) ? $requested : $default;
    }
}
