<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImageEmbedding extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_id',
        'embedding',
        'model_version',
    ];

    protected $casts = [
        'embedding' => 'array',
    ];

    public function image()
    {
        return $this->belongsTo(Image::class, 'image_id', 'image_id');
    }

    public function calculateSimilarity(array $queryEmbedding): float
    {
        $embedding = $this->embedding;
        
        if (!$embedding || count($embedding) !== count($queryEmbedding)) {
            return 0.0;
        }

        // Calculate cosine similarity
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        for ($i = 0; $i < count($embedding); $i++) {
            $dotProduct += $embedding[$i] * $queryEmbedding[$i];
            $normA += $embedding[$i] ** 2;
            $normB += $queryEmbedding[$i] ** 2;
        }

        if ($normA === 0 || $normB === 0) {
            return 0.0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}