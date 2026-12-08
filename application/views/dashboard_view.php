<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('partials/fb_axis_styles');

$adminName      = $this->session->userdata('admin_name') ?: 'Admin';
$adminFirstName = explode(' ', trim($adminName))[0] ?: 'Admin';

$total_products      = isset($total_products) ? (int) $total_products : 0;
$active_products     = isset($active_products) ? (int) $active_products : 0;
$inactive_products   = isset($inactive_products) ? (int) $inactive_products : 0;
$total_categories    = isset($total_categories) ? (int) $total_categories : 0;
$active_categories   = isset($active_categories) ? (int) $active_categories : 0;
$total_subcategories = isset($total_subcategories) ? (int) $total_subcategories : 0;
$total_file_types    = isset($total_file_types) ? (int) $total_file_types : 0;
$active_file_types   = isset($active_file_types) ? (int) $active_file_types : 0;
$total_files         = isset($total_files) ? (int) $total_files : 0;
$total_storage       = isset($total_storage_formatted) ? $total_storage_formatted : '0 B';

$total_users  = isset($total_users) ? (int) $total_users : 0;
$active_users = isset($active_users) ? (int) $active_users : 0;

$pc_total_conversions      = isset($pc_total_conversions) ? (int) $pc_total_conversions : 0;
$pc_complete_conversions   = isset($pc_complete_conversions) ? (int) $pc_complete_conversions : 0;
$pc_processing_conversions = isset($pc_processing_conversions) ? (int) $pc_processing_conversions : 0;
$pc_failed_conversions     = isset($pc_failed_conversions) ? (int) $pc_failed_conversions : 0;
$pc_pending_purchases      = isset($pc_pending_purchases) ? (int) $pc_pending_purchases : 0;

$pc_credits_allocated = isset($pc_credits_allocated) ? (int) $pc_credits_allocated : 0;
$pc_credits_used      = isset($pc_credits_used) ? (int) $pc_credits_used : 0;
$pc_credits_left      = isset($pc_credits_left) ? (int) $pc_credits_left : 0;
$pc_credits_refunded  = isset($pc_credits_refunded) ? (int) $pc_credits_refunded : 0;

// Donut math for PhotoCAD Conversions (matching FilterBook ring)
$R = 52;
$C = 2 * M_PI * $R;
$donutTotal = max(1, $pc_total_conversions);
$doneLen = ($pc_complete_conversions / $donutTotal) * $C;
$procLen = ($pc_processing_conversions / $donutTotal) * $C;
$failLen = ($pc_failed_conversions / $donutTotal) * $C;

// Category bar chart data
$cat_labels = !empty($cat_labels) ? $cat_labels : [];
$cat_counts = !empty($cat_counts) ? $cat_counts : [];
$maxCatCount = !empty($cat_counts) ? max(1, max($cat_counts)) : 10;

// Top formats bars
$top_formats = !empty($top_formats) ? $top_formats : [];
$maxFmtCount = 1;
foreach ($top_formats as $f) {
    if ((int) $f->file_count > $maxFmtCount) {
        $maxFmtCount = (int) $f->file_count;
    }
}

// PhotoCAD Master account
$pcOk          = !empty($photocad_account['ok']) && is_array($photocad_account['data']);
$pcAcc         = $pcOk ? $photocad_account['data'] : [];
$pcPaidCredits = (int) ($pcAcc['credits']['total'] ?? 0);
$pcFreeRem     = (int) ($pcAcc['free_conversions']['remaining'] ?? 0);
$pcFreeGrant   = (int) ($pcAcc['free_conversions']['granted'] ?? 0);
$pcCreditsLeft = $pcPaidCredits + $pcFreeRem;
$pcCeilUsed    = (int) ($pcAcc['ceiling']['used'] ?? 0);
$pcCeilLimit   = $pcAcc['ceiling']['limit'] ?? null;
$pcMasterTotal = $pcCreditsLeft + $pcCeilUsed;
$pcPlanName    = ucfirst((string) ($pcAcc['plan'] ?? 'Free'));
$pcKeyPrefix   = html_escape(substr((string) ($photocad_settings->api_key ?? ''), 0, 14) . '...');
?>

