<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const CACHE_KEY = 'jbg_app_settings_map';

    public static function defaults(): array
    {
        return [
            'gym_name'                => 'Jambi Bugar Gym',
            'gym_subtitle'            => 'Sistem Manajemen',
            'dashboard_greeting'      => 'Selamat Datang',
            'logo_path'               => 'images/logo-jbg.jpeg',
            'color_primary'           => '#1B1432',
            'color_primary_dark'      => '#120D22',
            'color_primary_light'     => '#EEEAF5',
            'color_accent'            => '#D56E44',
            'color_accent_light'      => '#FDF1EC',
            'color_secondary'         => '#753F56',
            'color_secondary_light'   => '#F6EDF1',
            'use_abstract_bg'         => '1',
            'show_attendance_chart'   => '1',
            'show_revenue_chart'      => '1',
            'show_alert_members'      => '1',
            'show_recent_attendances' => '1',
            'attendance_chart_days'   => '7',
            'expiring_days_threshold' => '3',
        ];
    }

    public static function resolveLogoUrl(?string $logoPath): string
    {
        $path = trim((string) $logoPath);
        if ($path === '') {
            $path = 'images/logo-jbg.jpeg';
        }
        if (
            str_starts_with($path, 'data:image/') ||
            str_starts_with($path, 'http://') ||
            str_starts_with($path, 'https://')
        ) {
            return $path;
        }
        return asset($path);
    }

    public static function allMap(): array
    {
        $defaults = static::defaults();
        $map = $defaults;

        try {
            if (Schema::hasTable('settings')) {
                $stored = Cache::remember(static::CACHE_KEY, 3600, function () {
                    return static::query()->pluck('value', 'key')->toArray();
                });
                $map = array_merge($defaults, $stored);
            }
        } catch (\Throwable $e) {
            $map = $defaults;
        }

        $map['logo_url'] = static::resolveLogoUrl($map['logo_path'] ?? 'images/logo-jbg.jpeg');

        return $map;
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $map = static::allMap();
        return $map[$key] ?? $default;
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => is_null($value) ? '' : (string) $value]
            );
        }
        static::clearCache();
    }

    public static function clearCache(): void
    {
        Cache::forget(static::CACHE_KEY);
    }

    public static function darkenHex(string $hex, float $factor = 0.72): string
    {
        [$r, $g, $b] = static::hexToRgb($hex);
        return sprintf(
            '#%02X%02X%02X',
            max(0, min(255, (int) round($r * $factor))),
            max(0, min(255, (int) round($g * $factor))),
            max(0, min(255, (int) round($b * $factor)))
        );
    }

    public static function tintHex(string $hex, float $mixWhite = 0.88): string
    {
        [$r, $g, $b] = static::hexToRgb($hex);
        return sprintf(
            '#%02X%02X%02X',
            max(0, min(255, (int) round($r + (255 - $r) * $mixWhite))),
            max(0, min(255, (int) round($g + (255 - $g) * $mixWhite))),
            max(0, min(255, (int) round($b + (255 - $b) * $mixWhite)))
        );
    }

    protected static function hexToRgb(string $hex): array
    {
        $hex = ltrim(trim($hex), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6 || ! ctype_xdigit($hex)) {
            return [27, 20, 50];
        }
        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }
}
