<?php

namespace App\Support;

class AppIconGenerator
{
    private const BACKGROUND = [37, 99, 235];

    private const FOREGROUND = [255, 255, 255];

    /** @var array<int, int> */
    private const SIZES = [
        72,
        96,
        128,
        144,
        152,
        180,
        192,
        384,
        512,
    ];

    /** @var array<string, array{width: int, height: int}> */
    private const SPLASH_SIZES = [
        'iphone-14-pro' => ['width' => 1170, 'height' => 2532],
        'iphone-14-pro-max' => ['width' => 1284, 'height' => 2778],
        'ipad' => ['width' => 1536, 'height' => 2048],
        'ipad-pro-11' => ['width' => 1668, 'height' => 2388],
        'ipad-pro-12' => ['width' => 2048, 'height' => 2732],
    ];

    public static function generate(string $outputDir): void
    {
        if (! extension_loaded('gd')) {
            throw new \RuntimeException('The GD extension is required to generate app icons.');
        }

        if (! is_dir($outputDir) && ! mkdir($outputDir, 0755, true) && ! is_dir($outputDir)) {
            throw new \RuntimeException("Unable to create directory: {$outputDir}");
        }

        foreach (self::SIZES as $size) {
            self::writeIcon("{$outputDir}/icon-{$size}.png", $size, false);
        }

        self::writeIcon("{$outputDir}/icon-maskable-512.png", 512, true);
        copy("{$outputDir}/icon-180.png", "{$outputDir}/apple-touch-icon.png");
    }

    public static function generateSplashScreens(string $outputDir): void
    {
        if (! extension_loaded('gd')) {
            throw new \RuntimeException('The GD extension is required to generate splash screens.');
        }

        if (! is_dir($outputDir) && ! mkdir($outputDir, 0755, true) && ! is_dir($outputDir)) {
            throw new \RuntimeException("Unable to create directory: {$outputDir}");
        }

        foreach (self::SPLASH_SIZES as $name => $dimensions) {
            self::writeSplash(
                "{$outputDir}/{$name}.png",
                $dimensions['width'],
                $dimensions['height'],
            );
        }
    }

    private static function writeIcon(string $path, int $size, bool $maskable): void
    {
        $image = imagecreatetruecolor($size, $size);
        imagesavealpha($image, true);

        $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
        imagefill($image, 0, 0, $transparent);

        $background = imagecolorallocate($image, ...self::BACKGROUND);
        $foreground = imagecolorallocate($image, ...self::FOREGROUND);

        $radius = (int) round($size * 0.21875);
        $inset = $maskable ? (int) round($size * 0.1) : 0;
        self::filledRoundedRect($image, $inset, $inset, $size - 1 - $inset, $size - 1 - $inset, $radius, $background);

        $letter = 'S';
        $fontSize = (int) round($size * ($maskable ? 0.34 : 0.44));
        $bbox = imagettfbbox($fontSize, 0, self::fontPath(), $letter);
        $textWidth = abs($bbox[2] - $bbox[0]);
        $textHeight = abs($bbox[7] - $bbox[1]);
        $x = (int) (($size - $textWidth) / 2 - $bbox[0]);
        $y = (int) (($size + $textHeight) / 2 - $bbox[1]);

        imagettftext($image, $fontSize, 0, $x, $y, $foreground, self::fontPath(), $letter);

        imagepng($image, $path);
        imagedestroy($image);
    }

    private static function writeSplash(string $path, int $width, int $height): void
    {
        $image = imagecreatetruecolor($width, $height);
        $background = imagecolorallocate($image, 249, 250, 251);
        $primary = imagecolorallocate($image, ...self::BACKGROUND);
        $foreground = imagecolorallocate($image, ...self::FOREGROUND);
        $muted = imagecolorallocate($image, 107, 114, 128);

        imagefilledrectangle($image, 0, 0, $width, $height, $background);

        $iconSize = (int) round(min($width, $height) * 0.18);
        $iconX = (int) (($width - $iconSize) / 2);
        $iconY = (int) (($height - $iconSize) / 2 - ($height * 0.06));
        $radius = (int) round($iconSize * 0.21875);

        self::filledRoundedRect($image, $iconX, $iconY, $iconX + $iconSize - 1, $iconY + $iconSize - 1, $radius, $primary);

        $letter = 'S';
        $fontSize = (int) round($iconSize * 0.44);
        $bbox = imagettfbbox($fontSize, 0, self::fontPath(), $letter);
        $textWidth = abs($bbox[2] - $bbox[0]);
        $textHeight = abs($bbox[7] - $bbox[1]);
        $x = (int) ($iconX + ($iconSize - $textWidth) / 2 - $bbox[0]);
        $y = (int) ($iconY + ($iconSize + $textHeight) / 2 - $bbox[1]);
        imagettftext($image, $fontSize, 0, $x, $y, $foreground, self::fontPath(), $letter);

        $nameAr = config('branding.name.ar', 'المشترك');
        $nameEn = config('branding.name.en', 'Sharing');
        $titleSize = (int) round($width * 0.045);
        $subtitleSize = (int) round($width * 0.028);

        self::drawCenteredText($image, $nameAr, $titleSize, (int) ($iconY + $iconSize + $height * 0.05), $primary);
        self::drawCenteredText($image, $nameEn, $subtitleSize, (int) ($iconY + $iconSize + $height * 0.05 + $titleSize * 1.8), $muted);

        imagepng($image, $path);
        imagedestroy($image);
    }

    private static function drawCenteredText($image, string $text, int $fontSize, int $y, int $color): void
    {
        $bbox = imagettfbbox($fontSize, 0, self::fontPath(), $text);
        $textWidth = abs($bbox[2] - $bbox[0]);
        $x = (int) ((imagesx($image) - $textWidth) / 2 - $bbox[0]);
        imagettftext($image, $fontSize, 0, $x, $y, $color, self::fontPath(), $text);
    }

    private static function fontPath(): string
    {
        $candidates = [
            '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
            '/System/Library/Fonts/Supplemental/Arial.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        ];

        foreach ($candidates as $path) {
            if (is_readable($path)) {
                return $path;
            }
        }

        throw new \RuntimeException('No readable TTF font found for icon generation.');
    }

    private static function filledRoundedRect($image, int $x1, int $y1, int $x2, int $y2, int $radius, int $color): void
    {
        imagefilledrectangle($image, $x1 + $radius, $y1, $x2 - $radius, $y2, $color);
        imagefilledrectangle($image, $x1, $y1 + $radius, $x2, $y2 - $radius, $color);
        imagefilledellipse($image, $x1 + $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x2 - $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x1 + $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x2 - $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
    }
}