<style>
    /* FilterBook Dashboard Exact Components (AXIS Orange Palette) */
    .hello {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }
    .hello h1 {
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 700;
        letter-spacing: -.02em;
        line-height: 1.2;
        margin: 4px 0 8px;
        color: var(--ink);
    }
    .hello p {
        margin: 0;
        max-width: 660px;
        line-height: 1.6;
        color: var(--mut);
        font-size: 13.5px;
    }
    .hello p b {
        color: var(--ink);
        font-weight: 600;
    }

    /* KPI Sparkline Cards */
    .kpi {
        --c: var(--brand);
        padding: 18px;
        border-radius: 20px;
        height: 100%;
        background: var(--card);
        border: 1px solid var(--line);
        box-shadow: var(--sh);
        position: relative;
        overflow: hidden;
        transition: transform .22s, box-shadow .22s;
    }
    .kpi:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px -10px rgba(255, 107, 53, .22);
    }
    .k2 { --c: var(--amber); }
    .k3 { --c: var(--blue); }
    .k4 { --c: var(--green); }

    .ic {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-grid;
        place-items: center;
        background: color-mix(in srgb, var(--c) 15%, transparent);
        color: var(--c);
        margin-right: 8px;
        font-size: 13px;
        flex: none;
    }
    .kpi .v {
        font-size: 28px;
        font-weight: 600;
        letter-spacing: -.01em;
        line-height: 1.2;
        margin: 12px 0 4px;
        color: var(--ink);
    }
    .good { color: var(--green); font-weight: 600; }
    .bad  { color: var(--red); font-weight: 600; }

    .kpi svg {
        width: 100%;
        height: 44px;
        margin-top: 10px;
        display: block;
        clip-path: inset(-4px 100% -4px -4px);
        transition: clip-path 1.2s cubic-bezier(.2, .8, .2, 1) .2s;
    }
    .kpi.ready svg {
        clip-path: inset(-4px -4px);
    }
    .spk {
        fill: none;
        stroke: var(--c);
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Filled Primary Hero KPI Card */
    .kpi.on {
        background: var(--btn);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 12px 28px -10px rgba(255, 107, 53, .65);
    }
    .kpi.on .mut,
    .kpi.on .good,
    .kpi.on .bad,
    .kpi.on .v {
        color: #fff !important;
        opacity: .96;
    }
    .kpi.on .ic {
        background: rgba(255, 255, 255, .22);
        color: #fff;
    }
    .kpi.on .spk {
        stroke: #fff;
    }

    /* Card2 Panels */
    .card2 {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 22px;
        box-shadow: var(--sh);
        padding: 22px 24px;
        height: 100%;
        color: var(--ink);
        transition: box-shadow .25s, border-color .25s;
    }
    .h {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 14px;
    }
    .h b {
        display: block;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
        color: var(--ink);
    }
    .h small {
        color: var(--mut);
        font-size: 12px;
    }
    .go {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: var(--card);
        color: var(--mut);
        display: inline-grid;
        place-items: center;
        flex: none;
        text-decoration: none;
        transition: .2s;
    }
    .go:hover {
        background: var(--soft);
        color: var(--brand);
        border-color: var(--brand);
    }
    .seg {
        display: flex;
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 3px;
        flex: none;
    }
    .seg a, .seg button {
        border: 0;
        background: none;
        padding: 6px 12px;
        border-radius: 9px;
        color: var(--mut);
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: .2s;
        white-space: nowrap;
        cursor: pointer;
    }
    .seg a.on, .seg button.on {
        background: var(--card);
        color: var(--ink);
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .1);
    }

    /* Bar Chart (FilterBook Plot) */
    .dl {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 12px;
        margin-top: 4px;
        align-items: center;
    }
    .dl i {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-right: 6px;
    }
    .plot {
        position: relative;
        height: 220px;
        margin: 22px 0 0 42px;
        border-bottom: 1px solid var(--line);
    }
    .gl {
        position: absolute;
        left: 0;
        right: 0;
        height: 0;
        border-top: 1px solid var(--line);
    }
    .gl span {
        position: absolute;
        right: calc(100% + 10px);
        top: -9px;
        font-size: 11px;
        color: var(--mut);
        white-space: nowrap;
    }
    .bars {
        position: absolute;
        inset: 0;
        display: flex;
        justify-content: space-around;
        align-items: flex-end;
        padding: 0 8px;
    }
    .cl {
        width: 36px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        position: relative;
    }
    .cl .b {
        width: 100%;
        background: var(--cyan);
        border-radius: 7px 7px 0 0;
        animation: colGrow .9s cubic-bezier(.34, 1.25, .64, 1) both;
        animation-delay: calc(var(--col-idx, 0) * 90ms + .2s);
        transform-origin: bottom center;
    }
    .cl .s {
        width: 100%;
        background: linear-gradient(180deg, #ff6b35, #e85a2a);
        animation: colGrow .9s cubic-bezier(.34, 1.25, .64, 1) both;
        animation-delay: calc(var(--col-idx, 0) * 90ms + .2s);
        transform-origin: bottom center;
    }
    @keyframes colGrow {
        from { transform: scaleY(0); opacity: .2; }
        to   { transform: scaleY(1); opacity: 1; }
    }
    .cl:hover .s, .cl:hover .b {
        filter: brightness(1.08);
    }
    .cl em {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        font-style: normal;
        font-size: 11px;
        color: var(--mut);
        margin-top: 8px;
        white-space: nowrap;
        max-width: 72px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tip {
        position: absolute;
        left: 50%;
        top: 0;
        transform: translate(-50%, -6px);
        background: var(--ink);
        color: var(--card);
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 7px;
        opacity: 0;
        pointer-events: none;
        transition: .2s;
        white-space: nowrap;
        z-index: 3;
    }
    .cl:hover .tip {
        opacity: 1;
        transform: translate(-50%, -12px);
    }

    /* Donut + Progress Rows */
    .dn {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 18px;
    }
    .ring {
        position: relative;
        width: 128px;
        height: 128px;
        flex: none;
    }
    .ring svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }
    .ring circle {
        fill: none;
        stroke-width: 15;
    }
    .ring .tk {
        stroke: var(--soft);
    }
    .ctr {
        position: absolute;
        inset: 0;
        display: grid;
        place-content: center;
        text-align: center;
        line-height: 1.15;
    }
    .ctr b {
        font-size: 24px;
        font-weight: 700;
        color: var(--ink);
    }
    .ctr small {
        color: var(--mut);
        font-size: 11px;
    }
    .lg2 div {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 12.5px;
    }
    .lg2 i {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        flex: none;
    }
    .lg2 b {
        margin-left: auto;
        font-weight: 600;
        padding-left: 10px;
    }
    .cat {
        display: grid;
        grid-template-columns: 90px 1fr 40px;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 12.5px;
    }
    .cat span:last-child {
        text-align: right;
        font-weight: 600;
    }
    .trk {
        height: 8px;
        border-radius: 8px;
        background: var(--soft);
        overflow: hidden;
    }
    .trk i {
        display: block;
        height: 100%;
        width: 0;
        border-radius: 8px;
        transition: width 1s cubic-bezier(.2, .8, .2, 1);
    }

    /* Quick Action Tiles (.qb) */
    .qb-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .qb {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 13px;
        border-radius: 14px;
        border: 1px solid var(--line);
        background: var(--soft);
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ink);
        transition: all .18s ease;
    }
    .qb-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--tint);
        color: var(--brand);
        display: grid;
        place-items: center;
        font-size: 14px;
        flex: none;
        transition: all .18s ease;
    }
    .qb:hover {
        border-color: var(--brand);
        background: var(--tint);
        color: var(--brand);
        transform: translateY(-1px);
    }
    .qb:hover .qb-ico {
        background: var(--brand);
        color: #fff;
    }

    @media (max-width: 575px) {
        .hello .d-flex { width: 100%; }
        .hello .d-flex > * { flex: 1; justify-content: center; }
        .cl { width: 22px; }
        .card2 { padding: 16px; border-radius: 18px; }
    }
