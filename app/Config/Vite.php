<?php

declare(strict_types=1);

namespace Config;

use CodeIgniterVite\Config\Vite as CodeIgniterViteConfig;

class Vite extends CodeIgniterViteConfig
{
    public string $environment = "development";

    public string $serverOrigin = "http://127.0.0.1:5173";

    public string $resourcesDir = "resources";

    public string $assetsDir = "assets";

    public string $manifest = ".vite/manifest.json";

    public string $manifestCacheName = "vite-manifest";

    /**
     * @var array<array{routes:list<string>,exclude?:list<string>,assets:list<string>}>
     */
    public array $routesAssets = [
        [
            "routes" => ["*"],
            "assets" => ["js/app.js"],
        ],
    ];
}
