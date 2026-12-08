<?php $this->load->view('partials/fb_axis_styles'); ?>

<div class="ax-wrap">
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar"><i class="fa-solid fa-vector-square"></i></div>
            <div class="ax-head-title">
                <h1><?= html_escape($conv->title ?: ('Conversion #' . $conv->id)) ?></h1>
                <p>
                    Submitted by <a href="<?= base_url('user/detail/' . $conv->user_id) ?>" class="fw-semibold text-decoration-none" style="color: var(--ax-brand);"><?= html_escape($conv->user_name) ?></a>
                    (<?= html_escape($conv->user_email) ?>) ·
                    <span class="ax-status <?= html_escape($conv->status) ?>" style="padding: 2px 8px; font-size: 11px;">
                        <span class="ax-status-dot"></span><?= ucfirst(html_escape($conv->status)) ?>
                    </span>
                </p>
            </div>
        </div>

        <div class="ax-head-actions">
            <a href="<?= base_url('photocad/conversions') ?>" class="ax-btn">
                <i class="fa-solid fa-arrow-left"></i> Back to History
            </a>
            <?php if ($conv->status === 'complete'): ?>
                <a href="<?= base_url('photocad/download/' . $conv->id . '/svg') ?>" class="ax-btn primary"><i class="fa-solid fa-download"></i> SVG</a>
                <a href="<?= base_url('photocad/download/' . $conv->id . '/dxf') ?>" class="ax-btn"><i class="fa-solid fa-download"></i> DXF</a>
                <a href="<?= base_url('photocad/download/' . $conv->id . '/dwg') ?>" class="ax-btn"><i class="fa-solid fa-download"></i> DWG</a>
                <a href="<?= base_url('photocad/download/' . $conv->id . '/pdf') ?>" class="ax-btn"><i class="fa-solid fa-download"></i> PDF</a>
                <a href="<?= base_url('photocad/download/' . $conv->id . '/geometry') ?>" class="ax-btn"><i class="fa-solid fa-code"></i> JSON</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="ax-cards-grid">
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-regular fa-image"></i></div>
                    <h3>Original Input Photo</h3>
                </div>
            </div>
            <div class="ax-panel-body text-center" style="min-height: 280px; display: flex; align-items: center; justify-content: center; background: var(--ax-soft);">
                <?php if (!empty($conv->input_image_path) && file_exists(FCPATH . $conv->input_image_path)): ?>
                    <img src="<?= base_url($conv->input_image_path) ?>" alt="Input" class="img-fluid rounded-3" style="max-height: 360px; object-fit: contain;">
                <?php else: ?>
                    <div class="text-muted small">
                        <?= (int)$conv->is_sandbox === 1 ? ('Sandbox sample used: <strong>' . html_escape($conv->sandbox_sample) . '</strong>') : 'No local input image stored.' ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-pen-nib"></i></div>
                    <h3>PhotoCAD Vector Preview</h3>
                </div>
            </div>
            <div class="ax-panel-body text-center" style="min-height: 280px; display: flex; align-items: center; justify-content: center; background: #ffffff;">
                <?php if (!empty($conv->preview_image_path) && file_exists(FCPATH . $conv->preview_image_path)): ?>
                    <img src="<?= base_url($conv->preview_image_path) ?>" alt="Vector Preview" class="img-fluid rounded-3" style="max-height: 360px; object-fit: contain;">
                <?php else: ?>
                    <div class="text-muted small">
                        Preview not available (status: <strong><?= html_escape($conv->status) ?></strong>).
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="ax-panel mb-0">
        <div class="ax-panel-head">
            <div class="ax-panel-head-left">
                <div class="ax-panel-ico"><i class="fa-solid fa-circle-info"></i></div>
                <h3>Technical Metadata &amp; Diagnostics</h3>
            </div>
        </div>
        <div class="ax-panel-body">
            <div class="ax-info-row">
                <span class="ax-info-label">PhotoCAD Job ID</span>
                <span class="ax-info-val font-monospace"><?= html_escape($conv->photocad_job_id ?: '—') ?></span>
            </div>
            <div class="ax-info-row">
                <span class="ax-info-label">Default Output Dimensions</span>
                <span class="ax-info-val"><?= $conv->width_mm ? round((float)$conv->width_mm) . ' × ' . round((float)$conv->height_mm) . ' mm' : '—' ?></span>
            </div>
            <div class="ax-info-row">
                <span class="ax-info-label">Options</span>
                <span class="ax-info-val">Detail: <?= (int)$conv->detailed ? 'Maximum' : 'Simple' ?> · Remove BG: <?= (int)$conv->remove_background ? 'Yes' : 'No' ?></span>
            </div>
            <div class="ax-info-row">
                <span class="ax-info-label">Credits Charged / Refunded</span>
                <span class="ax-info-val">
                    Charged: <?= (int)$conv->credits_charged ?>
                    <?= (int)$conv->credit_refunded ? ' (Refunded)' : '' ?>
                </span>
            </div>
            <div class="ax-info-row">
                <span class="ax-info-label">Created / Completed</span>
                <span class="ax-info-val">
                    <?= date('d M Y, h:i A', strtotime($conv->created_at)) ?>
                    <?= !empty($conv->completed_at) ? ' → ' . date('d M Y, h:i A', strtotime($conv->completed_at)) : '' ?>
                </span>
            </div>

            <?php if (!empty($conv->error_message)): ?>
                <div class="alert alert-danger mt-3 mb-0 small rounded-3">
                    <strong>Error (<?= html_escape($conv->error_code ?: 'error') ?>):</strong> <?= html_escape($conv->error_message) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($conv->photocad_response_json)): ?>
                <div class="mt-3">
                    <div class="ax-field-label">Raw PhotoCAD API Response</div>
                    <pre class="p-3 rounded-3 bg-dark text-light small mb-0" style="max-height: 220px; overflow: auto;"><?= html_escape($conv->photocad_response_json) ?></pre>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
