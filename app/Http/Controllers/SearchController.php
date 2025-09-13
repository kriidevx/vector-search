<?php

namespace App\Http\Controllers;

use App\Services\EmbeddingService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SearchController extends Controller
{
    public function __construct(
        private EmbeddingService $embeddingService
    ) {}

    public function index()
    {
        return Inertia::render('Search');
    }

    public function vector(Request $request)
    {
        $request->validate([
            'query' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        if (!$request->query && !$request->hasFile('image')) {
            return response()->json([
                'error' => 'Either text query or image is required'
            ], 400);
        }

        try {
            $queryEmbedding = null;

            if ($request->query) {
                $queryEmbedding = $this->embeddingService->generateTextEmbedding($request->query);
            } elseif ($request->hasFile('image')) {
                $tempPath = $request->file('image')->store('temp', 'public');
                $queryEmbedding = $this->embeddingService->generateImageEmbedding($tempPath);
                // Clean up temp file
                \Storage::disk('public')->delete($tempPath);
            }

            $results = $this->embeddingService->searchSimilarImages(
                $queryEmbedding,
                $request->get('limit', 20)
            );

            return response()->json([
                'results' => $results,
                'query' => $request->query,
                'total' => count($results),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Search failed: ' . $e->getMessage()
            ], 500);
        }
    }
}