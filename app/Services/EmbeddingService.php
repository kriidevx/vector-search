<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class EmbeddingService
{
    public function generateImageEmbedding(string $imagePath): array
    {
        // For demo purposes, we'll generate mock embeddings
        // In production, you'd integrate with OpenAI, Hugging Face, or similar
        return $this->generateMockEmbedding();
    }

    public function generateTextEmbedding(string $text): array
    {
        // For demo purposes, we'll generate mock embeddings
        // In production, you'd integrate with OpenAI, Hugging Face, or similar
        return $this->generateMockEmbedding();
    }

    private function generateMockEmbedding(): array
    {
        // Generate a 512-dimensional mock embedding
        $embedding = [];
        for ($i = 0; $i < 512; $i++) {
            $embedding[] = (mt_rand(-1000, 1000) / 1000);
        }
        
        // Normalize the vector
        $norm = sqrt(array_sum(array_map(fn($x) => $x * $x, $embedding)));
        if ($norm > 0) {
            $embedding = array_map(fn($x) => $x / $norm, $embedding);
        }
        
        return $embedding;
    }

    public function searchSimilarImages(array $queryEmbedding, int $limit = 20): array
    {
        // In production, you'd use a vector database like Pinecone or Weaviate
        // For demo, we'll calculate similarity in PHP
        $embeddings = \App\Models\ImageEmbedding::with('image')->get();
        $results = [];

        foreach ($embeddings as $embedding) {
            if (!$embedding->image) continue;
            
            $similarity = $embedding->calculateSimilarity($queryEmbedding);
            $results[] = [
                'image' => $embedding->image,
                'similarity' => $similarity,
            ];
        }

        // Sort by similarity (highest first)
        usort($results, fn($a, $b) => $b['similarity'] <=> $a['similarity']);

        return array_slice($results, 0, $limit);
    }
}