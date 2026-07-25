<?php

namespace Tests\Feature;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RegexIterator;
use Tests\TestCase;

class BrandingTest extends TestCase
{
    /** @var list<string> */
    private array $scanRoots = [
        'app',
        'config',
        'database',
        'resources',
        'routes',
        'tests',
        'public',
    ];

    /** @return list<string> */
    private function forbiddenTerms(): array
    {
        return array_map(
            base64_decode(...),
            [
                'RGF5bm9vbg==',
                'ZGF5bm9vbg==',
                'REFZTk9PTg==',
                '2KfZhNiv2KfYptmG2YjZhg==',
            ],
        );
    }

    public function test_no_legacy_branding_in_source_files(): void
    {
        $violations = [];

        foreach ($this->scanRoots as $root) {
            $path = base_path($root);

            if (! is_dir($path)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
            $files = new RegexIterator($iterator, '/^.+\.(php|blade\.php|js|css|json|md|xml|txt|svg|env\.example)$/i', RegexIterator::GET_MATCH);

            foreach ($files as $file) {
                $relative = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file[0]);
                $relative = str_replace('\\', '/', $relative);

                if (str_contains($relative, '/vendor/') || str_contains($relative, '/node_modules/') || str_contains($relative, '/build/')) {
                    continue;
                }

                $contents = (string) file_get_contents($file[0]);

                foreach ($this->forbiddenTerms() as $term) {
                    if (str_contains($contents, $term)) {
                        $violations[] = "{$relative} contains legacy branding";
                    }
                }
            }
        }

        $this->assertSame([], $violations, "Legacy branding found:\n".implode("\n", $violations));
    }

    public function test_branding_config_uses_sharing_names(): void
    {
        $this->assertSame('المشترك', config('branding.name.ar'));
        $this->assertSame('Sharing', config('branding.name.en'));
        $this->assertSame('sharing', config('branding.export_prefix'));
        $this->assertStringContainsString('Sharing', config('branding.copyright'));
        $this->assertStringContainsString('المشترك', config('branding.copyright'));
    }

    public function test_error_pages_show_sharing_branding(): void
    {
        $this->get('/nonexistent-page-for-404-test')
            ->assertNotFound()
            ->assertSee('المشترك')
            ->assertSee('Sharing');
    }

    public function test_export_and_backup_filename_helpers_use_sharing_prefix(): void
    {
        $this->assertStringStartsWith('sharing-', brand_export_filename('report'));
        $this->assertStringStartsWith('sharing-backup-', brand_backup_filename());
    }
}
