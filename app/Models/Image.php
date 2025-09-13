<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'mime_type',
        'file_size',
        'width',
        'height',
        'album',
        'tags',
        'is_processed',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_processed' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($image) {
            if (empty($image->image_id)) {
                $image->image_id = Str::random(12);
            }
        });
    }

    public function embedding()
    {
        return $this->hasOne(ImageEmbedding::class, 'image_id', 'image_id');
    }

    public function getUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }

    public function scopeProcessed($query)
    {
        return $query->where('is_processed', true);
    }

    public function scopeByAlbum($query, $album)
    {
        return $query->where('album', $album);
    }

    public function scopeWithTags($query, $tags)
    {
        if (empty($tags)) {
            return $query;
        }

        return $query->where(function ($q) use ($tags) {
            foreach ($tags as $tag) {
                $q->orWhereJsonContains('tags', $tag);
            }
        });
    }
}