<?php $this->load->view('partials/fb_axis_styles'); ?>
<?php
$totalPlansCount = isset($total_plans_count) ? (int)$total_plans_count : (!empty($plans) ? count($plans) : 0);
$activePlansCount = isset($active_plans_count) ? (int)$active_plans_count : 0;
if (!isset($active_plans_count) && !empty($plans)) {
    foreach ($plans as $pl) {
        if ((int)$pl->status === 1) $activePlansCount++;
    }
}
?>

<div class="ax-wrap">
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar"><i class="fa-solid fa-coins"></i></div>
            <div class="ax-head-title">
                <h1>PhotoCAD Credit Plans</h1>
                <p>Configure credit packs and subscription plans offered to users on the frontend.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <a href="<?= base_url('photocad/purchases') ?>" class="ax-btn">
                <i class="fa-solid fa-receipt"></i> Plan Purchases
            </a>
            <button type="button" class="ax-btn primary" onclick="openAddPlanModal()">
                <i class="fa-solid fa-plus"></i> Add New Plan
            </button>
        </div>
    </div>

    <div class="ax-kpi-row">
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Total Plans</div>
                <div class="ax-kpi-val"><?= number_format($totalPlansCount) ?></div>
                <div class="ax-kpi-sub">Configured packages</div>
            </div>
            <div class="ax-kpi-ico orange"><i class="fa-solid fa-tags"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Active Plans</div>
                <div class="ax-kpi-val"><?= $activePlansCount ?></div>
                <div class="ax-kpi-sub">Visible on website</div>
            </div>
            <div class="ax-kpi-ico green"><i class="fa-solid fa-circle-check"></i></div>
        </div>
    </div>

    <div class="ax-panel mb-0" id="pcPlansPanel">
        <div class="ax-panel-head">
            <div class="ax-panel-head-left">
                <div class="ax-panel-ico"><i class="fa-solid fa-list-check"></i></div>
                <h3>All Credit Packages</h3>
            </div>
            <span class="ax-panel-count"><?= number_format($totalPlansCount) ?> Plans</span>
        </div>

        <?php if (!empty($plans)): ?>
            <div class="ax-cols" style="grid-template-columns: 70px 2fr 1.4fr 110px 130px 110px 110px;">
                <div>Order</div>
                <div>Plan Details</div>
                <div>Type &amp; Validity</div>
                <div>Credits</div>
                <div>Price</div>
                <div>Status</div>
                <div class="text-end">Actions</div>
            </div>

            <?php foreach ($plans as $plan): ?>
                <div class="ax-row" style="grid-template-columns: 70px 2fr 1.4fr 110px 130px 110px 110px;">
                    <div><span class="table-index-pill"><?= (int)$plan->sort_order ?></span></div>

                    <div>
                        <div class="fw-bold text-dark">
                            <?= html_escape($plan->name) ?>
                            <?php if ((int)$plan->is_popular === 1): ?>
                                <span class="ax-status processing ms-1" style="padding: 2px 8px; font-size: 10px;">Popular</span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($plan->tagline)): ?>
                            <div class="small text-muted"><?= html_escape($plan->tagline) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="fw-semibold text-dark text-capitalize"><?= str_replace('_', ' ', html_escape($plan->billing_cycle)) ?></div>
                        <div class="small text-muted">
                            <?= !empty($plan->validity_days) ? ((int)$plan->validity_days . ' days validity') : 'Never expires' ?>
                        </div>
                    </div>

                    <div class="fw-bold" style="color: var(--ax-brand); font-size: 15px;">
                        <?= number_format((int)$plan->credits) ?>
                    </div>

                    <div class="fw-bold text-dark">
                        <?= html_escape($plan->currency) ?> <?= number_format((float)$plan->price, 2) ?>
                    </div>

                    <div>
                        <a href="<?= base_url('photocad/status_plan/' . $plan->id) ?>" class="ax-status <?= ((int)$plan->status === 1) ? 'complete' : 'failed' ?>" style="text-decoration: none;">
                            <span class="ax-status-dot"></span><?= ((int)$plan->status === 1) ? 'Active' : 'Inactive' ?>
                        </a>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button"
                                class="ax-btn sm"
                                title="Edit Plan"
                                onclick='openEditPlanModal(<?= json_encode([
                                    "id" => (int)$plan->id,
                                    "name" => $plan->name,
                                    "tagline" => $plan->tagline,
                                    "plan_type" => $plan->plan_type,
                                    "billing_cycle" => $plan->billing_cycle,
                                    "credits" => (int)$plan->credits,
                                    "price" => (float)$plan->price,
                                    "currency" => $plan->currency,
                                    "validity_days" => $plan->validity_days,
                                    "features" => json_decode((string)$plan->features, true) ?: [],
                                    "is_popular" => (int)$plan->is_popular,
                                    "sort_order" => (int)$plan->sort_order,
                                    "status" => (int)$plan->status,
                                ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button type="button"
                                class="ax-btn sm del"
                                title="Delete Plan"
                                onclick="confirmDelete('<?= base_url('photocad/delete_plan/' . $plan->id) ?>', 'Plan &quot;<?= addslashes(html_escape($plan->name)) ?>&quot;')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php $this->load->view('partials/ax_pagination', [
                'pg_base_url'    => 'photocad/plans',
                'pg_param'       => 'page',
                'pg_current'     => $current_page ?? 1,
                'pg_total_pages' => $total_pages ?? 1,
                'pg_total_rows'  => $total_rows ?? $totalPlansCount,
                'pg_per_page'    => $per_page ?? 10,
                'pg_label'       => 'plans',
            ]); ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-coins"></i></div>
                <h4>No credit plans yet</h4>
                <p>Click "Add New Plan" to create credit packs for users.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add / Edit Plan Modal -->
