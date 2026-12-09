<?php $this->load->view('partials/fb_axis_styles'); ?>
<?php
$cs = isset($credit_summary) && is_array($credit_summary) ? $credit_summary : [];
$pcOk = !empty($account_res['ok']) && is_array($account_res['data']);
$acc = $pcOk ? $account_res['data'] : [];
$credits = $acc['credits'] ?? [];
$ceiling = $acc['ceiling'] ?? [];
$freeConv = $acc['free_conversions'] ?? [];

$paidTotal = (int)($credits['total'] ?? 0);
$subCredits = (int)($credits['subscription'] ?? 0);
$apiCredits = (int)($credits['api'] ?? 0);
$freeRem = (int)($freeConv['remaining'] ?? 0);
$freeGrant = (int)($freeConv['granted'] ?? 0);
$freeUsed = max(0, $freeGrant - $freeRem);
$masterAvailable = $paidTotal + $freeRem;

$usersHolding = (int)($cs['users_holding'] ?? 0);
$usersTotal = (int)($cs['users_total'] ?? 0);
$usersWithCredits = (int)($cs['users_with_credits'] ?? 0);
$unallocatedPool = $pcOk ? max(0, $masterAvailable - $usersHolding) : 0;

$totalIssued = (int)($cs['total_issued'] ?? 0);
$signupIssued = (int)($cs['signup_issued'] ?? 0);
$planIssued = (int)($cs['plan_issued'] ?? 0);
$adminIssued = (int)($cs['admin_issued'] ?? 0);
$convSpent = (int)($cs['conversion_spent'] ?? 0);
$adminDeducted = (int)($cs['admin_deducted'] ?? 0);
$totalRefunded = (int)($cs['total_refunded'] ?? 0);
$netConsumed = (int)($cs['net_consumed'] ?? 0);

$activePlans = (int)($cs['active_plans'] ?? 0);
$totalPlans = (int)($cs['total_plans'] ?? 0);
$approvedPurchases = (int)($cs['approved_purchases'] ?? 0);
$approvedCredits = (int)($cs['approved_credits'] ?? 0);
$approvedRevenue = (float)($cs['approved_revenue'] ?? 0);
$pendingPurchases = (int)($cs['pending_purchases'] ?? 0);
$pendingCredits = (int)($cs['pending_credits'] ?? 0);
$totalJobs = (int)($cs['total_jobs'] ?? 0);
$completeJobs = (int)($cs['complete_jobs'] ?? 0);
$failedJobs = (int)($cs['failed_jobs'] ?? 0);
?>

<style>
    .pc-locked-group .input-group-text {
        background: var(--ax-soft);
        border: 1.5px solid var(--ax-line);
        border-right: 0;
        color: var(--ax-mut);
        border-radius: 11px 0 0 11px;
    }
    .pc-locked-group .form-control {
        background: var(--ax-soft) !important;
        border: 1.5px solid var(--ax-line);
        border-left: 0;
        color: var(--ax-mut) !important;
        border-radius: 0 11px 11px 0 !important;
        cursor: not-allowed;
        user-select: all;
    }
</style>

