<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class ManifestController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $brand = config('branding');

        $nameAr = rescue(fn () => Setting::get('company_name', $brand['name']['ar']), $brand['name']['ar'], false);
        $nameEn = rescue(fn () => Setting::get('company_name_en', $brand['name']['en']), $brand['name']['en'], false);

        return response()->json([
            'id' => '/',
            'name' => "{$nameEn} — {$nameAr}",
            'short_name' => $nameAr,
            'description' => "{$brand['tagline']['en']} — {$brand['tagline']['ar']}",
            'lang' => 'ar',
            'dir' => 'rtl',
            'start_url' => '/',
            'scope' => '/',
            'display' => config('pwa.display'),
            'orientation' => config('pwa.orientation'),
            'background_color' => config('pwa.background_color'),
            'theme_color' => config('pwa.theme_color'),
            'categories' => ['business', 'finance', 'productivity'],
            'icons' => array_merge(
                config('pwa.icons', []),
                [['src' => '/favicon.svg', 'sizes' => 'any', 'type' => 'image/svg+xml', 'purpose' => 'any']],
            ),
        ], 200, [
            'Content-Type' => 'application/manifest+json; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
