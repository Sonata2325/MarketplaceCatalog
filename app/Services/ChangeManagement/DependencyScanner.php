<?php

namespace App\Services\ChangeManagement;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RegexIterator;

class DependencyScanner
{
    /**
     * Scan project to find impacted files/modules based on changed paths or symbols.
     *
     * @param array $changedPaths Absolute or relative paths from project root.
     * @param array $symbols Class names, config keys, function names, etc.
     * @return array Impact report
     */
    public function scan(array $changedPaths = [], array $symbols = []): array
    {
        $root = base_path();

        $cfg = config('change_management');
        $dirs = $cfg['scan_directories'] ?? [];
        $extensions = $cfg['file_extensions'] ?? ['php','blade.php','js','ts','vue','json','md'];

        $symbolPool = $this->buildSymbolPool($changedPaths, $symbols);

        $impacted = [
            'files' => [],
            'by_module' => [
                'Models' => [],
                'Controllers' => [],
                'Services' => [],
                'Views' => [],
                'Routes' => [],
                'Tests' => [],
                'Config' => [],
                'Migrations' => [],
                'Mail' => [],
                'Notifications' => [],
                'Providers' => [],
                'Middleware' => [],
            ],
            'config_keys' => [],
            'docs' => [],
        ];

        foreach ($dirs as $relativeDir) {
            $absolute = rtrim($root . DIRECTORY_SEPARATOR . $relativeDir, DIRECTORY_SEPARATOR);
            if (!is_dir($absolute)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($absolute));
            foreach ($iterator as $fileInfo) {
                if (!$fileInfo->isFile()) {
                    continue;
                }
                $path = (string) $fileInfo->getPathname();
                if (!$this->matchesExtension($path, $extensions)) {
                    continue;
                }

                $content = @file_get_contents($path);
                if ($content === false) {
                    continue;
                }

                $hit = false;
                foreach ($symbolPool as $sym) {
                    // Simple substring match; fast and broadly effective for codebases
                    if ($sym && str_contains($content, $sym)) {
                        $hit = true;
                        break;
                    }
                }

                if ($hit) {
                    $impacted['files'][] = $this->relativePath($path, $root);
                    $this->categorize($path, $root, $impacted);
                    $this->extractConfigKeys($content, $impacted);
                    $this->extractDocsRefs($path, $impacted);
                }
            }
        }

        // De-duplicate lists
        $impacted['files'] = array_values(array_unique($impacted['files']));
        foreach ($impacted['by_module'] as $key => $list) {
            $impacted['by_module'][$key] = array_values(array_unique($list));
        }
        $impacted['config_keys'] = array_values(array_unique($impacted['config_keys']));
        $impacted['docs'] = array_values(array_unique($impacted['docs']));

        return $impacted;
    }

    private function buildSymbolPool(array $changedPaths, array $symbols): array
    {
        $pool = [];

        foreach ($symbols as $s) {
            $s = trim((string)$s);
            if ($s !== '') {
                $pool[] = $s;
            }
        }

        foreach ($changedPaths as $p) {
            $base = basename((string)$p);
            if ($base !== '') {
                $pool[] = $base;
                // Add class-like symbol without extension
                $dotPos = strrpos($base, '.');
                if ($dotPos !== false) {
                    $pool[] = substr($base, 0, $dotPos);
                }
            }
        }

        // Also add common derived tokens
        $derived = [];
        foreach ($pool as $token) {
            $derived[] = 'App\\' . $token; // namespaced class
            $derived[] = strtolower($token); // snake or config key variants
        }

        return array_values(array_unique(array_merge($pool, $derived)));
    }

    private function matchesExtension(string $path, array $extensions): bool
    {
        foreach ($extensions as $ext) {
            if (str_ends_with($path, '.' . $ext) || ($ext === 'blade.php' && str_ends_with($path, 'blade.php'))) {
                return true;
            }
        }
        return false;
    }

    private function categorize(string $path, string $root, array &$impacted): void
    {
        $rel = $this->relativePath($path, $root);
        $normalized = str_replace('\\', '/', $rel);
        $map = [
            'app/Models/' => 'Models',
            'app/Http/Controllers/' => 'Controllers',
            'app/Services/' => 'Services',
            'resources/views/' => 'Views',
            'routes/' => 'Routes',
            'tests/' => 'Tests',
            'config/' => 'Config',
            'database/migrations/' => 'Migrations',
            'app/Mail/' => 'Mail',
            'app/Notifications/' => 'Notifications',
            'app/Providers/' => 'Providers',
            'app/Http/Middleware/' => 'Middleware',
        ];

        foreach ($map as $prefix => $bucket) {
            if (str_starts_with($normalized, $prefix)) {
                $impacted['by_module'][$bucket][] = $normalized;
                return;
            }
        }
    }

    private function extractConfigKeys(string $content, array &$impacted): void
    {
        // Capture config('x.y') and env('FOO') occurrences
        $patternConfig = "/config\(['\"]([a-zA-Z0-9_.-]+)['\"]\)/";
        $patternEnv = "/env\(['\"]([A-Z0-9_]+)['\"]\)/";
        if (preg_match_all($patternConfig, $content, $m1)) {
            foreach ($m1[1] as $key) {
                $impacted['config_keys'][] = (string)$key;
            }
        }
        if (preg_match_all($patternEnv, $content, $m2)) {
            foreach ($m2[1] as $key) {
                $impacted['config_keys'][] = (string)$key;
            }
        }
    }

    private function extractDocsRefs(string $path, array &$impacted): void
    {
        if (str_contains($path, DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR)) {
            $impacted['docs'][] = $path;
        }
        if (str_ends_with($path, DIRECTORY_SEPARATOR . 'README.md') || str_ends_with($path, DIRECTORY_SEPARATOR . 'CHANGELOG.md')) {
            $impacted['docs'][] = $path;
        }
    }

    private function relativePath(string $absolute, string $root): string
    {
        $rel = str_replace($root . DIRECTORY_SEPARATOR, '', $absolute);
        return str_replace('\\', '/', $rel);
    }
}

