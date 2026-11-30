@extends('layouts.app')

@section('title', '4-Angle Mannequin Studio - ' . ($job->garment->title ?? 'Virtual Try-On'))

@section('styles')
<style>
    .studio-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .job-title {
        font-size: 26px;
        font-weight: 700;
        color: var(--text-primary);
    }

    /* Angle Tab Switchers */
    .angle-tabs {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
        background: #ffffff;
        padding: 8px;
        border-radius: 14px;
        border: 1px solid var(--border-glass);
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
        flex-wrap: wrap;
    }

    .angle-tab {
        flex: 1;
        min-width: 160px;
        padding: 12px 18px;
        border-radius: 10px;
        background: transparent;
        border: 1px solid transparent;
        color: var(--text-secondary);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
    }

    .angle-tab:hover {
        background: #f8fafc;
        color: var(--text-primary);
    }

    .angle-tab.active {
        background: #fff5f5;
        border-color: rgba(217, 28, 36, 0.3);
        color: var(--gold-primary);
        box-shadow: 0 4px 12px rgba(217, 28, 36, 0.08);
    }

    .angle-tab.active i {
        color: var(--gold-primary);
    }

    /* Main Stage */
    .stage-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 28px;
    }

    /* Studio Viewport Canvas */
    .viewport-box {
        position: relative;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--border-glass);
        box-shadow: 0 15px 35px -10px rgba(15, 23, 42, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 580px;
    }

    .viewport-img {
        max-width: 100%;
        max-height: 720px;
        object-fit: contain;
        display: block;
        transition: opacity 0.3s ease;
    }

    /* Interactive Before/After Compare Slider Container */
    .compare-container {
        position: relative;
        width: 100%;
        height: 640px;
        overflow: hidden;
        user-select: none;
    }

    .compare-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .compare-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 50%;
        height: 100%;
        overflow: hidden;
        border-right: 2px solid var(--gold-primary);
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.5);
    }

    .compare-slider-handle {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--gold-gradient);
        color: #000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        cursor: ew-resize;
        box-shadow: 0 0 20px rgba(212, 175, 55, 0.8);
        z-index: 10;
    }

    .compare-badge {
        position: absolute;
        bottom: 16px;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        backdrop-filter: blur(8px);
    }

    .badge-before {
        left: 16px;
        background: rgba(0, 0, 0, 0.8);
        color: #fff;
        border: 1px solid var(--border-glass);
    }

    .badge-after {
        right: 16px;
        background: rgba(212, 175, 55, 0.9);
        color: #000;
    }

    /* 4 Angles Thumbnail Row */
    .thumbs-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 16px;
    }

    .thumb-card {
        background: #ffffff;
        border: 1px solid var(--border-glass);
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .thumb-card:hover, .thumb-card.active {
        border-color: var(--gold-primary);
        transform: translateY(-2px);
    }

    .thumb-img {
        width: 100%;
        height: 120px;
        object-fit: contain;
        background: #fff;
    }

    .thumb-caption {
        padding: 8px 10px;
        font-size: 11px;
        font-weight: 600;
        text-align: center;
        background: #f8fafc;
        color: var(--text-secondary);
        border-top: 1px solid var(--border-glass);
    }

    /* Telemetry & Specifications Accordion */
    .telemetry-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-glass);
        font-size: 13px;
    }

    .telemetry-label {
        color: var(--text-secondary);
    }

    .telemetry-val {
        color: var(--text-primary);
        font-weight: 600;
        text-align: right;
    }

    @media (max-width: 992px) {
        .stage-grid { grid-template-columns: 1fr; }
        .thumbs-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection

@section('content')
<!-- Top Studio Header -->
<div class="studio-header">
    <div>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">
            <a href="{{ route('studio.history') }}" style="color:var(--text-secondary); font-size:13px; text-decoration:none; font-weight:600;">
                <i class="fa-solid fa-arrow-left"></i> Back to Draping History
            </a>
            <span style="color:var(--text-muted);">&bull;</span>
            <span style="color:var(--gold-primary); font-size:13px; font-weight:700; text-transform:uppercase;">
                {{ $job->garment->category }} Module
            </span>
        </div>
        <h1 class="job-title">{{ $job->garment->title ?? 'Virtual Mannequin Try-On Studio' }}</h1>
    </div>

    <!-- Actions Bar -->
    <div style="display:flex; gap:12px; align-items:center;">
        <a href="{{ route('studio.downloadZip', $job->id) }}" class="btn btn-gold" id="btn-download-zip">
            <i class="fa-solid fa-file-zipper"></i> Download All 4 Angles (ZIP)
        </a>
        <a href="{{ route('studio.create') }}" class="btn btn-secondary">
            <i class="fa-solid fa-plus"></i> Drape Another
        </a>
    </div>
</div>

<!-- 4-Angle Switcher Tabs -->
<div class="angle-tabs">
    <div class="angle-tab active" data-angle="front" onclick="switchAngle('front')">
        <i class="fa-solid fa-person-dress"></i>
        <div>
            <div>Front View</div>
            <div style="font-size:10px; color:var(--text-muted);">Pallu & Pleat Drape</div>
        </div>
    </div>
    <div class="angle-tab" data-angle="side" onclick="switchAngle('side')">
        <i class="fa-solid fa-person-walking"></i>
        <div>
            <div>Side 45° Profile</div>
            <div style="font-size:10px; color:var(--text-muted);">Contour & Volume</div>
        </div>
    </div>
    <div class="angle-tab" data-angle="back" onclick="switchAngle('back')">
        <i class="fa-solid fa-shirt"></i>
        <div>
            <div>Back 180° View</div>
            <div style="font-size:10px; color:var(--text-muted);">Border & Tassel Fall</div>
        </div>
    </div>
    <div class="angle-tab" data-angle="closeup" onclick="switchAngle('closeup')">
        <i class="fa-solid fa-magnifying-glass-plus"></i>
        <div>
            <div>Top Detail Close-Up</div>
            <div style="font-size:10px; color:var(--text-muted);">Zari & Neckline Macro</div>
        </div>
    </div>
    <div class="angle-tab" data-angle="compare" onclick="switchAngle('compare')">
        <i class="fa-solid fa-code-compare"></i>
        <div>
            <div>Before / After Slider</div>
            <div style="font-size:10px; color:var(--text-muted);">Original vs Mannequin</div>
        </div>
    </div>
</div>

<!-- Error Alert if Job Failed -->
@if($job->status === 'failed')
<div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.4); border-radius: 12px; padding: 18px 24px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 14px;">
        <i class="fa-solid fa-triangle-exclamation" style="color: #ef4444; font-size: 22px;"></i>
        <div>
            <div style="color: #fff; font-weight: 700; font-size: 14px;">Pipeline Notice / Workspace Alert</div>
            <div style="color: var(--text-secondary); font-size: 13px; margin-top: 2px;">{{ $job->error_message ?? $job->current_step_message }}</div>
        </div>
    </div>
    <a href="{{ route('studio.index') }}" class="btn btn-gold" style="white-space: nowrap;">
        <i class="fa-solid fa-rotate-right"></i> Try Again
    </a>
