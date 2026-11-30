<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Garment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'original_image_path',
        'thumb_image_path',
        'mime_type',
        'file_size',
        'width',
        'height',
    ];

    public function jobs(): HasMany
    {
        return $this->hasMany(VtonJob::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->original_image_path, 'http')) {
            return $this->original_image_path;
        }
        return asset('storage/' . $this->original_image_path);
    }

    /**
     * Returns a browser-safe thumbnail URL.
     * For AVIF/WEBP uploads we generate a JPEG thumb on upload;
     * this accessor returns that JPEG path so <img> tags always work.
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumb_image_path) {
            return asset('storage/' . $this->thumb_image_path);
        }
        return $this->image_url;
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
