<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    /* =========================================================================
       AXIS Unified Admin UI — FilterBook Layout System + AXIS Orange Palette
       ========================================================================= */
    :root,
    .ax-wrap {
        --ax-brand: var(--brand, #ff6b35);
        --ax-brand-dark: var(--brand-lo, #e85a2a);
        --ax-tint: var(--tint, #fff1ec);
        --ax-btn: var(--btn, linear-gradient(135deg, #ff6b35 0%, #e85a2a 100%));
        --ax-ink: var(--ink, #0f172a);
        --ax-text: var(--ink, #334155);
        --ax-mut: var(--mut, #64748b);
        --ax-line: var(--line, #efe4dc);
        --ax-soft: var(--soft, #fdf8f5);
        --ax-card: var(--card, #ffffff);
        --ax-green: var(--green, #0f9d6b);
        --ax-green-bg: var(--green-bg, #dcf5ea);
        --ax-amber: var(--amber, #d97706);
        --ax-amber-bg: var(--amber-bg, #fef3c7);
        --ax-red: var(--red, #e0434a);
        --ax-red-bg: var(--red-bg, #fde4e5);
        --ax-blue: var(--blue, #2563eb);
        --ax-blue-bg: var(--blue-bg, #dbeafe);
        --ax-purple: var(--purple, #7c3aed);
        --ax-purple-bg: var(--purple-bg, #ede9fe);
        --ax-sh: var(--sh, 0 1px 2px rgba(15, 23, 42, .04), 0 10px 28px -14px rgba(255, 107, 53, .16));
    }

    .ax-wrap {
        width: 100%;
        max-width: 100%;
        padding: 0 0 12px;
        font-family: var(--font, 'Poppins', system-ui, -apple-system, sans-serif);
        color: var(--ax-ink);
    }

    /* ── Page Header (FilterBook List & Detail Style) ── */
    .ax-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .ax-head-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .ax-head-avatar {
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: var(--ax-tint);
        color: var(--ax-brand);
        border: 1px solid rgba(255, 107, 53, .22);
        display: grid;
        place-items: center;
        font-weight: 700;
        font-size: 20px;
        box-shadow: 0 4px 12px rgba(255, 107, 53, .14);
        overflow: hidden;
    }

    .ax-head-avatar.round {
        border-radius: 50%;
        background: var(--ax-btn);
        color: #ffffff;
        border: none;
    }

    .ax-head-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ax-head-title {
        min-width: 0;
    }

    .ax-head-title h1 {
        font-size: clamp(22px, 3.2vw, 28px);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--ax-ink);
        margin: 0 0 4px 0;
        line-height: 1.2;
    }

    .ax-head-title p {
        color: var(--ax-mut);
        font-size: 13.5px;
        margin: 0;
    }

    .ax-head-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    /* ── Action Buttons ── */
    .ax-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: var(--ax-card);
        color: var(--ax-ink) !important;
        border: 1px solid var(--ax-line);
        border-radius: 12px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.16s ease;
        font-family: inherit;
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .03);
    }

    .ax-btn:hover {
        background: var(--ax-soft);
        color: var(--ax-brand) !important;
        border-color: var(--ax-brand);
    }

    .ax-btn.primary {
        background: var(--ax-btn);
        color: #ffffff !important;
        border-color: transparent;
        box-shadow: 0 8px 18px -8px rgba(255, 107, 53, .75);
    }

    .ax-btn.primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px -8px rgba(255, 107, 53, .85);
        color: #ffffff !important;
    }

    .ax-btn.success {
        background: var(--ax-green);
        color: #ffffff !important;
        border-color: transparent;
    }

    .ax-btn.del {
        color: var(--ax-red) !important;
        border-color: rgba(224, 67, 74, .28);
    }

    .ax-btn.del:hover {
        background: var(--ax-red);
        border-color: var(--ax-red);
        color: #ffffff !important;
    }

    .ax-btn.sm {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 10px;
    }

    /* ── Square Icon Action Buttons (List Rows) ── */
    .ax-acts {
        display: inline-flex;
        gap: 6px;
        justify-content: flex-end;
        align-items: center;
    }

    .ax-act-btn {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        color: var(--ax-mut);
        background: var(--ax-card);
        border: 1px solid var(--ax-line);
        font-size: 13px;
        text-decoration: none !important;
        transition: all 0.15s ease;
        cursor: pointer;
        padding: 0;
    }

    .ax-act-btn:hover {
        background: var(--ax-tint);
        color: var(--ax-brand);
        border-color: var(--ax-brand);
    }

    .ax-act-btn.view:hover {
        background: var(--ax-blue-bg);
        color: var(--ax-blue);
        border-color: rgba(37, 99, 235, .4);
    }

    .ax-act-btn.del:hover {
        background: var(--ax-red-bg);
        color: var(--ax-red);
        border-color: rgba(224, 67, 74, .4);
    }

    /* ── KPI Stat Row ── */
    .ax-kpi-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .ax-kpi-card {
        background: var(--ax-card);
        border: 1px solid var(--ax-line);
        border-radius: 20px;
        padding: 18px 20px;
        box-shadow: var(--ax-sh);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .ax-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -12px rgba(255, 107, 53, .22);
    }

    .ax-kpi-label {
        font-size: 11.5px;
        color: var(--ax-mut);
        margin-bottom: 4px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ax-kpi-val {
        font-size: 24px;
        font-weight: 700;
        color: var(--ax-ink);
        letter-spacing: -0.3px;
        line-height: 1.2;
    }

    .ax-kpi-sub {
        font-size: 11.5px;
        color: var(--ax-mut);
        margin-top: 3px;
    }

    .ax-kpi-ico {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .ax-kpi-ico.orange {
        background: var(--ax-tint);
        color: var(--ax-brand);
    }

    .ax-kpi-ico.green {
        background: var(--ax-green-bg);
        color: var(--ax-green);
    }

    .ax-kpi-ico.blue {
        background: var(--ax-blue-bg);
        color: var(--ax-blue);
    }

    .ax-kpi-ico.purple {
        background: var(--ax-purple-bg);
        color: var(--ax-purple);
    }

    .ax-kpi-ico.amber {
        background: var(--ax-amber-bg);
        color: var(--ax-amber);
    }

    .ax-kpi-ico.red {
        background: var(--ax-red-bg);
        color: var(--ax-red);
    }

    /* ── Cards & Panels ── */
    .ax-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 22px;
    }

    .ax-panel {
        background: var(--ax-card);
        border: 1px solid var(--ax-line);
        border-radius: 22px;
        box-shadow: var(--ax-sh);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .ax-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 15px 20px;
        border-bottom: 1px solid var(--ax-line);
        background: var(--ax-soft);
    }

    .ax-panel-head-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ax-panel-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--ax-tint);
        color: var(--ax-brand);
        display: grid;
        place-items: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .ax-panel-head h3,
    .ax-panel-head h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: var(--ax-ink);
    }

    .ax-panel-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 11px;
        background: var(--ax-tint);
        color: var(--ax-brand-dark);
        border-radius: 999px;
    }

    .ax-panel-body {
        padding: 18px 20px;
    }

    /* ── Key-Value Info Rows ── */
    .ax-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px dashed var(--ax-line);
        font-size: 13px;
    }

    .ax-info-row:first-child {
        padding-top: 0;
    }

    .ax-info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .ax-info-label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--ax-mut);
        font-weight: 500;
    }

    .ax-info-val {
        font-weight: 600;
        color: var(--ax-ink);
        text-align: right;
        word-break: break-word;
    }

    /* ── Toolbar (Search + Filter Selects / Pills) ── */
    .ax-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        padding: 14px 20px;
        border-bottom: 1px solid var(--ax-line);
        background: var(--ax-card);
    }

    .ax-search {
        flex: 1 1 260px;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid var(--ax-line);
        border-radius: 12px;
        padding: 0 14px;
        height: 42px;
        background: var(--ax-soft);
        transition: border-color .2s, background .2s, box-shadow .2s;
    }

    .ax-search:focus-within {
        border-color: var(--ax-brand);
        background: var(--ax-card);
        box-shadow: 0 0 0 3px var(--ax-tint);
    }

    .ax-search i {
        color: var(--ax-mut);
        font-size: 14px;
    }

    .ax-search input {
        border: 0;
        outline: 0;
        flex: 1;
        font-size: 13px;
        font-family: inherit;
        background: transparent;
        color: var(--ax-ink);
        min-width: 0;
    }

    .ax-filter-select {
        height: 40px;
        border: 1px solid var(--ax-line);
        border-radius: 10px;
        padding: 0 30px 0 12px;
        font-size: 13px;
        font-family: inherit;
        background-color: var(--ax-card);
        color: var(--ax-ink);
        outline: none;
        cursor: pointer;
    }

    .ax-filter-select:focus {
        border-color: var(--ax-brand);
    }

    .ax-pill-group {
        display: inline-flex;
        gap: 4px;
        background: var(--ax-soft);
        border: 1px solid var(--ax-line);
        border-radius: 12px;
        padding: 4px;
        flex-wrap: wrap;
    }

    .ax-pill-link {
        border: 0;
        background: transparent;
        padding: 6px 12px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--ax-mut);
        text-decoration: none !important;
        transition: all .15s ease;
        white-space: nowrap;
    }

    .ax-pill-link:hover {
        color: var(--ax-ink);
    }

    .ax-pill-link.active {
        background: var(--ax-card);
        color: var(--ax-brand-dark);
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .08);
    }

    /* ── Pills & Tags ── */
    .ax-num-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--ax-soft);
        border: 1px solid var(--ax-line);
        color: var(--ax-ink);
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 8px;
        width: fit-content;
        text-decoration: none;
    }

    .ax-num-pill:hover {
        border-color: var(--ax-brand);
        color: var(--ax-brand);
    }

    .ax-ext-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 7px;
        background: var(--ax-tint);
        color: var(--ax-brand-dark);
        border: 1px solid rgba(255, 107, 53, .22);
    }

    /* ── Status Pills ── */
    .ax-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 11px;
        border-radius: 999px;
        white-space: nowrap;
        width: fit-content;
        text-decoration: none !important;
        transition: transform .15s ease, opacity .15s ease;
    }

    a.ax-status:hover {
        transform: translateY(-1px);
    }

    .ax-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .ax-status.complete,
    .ax-status.approved,
    .ax-status.credit,
    .ax-status.active {
        background: var(--ax-green-bg);
        color: var(--ax-green);
    }

    .ax-status.processing,
    .ax-status.pending,
    .ax-status.refund {
        background: var(--ax-amber-bg);
        color: var(--ax-amber);
    }

    .ax-status.failed,
    .ax-status.rejected,
    .ax-status.debit,
    .ax-status.inactive {
        background: var(--ax-red-bg);
        color: var(--ax-red);
    }

    .ax-status.info {
        background: var(--ax-blue-bg);
        color: var(--ax-blue);
    }

    /* ── Grid Table (Desktop Columns -> Mobile Cards) ── */
    .ax-cols {
        display: grid;
        gap: 14px;
        align-items: center;
        padding: 0 20px;
        height: 42px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        color: var(--ax-mut);
        text-transform: uppercase;
        background: var(--ax-soft);
        border-bottom: 1px solid var(--ax-line);
    }

    .ax-row {
        display: grid;
        gap: 14px;
        align-items: center;
        padding: 11px 20px;
        min-height: 60px;
        border-bottom: 1px solid var(--ax-line);
        transition: background .15s ease;
    }

    .ax-row:hover {
        background: var(--ax-soft);
    }

    .ax-row:last-child {
        border-bottom: 0;
    }

    .ax-who {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .ax-who-txt {
        min-width: 0;
    }

    .ax-who-name {
        display: block;
        font-weight: 600;
        font-size: 13.5px;
        color: var(--ax-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-decoration: none;
    }

    .ax-who-sub {
        display: block;
        font-size: 12px;
        color: var(--ax-mut);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ax-thumb {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        object-fit: cover;
        border: 1px solid var(--ax-line);
        background: var(--ax-soft);
        flex-shrink: 0;
    }

    .ax-thumb-ph {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: var(--ax-tint);
        color: var(--ax-brand);
        font-size: 16px;
        flex-shrink: 0;
    }

    /* ── Pagination Footer (FilterBook Style) ── */
    .ax-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px 14px;
        padding: 13px 20px;
        background: var(--ax-card);
        border-top: 1px solid var(--ax-line);
        font-size: 12.5px;
        color: var(--ax-mut);
    }

    .ax-foot strong {
        color: var(--ax-ink);
        font-weight: 600;
    }

    .ax-foot .pagination {
        margin: 0;
        gap: 4px;
    }

    .ax-foot .page-link {
        min-width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 8px;
        border-radius: 10px !important;
        border: 1px solid var(--ax-line);
        background: var(--ax-card);
        color: var(--ax-ink);
        font-size: 12.5px;
        font-weight: 600;
    }

    .ax-foot .page-link:hover {
        background: var(--ax-tint);
        color: var(--ax-brand);
        border-color: var(--ax-brand);
    }

    .ax-foot .page-item.active .page-link {
        background: var(--ax-btn);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 4px 12px -4px rgba(255, 107, 53, .65);
    }

    .ax-foot .page-item.disabled .page-link {
        background: var(--ax-soft);
        color: var(--ax-mut);
        opacity: .6;
    }

    /* Empty State */
    .ax-empty {
        padding: 52px 20px;
        text-align: center;
    }

    .ax-empty-ico {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: var(--ax-tint);
        color: var(--ax-brand);
        display: grid;
        place-items: center;
        font-size: 26px;
        margin: 0 auto 14px;
    }

    .ax-empty h4 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 6px;
        color: var(--ax-ink);
    }

    .ax-empty p {
        font-size: 13px;
        color: var(--ax-mut);
        margin: 0;
    }

    /* Form Controls */
    .ax-field-label {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--ax-mut);
        margin-bottom: 6px;
        display: block;
    }

    .ax-input,
    .ax-select,
    .ax-textarea {
        width: 100%;
        border: 1.5px solid var(--ax-line);
        border-radius: 11px;
        padding: 9px 13px;
        font-size: 13px;
        font-family: inherit;
        color: var(--ax-ink);
        background: var(--ax-soft);
        transition: border-color .18s, background .18s, box-shadow .18s;
    }

    .ax-input:focus,
    .ax-select:focus,
    .ax-textarea:focus {
        outline: none;
        border-color: var(--ax-brand);
        background: var(--ax-card);
        box-shadow: 0 0 0 3px var(--ax-tint);
    }

    /* Mobile Responsiveness (< 960px) */
    @media (max-width: 960px) {
        .ax-head {
            flex-direction: column;
            align-items: stretch;
        }

        .ax-head-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .ax-head-actions .ax-btn.full-mob {
            grid-column: 1 / -1;
        }

        .ax-cols {
            display: none !important;
        }

        .ax-row {
            grid-template-columns: 1fr !important;
            gap: 8px;
            padding: 14px 16px;
            margin: 10px 12px;
            border: 1px solid var(--ax-line);
            border-radius: 16px;
            background: var(--ax-card);
            box-shadow: 0 1px 4px rgba(15, 23, 42, .04);
        }

        .ax-row:last-child {
            border-bottom: 1px solid var(--ax-line);
        }

        .ax-cards-grid {
            grid-template-columns: 1fr;
        }

        .ax-foot {
            flex-direction: column;
            text-align: center;
        }
    }
</style>