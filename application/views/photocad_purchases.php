<?php $this->load->view('partials/fb_axis_styles'); ?>

<div class="ax-wrap">
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar"><i class="fa-solid fa-receipt"></i></div>
            <div class="ax-head-title">
                <h1>Plan Purchases &amp; Credit Orders</h1>
                <p>Review user plan activations, approve pending orders, and audit allocated credits.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <a href="<?= base_url('photocad/plans') ?>" class="ax-btn">
                <i class="fa-solid fa-coins"></i> Manage Plans
            </a>
        </div>
    </div>

    <div class="ax-kpi-row">
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Total Orders</div>
                <div class="ax-kpi-val"><?= number_format((int)($stat_total ?? $total_rows)) ?></div>
                <div class="ax-kpi-sub">All plan records</div>
            </div>
            <div class="ax-kpi-ico orange"><i class="fa-solid fa-bag-shopping"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Approved</div>
                <div class="ax-kpi-val"><?= number_format((int)($stat_approved ?? 0)) ?></div>
                <div class="ax-kpi-sub">Credits granted</div>
            </div>
            <div class="ax-kpi-ico green"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Pending Approval</div>
                <div class="ax-kpi-val"><?= number_format((int)($stat_pending ?? 0)) ?></div>
                <div class="ax-kpi-sub">Awaiting review</div>
            </div>
            <div class="ax-kpi-ico amber"><i class="fa-solid fa-hourglass-half"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Approved Revenue</div>
                <div class="ax-kpi-val">₹<?= number_format((float)($stat_revenue ?? 0), 0) ?></div>
                <div class="ax-kpi-sub">Total plan value</div>
            </div>
            <div class="ax-kpi-ico blue"><i class="fa-solid fa-indian-rupee-sign"></i></div>
        </div>
    </div>

    <div class="ax-panel mb-0" id="pcPurchasesPanel">
        <div class="ax-panel-head">
            <div class="ax-panel-head-left">
                <div class="ax-panel-ico"><i class="fa-solid fa-file-invoice"></i></div>
                <h3>Purchase Orders</h3>
            </div>
            <span class="ax-panel-count"><?= (int)$total_rows ?> Orders</span>
        </div>

        <div class="ax-toolbar">
            <div class="ax-pill-group">
                <?php
                $pUrl = function ($st) use ($search) {
                    $q = [];
                    if ($st !== '') $q['status'] = $st;
                    if (!empty($search)) $q['search'] = $search;
                    return base_url('photocad/purchases' . (!empty($q) ? '?' . http_build_query($q) : ''));
                };
                ?>
                <a href="<?= $pUrl('') ?>" class="ax-pill-link <?= empty($selected_status) ? 'active' : '' ?>">All</a>
                <a href="<?= $pUrl('approved') ?>" class="ax-pill-link <?= ($selected_status === 'approved') ? 'active' : '' ?>">Approved</a>
                <a href="<?= $pUrl('pending') ?>" class="ax-pill-link <?= ($selected_status === 'pending') ? 'active' : '' ?>">Pending</a>
                <a href="<?= $pUrl('rejected') ?>" class="ax-pill-link <?= ($selected_status === 'rejected') ? 'active' : '' ?>">Rejected</a>
            </div>

            <form action="<?= base_url('photocad/purchases') ?>" method="GET" class="ax-search" style="max-width: 360px; margin-left: auto;">
                <?php if (!empty($selected_status)): ?><input type="hidden" name="status" value="<?= html_escape($selected_status) ?>"><?php endif; ?>
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search user, plan or ref..." value="<?= html_escape($search) ?>">
                <?php if (!empty($search) || !empty($selected_status)): ?>
                    <a href="<?= base_url('photocad/purchases') ?>" class="text-muted"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (!empty($purchases)): ?>
            <div class="ax-cols" style="grid-template-columns: 1.6fr 1.4fr 1.2fr 120px 150px 130px;">
                <div>User</div>
                <div>Plan &amp; Credits</div>
                <div>Amount &amp; Ref</div>
                <div>Status</div>
                <div>Date</div>
                <div class="text-end">Actions</div>
            </div>

            <?php foreach ($purchases as $p): ?>
                <div class="ax-row" style="grid-template-columns: 1.6fr 1.4fr 1.2fr 120px 150px 130px;">
                    <div>
                        <a href="<?= base_url('user/detail/' . $p->user_id) ?>" class="fw-bold text-dark text-decoration-none">
                            <?= html_escape($p->user_name) ?>
                        </a>
                        <div class="small text-muted"><?= html_escape($p->user_email) ?></div>
                    </div>

                    <div>
                        <div class="fw-semibold text-dark"><?= html_escape($p->plan_name) ?></div>
                        <div class="small fw-bold" style="color: var(--ax-brand);">+<?= number_format((int)$p->credits_granted) ?> credits</div>
                    </div>

                    <div>
                        <div class="fw-semibold text-dark"><?= html_escape($p->currency) ?> <?= number_format((float)$p->amount_paid, 2) ?></div>
                        <div class="small text-muted font-monospace"><?= html_escape($p->payment_ref ?: $p->payment_method) ?></div>
                    </div>

                    <div>
                        <span class="ax-status <?= html_escape($p->status) ?>"><span class="ax-status-dot"></span><?= ucfirst(html_escape($p->status)) ?></span>
                    </div>

                    <div class="small text-muted"><?= date('d M Y, h:i A', strtotime($p->created_at)) ?></div>

                    <div class="d-flex justify-content-end gap-2">
                        <?php if ($p->status === 'pending'): ?>
                            <a href="<?= base_url('photocad/approve_purchase/' . $p->id) ?>" class="ax-btn sm success" title="Approve">
                                <i class="fa-solid fa-check"></i> Approve
                            </a>
                            <a href="<?= base_url('photocad/reject_purchase/' . $p->id) ?>" class="ax-btn sm del" title="Reject">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('user/detail/' . $p->user_id) ?>" class="ax-btn sm" title="View User">
                                <i class="fa-solid fa-user"></i> User
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php $this->load->view('partials/ax_pagination', [
                'pg_base_url'    => 'photocad/purchases',
                'pg_param'       => 'page',
                'pg_current'     => $current_page ?? 1,
                'pg_total_pages' => $total_pages ?? 1,
                'pg_total_rows'  => $total_rows ?? 0,
                'pg_per_page'    => $per_page ?? 15,
                'pg_label'       => 'orders',
            ]); ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-receipt"></i></div>
                <h4>No plan purchases yet</h4>
                <p>User plan orders and admin assignments will appear here.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
