<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ListQuery
{
    public static function sort(
        Builder $query,
        Request $request,
        array $allowed,
        string $default = 'created_at',
        string $defaultDir = 'desc',
    ): Builder {
        $sort = $request->string('sort')->toString() ?: $default;
        $dir = $request->string('dir')->lower()->toString() === 'asc' ? 'asc' : 'desc';

        if (! in_array($sort, $allowed, true)) {
            $sort = $default;
            $dir = $defaultDir;
        }

        return match ($sort) {
            'remaining' => $query->orderByRaw('(total_amount - paid_amount) '.$dir),
            default => $query->orderBy($sort, $dir),
        };
    }

    public static function sortUrl(string $column, string $label, array $except = []): array
    {
        $currentSort = request('sort');
        $currentDir = request('dir', 'desc');
        $nextDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';

        return [
            'label' => $label,
            'column' => $column,
            'active' => $currentSort === $column || ($currentSort === null && $column === ($except['default'] ?? null)),
            'dir' => $currentSort === $column ? $currentDir : 'desc',
            'url' => request()->fullUrlWithQuery(array_merge(
                request()->except(array_merge($except, ['page'])),
                ['sort' => $column, 'dir' => $nextDir],
            )),
        ];
    }

    public static function hasFilters(array $keys): bool
    {
        foreach ($keys as $key) {
            if (filled(request($key))) {
                return true;
            }
        }

        return false;
    }

    public static function clearUrl(array $keep = []): string
    {
        return url()->current().($keep ? '?'.http_build_query($keep) : '');
    }
}
