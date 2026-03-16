<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    /**
     * Récupère un article/actualité par slug avec cache de 24h
     * 
     * @param string $slug
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $slug)
    {
        // ✅ Cache avec clé unique par slug - 1 requête DB maximum
        $article = Cache::remember("article:$slug", 86400, function () use ($slug) {
            return News::query()
                ->where('slug', $slug)
                ->where('is_active', true)
                ->select('id', 'slug', 'title', 'description', 'content', 'image', 'is_active', 'created_at')
                ->first();
        });

        if (!$article) {
            return response()->json([
                'data' => null,
                'message' => 'Article non trouvé',
            ], 404);
        }

        return response()->json([
            'data' => $article,
        ]);
    }
}
