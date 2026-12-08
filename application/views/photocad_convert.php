<?php $this->load->view('partials/fb_axis_styles'); ?>
<?php
$pcOk = !empty($account_res['ok']) && is_array($account_res['data']);
$pcAcc = $pcOk ? $account_res['data'] : [];
$pcCreditsLeft = (int)($pcAcc['credits']['total'] ?? 0);
$pcPlan = ucfirst((string)($pcAcc['plan'] ?? 'Unknown'));
$isSandboxDefault = ((int)($settings->sandbox_mode ?? 0) === 1);
?>
<style>
    .pcv-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
        gap: 20px;
    }
    .pcv-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        background: var(--ax-soft);
        padding: 28px 18px;
        text-align: center;
        cursor: pointer;
        transition: all .18s ease;
    }
    .pcv-dropzone:hover, .pcv-dropzone.over {
        border-color: var(--ax-brand);
        background: var(--ax-tint);
    }
    .pcv-drop-ico {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #ffffff;
        color: var(--ax-brand);
        display: grid;
        place-items: center;
        font-size: 22px;
        margin: 0 auto 10px;
        box-shadow: 0 4px 12px rgba(255, 107, 53, .14);
    }
    .pcv-preview-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
    .pcv-preview-box {
        border: 1px solid var(--ax-line);
        border-radius: 14px;
        background: var(--ax-soft);
        min-height: 240px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .pcv-preview-box.vector { background: #ffffff; }
    .pcv-preview-label {
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--ax-mut);
        border-bottom: 1px solid var(--ax-line);
        background: var(--ax-card);
    }
    .pcv-preview-inner {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        min-height: 200px;
    }
    .pcv-preview-inner img {
        max-width: 100%;
        max-height: 260px;
        object-fit: contain;
        border-radius: 8px;
    }
    @media (max-width: 960px) {
        .pcv-grid { grid-template-columns: 1fr; }
        .pcv-preview-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="ax-wrap">
    <!-- Header -->
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar"><i class="fa-solid fa-bolt"></i></div>
            <div class="ax-head-title">
                <h1>PhotoCAD Converter</h1>
                <p>Convert photos or test samples directly into DXF, DWG, SVG, PDF &amp; Geometry JSON from Admin.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <a href="<?= base_url('photocad/conversions') ?>" class="ax-btn">
                <i class="fa-solid fa-clock-rotate-left"></i> Conversion History
            </a>
            <a href="<?= base_url('photocad/plans') ?>" class="ax-btn primary">
                <i class="fa-solid fa-coins"></i> Credit Plans
            </a>
        </div>
    </div>

    <!-- KPI Row -->
    <div class="ax-kpi-row">
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Master Credits Left</div>
                <div class="ax-kpi-val"><?= $pcOk ? number_format($pcCreditsLeft) : '—' ?></div>
                <div class="ax-kpi-sub">PhotoCAD Plan: <?= html_escape($pcPlan) ?></div>
            </div>
            <div class="ax-kpi-ico orange"><i class="fa-solid fa-coins"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Conversion Mode</div>
                <div class="ax-kpi-val" style="font-size: 18px;"><?= $isSandboxDefault ? 'Sandbox (Free)' : 'Live Production' ?></div>
                <div class="ax-kpi-sub">Upload up to <?= html_escape($settings->max_file_size_mb) ?> MB</div>
            </div>
            <div class="ax-kpi-ico blue"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">API Connection</div>
                <div class="ax-kpi-val" style="font-size: 18px; color: <?= $pcOk ? 'var(--ax-green)' : 'var(--ax-red)' ?>;">
                    <?= $pcOk ? 'Connected' : 'Error' ?>
                </div>
                <div class="ax-kpi-sub"><?= $pcOk ? 'Ready for conversion' : html_escape($account_res['error_message'] ?? 'Check settings') ?></div>
            </div>
            <div class="ax-kpi-ico <?= $pcOk ? 'green' : 'red' ?>"><i class="fa-solid fa-plug-circle-check"></i></div>
        </div>
    </div>

    <!-- Main Workbench -->
    <div class="pcv-grid">
        <!-- Left: Upload & Options -->
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                    <h3>Upload &amp; Options</h3>
                </div>
                <span class="ax-panel-count">1 Click Export</span>
            </div>

            <div class="ax-panel-body">
                <input type="file" id="admFileInput" class="d-none" accept="image/*,.pdf,.svg,.heic,.heif,.tiff,.tif,.avif">

                <div class="pcv-dropzone" id="admDropzone">
                    <div class="pcv-drop-ico"><i class="fa-solid fa-image"></i></div>
                    <div class="fw-bold text-dark" id="admDropTitle">Click to upload photo or drag &amp; drop</div>
                    <div class="small text-muted mt-1" id="admDropSub">JPG, PNG, WebP, AVIF, TIFF, HEIC, SVG, PDF (max <?= html_escape($settings->max_file_size_mb) ?> MB)</div>
                </div>

                <!-- Free Sandbox Samples -->
                <div class="mt-3 p-3 rounded-3 border" style="background: var(--ax-soft);">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="small fw-semibold text-dark"><i class="fa-solid fa-flask me-1 text-primary"></i>Or Run Free Sandbox Sample (0 API Credits):</span>
                        <div class="d-flex gap-2">
                            <button type="button" class="ax-btn sm sample-btn" data-sample="car">Car</button>
                            <button type="button" class="ax-btn sm sample-btn" data-sample="building">Building</button>
                            <button type="button" class="ax-btn sm sample-btn" data-sample="dog">Dog</button>
                            <button type="button" class="ax-btn sm d-none" id="clearSampleBtn" style="color: var(--ax-red) !important;">Clear</button>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-7">
                        <label class="ax-field-label">Assign History To User (Optional)</label>
                        <select id="admUserSelect" class="ax-select">
                            <option value="0">Admin (Own Workspace)</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int)$u->id ?>"><?= html_escape($u->name) ?> (<?= html_escape($u->email) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="ax-field-label">PDF Page (PDF only)</label>
                        <input type="number" id="admPdfPage" class="ax-input" value="1" min="1">
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-4 mt-3 p-3 rounded-3 border bg-white">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="admDetailed" checked>
                        <label class="form-check-label fw-semibold small" for="admDetailed">Maximum Detail</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="admRemoveBg">
                        <label class="form-check-label fw-semibold small" for="admRemoveBg">Remove Background</label>
                    </div>
                </div>

                <div id="admConvAlert" class="alert mt-3 d-none small mb-0"></div>

                <div class="d-flex gap-2 mt-3">
                    <button type="button" id="admConvertBtn" class="ax-btn primary flex-grow-1 py-2">
                        <i class="fa-solid fa-bolt"></i> Convert to CAD
                    </button>
                    <button type="button" id="admResetBtn" class="ax-btn">Reset</button>
                </div>
            </div>
        </div>

        <!-- Right: Live Preview & Downloads -->
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-vector-square"></i></div>
                    <h3>Live Preview &amp; Export</h3>
                </div>
                <span class="ax-status processing d-none" id="admConvBadge"><span class="ax-status-dot"></span><span id="admConvBadgeText">Processing</span></span>
            </div>

            <div class="ax-panel-body">
                <div class="pcv-preview-grid">
                    <div class="pcv-preview-box">
                        <div class="pcv-preview-label">Original Input</div>
                        <div class="pcv-preview-inner" id="admInputPreview">
                            <span class="text-muted small">No image selected yet</span>
                        </div>
                    </div>
                    <div class="pcv-preview-box vector">
                        <div class="pcv-preview-label">PhotoCAD Vector Output</div>
                        <div class="pcv-preview-inner" id="admVectorPreview">
                            <span class="text-muted small">Vector preview will appear here</span>
                        </div>
                    </div>
                </div>

                <!-- Export Controls (Shown when complete) -->
                <div id="admExportBox" class="mt-3 p-3 rounded-3 border d-none" style="background: var(--ax-soft);">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <div>
                            <div class="fw-bold text-dark" id="admResultTitle">Drawing Ready</div>
                            <div class="small text-muted" id="admResultDims"></div>
                        </div>
                        <a href="#" id="admInspectLink" class="ax-btn sm">
                            <i class="fa-solid fa-eye"></i> Inspect Record
                        </a>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="ax-field-label">Longest Size</label>
                            <input type="number" id="admLongest" class="ax-input py-1" placeholder="Default (300)" min="1">
                        </div>
                        <div class="col-4">
                            <label class="ax-field-label">Units</label>
                            <select id="admUnits" class="ax-select py-1">
                                <option value="mm">mm</option>
                                <option value="cm">cm</option>
                                <option value="in">inches</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="ax-field-label">DXF Version</label>
                            <select id="admDxfVer" class="ax-select py-1">
                                <option value="r2000">R2000</option>
                                <option value="r12">R12</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2" id="admDownloadBtns"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var fileInput = document.getElementById('admFileInput');
    var dropzone = document.getElementById('admDropzone');
    var dropTitle = document.getElementById('admDropTitle');
    var dropSub = document.getElementById('admDropSub');
    var convertBtn = document.getElementById('admConvertBtn');
    var resetBtn = document.getElementById('admResetBtn');
    var alertBox = document.getElementById('admConvAlert');
    var badge = document.getElementById('admConvBadge');
    var badgeText = document.getElementById('admConvBadgeText');
    var inputPreview = document.getElementById('admInputPreview');
    var vectorPreview = document.getElementById('admVectorPreview');
    var exportBox = document.getElementById('admExportBox');
    var clearSampleBtn = document.getElementById('clearSampleBtn');

    var selectedFile = null;
    var selectedSample = '';
    var pollTimer = null;
    var currentConvId = 0;

    function showAlert(type, msg) {
        alertBox.className = 'alert mt-3 small mb-0 alert-' + type;
        alertBox.textContent = msg;
        alertBox.classList.remove('d-none');
    }

    function hideAlert() {
        alertBox.classList.add('d-none');
    }

    function setBadge(cls, text) {
        badge.className = 'ax-status ' + cls;
        badgeText.textContent = text;
        badge.classList.remove('d-none');
    }

    function handleFile(f) {
        if (!f) return;
        selectedFile = f;
        selectedSample = '';
        clearSampleBtn.classList.add('d-none');
        document.querySelectorAll('.sample-btn').forEach(function(b) { b.classList.remove('primary'); });

        dropTitle.textContent = f.name;
        dropSub.textContent = (f.size / (1024 * 1024)).toFixed(2) + ' MB selected';

        if (f.type && f.type.indexOf('image/') === 0) {
            var url = URL.createObjectURL(f);
            inputPreview.innerHTML = '<img src="' + url + '" alt="Input">';
        } else {
            inputPreview.innerHTML = '<div class="text-muted small"><i class="fa-solid fa-file me-1"></i>' + f.name + '</div>';
        }
        vectorPreview.innerHTML = '<span class="text-muted small">Click Convert to CAD to generate vector</span>';
        exportBox.classList.add('d-none');
        hideAlert();
    }

    dropzone.addEventListener('click', function() { fileInput.click(); });
    fileInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) handleFile(e.target.files[0]);
    });
    dropzone.addEventListener('dragover', function(e) { e.preventDefault(); dropzone.classList.add('over'); });
    dropzone.addEventListener('dragleave', function() { dropzone.classList.remove('over'); });
    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropzone.classList.remove('over');
        if (e.dataTransfer.files && e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
    });

    document.querySelectorAll('.sample-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            selectedSample = btn.getAttribute('data-sample');
            selectedFile = null;
            fileInput.value = '';
            document.querySelectorAll('.sample-btn').forEach(function(b) { b.classList.remove('primary'); });
            btn.classList.add('primary');
            clearSampleBtn.classList.remove('d-none');
            dropTitle.textContent = 'Sandbox Sample: ' + selectedSample.toUpperCase();
            dropSub.textContent = 'Free PhotoCAD sample test (0 PhotoCAD credits charged)';
            inputPreview.innerHTML = '<span class="badge bg-light text-dark border px-3 py-2">Sandbox Sample: ' + selectedSample.toUpperCase() + '</span>';
            vectorPreview.innerHTML = '<span class="text-muted small">Click Convert to CAD to generate vector</span>';
            exportBox.classList.add('d-none');
            hideAlert();
        });
    });

    clearSampleBtn.addEventListener('click', function() {
        selectedSample = '';
        clearSampleBtn.classList.add('d-none');
        document.querySelectorAll('.sample-btn').forEach(function(b) { b.classList.remove('primary'); });
        dropTitle.textContent = 'Click to upload photo or drag & drop';
        dropSub.textContent = 'JPG, PNG, WebP, AVIF, TIFF, HEIC, SVG, PDF';
        inputPreview.innerHTML = '<span class="text-muted small">No image selected yet</span>';
    });

    function buildDownloadButtons(convId) {
        var formats = ['svg', 'dxf', 'dwg', 'pdf', 'geometry'];
        var container = document.getElementById('admDownloadBtns');
        container.innerHTML = '';
        formats.forEach(function(fmt) {
            var a = document.createElement('a');
            a.className = fmt === 'svg' ? 'ax-btn primary sm' : 'ax-btn sm';
            a.innerHTML = '<i class="fa-solid fa-download"></i> ' + (fmt === 'geometry' ? 'JSON' : fmt.toUpperCase());
            a.href = '#';
            a.addEventListener('click', function(e) {
                e.preventDefault();
                var qs = new URLSearchParams();
                var longest = document.getElementById('admLongest').value;
                var units = document.getElementById('admUnits').value;
                var dxfVer = document.getElementById('admDxfVer').value;
                if (longest && Number(longest) > 0) qs.set('longest', longest);
                if (units) qs.set('units', units);
                if (fmt === 'dxf' && dxfVer) qs.set('dxf_version', dxfVer);
                window.location.href = '<?= base_url('photocad/download/') ?>' + convId + '/' + fmt + (qs.toString() ? ('?' + qs.toString()) : '');
            });
            container.appendChild(a);
        });
    }

    function pollStatus(convId, startedAt) {
        if (Date.now() - startedAt > 240000) {
            setBadge('failed', 'Timed out');
            showAlert('warning', 'Conversion is taking longer than expected. Check PhotoCAD History shortly.');
            convertBtn.disabled = false;
            return;
        }
        fetch('<?= base_url('photocad/ajax_status/') ?>' + convId)
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (!res.status || !res.conversion) return;
                var c = res.conversion;
                if (c.status === 'processing') {
                    var secs = Math.round((Date.now() - startedAt) / 1000);
                    setBadge('processing', 'Processing (' + secs + 's)');
                    pollTimer = setTimeout(function() { pollStatus(convId, startedAt); }, 3500);
                } else if (c.status === 'complete') {
                    setBadge('complete', 'Complete');
                    convertBtn.disabled = false;
                    if (c.preview_url) {
                        vectorPreview.innerHTML = '<img src="' + c.preview_url + '" alt="Vector Output">';
                    }
                    document.getElementById('admResultTitle').textContent = c.title || ('Conversion #' + c.id);
                    document.getElementById('admResultDims').textContent = c.width_mm ? (Math.round(c.width_mm) + ' × ' + Math.round(c.height_mm) + ' mm default') : '';
                    document.getElementById('admInspectLink').href = '<?= base_url('photocad/conversion/') ?>' + c.id;
                    buildDownloadButtons(c.id);
                    exportBox.classList.remove('d-none');
                    showAlert('success', 'Conversion complete and saved to PhotoCAD History!');
                } else {
                    setBadge('failed', 'Failed');
                    convertBtn.disabled = false;
                    vectorPreview.innerHTML = '<span class="text-danger small">' + (c.error_message || 'Conversion failed.') + '</span>';
                    showAlert('danger', c.error_message || 'Conversion failed.');
                }
            })
            .catch(function() {
                pollTimer = setTimeout(function() { pollStatus(convId, startedAt); }, 4000);
            });
    }

    convertBtn.addEventListener('click', function() {
        hideAlert();
        if (!selectedFile && !selectedSample) {
            showAlert('warning', 'Please upload an image or pick a Sandbox Sample first.');
            return;
        }

        var fd = new FormData();
        if (selectedFile) fd.append('image_file', selectedFile);
        if (selectedSample) fd.append('sample', selectedSample);
        fd.append('user_id', document.getElementById('admUserSelect').value);
        fd.append('detailed', document.getElementById('admDetailed').checked ? '1' : '0');
        fd.append('remove_background', document.getElementById('admRemoveBg').checked ? '1' : '0');
        fd.append('page', document.getElementById('admPdfPage').value || '1');

        convertBtn.disabled = true;
        exportBox.classList.add('d-none');
        setBadge('processing', 'Starting...');
        vectorPreview.innerHTML = '<div class="text-center text-muted small"><div class="spinner-border spinner-border-sm text-primary mb-2"></div><div>Converting photo to CAD vectors...</div></div>';

        fetch('<?= base_url('photocad/ajax_convert') ?>', { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (!res.status) {
                    setBadge('failed', 'Error');
                    convertBtn.disabled = false;
                    vectorPreview.innerHTML = '<span class="text-danger small">' + (res.message || 'Failed') + '</span>';
                    showAlert('danger', res.message || 'Failed to start conversion.');
                    return;
                }
                currentConvId = res.conversion_id;
                pollStatus(currentConvId, Date.now());
            })
            .catch(function(err) {
                setBadge('failed', 'Network Error');
                convertBtn.disabled = false;
                showAlert('danger', 'Network error: ' + err.message);
            });
    });

    resetBtn.addEventListener('click', function() {
        if (pollTimer) clearTimeout(pollTimer);
        selectedFile = null;
        selectedSample = '';
        fileInput.value = '';
        clearSampleBtn.classList.add('d-none');
        document.querySelectorAll('.sample-btn').forEach(function(b) { b.classList.remove('primary'); });
        dropTitle.textContent = 'Click to upload photo or drag & drop';
        dropSub.textContent = 'JPG, PNG, WebP, AVIF, TIFF, HEIC, SVG, PDF';
        inputPreview.innerHTML = '<span class="text-muted small">No image selected yet</span>';
        vectorPreview.innerHTML = '<span class="text-muted small">Vector preview will appear here</span>';
        exportBox.classList.add('d-none');
        badge.classList.add('d-none');
        hideAlert();
        convertBtn.disabled = false;
    });
})();
</script>
