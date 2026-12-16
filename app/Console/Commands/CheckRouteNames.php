<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CheckRouteNames extends Command
{
    protected $signature = 'routes:names-check';
    protected $description = 'Check for route names used in code but not defined in your routes';

    public function handle()
    {
        $this->info("🔍 Scanning for route() calls in PHP/Blade files...");

        // Step 1: Get all registered route names
        $routeNames = collect(Route::getRoutes())
            ->map(fn($route) => $route->getName())
            ->filter()
            ->toArray();

        $this->info("✅ Found " . count($routeNames) . " registered route names.");

        // Step 2: Scan app/ and resources/views/ directories
        $directories = [app_path(), resource_path('views')];
        $usedRoutes = [];

        foreach ($directories as $dir) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

            foreach ($iterator as $file) {
                if ($file->isFile() && in_array($file->getExtension(), ['php', 'blade.php'])) {
                    $contents = file_get_contents($file->getRealPath());

                    // Match route('name') calls
                    preg_match_all("/route\(\s*['\"]([^'\"]+)['\"]\s*(?:,|\))/", $contents, $matches);

                    if (!empty($matches[1])) {
                        foreach ($matches[1] as $routeName) {
                            $usedRoutes[$routeName][] = $file->getRealPath();
                        }
                    }
                }
            }
        }

        $this->info("🔎 Found " . count($usedRoutes) . " unique route names used in code.");

        // Step 3: Compare used route names with registered routes
        $missing = [];

        foreach ($usedRoutes as $name => $files) {
            if (!in_array($name, $routeNames)) {
                $missing[$name] = $files;
            }
        }

        if (empty($missing)) {
            $this->info("🎉 All used route names exist in your routes!");
        } else {
            $this->warn("⚠️ Missing route names detected:");
            foreach ($missing as $name => $files) {
                $this->line("- $name (used in:)");
                foreach ($files as $file) {
                    $this->line("    $file");
                }
            }
        }

        return 0;
    }
}
