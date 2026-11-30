<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VtonJob extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'garment_id',
        'status',
        'progress_percent',
        'current_step_message',
        'target_angles',
        'compute_time_seconds',
        'estimated_cost_inr',
        'modal_execution_id',
        'error_message',
    ];

    protected $casts = [
        'target_angles' => 'array',
        'progress_percent' => 'integer',
        'compute_time_seconds' => 'float',
        'estimated_cost_inr' => 'float',
    ];

    public function garment(): BelongsTo
    {
        return $this->belongsTo(Garment::class);
    }

    public function angles(): HasMany
    {
        return $this->hasMany(JobAngle::class, 'vton_job_id');
    }
}
