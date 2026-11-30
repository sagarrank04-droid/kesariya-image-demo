<?php

namespace App\Http\Controllers;

use App\Models\Garment;
use App\Models\VtonJob;
use App\Models\JobAngle;
use App\Services\VtonPipelineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class GarmentController extends Controller
{
    protected VtonPipelineService $pipelineService;

    public function __construct(VtonPipelineService $pipelineService)
    {
        $this->pipelineService = $pipelineService;
    }

    /**
     * Studio Dashboard & Upload Page
     */
    public function index()
    {
        $recentJobs = VtonJob::whereHas('garment')
            ->with(['garment', 'angles'])
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'total_renders' => VtonJob::where('status', 'completed')->count() * 4,
            'avg_compute_sec' => round(VtonJob::where('status', 'completed')->avg('compute_time_seconds') ?: 5.8, 1),
            'cost_per_outfit' => '₹0.48',
            'cost_per_image' => '₹0.12',
            'gpu_tier' => 'Nvidia L4 (24GB)',
            'scale_mode' => 'Scale-to-Zero (Active)',
        ];

        return view('studio.index', compact('recentJobs', 'stats'));
    }

    /**
     * New Draping Job Page (Upload Form, Presets & Recent Renders)
     */
    public function create()
    {
        $recentJobs = VtonJob::whereHas('garment')
            ->with(['garment', 'angles'])
            ->latest()
            ->take(8)
            ->get();

        return view('studio.create', compact('recentJobs'));
    }

    /**
     * Draping History Page (Full Table of All Created Draping Jobs)
     */
    public function history()
    {
        $jobs = VtonJob::whereHas('garment')
            ->with(['garment', 'angles'])
            ->latest()
            ->get();

        return view('studio.history', compact('jobs'));
    }

    /**
     * Handle Garment Upload & Trigger Try-On Job
     */
    public function store(Request $request)
    {
        $request->validate([
            'category'       => 'required|string|in:saree,kurti,lehenga,anarkali,choli',
            'title'          => 'nullable|string|max:255',
            'image'          => 'nullable|file|mimes:jpeg,png,jpg,webp,avif|max:25600',
            'sample_preset'  => 'nullable|string',
            'mannequin_type' => 'nullable|string|in:torso,fullbody',
        ]);

        $category       = $request->input('category', 'saree');
        $mannequinType  = $request->input('mannequin_type', 'torso');
        $title = $request->input('title') ?: ucfirst($category) . ' Drape ' . date('d M H:i');

        // Check if user uploaded a file or selected a preset
        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $ext      = strtolower($file->getClientOriginalExtension());
            $filename = 'garment_' . time() . '_' . Str::random(8) . '.' . $ext;
            $path     = $file->storeAs('garments', $filename, 'public');
            $mime     = $file->getClientMimeType();
            $size     = $file->getSize();

            // getimagesize() doesn't support AVIF in all PHP versions, use fallback
            $fullPath  = Storage::disk('public')->path($path);
            $imageInfo = @getimagesize($fullPath);
            if ($imageInfo) {
                $width  = $imageInfo[0];
                $height = $imageInfo[1];
            } elseif (in_array($ext, ['avif', 'webp']) && function_exists('imagecreatefromavif')) {
                // Try loading via GD to get dimensions
                $gdImg  = $ext === 'avif' ? @imagecreatefromavif($fullPath) : @imagecreatefromwebp($fullPath);
                $width  = $gdImg ? imagesx($gdImg) : null;
                $height = $gdImg ? imagesy($gdImg) : null;
                if ($gdImg) imagedestroy($gdImg);
            } else {
                $width = $height = null;
            }

            // Generate a JPEG preview thumbnail for browser compatibility (AVIF/WEBP)
            $thumbPath = null;
            if (in_array($ext, ['avif', 'webp'])) {
                $thumbFilename = 'garment_thumb_' . time() . '_' . Str::random(8) . '.jpg';
                $thumbRelPath  = 'garments/' . $thumbFilename;
                $thumbAbsPath  = Storage::disk('public')->path($thumbRelPath);
                $gdSrc = $ext === 'avif'
                    ? (function_exists('imagecreatefromavif') ? @imagecreatefromavif($fullPath) : null)
                    : (function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($fullPath) : null);
                if ($gdSrc) {
                    imagejpeg($gdSrc, $thumbAbsPath, 92);
                    imagedestroy($gdSrc);
                    $thumbPath = $thumbRelPath;
                }
            }
        } else {
            // Generate or pick preset sample garment
            $preset    = $request->input('sample_preset', 'royal_saree');
            $path      = $this->createSampleGarmentAsset($preset, $category);
            $mime      = 'image/jpeg';
            $size      = Storage::disk('public')->size($path);
            $width     = 1000;
            $height    = 1400;
            $thumbPath = null;
        }

        $garment = Garment::create([
            'title'               => $title,
            'category'            => $category,
            'original_image_path' => $path,
            'thumb_image_path'    => $thumbPath ?? null,
            'mime_type'           => $mime,
            'file_size'           => $size,
            'width'               => $width,
            'height'              => $height,
        ]);

        $job = VtonJob::create([
            'garment_id'           => $garment->id,
            'status'               => 'queued',
            'progress_percent'     => 10,
            'current_step_message' => 'Validating garment upload and queuing Modal.com worker...',
            'target_angles'        => ['front', 'side', 'back', 'closeup'],
            'estimated_cost_inr'   => 0.48,
        ]);

        // Process job
        try {
            $this->pipelineService->processJob($job, $mannequinType);
        } catch (\Throwable $e) {
            \Log::error('VTON processJob failed: ' . $e->getMessage());
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'job_id' => $job->id,
                'redirect_url' => route('studio.show', $job->id),
            ]);
        }

        return redirect()->route('studio.show', $job->id);
    }

    /**
     * Studio View for 4 Angles, Before/After & Downloads
     */
    public function show(string $id)
    {
        $job = VtonJob::with(['garment', 'angles'])->findOrFail($id);
        
        $anglesGrouped = $job->angles->keyBy('angle_key');

        return view('studio.show', compact('job', 'anglesGrouped'));
    }

    /**
     * Polling endpoint for live job status
     */
    public function status(string $id)
    {
        $job = VtonJob::with('angles')->findOrFail($id);

        return response()->json([
            'status' => $job->status,
            'progress' => $job->progress_percent,
            'message' => $job->current_step_message,
            'compute_time' => $job->compute_time_seconds,
            'estimated_cost' => $job->estimated_cost_inr,
            'angles_count' => $job->angles->count(),
        ]);
    }

    /**
     * Download all 4 angles as a ZIP archive
     */
    public function downloadZip(string $id)
    {
        $job = VtonJob::with(['garment', 'angles'])->findOrFail($id);

        $zipFileName = 'Kesariya_AI_Mannequin_' . $job->garment->category . '_' . substr($job->id, 0, 8) . '.zip';
        $zipPath = Storage::disk('public')->path('vton_outputs/' . $zipFileName);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($job->angles as $angle) {
                $filePath = Storage::disk('public')->path($angle->output_image_path);
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, "{$angle->angle_key}_{$angle->angle_title}.jpg");
                }
            }
            $zip->close();
        }

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    /**
     * Generate synthetic sample garment texture for quick demo
     */
    protected function createSampleGarmentAsset(string $preset, string $category): string
    {
        $relPath = 'garments/sample_' . $preset . '.jpg';
        $fullPath = Storage::disk('public')->path($relPath);

        if (!file_exists(dirname($fullPath))) {
            Storage::disk('public')->makeDirectory('garments');
        }

        if (file_exists($fullPath)) {
            return $relPath;
        }

        $w = 900;
        $h = 1300;
        $img = imagecreatetruecolor($w, $h);

        // Palette presets
        if ($preset === 'emerald_kurti') {
            $baseR = 12; $baseG = 95; $baseB = 75; // Emerald
            $accentR = 212; $accentG = 175; $accentB = 55; // Gold
            $title = 'Royal Emerald Silk Kurti';
        } elseif ($preset === 'navy_lehenga') {
            $baseR = 18; $baseG = 34; $baseB = 78; // Midnight Navy
            $accentR = 230; $accentG = 190; $accentB = 80; // Zari
            $title = 'Heritage Navy Bridal Lehenga';
        } else {
            $baseR = 168; $baseG = 24; $baseB = 45; // Crimson Banarasi
            $accentR = 245; $accentG = 197; $accentB = 40; // Gold Brocade
            $title = 'Banarasi Silk Crimson Saree';
        }

        $bgCol = imagecolorallocate($img, $baseR, $baseG, $baseB);
        imagefilledrectangle($img, 0, 0, $w, $h, $bgCol);

        // Ornate Zari Pattern Grid
        $gold = imagecolorallocatealpha($img, $accentR, $accentG, $accentB, 40);
        for ($x = 40; $x < $w; $x += 60) {
            for ($y = 40; $y < $h; $y += 60) {
                imagefilledellipse($img, $x, $y, 18, 18, $gold);
                imageline($img, $x - 10, $y, $x + 10, $y, $gold);
                imageline($img, $x, $y - 10, $x, $y + 10, $gold);
            }
        }

        // Heavy Gold Pallu / Border
        $solidGold = imagecolorallocate($img, $accentR, $accentG, $accentB);
        imagefilledrectangle($img, 40, 80, $w - 40, 220, $solidGold);
        imagefilledrectangle($img, 40, $h - 220, $w - 40, $h - 80, $solidGold);

        // Card Label
        $cardBg = imagecolorallocatealpha($img, 15, 23, 42, 30);
        imagefilledrectangle($img, 50, $h / 2 - 80, $w - 50, $h / 2 + 80, $cardBg);

        $white = imagecolorallocate($img, 255, 255, 255);
        imagestring($img, 5, 80, $h / 2 - 30, "KESARIYA ETHNIC ATELIER - SAMPLE FABRIC", $solidGold);
        imagestring($img, 4, 80, $h / 2, $title . " (" . strtoupper($category) . ")", $white);
        imagestring($img, 3, 80, $h / 2 + 30, "High-Resolution Zari & Embroidery Pattern for VTON Drape", $white);

        imagejpeg($img, $fullPath, 95);
        imagedestroy($img);

        return $relPath;
    }
}
