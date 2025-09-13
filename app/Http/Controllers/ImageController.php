<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessImageEmbedding;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image as ImageProcessor;
use Inertia\Inertia;

class ImageController extends Controller
{
    public function index(Request $request)
    {
        $query = Image::query()->processed();

        if ($request->has('album') && $request->album) {
            $query->byAlbum($request->album);
        }

        if ($request->has('tags') && !empty($request->tags)) {
            $query->withTags($request->tags);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $images = $query->latest()->paginate(24);
        
        $albums = Image::distinct()->pluck('album')->filter()->values();
        $allTags = Image::whereNotNull('tags')
            ->get()
            ->pluck('tags')
            ->flatten()
            ->unique()
            ->values();

        return Inertia::render('Dashboard', [
            'images' => $images,
            'albums' => $albums,
            'tags' => $allTags,
            'filters' => $request->only(['album', 'tags', 'date_from', 'date_to']),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'album' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $file = $request->file('image');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('images', $fileName, 'public');

        // Get image dimensions
        $imageDimensions = getimagesize($file->getPathname());

        $image = Image::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'width' => $imageDimensions[0] ?? null,
            'height' => $imageDimensions[1] ?? null,
            'album' => $request->album,
            'tags' => $request->tags ?? [],
        ]);

        // Queue embedding generation
        ProcessImageEmbedding::dispatch($image->image_id);

        return redirect()->back()->with('success', 'Image uploaded successfully and is being processed.');
    }

    public function destroy(Image $image)
    {
        Storage::disk('public')->delete($image->file_path);
        $image->delete();

        return redirect()->back()->with('success', 'Image deleted successfully.');
    }
}