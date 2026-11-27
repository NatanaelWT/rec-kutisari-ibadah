<?php

namespace App\Support;

use App\Services\AppConfig\AppConfigService;
use Illuminate\Http\Request;
use Throwable;

class RuntimeBootstrap
{
    private static bool $loaded = false;

    private const HELPERS = [
        'app_church_name',
        'app_config_value',
        'app_maintenance_mode_enabled',
        'app_timezone',
        'asset_version',
        'build_worship_penatalayan_schedule',
        'client_ip_address',
        'current_jakarta_time_label',
        'current_username',
        'default_worship_penatalayan_title',
        'format_datetime_id',
        'format_indo_date',
        'format_indo_month',
        'format_lock_wait_label',
        'format_short_indo_date',
        'format_short_indo_weekday_date',
        'h',
        'is_logged_in',
        'is_sunday_date',
        'normalize_month_value',
        'normalize_worship_penatalayan_rows',
        'normalize_ymd_date',
        'rec_public_path',
        'rec_runtime_path',
        'view_rendering',
        'worship_penatalayan_default_roles',
        'worship_penatalayan_font_path',
        'worship_penatalayan_historical_service_names',
        'worship_penatalayan_png_draw_text',
        'worship_penatalayan_png_text_box',
        'worship_penatalayan_png_text_layout',
        'worship_penatalayan_png_wrap_lines',
        'worship_penatalayan_service_counts',
        'worship_penatalayan_service_names',
        'worship_penatalayan_svg_wrap_lines',
        'worship_penatalayan_training_date',
        'worship_penatalayan_training_field_value',
        'worship_penatalayan_training_label',
        'worship_penatalayan_week_dates',
    ];

    public static function boot(?Request $request = null): void
    {
        self::load();
    }

    public static function load(): void
    {
        if (self::$loaded) {
            return;
        }

        $settings = self::runtimeSettings();

        if (! defined('APP_TIMEZONE')) {
            define('APP_TIMEZONE', $settings['app_timezone']);
        }
        if (! defined('CHURCH_NAME')) {
            define('CHURCH_NAME', $settings['church_name']);
        }
        if (! defined('REC_RUNTIME_PATH')) {
            define('REC_RUNTIME_PATH', storage_path('app/private'));
        }
        if (! defined('REC_PUBLIC_PATH')) {
            define('REC_PUBLIC_PATH', public_path());
        }

        config(['app.timezone' => $settings['app_timezone']]);
        date_default_timezone_set($settings['app_timezone']);

        foreach (self::HELPERS as $helper) {
            $path = app_path('Support/Helpers/'.$helper.'.php');
            if (is_file($path)) {
                require_once $path;
            }
        }

        self::$loaded = true;
    }

    /**
     * @return array{church_name:string,app_timezone:string,developer_debug_banner:string,maintenance_mode:string}
     */
    private static function runtimeSettings(): array
    {
        try {
            return AppConfigService::runtimeValues();
        } catch (Throwable) {
            return AppConfigService::DEFAULTS;
        }
    }
}
