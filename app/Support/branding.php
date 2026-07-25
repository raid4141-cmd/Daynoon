<?php

if (! function_exists('brand_title')) {
    function brand_title(?string $page = null): string
    {
        $ar = config('branding.name.ar');
        $en = config('branding.name.en');

        if ($page) {
            return "{$page} — {$ar} | {$en}";
        }

        return "{$ar} | {$en}";
    }
}

if (! function_exists('brand_export_filename')) {
    function brand_export_filename(string $type, ?string $suffix = null): string
    {
        $prefix = config('branding.export_prefix');
        $date = now()->format('Y-m-d');
        $parts = array_filter([$prefix, $type, $suffix, $date]);

        return implode('-', $parts);
    }
}

if (! function_exists('brand_backup_filename')) {
    function brand_backup_filename(?string $suffix = null): string
    {
        $prefix = config('branding.backup_prefix');
        $date = now()->format('Y-m-d_His');
        $parts = array_filter([$prefix, $suffix, $date]);

        return implode('-', $parts);
    }
}
