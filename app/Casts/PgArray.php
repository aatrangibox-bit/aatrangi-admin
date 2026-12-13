<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;

class PgArray implements CastsAttributes
{
    /**
     * @param  array<string, mixed>  $attributes
     * @return list<string>
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_map('strval', $value));
        }

        $raw = trim((string) $value);
        if ($raw === '{}' || $raw === '') {
            return [];
        }

        if (str_starts_with($raw, '{') && str_ends_with($raw, '}')) {
            $raw = substr($raw, 1, -1);
        }

        if ($raw === '') {
            return [];
        }

        $parsed = str_getcsv($raw);

        return array_values(array_filter(array_map(
            static fn (string $item): string => trim($item, " \t\n\r\0\x0B\""),
            $parsed
        ), static fn (string $item): bool => $item !== ''));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): Expression
    {
        $items = is_array($value)
            ? $value
            : preg_split('/\r\n|\r|\n|,/', (string) $value);

        $items = array_values(array_filter(array_map(
            static fn (mixed $item): string => trim((string) $item),
            $items ?: []
        ), static fn (string $item): bool => $item !== ''));

        if ($items === []) {
            return DB::raw('ARRAY[]::text[]');
        }

        $escaped = array_map(static function (string $item): string {
            return "'".str_replace("'", "''", $item)."'";
        }, $items);

        return DB::raw('ARRAY['.implode(',', $escaped).']::text[]');
    }
}
