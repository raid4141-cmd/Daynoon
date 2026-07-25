<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            return static::where('key', $key)->value('value') ?? $default;
        });
    }

    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        Cache::forget("setting.{$key}");
        static::clearCache();
    }

    public static function allGrouped(): array
    {
        return Cache::rememberForever('settings.all', function () {
            return static::query()->get()->groupBy('group')->map->pluck('value', 'key')->toArray();
        });
    }

    public static function forViews(): array
    {
        return Cache::rememberForever('settings.views', function () {
            return array_merge(
                static::defaults(),
                static::allGrouped()['general'] ?? []
            );
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('settings.all');
        Cache::forget('settings.views');
    }

    public static function defaults(): array
    {
        return [
            'company_name' => config('branding.name.ar'),
            'company_name_en' => config('branding.name.en'),
            'company_phone' => '',
            'company_email' => '',
            'company_address' => '',
            'currency' => 'ر.س',
            'whatsapp_country_code' => '966',
            'backup_email' => '',
            'overdue_alert_days' => '3',
        ];
    }
}