</style>

<!-- ========== Greeting Header (FilterBook Style) ========== -->
<div class="ax-wrap">
<div class="hello">
    <div>
        <div class="sm mut">
            <i class="fa-regular fa-calendar me-1"></i>
            <span><?= date('l, j F Y') ?></span>
        </div>
        <h1>
            <?= (date('H') < 12 ? 'Good morning' : (date('H') < 17 ? 'Good afternoon' : 'Good evening')) ?>, <?= html_escape($adminFirstName) ?>
        </h1>
        <p>
            <b><?= number_format($active_products) ?> active products</b> in catalog,
            <b><?= number_format($total_users) ?> registered users</b>, and
            <b><?= number_format($pc_complete_conversions) ?> PhotoCAD conversions</b> completed.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('photocad/conversions') ?>" class="chip">
            <i class="fa-solid fa-wand-magic-sparkles" style="color: var(--brand);"></i>
            <span>PhotoCAD History</span>
        </a>
        <a href="<?= base_url('product/add') ?>" class="btn-p">
            <i class="fa-solid fa-plus"></i>
            <span>Add Product</span>
        </a>
    </div>
</div>

<!-- ========== Row 1: 4 Sparkline KPI Cards ========== -->
<div class="row g-3 mb-3" id="kpis">
    <!-- 1. Total Products (Highlighted Primary Gradient Card) -->
    <div class="col-6 col-xl-3">
        <div class="kpi k1 on">
            <div class="d-flex align-items-center">
                <span class="ic"><i class="fa-solid fa-box-open"></i></span>
                <span class="sm mut">Total products</span>
            </div>
            <div class="v">
                <span data-to="<?= $total_products ?>" data-fmt="in"><?= number_format($total_products) ?></span>
            </div>
            <div class="xs">
                <span class="good"><i class="fa-solid fa-circle-check me-1"></i><?= $active_products ?> active</span>
                <span class="mut ms-1">· <?= $inactive_products ?> inactive</span>
            </div>
            <svg viewBox="0 0 200 44" preserveAspectRatio="none" aria-hidden="true">
                <path class="spk" vector-effect="non-scaling-stroke" d="M0,32 L22,28 L44,30 L66,24 L88,26 L110,18 L133,20 L155,14 L177,12 L200,8" />
            </svg>
        </div>
    </div>

    <!-- 2. Registered Users -->
    <div class="col-6 col-xl-3">
        <div class="kpi k2">
            <div class="d-flex align-items-center">
                <span class="ic"><i class="fa-solid fa-users"></i></span>
                <span class="sm mut">Registered users</span>
            </div>
            <div class="v">
                <span data-to="<?= $total_users ?>" data-fmt="in"><?= number_format($total_users) ?></span>
            </div>
            <div class="xs">
                <span class="good"><i class="fa-solid fa-user-check me-1"></i><?= $active_users ?> active</span>
                <span class="mut ms-1">· <?= number_format($pc_credits_left) ?> credits</span>
            </div>
            <svg viewBox="0 0 200 44" preserveAspectRatio="none" aria-hidden="true">
                <path class="spk" vector-effect="non-scaling-stroke" d="M0,30 L25,26 L50,28 L75,20 L100,22 L125,15 L150,17 L175,10 L200,7" />
            </svg>
        </div>
    </div>

    <!-- 3. PhotoCAD Conversions -->
    <div class="col-6 col-xl-3">
        <div class="kpi k3">
            <div class="d-flex align-items-center">
                <span class="ic"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
                <span class="sm mut">PhotoCAD jobs</span>
            </div>
            <div class="v">
                <span data-to="<?= $pc_total_conversions ?>" data-fmt="in"><?= number_format($pc_total_conversions) ?></span>
            </div>
            <div class="xs">
                <span class="good"><i class="fa-solid fa-check me-1"></i><?= $pc_complete_conversions ?> complete</span>
                <span class="mut ms-1">· <?= $pc_failed_conversions ?> failed</span>
            </div>
            <svg viewBox="0 0 200 44" preserveAspectRatio="none" aria-hidden="true">
                <path class="spk" vector-effect="non-scaling-stroke" d="M0,34 L22,30 L44,32 L66,22 L88,24 L110,16 L133,18 L155,10 L177,8 L200,4" />
            </svg>
        </div>
    </div>

    <!-- 4. Digital Files & Storage -->
    <div class="col-6 col-xl-3">
        <div class="kpi k4">
            <div class="d-flex align-items-center">
                <span class="ic"><i class="fa-solid fa-hard-drive"></i></span>
                <span class="sm mut">Digital files</span>
            </div>
            <div class="v">
                <span data-to="<?= $total_files ?>" data-fmt="in"><?= number_format($total_files) ?></span>
            </div>
            <div class="xs">
                <span class="good"><i class="fa-solid fa-database me-1"></i><?= html_escape($total_storage) ?></span>
                <span class="mut ms-1">· <?= $total_file_types ?> formats</span>
            </div>
            <svg viewBox="0 0 200 44" preserveAspectRatio="none" aria-hidden="true">
                <path class="spk" vector-effect="non-scaling-stroke" d="M0,28 L22,26 L44,22 L66,25 L88,18 L110,19 L133,14 L155,12 L177,10 L200,6" />
            </svg>
        </div>
    </div>
