@extends('layouts.app')

@section('title', 'Studio Dashboard - Kesaria Textile Company Admin Panel')

@section('styles')
<style>
    /* Hero Banner */
    .hero-banner {
        position: relative;
        padding: 40px;
        overflow: hidden;
        border-radius: 20px;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 32px;
        align-items: center;
    }

    .hero-title {
        font-size: 36px;
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 14px;
        color: #0f172a;
    }

    .hero-subtitle {
        font-size: 15px;
        color: var(--text-secondary);
        line-height: 1.6;
        margin-bottom: 24px;
    }

    /* Step Pipeline Tracker Cards */
    .pipeline-tracker {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }

    .pipeline-step-card {
        background: #f8fafc;
        border: 1px solid var(--border-glass);
        padding: 14px;
        border-radius: 12px;
        transition: all 0.2s ease;
    }

    .pipeline-step-card:hover {
        background: #fff5f5;
        border-color: rgba(217, 28, 36, 0.3);
    }

    .step-num {
        font-size: 11px;
        font-weight: 700;
        color: var(--gold-primary);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 4px;
    }

    .step-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-primary);
    }

    /* Stat Badges */
    .metric-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 16px;
    }

    .metric-card {
        background: #f8fafc;
        border: 1px solid var(--border-glass);
        padding: 16px;
        border-radius: 12px;
    }

    .metric-val {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-primary);
        font-family: 'Outfit', sans-serif;
    }

    .metric-lbl {
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 2px;
    }

    @media (max-width: 992px) {
        .hero-grid { grid-template-columns: 1fr; }
        .pipeline-tracker { grid-template-columns: 1fr 1fr; }
    }
</style>
@endsection

@section('content')
<!-- Admin Top KPI Summary Row -->
<div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:24px;">
    <div class="glass-panel" style="padding:18px 20px; display:flex; align-items:center; justify-content:space-between; border-left:3px solid var(--gold-primary);">
        <div>
            <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.8px;">Total Rendered Angles</div>
            <div style="font-size:26px; font-weight:800; color:var(--text-primary); font-family:'Outfit',sans-serif; margin-top:4px;">{{ $stats['total_renders'] ?? 0 }}</div>
        </div>
        <div style="width:44px; height:44px; border-radius:12px; background:rgba(217,28,36,0.1); color:var(--gold-primary); display:flex; align-items:center; justify-content:center; font-size:18px;">
            <i class="fa-solid fa-layer-group"></i>
        </div>
    </div>

    <div class="glass-panel" style="padding:18px 20px; display:flex; align-items:center; justify-content:space-between; border-left:3px solid #10b981;">
        <div>
            <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.8px;">Avg Render Latency</div>
            <div style="font-size:26px; font-weight:800; color:#059669; font-family:'Outfit',sans-serif; margin-top:4px;">{{ $stats['avg_compute_sec'] ?? '5.8' }}s</div>
        </div>
        <div style="width:44px; height:44px; border-radius:12px; background:rgba(16,185,129,0.12); color:#059669; display:flex; align-items:center; justify-content:center; font-size:18px;">
            <i class="fa-solid fa-gauge-high"></i>
        </div>
    </div>

    <div class="glass-panel" style="padding:18px 20px; display:flex; align-items:center; justify-content:space-between; border-left:3px solid #3b82f6;">
        <div>
            <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.8px;">Cost / 4-Angle Outfit</div>
            <div style="font-size:26px; font-weight:800; color:var(--text-primary); font-family:'Outfit',sans-serif; margin-top:4px;">{{ $stats['cost_per_outfit'] ?? '₹0.48' }}</div>
        </div>
        <div style="width:44px; height:44px; border-radius:12px; background:rgba(59,130,246,0.12); color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:18px;">
            <i class="fa-solid fa-indian-rupee-sign"></i>
        </div>
    </div>

    <div class="glass-panel" style="padding:18px 20px; display:flex; align-items:center; justify-content:space-between; border-left:3px solid #f43f5e;">
        <div>
            <div style="font-size:11.5px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.8px;">Color & BG Accuracy</div>
            <div style="font-size:26px; font-weight:800; color:var(--gold-primary); font-family:'Outfit',sans-serif; margin-top:4px;">99.4% <span style="font-size:12px; color:#059669; font-weight:600;">Pure White</span></div>
        </div>
        <div style="width:44px; height:44px; border-radius:12px; background:rgba(244,63,94,0.12); color:#e11d48; display:flex; align-items:center; justify-content:center; font-size:18px;">
            <i class="fa-solid fa-palette"></i>
        </div>
    </div>
