<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Branding
    |--------------------------------------------------------------------------
    |
    | User-facing application names. Arabic is the primary display name for
    | the RTL interface; English is used in metadata, exports, and emails.
    |
    */

    'name' => [
        'ar' => env('BRAND_NAME_AR', 'المشترك'),
        'en' => env('BRAND_NAME_EN', 'Sharing'),
    ],

    'tagline' => [
        'ar' => 'نظام إدارة الأقساط',
        'en' => 'Installment Management System',
    ],

    'copyright' => env('BRAND_COPYRIGHT', 'Sharing — المشترك'),

    'export_prefix' => env('BRAND_EXPORT_PREFIX', 'sharing'),

    'backup_prefix' => env('BRAND_BACKUP_PREFIX', 'sharing-backup'),

];