<div class="ax-wrap">
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar"><i class="fa-solid fa-key"></i></div>
            <div class="ax-head-title">
                <h1>PhotoCAD API Settings</h1>
                <p>Manage your PhotoCAD API key, credit defaults, and full credit pool information.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <a href="<?= base_url('photocad/plans') ?>" class="ax-btn primary"><i class="fa-solid fa-coins"></i> Credit Plans</a>
            <a href="<?= base_url('photocad/purchases') ?>" class="ax-btn"><i class="fa-solid fa-receipt"></i> Purchases</a>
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
                        <label class="ax-field-label" for="pc_api_key">PhotoCAD API Key *</label>
                        <div class="input-group">
                            <input type="password" name="api_key" id="pc_api_key" class="form-control font-monospace" value="<?= html_escape($settings->api_key) ?>" autocomplete="off" required>
                            <button type="button" class="btn btn-outline-secondary" id="pcApiKeyToggle" aria-label="Show API key" title="Show API key" onclick="const i=document.getElementById('pc_api_key'), ic=this.querySelector('i'), show=(i.type==='password'); i.type=show?'text':'password'; ic.className=show?'fa-regular fa-eye-slash':'fa-regular fa-eye'; this.setAttribute('aria-label', show?'Hide API key':'Show API key'); this.title=show?'Hide API key':'Show API key';">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="ax-field-label">
                            Base URL
                            <span class="ms-1 text-lowercase fw-normal" style="color: var(--ax-mut);">(locked)</span>
                        </label>
                        <div class="input-group pc-locked-group">
                            <span class="input-group-text" title="Locked by system configuration">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="url" class="form-control font-monospace" value="<?= html_escape($settings->base_url) ?>" readonly disabled aria-label="Base URL (locked)">
                        </div>
                        <div class="form-text small" style="color: var(--ax-mut);">Base URL is fixed to the official PhotoCAD API endpoint and cannot be changed.</div>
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

                    <div class="p-3 rounded-3 border mb-3" style="background: var(--ax-soft); border-color: var(--ax-line) !important;">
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
                <?php if ($pcOk): ?>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Connection</span>
                        <span class="ax-status complete"><span class="ax-status-dot"></span>Connected</span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Total Master Credits Available</span>
                        <span class="ax-info-val fs-5" style="color: var(--ax-brand);"><?= number_format($masterAvailable) ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Paid Credits Total</span>
                        <span class="ax-info-val"><?= number_format($paidTotal) ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Subscription / API Credits</span>
                        <span class="ax-info-val"><?= number_format($subCredits) ?> / <?= number_format($apiCredits) ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Free Conversions (Remaining / Granted)</span>
                        <span class="ax-info-val"><?= number_format($freeRem) ?> / <?= number_format($freeGrant) ?> <span class="xs mut fw-normal">(<?= number_format($freeUsed) ?> used)</span></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">PhotoCAD Plan</span>
                        <span class="ax-info-val text-capitalize"><?= html_escape($acc['plan'] ?? 'unknown') ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Monthly Ceiling Used</span>
                        <span class="ax-info-val"><?= number_format((int)($ceiling['used'] ?? 0)) ?><?= isset($ceiling['limit']) && $ceiling['limit'] !== null ? ' / ' . number_format((int)$ceiling['limit']) : ' (Unlimited)' ?></span>
                    </div>
                    <div class="ax-info-row">
                        <span class="ax-info-label">Unallocated Pool for Users</span>
                        <span class="ax-info-val" style="color: <?= $unallocatedPool > 0 ? 'var(--ax-green)' : 'var(--ax-red)' ?>;">
                            <?= number_format($unallocatedPool) ?>
                        </span>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger small mb-0 rounded-3">
                        <?= html_escape($account_res['error_message'] ?? 'Could not connect to PhotoCAD API.') ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ========== Full Credit Information Overview ========== -->
    <div class="ax-kpi-row">
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Master Credits Left</div>
                <div class="ax-kpi-val"><?= $pcOk ? number_format($masterAvailable) : '—' ?></div>
                <div class="ax-kpi-sub">Paid: <?= number_format($paidTotal) ?> &middot; Free: <?= number_format($freeRem) ?></div>
            </div>
            <div class="ax-kpi-ico orange"><i class="fa-solid fa-coins"></i></div>
        </div>

        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">User Wallet Balances</div>
                <div class="ax-kpi-val"><?= number_format($usersHolding) ?></div>
                <div class="ax-kpi-sub"><?= number_format($usersWithCredits) ?> of <?= number_format($usersTotal) ?> users hold credits</div>
            </div>
            <div class="ax-kpi-ico blue"><i class="fa-solid fa-users"></i></div>
        </div>

        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Available to Allocate</div>
                <div class="ax-kpi-val" style="color: <?= $unallocatedPool > 0 ? 'var(--ax-green)' : 'var(--ax-red)' ?>;">
                    <?= $pcOk ? number_format($unallocatedPool) : '—' ?>
                </div>
                <div class="ax-kpi-sub">Master pool minus user balances</div>
            </div>
            <div class="ax-kpi-ico <?= $unallocatedPool > 0 ? 'green' : 'red' ?>"><i class="fa-solid fa-scale-balanced"></i></div>
        </div>

        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Net Credits Consumed</div>
                <div class="ax-kpi-val"><?= number_format($netConsumed) ?></div>
                <div class="ax-kpi-sub"><?= number_format($convSpent) ?> spent &middot; <?= number_format($totalRefunded) ?> refunded</div>
            </div>
            <div class="ax-kpi-ico purple"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
        </div>
    </div>

    <div class="ax-cards-grid">
        <!-- Credit Flow & Plans Breakdown -->
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-chart-pie"></i></div>
                    <h3>Credit Flow &amp; Plan Details</h3>
                </div>
                <a href="<?= base_url('photocad/plans') ?>" class="ax-btn sm"><i class="fa-solid fa-tags"></i> Manage Plans</a>
            </div>
            <div class="ax-panel-body">
                <div class="ax-info-row">
                    <span class="ax-info-label">Total Credits Issued (All Sources)</span>
                    <span class="ax-info-val" style="color: var(--ax-green);">+<?= number_format($totalIssued) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Issued via Plan Purchases</span>
                    <span class="ax-info-val"><?= number_format($planIssued) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Issued via Signup Bonus</span>
                    <span class="ax-info-val"><?= number_format($signupIssued) ?> <span class="xs mut fw-normal">(<?= (int)$settings->default_signup_credits ?> / signup)</span></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Manual Admin Grants</span>
                    <span class="ax-info-val"><?= number_format($adminIssued) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Spent on PhotoCAD Conversions</span>
                    <span class="ax-info-val" style="color: var(--ax-red);">-<?= number_format($convSpent) ?> <span class="xs mut fw-normal">(<?= number_format($completeJobs) ?>/<?= number_format($totalJobs) ?> jobs ok)</span></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Refunded (Failed Conversions)</span>
                    <span class="ax-info-val" style="color: var(--ax-amber);">+<?= number_format($totalRefunded) ?> <span class="xs mut fw-normal">(<?= number_format($failedJobs) ?> failed)</span></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Manual Admin Deductions</span>
                    <span class="ax-info-val"><?= number_format($adminDeducted) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Credit Plans (Active / Total)</span>
                    <span class="ax-info-val"><?= number_format($activePlans) ?> / <?= number_format($totalPlans) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Approved Plan Purchases</span>
                    <span class="ax-info-val"><?= number_format($approvedPurchases) ?> <span class="xs mut fw-normal">(<?= number_format($approvedCredits) ?> credits &middot; ₹<?= number_format($approvedRevenue, 2) ?>)</span></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label">Pending Plan Purchases</span>
                    <span class="ax-info-val">
                        <?php if ($pendingPurchases > 0): ?>
                            <a href="<?= base_url('photocad/purchases?status=pending') ?>" class="ax-status pending text-decoration-none">
                                <span class="ax-status-dot"></span><?= number_format($pendingPurchases) ?> pending (<?= number_format($pendingCredits) ?> cr)
                            </a>
                        <?php else: ?>
                            <span class="mut fw-normal">0 pending</span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- User Credit Wallets -->
        <div class="ax-panel mb-0 d-flex flex-column" id="pcUserBalancesPanel">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-wallet"></i></div>
                    <h3>User Credit Balances</h3>
                </div>
                <a href="<?= base_url('user') ?>" class="ax-btn sm"><i class="fa-solid fa-users"></i> All Users</a>
            </div>
            <div class="ax-panel-body flex-grow-1">
                <?php if (!empty($top_credit_users)): ?>
                    <?php foreach ($top_credit_users as $idx => $u):
                        $uName = trim((string)($u->name ?: 'User'));
                        $uInit = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $uName) ?: 'U', 0, 2));
                    ?>
                        <div class="ax-info-row">
                            <a href="<?= base_url('user/detail/' . (int)$u->id) ?>" class="ax-who text-decoration-none">
                                <span class="av a<?= $idx % 5 ?>" style="width: 34px; height: 34px; font-size: 11px;"><?= html_escape($uInit) ?></span>
                                <span class="ax-who-txt">
                                    <span class="ax-who-name"><?= html_escape($uName) ?></span>
                                    <span class="ax-who-sub"><?= html_escape($u->email) ?></span>
                                </span>
                            </a>
                            <a href="<?= base_url('user/detail/' . (int)$u->id) ?>" class="ax-num-pill">
                                <i class="fa-solid fa-coins" style="color: var(--ax-brand);"></i>
                                <?= number_format((int)$u->credits) ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="ax-empty py-4">
                        <div class="ax-empty-ico"><i class="fa-solid fa-users"></i></div>
                        <h4>No Users Yet</h4>
                        <p>User credit balances will appear here once users register.</p>
                    </div>
                <?php endif; ?>
            </div>
            <?php $this->load->view('partials/ax_pagination', [
                'pg_base_url'    => 'photocad/settings',
                'pg_param'       => 'users_page',
                'pg_current'     => $users_current_page ?? 1,
                'pg_total_pages' => $users_total_pages ?? 1,
                'pg_total_rows'  => $users_total_rows ?? 0,
                'pg_per_page'    => $users_per_page ?? 6,
                'pg_label'       => 'users',
            ]); ?>
        </div>
    </div>
</div>