</div>

<!-- Hero Specification Banner -->
<div class="glass-panel-gold hero-banner">
    <div class="hero-grid">
        <div>
            <div style="display:inline-flex; align-items:center; gap:8px; padding:4px 12px; border-radius:999px; background:rgba(217,28,36,0.08); border:1px solid rgba(217,28,36,0.25); font-size:12px; font-weight:700; color:var(--gold-primary); margin-bottom:12px;">
                <i class="fa-solid fa-wand-magic-sparkles"></i> AI Virtual Mannequin Module v2.4
            </div>
            <h1 class="hero-title">Indian Ethnic Wear Multi-Angle Try-On</h1>
            <p class="hero-subtitle">
                Upload raw un-draped photos of <strong>Sarees, Kurtis, and Lehengas</strong>. Our BiRefNet segmentation and CatVTON drape engine generates <strong>4 photorealistic mannequin poses</strong> (Front, Side 45°, Back 180°, and Neckline Close-Up) in &lt;6 seconds.
            </p>

            <div class="pipeline-tracker">
                <div class="pipeline-step-card">
                    <div class="step-num">Step 1 & 2</div>
                    <div class="step-title">Garment Upload & Validation</div>
                </div>
                <div class="pipeline-step-card">
                    <div class="step-num">Step 3 & 4</div>
                    <div class="step-title">BiRefNet Mask Isolation</div>
                </div>
                <div class="pipeline-step-card">
                    <div class="step-num">Step 5</div>
                    <div class="step-title">CatVTON Multi-Angle Drape</div>
                </div>
                <div class="pipeline-step-card">
                    <div class="step-num">Step 6 & 7</div>
                    <div class="step-title">4K Viewport & ZIP Export</div>
                </div>
            </div>
        </div>

        <!-- Cost & Architecture Telemetry Card -->
        <div class="glass-panel" style="padding: 24px; border: 1px solid rgba(217, 28, 36, 0.22);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 style="font-size:16px; font-weight:700;"><i class="fa-solid fa-server" style="color:var(--gold-primary); margin-right:8px;"></i> Cloud Infrastructure</h3>
                <span class="badge-live" style="font-size:11px;">Scale to Zero</span>
            </div>

            <div style="font-size:13px; color:var(--text-secondary); line-height:1.6; margin-bottom:16px;">
                Inference runs on <strong>Modal.com Serverless GPU (Nvidia L4 - 24GB VRAM)</strong>. Container spins up in &lt;1s and auto-terminates after rendering.
            </div>

            <div class="metric-grid">
                <div class="metric-card">
                    <div class="metric-val" style="color:#059669;">₹0.12</div>
                    <div class="metric-lbl">Cost Per Angle (6s)</div>
                </div>
                <div class="metric-card">
                    <div class="metric-val" style="color:var(--gold-primary);">₹0.48</div>
                    <div class="metric-lbl">Complete Outfit (4 Angles)</div>
                </div>
                <div class="metric-card">
                    <div class="metric-val">5.8s</div>
                    <div class="metric-lbl">Average Inference Latency</div>
                </div>
                <div class="metric-card">
                    <div class="metric-val" style="color:#2563eb;">₹0.00</div>
                    <div class="metric-lbl">50 Outfits/day (Free Tier)</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
