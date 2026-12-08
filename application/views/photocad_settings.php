<?php $this->load->view('partials/fb_axis_styles'); ?>

<div class="ax-wrap">
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar"><i class="fa-solid fa-key"></i></div>
            <div class="ax-head-title">
                <h1>PhotoCAD API Settings</h1>
                <p>Manage your central PhotoCAD API key, sandbox test mode, and credit defaults.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <a href="<?= base_url('photocad/plans') ?>" class="ax-btn primary"><i class="fa-solid fa-coins"></i> Credit Plans</a>
            <a href="<?= base_url('photocad/conversions') ?>" class="ax-btn"><i class="fa-solid fa-images"></i> Conversions</a>
        </div>
    </div>

    <div class="ax-cards-grid">
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-sliders"></i></div>
                    <h3>Master Configuration</h3>
                </div>
            </div>
            <div class="ax-panel-body">
                <form action="<?= base_url('photocad/settings') ?>" method="POST">
                    <div class="mb-3">
                        <label class="ax-field-label">PhotoCAD API Key *</label>
                        <div class="input-group">
                            <input type="text" name="api_key" id="pc_api_key" class="form-control font-monospace" value="<?= html_escape($settings->api_key) ?>" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="const i=document.getElementById('pc_api_key'); i.type=(i.type==='password'?'text':'password');">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="ax-field-label">Base URL</label>
                        <input type="url" name="base_url" class="ax-input font-monospace" value="<?= html_escape($settings->base_url) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="ax-field-label">Free Signup Credits</label>
                            <input type="number" name="default_signup_credits" class="ax-input" min="0" max="1000" value="<?= (int)$settings->default_signup_credits ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="ax-field-label">Max Upload Size (MB)</label>
                            <input type="number" step="0.5" name="max_file_size_mb" class="ax-input" min="0.5" max="10" value="<?= html_escape($settings->max_file_size_mb) ?>">
                        </div>
                    </div>

                    <div class="p-3 rounded-3 border mb-3" style="background: var(--ax-soft);">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_enabled" name="is_enabled" value="1" <?= ((int)$settings->is_enabled === 1) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold small" for="is_enabled">Enable PhotoCAD Service</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="auto_approve_purchases" name="auto_approve_purchases" value="1" <?= ((int)$settings->auto_approve_purchases === 1) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold small" for="auto_approve_purchases">Auto-Approve Plan Purchases</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="sandbox_mode" name="sandbox_mode" value="1" <?= ((int)$settings->sandbox_mode === 1) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold small" for="sandbox_mode">Sandbox Test Mode (Free sample API)</label>
                        </div>
                        <div class="mt-2">
                            <select name="sandbox_sample" class="ax-select" style="max-width: 200px;">
                                <option value="car" <?= ($settings->sandbox_sample === 'car') ? 'selected' : '' ?>>Sample: car</option>
                                <option value="building" <?= ($settings->sandbox_sample === 'building') ? 'selected' : '' ?>>Sample: building</option>
                                <option value="dog" <?= ($settings->sandbox_sample === 'dog') ? 'selected' : '' ?>>Sample: dog</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="ax-btn primary w-100">
                        <i class="fa-solid fa-floppy-disk"></i> Save Settings
                    </button>
                </form>
            </div>
        </div>

        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-plug-circle-check"></i></div>
                    <h3>Live Master Account</h3>
                </div>
                <a href="<?= base_url('photocad/settings') ?>" class="ax-btn sm"><i class="fa-solid fa-rotate"></i> Refresh</a>
            </div>
            <div class="ax-panel-body">
                <?php if (!empty($account_res['ok']) && is_array($account_res['data'])):
                    $acc = $account_res['data'];
                    $credits = $acc['credits'] ?? [];
                    $ceiling = $acc['ceiling'] ?? [];
                    $freeConv = $acc['free_conversions'] ?? [];
                ?>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Connection</span>
                        <span class="ax-status complete"><span class="ax-status-dot"></span>Connected (HTTP <?= (int)$account_res['http_code'] ?>)</span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Master Credits Left</span>
                        <span class="ax-info-val fs-5" style="color: var(--ax-brand);"><?= number_format((int)($credits['total'] ?? 0)) ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">PhotoCAD Plan</span>
                        <span class="ax-info-val text-capitalize"><?= html_escape($acc['plan'] ?? 'unknown') ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Subscription / API</span>
                        <span class="ax-info-val"><?= (int)($credits['subscription'] ?? 0) ?> / <?= (int)($credits['api'] ?? 0) ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Monthly Ceiling Used</span>
                        <span class="ax-info-val"><?= (int)($ceiling['used'] ?? 0) ?><?= isset($ceiling['limit']) && $ceiling['limit'] !== null ? ' / ' . (int)$ceiling['limit'] : ' (Unlimited)' ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Free Conversions</span>
                        <span class="ax-info-val"><?= (int)($freeConv['remaining'] ?? 0) ?> / <?= (int)($freeConv['granted'] ?? 0) ?></span>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger small mb-0 rounded-3">
                        <?= html_escape($account_res['error_message'] ?? 'Could not connect to PhotoCAD API.') ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
