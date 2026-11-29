<?php

namespace Tests\Feature;

use Tests\TestCase;

class DeployPackageTest extends TestCase
{
    public function test_the_packaging_script_prepares_both_zips_without_touching_cpanel(): void
    {
        $script = strtolower(file_get_contents(base_path('scripts/build-deploy.ps1')));

        foreach ([
            'artisan test',
            'pint --test',
            'npm run build',
            'install --no-dev',
            'key:generate --show',
            '*.sqlite',
            'superoptica-public-',
            'public_html/superoptica',
            'livewire:publish --assets',
            'zipfile',
        ] as $needle) {
            $this->assertStringContainsString($needle, $script, "El script no incluye: {$needle}");
        }

        foreach (['uapi', 'cpanel api', 'curl '] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $script, "El script no debe contener: {$forbidden}");
        }
    }

    public function test_the_packaging_script_leaves_out_development_files_and_the_duplicated_public_directory(): void
    {
        $script = file_get_contents(base_path('scripts/build-deploy.ps1'));

        foreach ([
            '$projectRoot\docs',
            '$projectRoot\database\factories',
            '$projectRoot\storage\framework\testing',
            "'phpunit.xml'",
            "'package.json'",
            "'package-lock.json'",
            "'vite.config.js'",
            "'workspace.code-workspace'",
            "'AGENTS.md'",
            "'README.md'",
            "'server.php'",
            "'font-sources.css'",
            "'*.map'",
        ] as $needle) {
            $this->assertStringContainsString($needle, $script, "El script no excluye: {$needle}");
        }

        $this->assertStringContainsString(
            "Remove-TreeContent (Join-Path \$stage 'storage\\app\\private')",
            $script,
            'El script debe vaciar storage/app/private en la copia.',
        );

        $composer = strpos($script, 'install --no-dev');
        $cacheCleanup = strpos($script, "Join-Path \$stage 'bootstrap\\cache'", $composer ?: 0);

        $this->assertNotFalse($composer, 'El script debe instalar dependencias sin dev.');
        $this->assertNotFalse($cacheCleanup, 'El script debe limpiar bootstrap/cache despues de composer install --no-dev.');
        $this->assertGreaterThan($composer, $cacheCleanup, 'La limpieza de bootstrap/cache debe ir despues de composer install --no-dev.');

        $this->assertStringContainsString("Remove-AllExcept -Path (Join-Path \$stage 'public') -Keep @('vendor')", $script);
        $this->assertStringContainsString("Remove-AllExcept -Path (Join-Path \$stage 'public\\vendor') -Keep @('livewire')", $script);
    }

    public function test_the_public_index_template_points_to_the_app_outside_the_web_root(): void
    {
        $template = file_get_contents(base_path('deploy/public-index.php'));

        $this->assertStringContainsString(
            "__DIR__.'/../../superoptica-app/storage/framework/maintenance.php'",
            $template,
        );
        $this->assertStringContainsString(
            "__DIR__.'/../../superoptica-app/vendor/autoload.php'",
            $template,
        );
        $this->assertStringContainsString(
            "__DIR__.'/../../superoptica-app/bootstrap/app.php'",
            $template,
        );
    }
}
