<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;

class MenuController extends Controller
{
    /**
     * Récupère le menu avec cache de 24h
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // ✅ Cache de 24 heures - 1 requête DB au maximum
        $page = Cache::remember('menu:header_hero', 86400, function () {
            return Page::query()
                ->where('category', 'header_hero')
                ->select('settings')
                ->first();
        });

        if (!$page || !$page->settings) {
            return response()->json([
                'data' => [
                    'logo' => null,
                    'items' => [],
                    'contact_button_text' => null,
                    'contact_button_link' => null,
                    'phone' => null,
                ],
            ]);
        }

        // Extraire les données du JSON settings
        $settings = $page->settings;

        return response()->json([
            'data' => [
                'logo' => $settings['header_logo'] ?? null,
                'items' => $settings['header_menu'] ?? [],
                'contact_button_text' => $settings['header_button_text'] ?? null,
                'contact_button_link' => $settings['header_button_url'] ?? null,
                'phone' => $settings['header_phone'] ?? null,
                // Ajouter aussi dans 'menu' pour compatibilité avec le Navbar
                'menu' => $settings['header_menu'] ?? [],
                'settings' => [
                    'logo' => $settings['header_logo'] ?? null,
                    'phone' => $settings['header_phone'] ?? null,
                    'contact_button_text' => $settings['header_button_text'] ?? null,
                    'contact_button_link' => $settings['header_button_url'] ?? null,
                ]
            ],
        ]);
    }
}
