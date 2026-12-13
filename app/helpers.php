<?php

function office_inr(int|float|string|null $amount): string
{
    return '₹'.number_format((int) $amount, 0, '.', ',');
}

function office_lines(?array $items): string
{
    return implode("\n", $items ?? []);
}

function office_nav_active(string $prefix): bool
{
    if ($prefix === 'dashboard') {
        return request()->routeIs('dashboard');
    }

    return request()->routeIs($prefix) || request()->routeIs($prefix.'.*');
}