</div>
@endif

<!-- Studio Main Stage -->
<div class="stage-grid">
    <!-- Left: HD Studio Viewport & Slider -->
    <div>
        <div class="viewport-box" id="viewport-container">
            <!-- Single Angle View Mode -->
            <div id="single-view-mode" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; position:relative;">
                <img id="main-viewport-img" class="viewport-img" src="{{ asset('storage/' . ($anglesGrouped['front']->output_image_path ?? '')) }}" alt="Virtual Mannequin Front View" />
                
                <!-- Floating Viewport Badge -->
                <div style="position:absolute; top:20px; left:20px; background:rgba(15,23,42,0.85); backdrop-filter:blur(8px); padding:8px 14px; border-radius:10px; border:1px solid var(--border-glass); font-size:12px; color:#fff;">
                    <span style="color:var(--gold-primary); font-weight:700;" id="active-angle-label">FRONT ANGLE VIEW</span> &bull; 800&times;1100 HD
                </div>

                <!-- High-Res Download Button -->
                <a id="btn-download-single" href="{{ asset('storage/' . ($anglesGrouped['front']->output_image_path ?? '')) }}" download="Kesariya_Front_Angle.jpg" 
                   style="position:absolute; bottom:20px; right:20px; background:rgba(0,0,0,0.8); backdrop-filter:blur(8px); color:#fff; border:1px solid var(--border-glass); padding:8px 16px; border-radius:8px; font-size:12px; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:6px; transition:0.2s;" onmouseover="this.style.borderColor='var(--gold-primary)'" onmouseout="this.style.borderColor='var(--border-glass)'">
                    <i class="fa-solid fa-download"></i> Download Angle JPG
                </a>
            </div>

            <!-- Interactive Before/After Compare Slider Mode (Hidden by default) -->
            <div id="compare-mode" class="compare-container" style="display:none;">
                <!-- Draped Mannequin (Background) -->
                <img class="compare-img" id="compare-bg" src="{{ asset('storage/' . ($anglesGrouped['front']->output_image_path ?? '')) }}" alt="Draped Mannequin" />
                
                <!-- Original Garment (Foreground Overlay) -->
                <div class="compare-overlay" id="slider-overlay">
                    <img class="compare-img" id="compare-fg" style="width:100%; min-width: 600px;" src="{{ $job->garment->thumbnail_url }}" alt="Original Garment" />
                </div>

                <!-- Drag Handle -->
                <div class="compare-slider-handle" id="slider-handle">
                    <i class="fa-solid fa-arrows-left-right"></i>
                </div>

                <!-- Labels -->
                <div class="compare-badge badge-before">
                    <i class="fa-solid fa-camera"></i> 1. Original Garment
                </div>
                <div class="compare-badge badge-after">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> 2. Draped Mannequin
                </div>
            </div>
        </div>

        <!-- 4 Angles Thumbnails Grid -->
        <div class="thumbs-grid">
            @foreach(['front' => 'Front Angle', 'side' => 'Side 45°', 'back' => 'Back 180°', 'closeup' => 'Top Close-Up'] as $key => $title)
                @if(isset($anglesGrouped[$key]))
                <div class="thumb-card {{ $key === 'front' ? 'active' : '' }}" id="thumb-{{ $key }}" onclick="switchAngle('{{ $key }}')">
                    <img class="thumb-img" src="{{ asset('storage/' . $anglesGrouped[$key]->output_image_path) }}" alt="{{ $title }}">
                    <div class="thumb-caption">{{ $title }}</div>
                </div>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Right: Technical Specification & Cost Breakdown -->
    <div>
        <!-- Pipeline Execution Card -->
        <div class="glass-panel" style="padding: 24px; margin-bottom: 24px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h3 style="font-size:16px; font-weight:700; color:var(--text-primary);">
                    <i class="fa-solid fa-microchip" style="color:var(--gold-primary); margin-right:8px;"></i>
                    Modal Pipeline Telemetry
                </h3>
                <span class="badge-live" style="font-size:11px;">Completed</span>
            </div>

            <div class="telemetry-item">
                <span class="telemetry-label">Execution ID</span>
                <span class="telemetry-val" style="font-family:monospace; font-size:12px; color:var(--gold-primary);">{{ $job->modal_execution_id ?? 'modal-exec-' . substr($job->id,0,8) }}</span>
            </div>
            <div class="telemetry-item">
                <span class="telemetry-label">Serverless GPU Target</span>
                <span class="telemetry-val">Nvidia L4 (24GB VRAM)</span>
            </div>
            <div class="telemetry-item">
                <span class="telemetry-label">Segmentation Engine</span>
                <span class="telemetry-val" style="color:#059669;">BiRefNet Garment Masking</span>
            </div>
            <div class="telemetry-item">
                <span class="telemetry-label">Virtual Try-On Engine</span>
                <span class="telemetry-val" style="color:var(--gold-primary);">CatVTON / IDM-VTON Mesh</span>
            </div>
            <div class="telemetry-item">
                <span class="telemetry-label">Total Compute Time</span>
                <span class="telemetry-val">{{ $job->compute_time_seconds }}s (6s / outfit)</span>
            </div>
            <div class="telemetry-item">
                <span class="telemetry-label">Billed Compute Cost</span>
                <span class="telemetry-val" style="color:#059669; font-size:15px;">₹{{ number_format($job->estimated_cost_inr, 2) }} (48 Paise)</span>
            </div>
            <div class="telemetry-item" style="border-bottom:none;">
                <span class="telemetry-label">Auto-Shutdown (Scale-to-Zero)</span>
                <span class="telemetry-val" style="color:#2563eb;"><i class="fa-solid fa-check"></i> Scaled to Zero</span>
            </div>
        </div>

        <!-- Garment Asset Details -->
        <div class="glass-panel" style="padding: 24px;">
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 14px; color:var(--text-primary);">
                <i class="fa-solid fa-image" style="color:var(--gold-primary); margin-right: 8px;"></i>
                Original Upload Asset
            </h3>

            <div style="display:flex; gap:16px; align-items:center; margin-bottom:16px;">
                <img src="{{ $job->garment->thumbnail_url }}" style="width:72px; height:96px; object-fit:cover; border-radius:8px; border:1px solid var(--border-glass);" alt="Garment Thumbnail">
                <div>
                    <div style="font-size:14px; font-weight:600; color:var(--text-primary);">{{ $job->garment->title ?? 'Garment Fabric' }}</div>
                    <div style="font-size:12px; color:var(--text-secondary); margin-top:2px;">Category: <strong>{{ ucfirst($job->garment->category) }}</strong></div>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">Size: {{ $job->garment->formatted_size }} &bull; Format: {{ $job->garment->mime_type ?? 'image/jpeg' }}</div>
                </div>
            </div>

            <div style="background:#f8fafc; border:1px solid var(--border-glass); border-radius:10px; padding:12px; font-size:12px; color:var(--text-secondary); line-height:1.5;">
                <i class="fa-solid fa-circle-info" style="color:var(--gold-primary); margin-right:4px;"></i>
                Texture, border embroidery, and pallu orientation are isolated and mapped dynamically to the mannequin mesh with natural cloth folds.
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const angleUrls = {
        front: "{{ isset($anglesGrouped['front']) ? asset('storage/' . $anglesGrouped['front']->output_image_path) : '' }}",
        side: "{{ isset($anglesGrouped['side']) ? asset('storage/' . $anglesGrouped['side']->output_image_path) : '' }}",
        back: "{{ isset($anglesGrouped['back']) ? asset('storage/' . $anglesGrouped['back']->output_image_path) : '' }}",
        closeup: "{{ isset($anglesGrouped['closeup']) ? asset('storage/' . $anglesGrouped['closeup']->output_image_path) : '' }}"
    };

    const angleLabels = {
        front: "FRONT ANGLE DRAPING",
        side: "SIDE 45° PROFILE DRApe",
        back: "BACK 180° VIEW & BORDER",
        closeup: "TOP DETAIL & NECKLINE CLOSE-UP"
    };

    const singleMode = document.getElementById('single-view-mode');
    const compareMode = document.getElementById('compare-mode');
    const viewportImg = document.getElementById('main-viewport-img');
    const angleLabel = document.getElementById('active-angle-label');
    const downloadSingleBtn = document.getElementById('btn-download-single');

    function switchAngle(angleKey) {
        // Update tab styles
        document.querySelectorAll('.angle-tab').forEach(tab => {
            tab.classList.toggle('active', tab.getAttribute('data-angle') === angleKey);
        });

        // Update thumb styles
        document.querySelectorAll('.thumb-card').forEach(t => t.classList.remove('active'));
        const activeThumb = document.getElementById('thumb-' + angleKey);
        if (activeThumb) activeThumb.classList.add('active');

        if (angleKey === 'compare') {
            singleMode.style.display = 'none';
            compareMode.style.display = 'block';
            initCompareSlider();
        } else {
            compareMode.style.display = 'none';
            singleMode.style.display = 'flex';
            
            if (angleUrls[angleKey]) {
                viewportImg.style.opacity = '0.3';
                setTimeout(() => {
                    viewportImg.src = angleUrls[angleKey];
                    viewportImg.style.opacity = '1';
                }, 100);

                angleLabel.innerText = angleLabels[angleKey] || (angleKey.toUpperCase() + " VIEW");
                downloadSingleBtn.href = angleUrls[angleKey];
                downloadSingleBtn.download = "Kesariya_" + angleKey + "_Angle.jpg";
            }
        }
    }

    // Before/After Slider Interaction
    let isDragging = false;
    const sliderOverlay = document.getElementById('slider-overlay');
    const sliderHandle = document.getElementById('slider-handle');
    const compareContainer = document.getElementById('compare-mode');

    function initCompareSlider() {
        setSliderPosition(50);
    }

    function setSliderPosition(percentage) {
        percentage = Math.max(5, Math.min(95, percentage));
        sliderOverlay.style.width = percentage + '%';
        sliderHandle.style.left = percentage + '%';
    }

    compareContainer.addEventListener('mousedown', () => isDragging = true);
    window.addEventListener('mouseup', () => isDragging = false);
    compareContainer.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        const rect = compareContainer.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const percentage = (x / rect.width) * 100;
        setSliderPosition(percentage);
    });

    // Touch events for mobile/tablet
    compareContainer.addEventListener('touchmove', (e) => {
        const rect = compareContainer.getBoundingClientRect();
        const x = e.touches[0].clientX - rect.left;
        const percentage = (x / rect.width) * 100;
        setSliderPosition(percentage);
    });
</script>
@endsection
