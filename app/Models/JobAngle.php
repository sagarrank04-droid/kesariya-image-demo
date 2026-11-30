<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobAngle extends Model
{
    use HasFactory;

    protected $fillable = [
        'vton_job_id',
        'angle_key',
        'angle_title',
        'output_image_path',
        'mask_image_path',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(VtonJob::class, 'vton_job_id');
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->output_image_path, 'http')) {
            return $this->output_image_path;
        }
        return asset('storage/' . $this->output_image_path);
    }
}
