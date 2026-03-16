<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\PageService;
use App\Traits\TransformsPages;

class PageController extends Controller
{
    use TransformsPages;

    public function __construct(private PageService $pageService)
    {
    }

    public function show(string $slug)
    {
        $category = $this->resolveCategory($slug);
        $page = $this->pageService->getByCategory($category);

        if (!$page) {
            return response()->json([
                'data' => null,
                'message' => 'Page non trouvée',
            ], 404);
        }

        return response()->json([
            'data' => $this->transformPage($page),
        ]);
    }

    private function resolveCategory(string $slug): string
    {
        return match ($slug) {
            'actualites' => 'news',
            default => $slug,
        };
    }
}
