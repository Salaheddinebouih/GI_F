<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait TransformsPages
{
    /**
     * Vérifie si une clé/valeur doit générer une URL media
     */
    private function shouldGenerateMediaUrl(string $key, string $value): bool
    {
        $normalizedKey = strtolower($key);
        $isMediaField = str_contains($normalizedKey, 'image')
            || str_contains($normalizedKey, 'logo')
            || str_contains($normalizedKey, 'background');

        if (!$isMediaField) {
            return false;
        }

        $path = trim($value);

        if ($path === '') {
            return false;
        }

        if (preg_match('/^(https?:\/\/|data:|blob:)/i', $path)) {
            return false;
        }

        // Allow both relative paths and /assets/ paths
        if (str_starts_with($path, '/') && !str_starts_with($path, '/assets/')) {
            return false;
        }

        return true;
    }

    /**
     * Convertit un chemin en URL de stockage avec cache
     */
    private function toStorageAssetUrl(string $path): string
    {
        // Cache la conversion pour les chemins fréquents
        return Cache::remember('media_url:' . md5($path), 86400, function () use ($path) {
            $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');

            $request = request();
            if (!$request) {
                return asset($normalizedPath);
            }

            $root = rtrim($request->getSchemeAndHttpHost() . $request->getBaseUrl(), '/');

            // Handle /assets/ paths
            if (str_starts_with($path, '/assets/')) {
                return $root . $path;
            }

            // Handle storage paths
            if (str_starts_with($normalizedPath, 'storage/')) {
                $normalizedPath = substr($normalizedPath, 8);
            }

            return $root . '/storage/' . $normalizedPath;
        });
    }

    /**
     * Normalise les URLs media dans les settings de manière optimisée
     */
    private function normalizeMediaInSettings(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        foreach ($value as $key => $item) {
            $value[$key] = $this->normalizeMediaInSettings($item);

            if (is_string($key) && is_string($item) && $this->shouldGenerateMediaUrl($key, $item)) {
                $value[$key . '_url'] = $this->toStorageAssetUrl($item);
            }
        }

        return $value;
    }

    /**
     * Transforme une page avec les URLs media normalisées
     */
    private function transformPage($page): ?array
    {
        if (!$page) {
            return null;
        }

        $data = $page->toArray();
        $settings = $data['settings'] ?? [];

        $settings = $this->normalizeMediaInSettings($settings);

        $data['settings'] = $settings;

        return $data;
    }
}
