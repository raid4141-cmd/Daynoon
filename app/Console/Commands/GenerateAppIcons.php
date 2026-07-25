<?php

namespace App\Console\Commands;

use App\Support\AppIconGenerator;
use Illuminate\Console\Command;

class GenerateAppIcons extends Command
{
    protected $signature = 'icons:generate';

    protected $description = 'Generate PWA icon PNGs in public/icons';

    public function handle(): int
    {
        $outputDir = public_path('icons');

        AppIconGenerator::generate($outputDir);
        AppIconGenerator::generateSplashScreens(public_path('splash'));

        $this->components->info('App icons generated in public/icons');
        $this->components->info('Splash screens generated in public/splash');

        return self::SUCCESS;
    }
}
