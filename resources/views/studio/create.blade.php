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

    /* Fullscreen Loader Overlay on Submit */
    .submit-loader-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(255, 255, 255, 0.86);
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
        padding: 32px 40px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
        max-width: 380px;
        width: 90%;
    }

    .spinner-ring {
        width: 56px;
        height: 56px;
        margin: 0 auto 18px;
        border-radius: 50%;
        border: 4px solid #fee2e2;
        border-top-color: var(--gold-primary);
        animation: spinLoader 0.85s linear infinite;
    }

    @keyframes spinLoader {
        to { transform: rotate(360deg); }
    }
</style>
@endsection

@section('content')
<!-- Fullscreen Loader Overlay -->
<div class="submit-loader-overlay" id="submit-loader-overlay">
    <div class="loader-card">
        <div class="spinner-ring"></div>
        <div style="font-size: 18px; font-weight: 700; color: var(--text-primary); font-family: 'Outfit', sans-serif; margin-bottom: 6px;">
            Processing Garment...
        </div>
        <div style="font-size: 13px; color: var(--text-secondary); line-height: 1.5;">
            Generating 4-angle virtual mannequin views. Please wait...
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

    // Show Loader on Form Submit
    const tryonForm = document.getElementById('tryon-form');
    const submitBtn = document.getElementById('submit-btn');
    const submitBtnContent = document.getElementById('submit-btn-content');
    const loaderOverlay = document.getElementById('submit-loader-overlay');

    tryonForm.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.85';
        submitBtn.style.cursor = 'not-allowed';
        submitBtnContent.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Submitting...</span>';
        if (loaderOverlay) {
            loaderOverlay.classList.add('active');
        }
    });
</script>
@endsection
