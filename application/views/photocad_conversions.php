<?php $this->load->view('partials/fb_axis_styles'); ?>

<div class="ax-wrap">
    <div class="ax-head">
        <div class="ax-head-left">
            <div class="ax-head-avatar"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
            <div class="ax-head-title">
                <h1>PhotoCAD Conversion History</h1>
                <p>Inspect every user's photo-to-CAD conversions, vector previews, credits charged/refunded, and errors.</p>
            </div>
        </div>
        <div class="ax-head-actions">
            <a href="<?= base_url('photocad/plans') ?>" class="ax-btn">
                <i class="fa-solid fa-coins"></i> Credit Plans
            </a>
            <a href="<?= base_url('photocad/purchases') ?>" class="ax-btn primary">
                <i class="fa-solid fa-receipt"></i> Plan Purchases
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="ax-kpi-row">
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Total Conversions</div>
                <div class="ax-kpi-val"><?= number_format((int)($stat_total ?? $total_rows)) ?></div>
                <div class="ax-kpi-sub">All recorded jobs</div>
            </div>
            <div class="ax-kpi-ico orange"><i class="fa-solid fa-layer-group"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Completed</div>
                <div class="ax-kpi-val"><?= number_format((int)($stat_complete ?? 0)) ?></div>
                <div class="ax-kpi-sub">Ready for download</div>
            </div>
            <div class="ax-kpi-ico green"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Processing</div>
                <div class="ax-kpi-val"><?= number_format((int)($stat_processing ?? 0)) ?></div>
                <div class="ax-kpi-sub">In progress</div>
            </div>
            <div class="ax-kpi-ico amber"><i class="fa-solid fa-spinner"></i></div>
        </div>
        <div class="ax-kpi-card">
            <div>
                <div class="ax-kpi-label">Failed &amp; Refunded</div>
                <div class="ax-kpi-val"><?= number_format((int)($stat_failed ?? 0)) ?></div>
                <div class="ax-kpi-sub">Credits auto-refunded</div>
            </div>
            <div class="ax-kpi-ico red"><i class="fa-solid fa-triangle-exclamation"></i></div>
        </div>
    </div>

    <!-- Main Panel -->
    <div class="ax-panel mb-0">
        <div class="ax-panel-head">
            <div class="ax-panel-head-left">
                <div class="ax-panel-ico"><i class="fa-solid fa-images"></i></div>
                <h3>All Conversion Records</h3>
            </div>
            <span class="ax-panel-count"><?= (int)$total_rows ?> Matching</span>
        </div>

        <div class="ax-toolbar">
            <div class="ax-pill-group">
                <?php
                $baseQS = function ($st) use ($search, $selected_user_id) {
                    $q = [];
                    if ($st !== '') $q['status'] = $st;
                    if (!empty($search)) $q['search'] = $search;
                    if (!empty($selected_user_id)) $q['user_id'] = $selected_user_id;
                    return base_url('photocad/conversions' . (!empty($q) ? '?' . http_build_query($q) : ''));
                };
                ?>
                <a href="<?= $baseQS('') ?>" class="ax-pill-link <?= empty($selected_status) ? 'active' : '' ?>">All</a>
                <a href="<?= $baseQS('complete') ?>" class="ax-pill-link <?= ($selected_status === 'complete') ? 'active' : '' ?>">Complete</a>
                <a href="<?= $baseQS('processing') ?>" class="ax-pill-link <?= ($selected_status === 'processing') ? 'active' : '' ?>">Processing</a>
                <a href="<?= $baseQS('failed') ?>" class="ax-pill-link <?= ($selected_status === 'failed') ? 'active' : '' ?>">Failed</a>
            </div>

            <form action="<?= base_url('photocad/conversions') ?>" method="GET" class="ax-search" style="max-width: 380px; margin-left: auto;">
                <?php if (!empty($selected_status)): ?><input type="hidden" name="status" value="<?= html_escape($selected_status) ?>"><?php endif; ?>
                <?php if (!empty($selected_user_id)): ?><input type="hidden" name="user_id" value="<?= (int)$selected_user_id ?>"><?php endif; ?>
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Search user, title or job ID..." value="<?= html_escape($search) ?>">
                <?php if (!empty($search) || !empty($selected_status) || !empty($selected_user_id)): ?>
                    <a href="<?= base_url('photocad/conversions') ?>" class="text-muted" title="Reset"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (!empty($conversions)): ?>
            <div class="ax-cols" style="grid-template-columns: 115px 2fr 1.5fr 100px 120px 130px 110px;">
                <div>Preview</div>
                <div>Drawing Details</div>
                <div>User</div>
                <div>Credits</div>
                <div>Status</div>
                <div>Date</div>
                <div class="text-end">Actions</div>
            </div>

            <?php foreach ($conversions as $c): ?>
                <div class="ax-row" style="grid-template-columns: 115px 2fr 1.5fr 100px 120px 130px 110px;">
                    <div class="d-flex align-items-center gap-2">
                        <?php if (!empty($c->input_image_path) && file_exists(FCPATH . $c->input_image_path)): ?>
                            <img src="<?= base_url($c->input_image_path) ?>" alt="Input" style="width: 44px; height: 44px; object-fit: cover; border-radius: 10px; border: 1px solid var(--ax-line);">
                        <?php else: ?>
                            <div style="width: 44px; height: 44px; border-radius: 10px; background: var(--ax-soft); border: 1px solid var(--ax-line); display: grid; place-items: center;">
                                <i class="fa-regular fa-image text-muted"></i>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($c->preview_image_path) && file_exists(FCPATH . $c->preview_image_path)): ?>
                            <img src="<?= base_url($c->preview_image_path) ?>" alt="Vector" style="width: 44px; height: 44px; object-fit: contain; border-radius: 10px; border: 1px solid #ffd4c2; background: #fff;">
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="fw-bold text-dark">
                            <?= html_escape($c->title ?: ($c->original_filename ?: 'Conversion #' . $c->id)) ?>
                            <?php if ((int)$c->is_sandbox === 1): ?>
                                <span class="ax-status info ms-1" style="padding: 1px 7px; font-size: 10px;">Sandbox: <?= html_escape($c->sandbox_sample) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="small text-muted">
                            <?= $c->width_mm ? round((float)$c->width_mm) . ' × ' . round((float)$c->height_mm) . ' mm · ' : '' ?>
                            <?= (int)$c->detailed ? 'Detailed' : 'Simple' ?> · BG: <?= (int)$c->remove_background ? 'Off' : 'Keep' ?>
                        </div>
                        <?php if (!empty($c->photocad_job_id)): ?>
                            <div class="small text-muted font-monospace" style="font-size: 11px;"><?= html_escape($c->photocad_job_id) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <a href="<?= base_url('user/detail/' . $c->user_id) ?>" class="fw-semibold text-dark text-decoration-none">
                            <?= html_escape($c->user_name) ?>
                        </a>
                        <div class="small text-muted"><?= html_escape($c->user_email) ?></div>
                    </div>

                    <div>
                        <span class="fw-bold"><?= (int)$c->credits_charged ?></span>
                        <?php if ((int)$c->credit_refunded === 1): ?>
                            <div class="small text-info fw-semibold">Refunded</div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <span class="ax-status <?= html_escape($c->status) ?>"><span class="ax-status-dot"></span><?= ucfirst(html_escape($c->status)) ?></span>
                        <?php if ($c->status === 'failed' && !empty($c->error_message)): ?>
                            <div class="small text-danger mt-1" style="font-size: 11px;"><?= html_escape($c->error_message) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="small text-muted"><?= date('d M Y, h:i A', strtotime($c->created_at)) ?></div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('photocad/conversion/' . $c->id) ?>" class="ax-btn sm" title="Inspect &amp; Download">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <button type="button"
                                class="ax-btn sm del"
                                title="Delete"
                                onclick="confirmDelete('<?= base_url('photocad/delete_conversion/' . $c->id) ?>', 'Conversion #<?= (int)$c->id ?>')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (isset($total_pages) && $total_pages > 1): ?>
                <div class="ax-foot">
                    <div>
                        Page <strong><?= (int)$current_page ?></strong> of <strong><?= (int)$total_pages ?></strong>
                    </div>
                    <ul class="pagination pagination-sm mb-0">
                        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                            <li class="page-item <?= ($p === (int)$current_page) ? 'active' : '' ?>">
                                <a class="page-link" href="<?= base_url('photocad/conversions?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="ax-empty">
                <div class="ax-empty-ico"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                <h4>No conversions found</h4>
                <p>User and admin PhotoCAD conversions will appear here.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
