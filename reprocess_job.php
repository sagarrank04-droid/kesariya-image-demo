<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\VtonJob;
use App\Services\VtonPipelineService;

$service = new VtonPipelineService();

// Reprocess last 5 jobs
$jobs = VtonJob::with(['garment','angles'])->latest()->take(5)->get();

foreach ($jobs as $job) {
    echo "Processing Job: " . $job->id . " | " . ($job->garment->title ?? 'N/A') . PHP_EOL;
    $imagePath = storage_path('app/public/' . ($job->garment->original_image_path ?? ''));
    if (!file_exists($imagePath)) {
        echo "  Image NOT FOUND, skipping." . PHP_EOL;
        continue;
    }
    $job->update(['status' => 'queued', 'progress_percent' => 0]);
    $service->processJob($job);
    $job->refresh();
    echo "  Status: " . $job->status . " | Angles: " . $job->angles->count() . PHP_EOL;
    foreach ($job->angles as $angle) {
        $outPath = storage_path('app/public/' . $angle->output_image_path);
        $size = file_exists($outPath) ? round(filesize($outPath)/1024) . 'KB' : 'MISSING';
        echo "  [{$angle->angle_key}] $size  =>  http://127.0.0.1:8000/studio/job/{$job->id}" . PHP_EOL;
    }
    echo PHP_EOL;
}

echo "All done! Check in browser." . PHP_EOL;
