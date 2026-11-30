@extends('layouts.app')

@section('title', 'New Draping Job - Kesaria Textile Company Admin Panel')

@section('styles')
<style>
    /* Full-Width Layout for Drape New Garment */
    .studio-single-wrap {
        width: 100%;
        max-width: 100%;
        margin: 0;
    }

    /* Upload & Form Box */
    .upload-box {
        padding: 20px 24px;
    }

    .category-pills {
        display: flex;
        gap: 10px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .category-pill {
        flex: 1;
        min-width: 85px;
        text-align: center;
        padding: 8px 10px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid var(--border-glass);
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-secondary);
        user-select: none;
    }

    .category-pill.active, .category-pill:hover {
        background: #fff5f5;
        border-color: var(--gold-primary);
        color: var(--gold-primary);
    }

    .category-pill i {
        display: block;
        font-size: 15px;
        margin-bottom: 4px;
        color: var(--gold-primary);
    }

    /* Drag & Drop Zone */
    .dropzone {
        border: 2px dashed rgba(217, 28, 36, 0.35);
        background: #fcfcfd;
        border-radius: 14px;
        padding: 18px 16px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .dropzone:hover, .dropzone.dragover {
        border-color: var(--gold-primary);
        background: #fff5f5;
        transform: scale(1.005);
    }

    .dropzone-icon {
        width: 44px;
        height: 44px;
        margin: 0 auto 8px;
        border-radius: 50%;
        background: rgba(217, 28, 36, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: var(--gold-primary);
    }

    .preview-container {
        display: none;
        position: relative;
        margin-top: 8px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid rgba(217, 28, 36, 0.3);
        max-height: 170px;
    }

    .preview-img {
        width: 100%;
        height: 170px;
        object-fit: cover;
    }

    .preview-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(8px);
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 11px;
        color: #fff;
    }

    /* Fullscreen Progress Bar Overlay on Submit */
    .submit-loader-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .submit-loader-overlay.active {
        display: flex;
    }

    .loader-card {
        background: #ffffff;
        border: 1px solid rgba(217, 28, 36, 0.22);
        border-radius: 20px;
        padding: 30px 34px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.14);
        max-width: 460px;
        width: 92%;
    }

    .progress-percent-big {
        font-size: 38px;
        font-weight: 800;
        font-family: 'Outfit', sans-serif;
        color: var(--gold-primary);
        line-height: 1;
        margin-bottom: 8px;
    }

    .progress-track {
        width: 100%;
        height: 14px;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        margin: 14px 0 12px;
        position: relative;
    }

    .progress-fill {
        height: 100%;
        width: 0%;
        background: var(--gold-gradient);
        border-radius: 999px;
        transition: width 0.35s ease;
        position: relative;
    }

    .progress-fill::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(255, 255, 255, 0) 0%,
            rgba(255, 255, 255, 0.35) 50%,
            rgba(255, 255, 255, 0) 100%
        );
        animation: shimmerBar 1.4s infinite;
    }

    @keyframes shimmerBar {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    .progress-steps-row {
        display: flex;
        justify-content: space-between;
        gap: 6px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
    }

    .p-step.done {
        color: #059669;
    }

    .p-step.active {
        color: var(--gold-primary);
        font-weight: 700;
    }
</style>
@endsection

@section('content')
<!-- Fullscreen Progress Bar Overlay -->
<div class="submit-loader-overlay" id="submit-loader-overlay">
    <div class="loader-card">
        <div class="progress-percent-big" id="progress-percent-text">0%</div>
        <div style="font-size: 17px; font-weight: 700; color: var(--text-primary); font-family: 'Outfit', sans-serif;" id="progress-stage-title">
            Uploading Garment...
        </div>

        <div class="progress-track">
            <div class="progress-fill" id="progress-bar-fill"></div>
        </div>

        <div class="progress-steps-row">
            <span class="p-step active" id="pstep-1"><i class="fa-solid fa-circle-dot"></i> Front 0°</span>
            <span class="p-step" id="pstep-2"><i class="fa-regular fa-circle"></i> Side 45°</span>
            <span class="p-step" id="pstep-3"><i class="fa-regular fa-circle"></i> Back 180°</span>
            <span class="p-step" id="pstep-4"><i class="fa-regular fa-circle"></i> Close-Up</span>
        </div>
    </div>
</div>

<div class="studio-single-wrap">
    <div class="glass-panel upload-box">
        <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 14px; color: var(--text-primary);">
            <i class="fa-solid fa-cloud-arrow-up" style="color:var(--gold-primary); margin-right: 6px;"></i>
            Drape New Garment
        </h2>

        <form id="tryon-form" action="{{ route('studio.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="category" id="selected-category" value="saree">
            <input type="hidden" name="sample_preset" id="selected-preset" value="">
            <input type="hidden" name="mannequin_type" id="selected-mannequin" value="torso">

            <!-- Category Selector Pills -->
            <label style="display:block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:6px;">
                1. Garment Category
            </label>
            <div class="category-pills">
                <div class="category-pill active" data-category="saree">
                    <i class="fa-solid fa-scroll"></i>
                    Saree
                </div>
                <div class="category-pill" data-category="kurti">
                    <i class="fa-solid fa-shirt"></i>
                    Kurti
                </div>
                <div class="category-pill" data-category="lehenga">
                    <i class="fa-solid fa-gem"></i>
                    Lehenga-Choli
                </div>
                <div class="category-pill" data-category="anarkali">
                    <i class="fa-solid fa-vest"></i>
                    Anarkali
                </div>
            </div>

            <!-- Mannequin Selector -->
            <div style="margin-bottom: 14px;">
                <label style="display:block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:6px;">
                    2. Select Mannequin Type
                </label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;" id="mannequin-selector">

                    <!-- Torso / Dress Form -->
                    <div class="mannequin-card active" id="mcard-torso" onclick="selectMannequin('torso')" style="
                        cursor:pointer; border-radius:12px; border:2px solid var(--gold-primary);
                        background:#fff5f5; padding:8px; text-align:center;
                        transition:all 0.25s ease; position:relative;
                    ">
                        <div style="position:absolute; top:6px; right:6px; width:16px; height:16px; border-radius:50%; background:var(--gold-primary); display:flex; align-items:center; justify-content:center;" id="check-torso">
                            <i class="fa-solid fa-check" style="font-size:8px; color:#fff;"></i>
                        </div>
                        <img src="{{ asset('images/mannequin_torso.jpg') }}" alt="Torso Mannequin"
                             style="width:60px; height:80px; object-fit:contain; margin-bottom:4px; border-radius:6px; border:1px solid #e2e8f0; background:#fff;">
                        <div style="font-size:12px; font-weight:700; color:var(--text-primary);">Dress Form</div>
                        <div style="font-size:10px; color:var(--gold-primary); font-weight:600;">Saree · Kurti · Dupatta</div>
                    </div>

                    <!-- Full Body -->
                    <div class="mannequin-card" id="mcard-fullbody" onclick="selectMannequin('fullbody')" style="
                        cursor:pointer; border-radius:12px; border:2px solid var(--border-glass);
                        background:#f8fafc; padding:8px; text-align:center;
                        transition:all 0.25s ease; position:relative;
                    ">
                        <div style="position:absolute; top:6px; right:6px; width:16px; height:16px; border-radius:50%; background:var(--border-glass); display:flex; align-items:center; justify-content:center; opacity:0;" id="check-fullbody">
                            <i class="fa-solid fa-check" style="font-size:8px; color:#fff;"></i>
                        </div>
                        <img src="{{ asset('images/mannequin_fullbody.jpg') }}" alt="Full Body Mannequin"
                             style="width:60px; height:80px; object-fit:contain; margin-bottom:4px; border-radius:6px; border:1px solid #e2e8f0; background:#fff;">
                        <div style="font-size:12px; font-weight:700; color:var(--text-primary);">Full Body</div>
                        <div style="font-size:10px; color:#2563eb; font-weight:600;">Lehenga · Anarkali · Gown</div>
                    </div>

                </div>
            </div>

            <!-- Title Input -->
            <div style="margin-bottom: 12px;">
                <label for="garment-title" style="display:block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:6px;">
                    3. Garment Title / SKU (Optional)
                </label>
                <input type="text" name="title" id="garment-title" placeholder="e.g. Royal Sabyasachi Crimson Banarasi Saree" 
                       style="width:100%; padding:9px 14px; border-radius:10px; background:#f8fafc; border:1px solid var(--border-glass); color:var(--text-primary); font-size:13.5px; outline:none;" />
            </div>

            <!-- Drag & Drop Upload Zone -->
            <label style="display:block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:var(--text-muted); margin-bottom:6px;">
                4. Garment Image Upload
            </label>
            <div class="dropzone" id="drop-area">
                <input type="file" name="image" id="file-input" accept="image/jpeg,image/png,image/webp,image/avif,.avif" style="display:none;" />
                
                <div id="dropzone-prompt">
                    <div class="dropzone-icon">
                        <i class="fa-solid fa-images"></i>
                    </div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 2px;">
                        Drop Garment Photo Here or <span style="color:var(--gold-primary); text-decoration:underline;">Browse</span>
                    </div>
                    <div style="font-size: 11.5px; color: var(--text-muted);">
                        Supports JPG, PNG, WEBP, AVIF up to 25MB &bull; Automatic 4K Auto-Enhancement
                    </div>
                </div>

                <div class="preview-container" id="preview-box">
                    <img id="preview-img" class="preview-img" src="" alt="Garment Preview">
                    <div class="preview-badge" id="preview-meta">Garment Selected</div>
                </div>
            </div>

            <!-- Submit Button -->
            <div style="margin-top: 14px;">
                <button type="submit" id="submit-btn" class="btn btn-gold" style="width:100%; padding:11px; font-size:14.5px;">
                    <span id="submit-btn-content" style="display:inline-flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Submit</span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Category Pills Switcher
    const pills = document.querySelectorAll('.category-pill');
    const categoryInput = document.getElementById('selected-category');

    pills.forEach(pill => {
        pill.addEventListener('click', () => {
            pills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            categoryInput.value = pill.getAttribute('data-category');
        });
    });

    // Drag & Drop File Handling
    const dropArea = document.getElementById('drop-area');
    const fileInput = document.getElementById('file-input');
    const previewBox = document.getElementById('preview-box');
    const previewImg = document.getElementById('preview-img');
    const dropPrompt = document.getElementById('dropzone-prompt');

    dropArea.addEventListener('click', () => fileInput.click());

    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, (e) => {
            e.preventDefault();
            dropArea.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, (e) => {
            e.preventDefault();
            dropArea.classList.remove('dragover');
        });
    });

    dropArea.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length) {
            fileInput.files = files;
            showFilePreview(files[0]);
        }
    });

    fileInput.addEventListener('change', () => {
        if (fileInput.files.length) {
            showFilePreview(fileInput.files[0]);
        }
    });

    function showFilePreview(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImg.src = e.target.result;
            previewBox.style.display = 'block';
            dropPrompt.style.display = 'none';
            document.getElementById('selected-preset').value = '';
            document.getElementById('preview-meta').innerText = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
        };
        reader.readAsDataURL(file);
    }

    // Mannequin Selector
    function selectMannequin(type) {
        document.getElementById('selected-mannequin').value = type;

        const cards   = ['torso', 'fullbody'];
        const goldBorder = 'var(--gold-primary)';
        const glassBorder = 'var(--border-glass)';

        cards.forEach(t => {
            const card  = document.getElementById('mcard-' + t);
            const check = document.getElementById('check-' + t);
            if (t === type) {
                card.style.borderColor = goldBorder;
                card.style.background  = '#fff5f5';
                check.style.opacity    = '1';
                check.style.background = 'var(--gold-primary)';
            } else {
                card.style.borderColor = glassBorder;
                card.style.background  = '#f8fafc';
                check.style.opacity    = '0';
            }
        });
    }

    // Show Live Percentage Progress Bar on Form Submit
    const tryonForm = document.getElementById('tryon-form');
    const submitBtn = document.getElementById('submit-btn');
    const submitBtnContent = document.getElementById('submit-btn-content');
    const loaderOverlay = document.getElementById('submit-loader-overlay');
    const percentText = document.getElementById('progress-percent-text');
    const barFill = document.getElementById('progress-bar-fill');
    const stageTitle = document.getElementById('progress-stage-title');

    function setStepBadge(stepNum, state) {
        const el = document.getElementById('pstep-' + stepNum);
        if (!el) return;
        const labels = { 1: 'Front 0°', 2: 'Side 45°', 3: 'Back 180°', 4: 'Close-Up' };
        el.className = 'p-step ' + state;
        if (state === 'done') {
            el.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + labels[stepNum];
        } else if (state === 'active') {
            el.innerHTML = '<i class="fa-solid fa-circle-dot"></i> ' + labels[stepNum];
        } else {
            el.innerHTML = '<i class="fa-regular fa-circle"></i> ' + labels[stepNum];
        }
    }

    function updateProgressUI(pct) {
        pct = Math.min(100, Math.max(0, Math.round(pct)));
        percentText.innerText = pct + '%';
        barFill.style.width = pct + '%';
        submitBtnContent.innerHTML = '<i class="fa-solid fa-bolt"></i> <span>Processing ' + pct + '%...</span>';

        if (pct < 20) {
            stageTitle.innerText = 'Uploading & Validating Garment...';
            setStepBadge(1, 'active'); setStepBadge(2, ''); setStepBadge(3, ''); setStepBadge(4, '');
        } else if (pct < 45) {
            stageTitle.innerText = 'Rendering Front Angle (0°)...';
            setStepBadge(1, 'active'); setStepBadge(2, ''); setStepBadge(3, ''); setStepBadge(4, '');
        } else if (pct < 70) {
            stageTitle.innerText = 'Rendering Side Profile (45°)...';
            setStepBadge(1, 'done'); setStepBadge(2, 'active'); setStepBadge(3, ''); setStepBadge(4, '');
        } else if (pct < 88) {
            stageTitle.innerText = 'Rendering Back View (180°)...';
            setStepBadge(1, 'done'); setStepBadge(2, 'done'); setStepBadge(3, 'active'); setStepBadge(4, '');
        } else if (pct < 100) {
            stageTitle.innerText = 'Rendering Top Neckline Close-Up...';
            setStepBadge(1, 'done'); setStepBadge(2, 'done'); setStepBadge(3, 'done'); setStepBadge(4, 'active');
        } else {
            stageTitle.innerText = '100% Complete! Opening Studio...';
            setStepBadge(1, 'done'); setStepBadge(2, 'done'); setStepBadge(3, 'done'); setStepBadge(4, 'done');
        }
    }

    tryonForm.addEventListener('submit', function (e) {
        e.preventDefault();

        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.9';
        submitBtn.style.cursor = 'not-allowed';
        if (loaderOverlay) {
            loaderOverlay.classList.add('active');
        }

        let currentPct = 2;
        updateProgressUI(currentPct);

        // Smooth progressive percentage ticker up to 94% while backend processes the 4 angles
        const progressTimer = setInterval(() => {
            if (currentPct < 30) {
                currentPct += 3;
            } else if (currentPct < 65) {
                currentPct += 2;
            } else if (currentPct < 88) {
                currentPct += 1;
            } else if (currentPct < 94) {
                currentPct += 0.4;
            }
            updateProgressUI(currentPct);
        }, 280);

        const formData = new FormData(tryonForm);

        fetch(tryonForm.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async (response) => {
            clearInterval(progressTimer);
            if (response.redirected) {
                updateProgressUI(100);
                setTimeout(() => { window.location.href = response.url; }, 350);
                return;
            }
            const data = await response.json();
            if (data && data.redirect_url) {
                updateProgressUI(100);
                setTimeout(() => { window.location.href = data.redirect_url; }, 350);
            } else {
                tryonForm.submit();
            }
        })
        .catch(() => {
            clearInterval(progressTimer);
            tryonForm.submit();
        });
    });
</script>
@endsection