</div>

<!-- ========== Row 2: Category Density Chart + PhotoCAD Breakdown Donut ========== -->
<div class="row g-3 mb-3">
    <!-- Category Density Bar Chart (FilterBook Style) -->
    <div class="col-xl-8">
        <div class="card2">
            <div class="h">
                <div>
                    <b>Category &amp; catalog density</b>
                    <small>Products distributed across top categories</small>
                </div>
                <div class="seg">
                    <span class="on" style="background: var(--card); color: var(--ink); font-weight: 600; padding: 6px 12px; border-radius: 9px; font-size: 12px;">Top <?= count($cat_labels) ?></span>
                    <a href="<?= base_url('category') ?>">All Categories</a>
                </div>
            </div>

            <div class="dl">
                <span><i style="background:var(--brand)"></i>Products</span>
                <span><i style="background:var(--cyan)"></i>Capacity cap</span>
                <span class="mut ms-auto">Categories: <b><?= $total_categories ?></b> · Subcategories: <b><?= $total_subcategories ?></b></span>
            </div>

            <?php if (!empty($cat_labels)): ?>
                <div class="plot">
                    <?php
                    $ticks = [0, (int) round($maxCatCount * 0.33), (int) round($maxCatCount * 0.66), $maxCatCount];
                    foreach ($ticks as $i => $t):
                        $bottomPct = ($i / (count($ticks) - 1)) * 100;
                    ?>
                        <div class="gl" style="bottom: <?= $bottomPct ?>%;">
                            <span><?= $t ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="bars">
                        <?php foreach ($cat_labels as $idx => $label):
                            $cnt = (int) ($cat_counts[$idx] ?? 0);
                            $sPct = $maxCatCount > 0 ? min(86, max(10, round(($cnt / $maxCatCount) * 82))) : 12;
                            $bPct = min(14, max(6, round($sPct * 0.16)));
                        ?>
                            <div class="cl" style="--col-idx: <?= $idx ?>;">
                                <span class="tip"><?= html_escape($label) ?>: <?= $cnt ?></span>
                                <div class="b" style="height: <?= $bPct ?>%;"></div>
                                <div class="s" style="height: <?= $sPct ?>%;"></div>
                                <em title="<?= html_escape($label) ?>"><?= html_escape($label) ?></em>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div style="height: 28px;"></div>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-chart-column fs-2 d-block mb-2 opacity-50"></i>
                    <div class="fw-semibold">No category metrics yet</div>
                    <small>Add categories and products to populate this chart.</small>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- PhotoCAD Donut + Top Formats Share -->
    <div class="col-xl-4">
        <div class="card2">
            <div class="h">
                <div>
                    <b>PhotoCAD &amp; formats</b>
                    <small>Conversion status &amp; file share</small>
                </div>
                <a href="<?= base_url('photocad/conversions') ?>" class="go" aria-label="Open PhotoCAD conversions">
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 12px;"></i>
                </a>
            </div>

            <div class="dn">
                <div class="ring">
                    <svg viewBox="0 0 132 132" aria-hidden="true">
                        <circle class="tk" cx="66" cy="66" r="<?= $R ?>" />
                        <circle cx="66" cy="66" r="<?= $R ?>" style="stroke:var(--green);"
                                stroke-dasharray="<?= round($doneLen, 1) ?> <?= round($C, 1) ?>"
                                stroke-dashoffset="0" />
                        <circle cx="66" cy="66" r="<?= $R ?>" style="stroke:var(--amber);"
                                stroke-dasharray="<?= round($procLen, 1) ?> <?= round($C, 1) ?>"
                                stroke-dashoffset="-<?= round($doneLen, 1) ?>" />
                        <circle cx="66" cy="66" r="<?= $R ?>" style="stroke:var(--red);"
                                stroke-dasharray="<?= round($failLen, 1) ?> <?= round($C, 1) ?>"
                                stroke-dashoffset="-<?= round($doneLen + $procLen, 1) ?>" />
                    </svg>
                    <div class="ctr">
                        <b><?= $pc_total_conversions ?></b>
                        <small>total</small>
                    </div>
                </div>
                <div class="lg2 flex-grow-1">
                    <div>
                        <i style="background:var(--green)"></i>Complete
                        <b><?= $pc_complete_conversions ?></b>
                    </div>
                    <div>
                        <i style="background:var(--amber)"></i>Processing
                        <b><?= $pc_processing_conversions ?></b>
                    </div>
                    <div>
                        <i style="background:var(--red)"></i>Failed
                        <b><?= $pc_failed_conversions ?></b>
                    </div>
                </div>
            </div>

            <div class="sm mut mb-2">Top file formats uploaded</div>
            <?php if (!empty($top_formats)): ?>
                <?php foreach (array_slice($top_formats, 0, 5) as $fmt):
                    $pct = $maxFmtCount > 0 ? round(((int) $fmt->file_count / $maxFmtCount) * 100) : 0;
                    $extName = '.' . strtoupper(ltrim((string) $fmt->extension, '.'));
                ?>
                    <div class="cat">
                        <span class="text-truncate fw-semibold"><?= html_escape($extName) ?></span>
                        <div class="trk">
                            <i data-w="<?= $pct ?>" style="background:var(--brand); width:<?= $pct ?>%;"></i>
                        </div>
                        <span><?= (int) $fmt->file_count ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-muted small">No file formats attached yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ========== Row 3: Recent Products + PhotoCAD Master & Quick Actions ========== -->
