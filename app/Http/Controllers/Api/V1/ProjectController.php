<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    /**
     * Récupère un projet par slug avec cache de 24h
     * 
     * @param string $slug
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $slug)
    {
        // ✅ Cache avec clé unique par slug - 1 requête DB maximum
        $project = Cache::remember("project:$slug", 86400, function () use ($slug) {
            return Project::query()
                ->where('slug', $slug)
                ->where('is_active', true)
                ->select('id', 'slug', 'title', 'description', 'content', 'image', 'is_active', 'created_at')
                ->first();
        });

        if (!$project) {
            return response()->json([
                'data' => null,
                'message' => 'Projet non trouvé',
            ], 404);
        }

        return response()->json([
            'data' => $project,
        ]);
    }
}
