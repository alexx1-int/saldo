<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

final class BudgetMonth
{
    public static function selected(Request $request): CarbonImmutable
    {
        $value = $request->query('month');
        if (is_string($value) && preg_match('/^(19|20)\d{2}-(0[1-9]|1[012])$/D', $value)) {
            return CarbonImmutable::createFromFormat('!Y-m', $value);
        }

        return CarbonImmutable::now()->startOfMonth();
    }
}