<div class="row g-3 mb-3">
    <!-- Recent Products -->
    <div class="col-xl-8">
        <div class="ax-panel mb-0 h-100">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-box-open"></i></div>
                    <div>
                        <h3>Recently Added Products</h3>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= base_url('product') ?>" class="ax-btn sm">View All</a>
                    <a href="<?= base_url('product/add') ?>" class="ax-btn sm primary"><i class="fa-solid fa-plus"></i> Add</a>
                </div>
            </div>

            <?php if (!empty($recent_products)): ?>
                <div class="ax-cols" style="grid-template-columns: 2fr 1.2fr 1.2fr 100px 90px;">
                    <div>Product</div>
                    <div>Category</div>
                    <div>Formats</div>
                    <div>Status</div>
                    <div class="text-end">Actions</div>
                </div>
                <?php foreach ($recent_products as $idx => $prod): ?>
                    <div class="ax-row" style="grid-template-columns: 2fr 1.2fr 1.2fr 100px 90px;">
                        <div class="ax-who">
                            <?php if (!empty($prod->image) && file_exists(FCPATH . $prod->image)): ?>
                                <img src="<?= base_url($prod->image) ?>" alt="<?= html_escape($prod->name) ?>" class="ax-thumb">
                            <?php else: ?>
                                <div class="ax-thumb-ph"><i class="fa-solid fa-cube"></i></div>
                            <?php endif; ?>
                            <div class="ax-who-txt">
                                <a href="<?= base_url('product/detail/' . $prod->id) ?>" class="ax-who-name"><?= html_escape($prod->name) ?></a>
                                <span class="ax-who-sub"><?= date('d M Y', strtotime($prod->created_at)) ?></span>
                            </div>
                        </div>

                        <div>
                            <span class="ax-num-pill">
                                <i class="fa-regular fa-folder" style="color: var(--brand);"></i>
                                <?= html_escape($prod->category_name ?? 'Uncategorized') ?>
                            </span>
                        </div>

                        <div class="d-flex flex-wrap gap-1">
                            <?php if (!empty($prod->files)): ?>
                                <?php foreach (array_slice($prod->files, 0, 3) as $f): ?>
                                    <span class="ax-ext-pill">.<?= strtoupper(ltrim((string) $f->extension, '.')) ?></span>
                                <?php endforeach; ?>
                                <?php if (count($prod->files) > 3): ?>
                                    <span class="xs mut align-self-center">+<?= count($prod->files) - 3 ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="xs mut fst-italic">No files</span>
                            <?php endif; ?>
                        </div>

                        <div>
                            <span class="ax-status <?= ((int) $prod->status === 1) ? 'active' : 'inactive' ?>">
                                <span class="ax-status-dot"></span><?= ((int) $prod->status === 1) ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>

                        <div class="ax-acts">
                            <a href="<?= base_url('product/detail/' . $prod->id) ?>" class="ax-act-btn view" title="View">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                            <a href="<?= base_url('product/edit/' . $prod->id) ?>" class="ax-act-btn" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="ax-empty">
                    <div class="ax-empty-ico"><i class="fa-solid fa-box-open"></i></div>
                    <h4>No products yet</h4>
                    <p>Start building your catalog by adding your first product.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- PhotoCAD Master Account & Quick Actions -->
    <div class="col-xl-4">
        <div class="card2 d-flex flex-column gap-3">
            <div class="h mb-0">
                <div>
                    <b>PhotoCAD Master &amp; Credits</b>
                    <small>API balance &amp; quick shortcuts</small>
                </div>
                <button type="button" id="pcRefreshBtn" class="go" title="Refresh live balance">
                    <i class="fa-solid fa-rotate" style="font-size: 12px;"></i>
                </button>
            </div>

            <div class="p-3 rounded-4" style="background: var(--tint); border: 1px solid rgba(255, 107, 53, .22);">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="xs fw-semibold text-uppercase" style="color: var(--brand-lo); letter-spacing: .06em;">API Master Balance</span>
                    <span class="xs font-monospace mut" id="pcLiveKeyPrefix"><?= $pcKeyPrefix ?></span>
                </div>
                <div class="d-flex align-items-baseline gap-2 mb-2">
                    <span class="fs-2 fw-bold" id="pcLiveLeft" style="color: var(--ink);"><?= $photocad_account === null ? '…' : ($pcOk ? number_format($pcCreditsLeft) : '—') ?></span>
                    <span class="xs mut">credits available</span>
                </div>
                <div class="d-flex flex-wrap gap-1" id="pcLiveChips">
                    <?php if ($photocad_account === null): ?>
                        <span class="ax-num-pill"><i class="fa-solid fa-spinner fa-spin me-1"></i>Loading live balance...</span>
                    <?php elseif ($pcOk): ?>
                        <span class="ax-num-pill">Plan: <?= html_escape($pcPlanName) ?></span>
                        <span class="ax-num-pill">Used: <?= number_format($pcCeilUsed) ?><?= $pcCeilLimit !== null ? '/' . (int) $pcCeilLimit : '' ?></span>
                        <?php if ($pcFreeGrant > 0): ?>
                            <span class="ax-num-pill">Free: <?= $pcFreeRem ?>/<?= $pcFreeGrant ?></span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="ax-status failed"><span class="ax-status-dot"></span><?= html_escape($photocad_account['error_message'] ?? 'API unreachable') ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="px-1">
                <div class="ax-info-row">
                    <span class="ax-info-label"><i class="fa-solid fa-coins" style="color: var(--brand);"></i> User Credits Left</span>
                    <span class="ax-info-val"><?= number_format($pc_credits_left) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label"><i class="fa-solid fa-arrow-trend-up" style="color: var(--green);"></i> Total Allocated</span>
                    <span class="ax-info-val"><?= number_format($pc_credits_allocated) ?></span>
                </div>
                <div class="ax-info-row">
                    <span class="ax-info-label"><i class="fa-solid fa-receipt" style="color: var(--amber);"></i> Pending Purchases</span>
                    <span class="ax-info-val"><?= number_format($pc_pending_purchases) ?></span>
                </div>
            </div>

            <div class="qb-grid mt-auto">
                <a href="<?= base_url('photocad/conversions') ?>" class="qb">
                    <span class="qb-ico"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
                    <span>Conversions</span>
                </a>
                <a href="<?= base_url('user') ?>" class="qb">
                    <span class="qb-ico"><i class="fa-solid fa-users"></i></span>
                    <span>All Users</span>
                </a>
                <a href="<?= base_url('photocad/plans') ?>" class="qb">
                    <span class="qb-ico"><i class="fa-solid fa-tags"></i></span>
                    <span>Credit Plans</span>
                </a>
                <a href="<?= base_url('photocad/purchases') ?>" class="qb">
                    <span class="qb-ico"><i class="fa-solid fa-receipt"></i></span>
                    <span>Purchases</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ========== Row 4: Recent Categories & Subcategories ========== -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-shapes"></i></div>
                    <h3>Recent Categories</h3>
                </div>
                <a href="<?= base_url('category') ?>" class="ax-btn sm">Manage All</a>
            </div>
            <?php if (!empty($recent_categories)): ?>
                <?php foreach ($recent_categories as $i => $cat):
                    $ini = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) $cat->name) ?: 'C', 0, 2));
                ?>
                    <div class="ax-row" style="grid-template-columns: 1.6fr 1fr auto;">
                        <div class="ax-who">
                            <span class="av a<?= $i % 5 ?>"><?= html_escape($ini) ?></span>
                            <div class="ax-who-txt">
                                <span class="ax-who-name"><?= html_escape($cat->name) ?></span>
                                <span class="ax-who-sub"><?= date('d M Y', strtotime($cat->created_at)) ?></span>
                            </div>
                        </div>
                        <div>
                            <span class="ax-num-pill"><?= (int) $cat->product_count ?> products</span>
                        </div>
                        <div>
                            <span class="ax-status <?= ((int) $cat->status === 1) ? 'active' : 'inactive' ?>">
                                <span class="ax-status-dot"></span><?= ((int) $cat->status === 1) ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="ax-empty">
                    <div class="ax-empty-ico"><i class="fa-solid fa-shapes"></i></div>
                    <h4>No categories yet</h4>
                    <p>Create categories to organize your catalog.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="ax-panel mb-0">
            <div class="ax-panel-head">
                <div class="ax-panel-head-left">
                    <div class="ax-panel-ico"><i class="fa-solid fa-sitemap"></i></div>
                    <h3>Recent Subcategories</h3>
                </div>
                <a href="<?= base_url('sub_category') ?>" class="ax-btn sm">Manage All</a>
            </div>
            <?php if (!empty($recent_subcategories)): ?>
                <?php foreach ($recent_subcategories as $i => $sub):
                    $ini = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) $sub->name) ?: 'S', 0, 2));
                ?>
                    <div class="ax-row" style="grid-template-columns: 1.6fr 1fr auto;">
                        <div class="ax-who">
                            <span class="av a<?= ($i + 2) % 5 ?>"><?= html_escape($ini) ?></span>
                            <div class="ax-who-txt">
                                <span class="ax-who-name"><?= html_escape($sub->name) ?></span>
                                <span class="ax-who-sub"><?= date('d M Y', strtotime($sub->created_at)) ?></span>
                            </div>
                        </div>
                        <div>
                            <span class="ax-num-pill"><?= html_escape($sub->category_name) ?></span>
                        </div>
                        <div>
                            <span class="ax-status <?= ((int) $sub->status === 1) ? 'active' : 'inactive' ?>">
                                <span class="ax-status-dot"></span><?= ((int) $sub->status === 1) ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="ax-empty">
                    <div class="ax-empty-ico"><i class="fa-solid fa-sitemap"></i></div>
                    <h4>No subcategories yet</h4>
                    <p>Create subcategories under parent categories.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div><!-- /.ax-wrap -->