<div class="modal fade" id="planModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <form action="<?= base_url('photocad/save_plan') ?>" method="POST">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="planModalTitle">Add Credit Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="plan_id" id="plan_id" value="0">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="ax-field-label">Plan Name *</label>
                            <input type="text" name="name" id="plan_name" class="ax-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ax-field-label">Tagline</label>
                            <input type="text" name="tagline" id="plan_tagline" class="ax-input" placeholder="e.g. Best for studios">
                        </div>
                        <div class="col-md-4">
                            <label class="ax-field-label">Plan Type</label>
                            <select name="plan_type" id="plan_type" class="ax-select">
                                <option value="payg">Pay As You Go</option>
                                <option value="subscription">Subscription</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="ax-field-label">Billing Cycle</label>
                            <select name="billing_cycle" id="plan_billing_cycle" class="ax-select">
                                <option value="one_time">One Time</option>
                                <option value="monthly">Monthly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="ax-field-label">Validity Days (blank = never)</label>
                            <input type="number" name="validity_days" id="plan_validity_days" class="ax-input" min="1" placeholder="e.g. 30">
                        </div>
                        <div class="col-md-3">
                            <label class="ax-field-label">Credits *</label>
                            <input type="number" name="credits" id="plan_credits" class="ax-input" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="ax-field-label">Price *</label>
                            <input type="number" step="0.01" name="price" id="plan_price" class="ax-input" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="ax-field-label">Currency</label>
                            <input type="text" name="currency" id="plan_currency" class="ax-input" value="INR">
                        </div>
                        <div class="col-md-3">
                            <label class="ax-field-label">Sort Order</label>
                            <input type="number" name="sort_order" id="plan_sort_order" class="ax-input" value="0">
                        </div>
                        <div class="col-12">
                            <label class="ax-field-label">Features (one per line)</label>
                            <textarea name="features_text" id="plan_features" rows="4" class="ax-textarea" placeholder="DXF, DWG, SVG, PDF &amp; Geometry JSON&#10;Commercial use allowed"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="ax-field-label">Status</label>
                            <select name="status" id="plan_status" class="ax-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end pb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="plan_is_popular" name="is_popular" value="1">
                                <label class="form-check-label fw-semibold small" for="plan_is_popular">Highlight as Recommended</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Plan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddPlanModal() {
    document.getElementById('planModalTitle').textContent = 'Add Credit Plan';
    document.getElementById('plan_id').value = '0';
    document.getElementById('plan_name').value = '';
    document.getElementById('plan_tagline').value = '';
    document.getElementById('plan_type').value = 'payg';
    document.getElementById('plan_billing_cycle').value = 'one_time';
    document.getElementById('plan_validity_days').value = '';
    document.getElementById('plan_credits').value = '10';
    document.getElementById('plan_price').value = '999';
    document.getElementById('plan_currency').value = 'INR';
    document.getElementById('plan_sort_order').value = '0';
    document.getElementById('plan_features').value = '';
    document.getElementById('plan_status').value = '1';
    document.getElementById('plan_is_popular').checked = false;
    new bootstrap.Modal(document.getElementById('planModal')).show();
}

function openEditPlanModal(p) {
    document.getElementById('planModalTitle').textContent = 'Edit Credit Plan';
    document.getElementById('plan_id').value = p.id;
    document.getElementById('plan_name').value = p.name || '';
    document.getElementById('plan_tagline').value = p.tagline || '';
    document.getElementById('plan_type').value = p.plan_type || 'payg';
    document.getElementById('plan_billing_cycle').value = p.billing_cycle || 'one_time';
    document.getElementById('plan_validity_days').value = p.validity_days || '';
    document.getElementById('plan_credits').value = p.credits || 1;
    document.getElementById('plan_price').value = p.price || 0;
    document.getElementById('plan_currency').value = p.currency || 'INR';
    document.getElementById('plan_sort_order').value = p.sort_order || 0;
    document.getElementById('plan_features').value = Array.isArray(p.features) ? p.features.join('\n') : '';
    document.getElementById('plan_status').value = String(p.status);
    document.getElementById('plan_is_popular').checked = Number(p.is_popular) === 1;
    new bootstrap.Modal(document.getElementById('planModal')).show();
}
</script>
