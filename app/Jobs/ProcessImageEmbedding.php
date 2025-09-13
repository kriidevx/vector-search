<?php

namespace App\Jobs;

use App\Models\Image;
use App\Models\ImageEmbedding;
use App\Services\EmbeddingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessImageEmbedding implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $imageId
    ) {}

    public function handle(EmbeddingService $embeddingService): void
    {
        $image = Image::where('image_id', $this->imageId)->first();
        
        if (!$image) {
            Log::error("Image not found: {$this->imageId}");
            return;
        }

        try {
            // Generate embedding for the image
            $embedding = $embeddingService->generateImageEmbedding($image->file_path);
            
            // Store embedding
            ImageEmbedding::updateOrCreate(
                ['image_id' => $image->image_id],
                [
                    'embedding' => $embedding,
                    'model_version' => 'clip-vit-b-32',
                ]
            );

            // Mark image as processed
            $image->update(['is_processed' => true]);
            
            Log::info("Processed embedding for image: {$this->imageId}");
            
        } catch (\Exception $e) {
            Log::error("Failed to process embedding for image {$this->imageId}: " . $e->getMessage());
            throw $e;
        }
    }
}