<script>
(function() {
    var btn = document.getElementById('pcRefreshBtn');
    var leftEl = document.getElementById('pcLiveLeft');
    var chipsEl = document.getElementById('pcLiveChips');
    var keyEl = document.getElementById('pcLiveKeyPrefix');
    var needsAutoLoad = <?= $photocad_account === null ? 'true' : 'false' ?>;

    function loadMasterAccount(force) {
        var icon = btn ? btn.querySelector('i') : null;
        if (icon) icon.classList.add('fa-spin');
        if (btn) btn.disabled = true;

        var url = '<?= base_url('dashboard/photocad_account') ?>' + (force ? '?refresh=1' : '');
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.status && res.data) {
                    var d = res.data;
                    if (leftEl) leftEl.textContent = Number(d.left).toLocaleString();
                    var html = '<span class="ax-num-pill">Plan: ' + d.plan + '</span>' +
                               '<span class="ax-num-pill">Used: ' + Number(d.used).toLocaleString() + (d.ceiling_limit !== null ? '/' + d.ceiling_limit : '') + '</span>';
                    if (d.free_granted > 0) {
                        html += '<span class="ax-num-pill">Free: ' + d.free_remaining + '/' + d.free_granted + '</span>';
                    }
                    if (chipsEl) chipsEl.innerHTML = html;
                    if (keyEl && d.key_prefix) keyEl.textContent = d.key_prefix;
                } else {
                    if (leftEl) leftEl.textContent = '—';
                    if (chipsEl) chipsEl.innerHTML = '<span class="ax-status failed"><span class="ax-status-dot"></span>' + (res.message || 'API error') + '</span>';
                }
            })
            .catch(function() {
                if (leftEl) leftEl.textContent = '—';
                if (chipsEl) chipsEl.innerHTML = '<span class="ax-status failed"><span class="ax-status-dot"></span>API unreachable</span>';
            })
            .finally(function() {
                if (icon) icon.classList.remove('fa-spin');
                if (btn) btn.disabled = false;
            });
    }

    if (btn) {
        btn.addEventListener('click', function() {
            loadMasterAccount(true);
        });
    }
    if (needsAutoLoad) {
        loadMasterAccount(false);
    }
})();
</script>
