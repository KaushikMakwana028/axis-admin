<?php $this->load->view('partials/fb_axis_styles'); ?>
<?php
$userInitials = strtoupper(substr(trim($user->name ?: 'U'), 0, 2)) ?: 'U';
$userCredits = isset($user->credits) ? (int)$user->credits : 0;
$totalConvs = isset($total_conversions_count) ? (int)$total_conversions_count : (!empty($conversions) ? count($conversions) : 0);
$totalSpent = isset($net_credits_spent) ? (int)$net_credits_spent : 0;
$totalPurchases = isset($total_purchases_count) ? (int)$total_purchases_count : (!empty($purchases) ? count($purchases) : 0);
$txTotalRows = isset($tx_total_rows) ? (int)$tx_total_rows : (!empty($transactions) ? count($transactions) : 0);
?>

<div class="ax-wrap">
    <!-- FilterBook-style Header -->
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar round">
                <?php if (!empty($user->profile_image) && file_exists(FCPATH . $user->profile_image)): ?>
                    <img src="<?= base_url($user->profile_image) ?>" alt="<?= html_escape($user->name) ?>">
                <?php else: ?>
                    <?= html_escape($userInitials) ?>
                <?php endif; ?>
            </div>
            <div class="ax-head-title">
                <h1><?= html_escape($user->name) ?></h1>
                <p>
                    #USR-<?= str_pad((int)$user->id, 4, '0', STR_PAD_LEFT) ?> ·
                    <?= html_escape($user->email) ?> ·
                    <span class="ax-status <?= ((int)$user->status === 1) ? 'complete' : 'failed' ?>" style="padding: 2px 8px; font-size: 11px;">
                        <span class="ax-status-dot"></span><?= ((int)$user->status === 1) ? 'Active' : 'Inactive' ?>
                    </span>
                </p>
            </div>
        </div>

        <div class="ax-head-actions">
            <a href="<?= base_url('user') ?>" class="ax-btn">
                <i class="fa-solid fa-arrow-left"></i> Back to Users
            </a>
            <?php if ((int)$user->role !== 1): ?>
                <a href="<?= base_url('photocad/conversions?user_id=' . $user->id) ?>" class="ax-btn primary">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> All Conversions
                </a>
                <a href="<?= base_url('user/status/' . $user->id . '?redirect=detail') ?>" class="ax-btn">
                    <i class="fa-solid fa-power-off"></i> <?= ((int)$user->status === 1) ? 'Deactivate' : 'Activate' ?>
                </a>
                <button type="button"
                        class="ax-btn del full-mob"
                        onclick="confirmDelete('<?= base_url('user/delete/' . $user->id) ?>', 'User &quot;<?= addslashes(html_escape($user->name)) ?>&quot;')">
                    <i class="fa-solid fa-trash"></i> Delete User
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if ((int)$user->role !== 1): ?>
    <!-- KPI Row -->
    <div class="ax-kpi-row">
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Credits Left</div>
                <div class="ax-kpi-val"><?= number_format($userCredits) ?></div>
                <div class="ax-kpi-sub">Available PhotoCAD balance</div>
            </div>
            <div class="ax-kpi-ico orange"><i class="fa-solid fa-coins"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">PhotoCAD Conversions</div>
                <div class="ax-kpi-val"><?= number_format($totalConvs) ?></div>
                <div class="ax-kpi-sub">Recent conversions logged</div>
            </div>
            <div class="ax-kpi-ico blue"><i class="fa-solid fa-vector-square"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Net Credits Used</div>
                <div class="ax-kpi-val"><?= number_format($totalSpent) ?></div>
                <div class="ax-kpi-sub">After automatic refunds</div>
            </div>
            <div class="ax-kpi-ico green"><i class="fa-solid fa-bolt"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Plan Orders</div>
                <div class="ax-kpi-val"><?= number_format($totalPurchases) ?></div>
                <div class="ax-kpi-sub">Purchased or assigned</div>
            </div>
            <div class="ax-kpi-ico purple"><i class="fa-solid fa-receipt"></i></div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 2-Column Info + Credit Management Cards -->
    <div class="ax-cards-grid">
        <!-- Card 1: Profile Details -->
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-user"></i></div>
                    <h3>Account &amp; Contact Information</h3>
                </div>
                <span class="ax-panel-count"><?= ((int)$user->role === 1) ? 'Administrator' : 'Customer' ?></span>
            </div>
            <div class="ax-panel-body">
                <div class="ax-info-row">
                    <span class="ax-info-label"><i class="fa-solid fa-id-badge"></i> User ID</span>
                    <span class="ax-info-val">#<?= (int)$user->id ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label"><i class="fa-regular fa-envelope"></i> Email</span>
                    <span class="ax-info-val"><?= html_escape($user->email) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label"><i class="fa-solid fa-phone"></i> Phone</span>
                    <span class="ax-info-val"><?= !empty($user->phone) ? html_escape($user->phone) : '<span class="text-muted fw-normal">Not provided</span>' ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label"><i class="fa-regular fa-calendar"></i> Registered</span>
                    <span class="ax-info-val"><?= date('d M Y, h:i A', strtotime($user->created_at)) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label"><i class="fa-solid fa-location-dot"></i> Address</span>
                    <span class="ax-info-val"><?= !empty($user->address) ? nl2br(html_escape($user->address)) : '<span class="text-muted fw-normal">No address saved</span>' ?></span>
                </div>
            </div>
        </div>

        <!-- Card 2: Credit Allocation & Plan Assignment -->
        <?php if ((int)$user->role !== 1): ?>
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-coins"></i></div>
                    <h3>Allocate Credits or Assign Plan</h3>
                </div>
                <span class="ax-panel-count"><?= $userCredits ?> Credits</span>
            </div>
            <div class="ax-panel-body">
                <div id="axCreditPoolBox" class="p-3 rounded-3 mb-3" style="background: var(--ax-soft); border: 1px solid var(--ax-line);">
                    <div class="d-flex align-items-center gap-2 small text-muted">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        <span>Loading real PhotoCAD credit pool...</span>
                    </div>
                </div>

                <form action="<?= base_url('user/adjust_credits/' . $user->id) ?>" method="POST" class="mb-3 pb-3 border-bottom">
                    <label class="ax-field-label">Quick Plan Assignment</label>
                    <input type="hidden" name="credit_action" value="assign_plan">
                    <div class="d-flex gap-2 flex-wrap mb-2">
                        <select name="plan_id" class="ax-select flex-grow-1" style="min-width: 190px;" required>
                            <option value="">-- Choose Credit Plan --</option>
                            <?php if (!empty($plans)): foreach ($plans as $pl): ?>
                                <option value="<?= (int)$pl->id ?>"><?= html_escape($pl->name) ?> (+<?= (int)$pl->credits ?> credits · <?= html_escape($pl->currency) ?> <?= number_format((float)$pl->price, 0) ?>)</option>
                            <?php endforeach; endif; ?>
                        </select>
                        <button type="submit" class="ax-btn primary">Assign Plan</button>
                    </div>
                    <input type="text" name="note" class="ax-input" placeholder="Optional note (e.g. Paid via UPI / Cash)">
                </form>

                <form action="<?= base_url('user/adjust_credits/' . $user->id) ?>" method="POST">
                    <label class="ax-field-label">Manual Credit Adjustment</label>
                    <div class="row g-2">
                        <div class="col-5">
                            <select name="credit_action" class="ax-select">
                                <option value="add">Add (+)</option>
                                <option value="deduct">Deduct (-)</option>
                            </select>
                        </div>
                        <div class="col-7">
                            <input type="number" name="amount" class="ax-input" min="1" placeholder="Number of credits" required>
                        </div>
                        <div class="col-8">
                            <input type="text" name="note" class="ax-input" placeholder="Adjustment reason...">
                        </div>
                        <div class="col-4">
                            <button type="submit" class="ax-btn w-100">Apply</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php if ((int)$user->role !== 1): ?>
    <!-- PhotoCAD Conversions History Panel -->
    <div class="ax-panel" id="userConversionsPanel">
        <div class="ax-panel-head">
            <div class="ax-panel-head-left">
                <div class="ax-panel-ico"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                <h3>PhotoCAD Conversion History</h3>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="ax-panel-count"><?= number_format($totalConvs) ?> Total</span>
                <a href="<?= base_url('photocad/conversions?user_id=' . $user->id) ?>" class="ax-btn sm">View All</a>
            </div>
        </div>

        <?php if (!empty($conversions)): ?>
            <div class="ax-cols" style="grid-template-columns: 110px 2fr 1.1fr 1fr 1.2fr 90px;">
                <div>Preview</div>
                <div>Drawing Title</div>
                <div>Dimensions</div>
                <div>Status</div>
                <div>Created</div>
                <div class="text-end">Action</div>
            </div>
            <?php foreach ($conversions as $cv): ?>
                <div class="ax-row" style="grid-template-columns: 110px 2fr 1.1fr 1fr 1.2fr 90px;">
                    <div class="d-flex gap-2">
                        <?php if (!empty($cv->input_image_path) && file_exists(FCPATH . $cv->input_image_path)): ?>
                            <img src="<?= base_url($cv->input_image_path) ?>" alt="Input" style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px; border: 1px solid var(--ax-line);">
                        <?php endif; ?>
                        <?php if (!empty($cv->preview_image_path) && file_exists(FCPATH . $cv->preview_image_path)): ?>
                            <img src="<?= base_url($cv->preview_image_path) ?>" alt="Vector" style="width: 40px; height: 40px; object-fit: contain; border-radius: 8px; border: 1px solid #ffd4c2; background: #fff;">
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="fw-semibold text-dark"><?= html_escape($cv->title ?: $cv->original_filename) ?></div>
                        <div class="small text-muted"><?= (int)$cv->credits_charged ?> credit<?= (int)$cv->credit_refunded ? ' (Refunded)' : '' ?></div>
                    </div>
                    <div class="small text-muted">
                        <?= $cv->width_mm ? (round((float)$cv->width_mm) . ' × ' . round((float)$cv->height_mm) . ' mm') : '—' ?>
                    </div>
                    <div>
                        <span class="ax-status <?= html_escape($cv->status) ?>"><span class="ax-status-dot"></span><?= ucfirst(html_escape($cv->status)) ?></span>
                    </div>
                    <div class="small text-muted"><?= date('d M Y, h:i A', strtotime($cv->created_at)) ?></div>
                    <div class="text-end">
                        <a href="<?= base_url('photocad/conversion/' . $cv->id) ?>" class="ax-btn sm">
                            <i class="fa-solid fa-eye"></i> View
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php $this->load->view('partials/ax_pagination', [
                'pg_base_url'    => 'user/detail/' . (int)$user->id,
                'pg_param'       => 'conv_page',
                'pg_current'     => $conv_current_page ?? 1,
                'pg_total_pages' => $conv_total_pages ?? 1,
                'pg_total_rows'  => $conv_total_rows ?? $totalConvs,
                'pg_per_page'    => $conv_per_page ?? 5,
                'pg_label'       => 'conversions',
            ]); ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-vector-square"></i></div>
                <h4>No conversions yet</h4>
                <p>This user has not converted any photos to CAD vectors yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Credit Transaction Ledger Panel -->
    <div class="ax-panel mb-0" id="userLedgerPanel">
        <div class="ax-panel-head">
            <div class="ax-panel-head-left">
                <div class="ax-panel-ico"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <h3>Credit Transaction Ledger</h3>
            </div>
            <span class="ax-panel-count"><?= number_format($txTotalRows) ?> Entries</span>
        </div>

        <?php if (!empty($transactions)): ?>
            <div class="ax-cols" style="grid-template-columns: 110px 100px 110px 2.5fr 1.3fr;">
                <div>Type</div>
                <div>Change</div>
                <div>Balance</div>
                <div>Description</div>
                <div>Date</div>
            </div>
            <?php foreach ($transactions as $tx): ?>
                <div class="ax-row" style="grid-template-columns: 110px 100px 110px 2.5fr 1.3fr;">
                    <div>
                        <span class="ax-status <?= html_escape($tx->type) ?>"><span class="ax-status-dot"></span><?= ucfirst(html_escape($tx->type)) ?></span>
                    </div>
                    <div class="fw-bold"><?= ($tx->type === 'debit' ? '-' : '+') . (int)$tx->amount ?></div>
                    <div class="text-muted"><?= (int)$tx->balance_after ?> left</div>
                    <div class="small text-dark"><?= html_escape($tx->description) ?></div>
                    <div class="small text-muted"><?= date('d M Y, h:i A', strtotime($tx->created_at)) ?></div>
                </div>
            <?php endforeach; ?>
            <?php $this->load->view('partials/ax_pagination', [
                'pg_base_url'    => 'user/detail/' . (int)$user->id,
                'pg_param'       => 'tx_page',
                'pg_current'     => $tx_current_page ?? 1,
                'pg_total_pages' => $tx_total_pages ?? 1,
                'pg_total_rows'  => $tx_total_rows ?? $txTotalRows,
                'pg_per_page'    => $tx_per_page ?? 5,
                'pg_label'       => 'entries',
            ]); ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-receipt"></i></div>
                <h4>No credit transactions</h4>
                <p>Credit allocations, debits, and automatic refunds will appear here.</p>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var box = document.getElementById('axCreditPoolBox');
    if (!box) return;
    fetch('<?= base_url('user/ajax_credit_pool') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function(r) { return r.json(); })
        .then(function(pool) {
            if (pool && pool.ok) {
                var avail = parseInt(pool.available_to_allocate || 0, 10);
                var hasAvail = avail > 0;
                box.style.background = hasAvail ? 'var(--ax-soft)' : 'var(--ax-red-bg)';
                box.style.border = '1px solid ' + (hasAvail ? 'var(--ax-line)' : 'rgba(224,67,74,.35)');
                var html = '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 small">'
                    + '<span>Real PhotoCAD Master: <strong>' + parseInt(pool.master_remaining || 0, 10) + '</strong></span>'
                    + '<span>Allocated to Users: <strong>' + parseInt(pool.users_allocated || 0, 10) + '</strong></span>'
                    + '<span style="color: ' + (hasAvail ? 'var(--ax-green)' : 'var(--ax-red)') + ';">'
                    + 'Available to Give: <strong>' + avail + '</strong>'
                    + '</span></div>';
                if (!hasAvail) {
                    html += '<div class="small fw-semibold mt-1" style="color: var(--ax-red);">'
                        + '<i class="fa-solid fa-triangle-exclamation me-1"></i>Credit is finished! Recharge your PhotoCAD Master account before allocating more credits.'
                        + '</div>';
                }
                box.innerHTML = html;
            } else {
                box.style.background = 'var(--ax-red-bg)';
                box.style.border = '1px solid rgba(224,67,74,.35)';
                var msg = (pool && pool.message) ? pool.message : 'Could not reach PhotoCAD API.';
                box.innerHTML = '<div class="small fw-semibold" style="color: var(--ax-red);">'
                    + '<i class="fa-solid fa-triangle-exclamation me-1"></i>' + msg + '</div>';
            }
        })
        .catch(function() {
            box.style.background = 'var(--ax-red-bg)';
            box.style.border = '1px solid rgba(224,67,74,.35)';
            box.innerHTML = '<div class="small fw-semibold" style="color: var(--ax-red);">'
                + '<i class="fa-solid fa-triangle-exclamation me-1"></i>Could not reach PhotoCAD API.</div>';
        });
});
</script>
