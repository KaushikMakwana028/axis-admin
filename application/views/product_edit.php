<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<?php
// Safe counter (avoids count() on null in PHP 8)
$epFilesCount = !empty($product_files) ? count($product_files) : 0;
?>

<style>
    /* ==========================================================
       Edit Product — page scoped (.ep-page), Poppins only
       Colors come from the theme variables
       (--primary, --primary-light, --primary-dark) with fallbacks.
       ========================================================== */
    .ep-page {
        --ep-primary: var(--brand, #ff6b35);
        --ep-primary-light: var(--tint, #fff1ea);
        --ep-primary-dark: var(--brand-lo, #e8501a);
        --ep-ink: var(--ink, #0f172a);
        --ep-text: var(--ink, #334155);
        --ep-muted: var(--mut, #64748b);
        --ep-faint: var(--mut, #94a3b8);
        --ep-line: var(--line, #efe4dc);
        --ep-line-soft: var(--line, #f1f5f9);
        --ep-soft: var(--soft, #fdf8f5);
        --ep-peach-line: #ffd4c2;
        --ep-danger: #dc2626;
        --ep-success: #059669;
        --ep-ring: color-mix(in srgb, var(--ep-primary) 16%, transparent);
        --ep-radius: 18px;
        --ep-shadow: var(--sh, 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -8px rgba(15, 23, 42, .08));

        font-family: 'Poppins', sans-serif;
        color: var(--ep-text);
        -webkit-font-smoothing: antialiased;
        padding-bottom: 1rem;
    }

    .ep-page *,
    .ep-page *::before,
    .ep-page *::after {
        box-sizing: border-box;
    }

    .ep-page h1,
    .ep-page h2,
    .ep-page h3,
    .ep-page h4,
    .ep-page h5,
    .ep-page h6,
    .ep-page p,
    .ep-page span,
    .ep-page a,
    .ep-page button,
    .ep-page label,
    .ep-page small,
    .ep-page div,
    .ep-page input,
    .ep-page select,
    .ep-page textarea {
        font-family: 'Poppins', sans-serif;
    }

    /* ---------- Page header ---------- */
    .ep-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .ep-header-main {
        min-width: 0;
        flex: 1 1 420px;
    }

    .ep-back {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .35rem .85rem;
        margin-bottom: .75rem;
        font-size: .8rem;
        font-weight: 600;
        color: var(--ep-muted);
        background: #fff;
        border: 1px solid var(--ep-line);
        border-radius: 999px;
        text-decoration: none;
        transition: all .2s ease;
    }

    .ep-back:hover {
        color: var(--ep-primary-dark);
        background: var(--ep-primary-light);
        border-color: var(--ep-peach-line);
    }

    .ep-title {
        margin: 0 0 .35rem;
        font-size: clamp(1.15rem, .95rem + 1.2vw, 1.7rem);
        font-weight: 700;
        line-height: 1.35;
        letter-spacing: -.01em;
        color: var(--ep-ink);
        overflow-wrap: anywhere;
    }

    .ep-subtitle {
        margin: 0;
        font-size: .86rem;
        line-height: 1.6;
        color: var(--ep-muted);
    }

    .ep-header-actions {
        display: flex;
        align-items: center;
        gap: .6rem;
        flex-wrap: wrap;
    }

    /* ---------- Buttons ---------- */
    .ep-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .65rem 1.25rem;
        font-size: .86rem;
        font-weight: 600;
        line-height: 1.2;
        border: 1px solid transparent;
        border-radius: 12px;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: transform .15s ease, box-shadow .2s ease, background .2s ease, border-color .2s ease, color .2s ease;
    }

    .ep-btn:active {
        transform: translateY(1px);
    }

    .ep-btn:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .ep-btn-primary {
        color: #fff;
        background: linear-gradient(135deg, var(--ep-primary), var(--ep-primary-dark));
        box-shadow: 0 6px 16px -6px var(--ep-primary);
    }

    .ep-btn-primary:hover:not(:disabled) {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 10px 22px -8px var(--ep-primary);
    }

    .ep-btn-light {
        color: var(--ep-text);
        background: #fff;
        border-color: var(--ep-line);
    }

    .ep-btn-light:hover {
        color: var(--ep-ink);
        background: var(--ep-soft);
        border-color: #cbd5e1;
    }

    .ep-btn-outline {
        color: var(--ep-primary-dark);
        background: #fff;
        border-color: var(--ep-peach-line);
    }

    .ep-btn-outline:hover {
        color: #fff;
        background: var(--ep-primary);
        border-color: var(--ep-primary);
    }

    .ep-btn-danger-soft {
        color: var(--ep-danger);
        background: #fff;
        border-color: #fecaca;
    }

    .ep-btn-danger-soft:hover {
        color: #fff;
        background: var(--ep-danger);
        border-color: var(--ep-danger);
    }

    .ep-btn-sm {
        padding: .5rem .95rem;
        font-size: .8rem;
        border-radius: 10px;
    }

    .ep-btn-block {
        width: 100%;
    }

    /* ---------- Cards ---------- */
    .ep-page .ep-card {
        background: #fff;
        border: 1px solid var(--ep-line);
        border-radius: var(--ep-radius);
        box-shadow: var(--ep-shadow);
        padding: clamp(1rem, .6rem + 1.6vw, 1.75rem);
        margin-bottom: 1.5rem;
    }

    .ep-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem 1rem;
        margin-bottom: 1.25rem;
    }

    .ep-card-head>div:first-child {
        min-width: 0;
        flex: 1 1 240px;
    }

    .ep-card-title {
        display: flex;
        align-items: center;
        gap: .65rem;
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: var(--ep-ink);
    }

    .ep-ico {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        font-size: .88rem;
        color: var(--ep-primary-dark);
        background: var(--ep-primary-light);
        border-radius: 10px;
    }

    .ep-card-sub {
        margin: .5rem 0 0;
        font-size: .82rem;
        line-height: 1.6;
        color: var(--ep-muted);
    }

    .ep-tag {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .35rem .8rem;
        font-size: .74rem;
        font-weight: 600;
        color: var(--ep-muted);
        background: var(--ep-soft);
        border: 1px solid var(--ep-line);
        border-radius: 999px;
        white-space: nowrap;
    }

    .ep-tag-accent {
        color: var(--ep-primary-dark);
        background: var(--ep-primary-light);
        border-color: var(--ep-peach-line);
    }

    .ep-tag-active {
        color: #fff;
        background: linear-gradient(135deg, var(--ep-primary), var(--ep-primary-dark));
        border-color: transparent;
    }

    /* ---------- Form fields ---------- */
    .ep-field {
        margin-bottom: 1.15rem;
    }

    .ep-field:last-child {
        margin-bottom: 0;
    }

    .ep-page .form-label {
        display: block;
        margin-bottom: .45rem;
        font-size: .82rem;
        font-weight: 600;
        color: var(--ep-ink);
    }

    .ep-req {
        color: #ef4444;
        margin-left: 2px;
    }

    .ep-page .form-control,
    .ep-page .form-select {
        width: 100%;
        padding: .72rem .95rem;
        font-size: .9rem;
        font-weight: 400;
        line-height: 1.5;
        color: var(--ep-ink);
        background-color: #fff;
        border: 1px solid var(--ep-line);
        border-radius: 12px;
        box-shadow: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .ep-page .form-select {
        padding-right: 2.4rem;
        text-overflow: ellipsis;
    }

    .ep-page .form-control::placeholder {
        color: var(--ep-faint);
    }

    .ep-page .form-control:hover,
    .ep-page .form-select:hover {
        border-color: #cbd5e1;
    }

    .ep-page .form-control:focus,
    .ep-page .form-select:focus {
        outline: 0;
        border-color: var(--ep-primary);
        box-shadow: 0 0 0 4px var(--ep-ring);
    }

    .ep-page textarea.form-control {
        resize: vertical;
        min-height: 120px;
        line-height: 1.7;
    }

    .ep-input-icon {
        position: relative;
    }

    .ep-input-icon>i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: .9rem;
        color: var(--ep-faint);
        pointer-events: none;
        transition: color .2s ease;
    }

    .ep-input-icon .form-control {
        padding-left: 2.6rem;
    }

    .ep-input-icon:focus-within>i {
        color: var(--ep-primary);
    }

    /* ---------- Image upload ---------- */
    .upload-zone {
        position: relative;
        padding: clamp(1.1rem, 3.5vw, 2rem) 1.1rem;
        text-align: center;
        cursor: pointer;
        background: radial-gradient(circle at 50% 0%, var(--ep-primary-light), transparent 65%), var(--ep-soft);
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .upload-zone:hover,
    .upload-zone:focus-visible,
    .upload-zone.is-dragover {
        outline: 0;
        border-color: var(--ep-primary);
        box-shadow: 0 0 0 4px var(--ep-ring);
    }

    .preview-image {
        display: block;
        margin: 0 auto .9rem;
        max-width: 100%;
        max-height: 280px;
        object-fit: contain;
        background: #fff;
        border: 1px solid var(--ep-line);
        border-radius: 12px;
        box-shadow: 0 12px 28px -14px rgba(15, 23, 42, .3);
    }

    .ep-replace-note {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
        gap: .5rem;
        max-width: 100%;
        padding: .45rem .95rem;
        font-size: .78rem;
        font-weight: 500;
        line-height: 1.5;
        color: var(--ep-muted);
        background: #fff;
        border: 1px solid var(--ep-line);
        border-radius: 999px;
    }

    .ep-replace-note i {
        color: var(--ep-primary);
    }

    .ep-new-image-note {
        margin-top: .7rem;
        color: #065f46;
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .ep-new-image-note i {
        color: var(--ep-success);
    }

    .ep-upload-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin-bottom: .9rem;
        font-size: 1.6rem;
        color: var(--ep-primary-dark);
        background: #fff;
        border: 1px solid var(--ep-peach-line);
        border-radius: 50%;
        box-shadow: 0 8px 20px -10px var(--ep-primary);
    }

    .ep-upload-title {
        margin: 0 0 .3rem;
        font-size: .98rem;
        font-weight: 600;
        color: var(--ep-ink);
    }

    .ep-upload-note {
        margin: 0;
        font-size: .8rem;
        color: var(--ep-muted);
    }

    /* ---------- Currently attached files ---------- */
    .ep-files-list {
        display: grid;
        gap: .75rem;
    }

    .ep-file {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: .9rem 1rem;
        padding: .95rem 1.1rem;
        background: #fff;
        border: 1px solid var(--ep-line);
        border-radius: 14px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .ep-file:hover {
        border-color: var(--ep-peach-line);
        box-shadow: 0 10px 24px -14px rgba(15, 23, 42, .2);
    }

    .ep-file:has(.ep-del-check:checked) {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .ep-file:has(.ep-del-check:checked) .ep-file-name {
        text-decoration: line-through;
        color: var(--ep-muted);
    }

    .ep-ext {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 62px;
        padding: .55rem .75rem;
        font-size: .82rem;
        font-weight: 700;
        letter-spacing: .02em;
        color: var(--ep-primary-dark);
        background: var(--ep-primary-light);
        border: 1px solid var(--ep-peach-line);
        border-radius: 12px;
    }

    .ep-file-info {
        min-width: 0;
    }

    .ep-file-name {
        margin: 0 0 .3rem;
        font-size: .86rem;
        font-weight: 600;
        line-height: 1.45;
        color: var(--ep-ink);
        overflow-wrap: anywhere;
    }

    .ep-file-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .35rem .5rem;
        font-size: .76rem;
        color: var(--ep-muted);
    }

    .ep-file-meta .ep-dot {
        width: 3px;
        height: 3px;
        border-radius: 50%;
        background: #cbd5e1;
    }

    .ep-size {
        font-weight: 600;
        color: var(--ep-text);
    }

    .ep-file-actions {
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .ep-del {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        margin: 0;
        padding: .5rem .95rem;
        font-size: .8rem;
        font-weight: 600;
        line-height: 1.2;
        color: var(--ep-danger);
        background: #fff;
        border: 1px solid #fecaca;
        border-radius: 10px;
        cursor: pointer;
        user-select: none;
        white-space: nowrap;
        transition: background .2s ease, border-color .2s ease, color .2s ease;
    }

    .ep-del:hover {
        background: #fef2f2;
    }

    .ep-del .ep-del-check {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        margin: 0;
        opacity: 0;
        cursor: pointer;
    }

    .ep-del:has(.ep-del-check:focus-visible) {
        box-shadow: 0 0 0 4px rgba(220, 38, 38, .18);
    }

    .ep-del:has(.ep-del-check:checked) {
        color: #fff;
        background: var(--ep-danger);
        border-color: var(--ep-danger);
    }

    .ep-del .ep-del-on {
        display: none;
    }

    .ep-del:has(.ep-del-check:checked) .ep-del-on {
        display: inline;
    }

    .ep-del:has(.ep-del-check:checked) .ep-del-off {
        display: none;
    }

    .ep-warn {
        display: flex;
        align-items: flex-start;
        gap: .6rem;
        margin-top: 1rem;
        padding: .75rem .95rem;
        font-size: .8rem;
        line-height: 1.55;
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 12px;
    }

    .ep-warn i {
        margin-top: .2rem;
    }

    .ep-empty {
        text-align: center;
        padding: 2rem 1rem;
        font-size: .88rem;
        font-weight: 500;
        color: var(--ep-muted);
        background: var(--ep-soft);
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
    }

    .ep-empty i {
        display: block;
        margin-bottom: .6rem;
        font-size: 1.9rem;
        opacity: .5;
    }

    /* ---------- Format pills ---------- */
    .format-pill {
        display: inline-flex;
        align-items: center;
        padding: .22rem .65rem;
        font-size: .74rem;
        font-weight: 600;
        line-height: 1.3;
        border-radius: 8px;
        white-space: nowrap;
    }

    .format-pill-ai {
        background: #fff1f2;
        color: #e11d48;
        border: 1px solid #fecdd3;
    }

    .format-pill-cdr {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }

    .format-pill-dxf {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .format-pill-eps {
        background: #faf5ff;
        color: #9333ea;
        border: 1px solid #e9d5ff;
    }

    .format-pill-pdf {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .format-pill-svg {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }

    .format-pill-zip {
        background: #fefce8;
        color: #ca8a04;
        border: 1px solid #fef08a;
    }

    .format-pill-default {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    /* ---------- Live summary bar ---------- */
    .live-files-summary-bar {
        gap: .6rem 1rem;
        padding: .8rem 1rem;
        background: linear-gradient(135deg, #fff 0%, #fffbf8 100%);
        border: 1px solid var(--ep-peach-line);
        border-radius: 14px;
    }

    .ep-sum-main {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .35rem .6rem;
        font-size: .82rem;
    }

    .ep-sum-main strong {
        color: var(--ep-ink);
        font-weight: 600;
    }

    .ep-sum-chips {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .4rem;
    }

    .upload-pulse-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background-color: #10b981;
        display: inline-block;
        flex: 0 0 auto;
        animation: epPulse 1.8s infinite;
    }

    @keyframes epPulse {
        0% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, .6);
        }

        70% {
            box-shadow: 0 0 0 7px rgba(16, 185, 129, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* ---------- New file rows (repeater) ---------- */
    #fileRowsContainer {
        display: grid;
        gap: .85rem;
    }

    #fileRowsContainer:empty::before {
        content: "No extra files added yet. Tap \201CAdd Another File Type\201D to attach more formats.";
        display: block;
        padding: 1.25rem 1rem;
        text-align: center;
        font-size: .82rem;
        line-height: 1.6;
        color: var(--ep-muted);
        background: var(--ep-soft);
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
    }

    .file-attachment-row {
        padding: 1rem 1.1rem 1.1rem;
        background: var(--ep-soft);
        border: 1px solid var(--ep-line);
        border-radius: 14px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .file-attachment-row:hover,
    .file-attachment-row:focus-within {
        background: #fff;
        border-color: var(--ep-peach-line);
        box-shadow: 0 10px 24px -14px rgba(15, 23, 42, .2);
    }

    .file-attachment-row.has-error {
        background: #fef2f2 !important;
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.14) !important;
    }

    .file-attachment-row.has-error .ep-row-no {
        color: #b91c1c;
    }

    .file-attachment-row.has-error .ep-row-no::before {
        background: #dc2626;
    }

    .file-attachment-row.has-error .file-picked-chip {
        color: #9f1239;
        background: #fff1f2;
        border-color: #fecdd3;
    }

    .file-attachment-row.has-error .file-picked-chip .ep-chip-size {
        color: #be123c;
    }

    .file-attachment-row.has-error .file-picked-chip .ep-chip-ext {
        color: #9f1239;
        border-color: #fecdd3;
    }

    /* Sleek Compact Toast (replaces oversized Swal toast) */
    .ep-toast-stack {
        position: fixed;
        top: 80px;
        right: 18px;
        z-index: 100000;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: min(380px, calc(100vw - 28px));
        pointer-events: none;
    }

    .ep-toast {
        pointer-events: auto;
        display: flex;
        align-items: flex-start;
        gap: .7rem;
        padding: .75rem .95rem;
        background: #ffffff;
        border: 1px solid var(--ep-line);
        border-left: 4px solid var(--ep-primary);
        border-radius: 14px;
        box-shadow: 0 14px 32px -10px rgba(15, 23, 42, .22);
        animation: epToastIn .22s cubic-bezier(.16, 1, .3, 1);
    }

    .ep-toast.is-success {
        border-left-color: #10b981;
    }

    .ep-toast.is-error {
        border-left-color: #ef4444;
    }

    .ep-toast-ico {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .85rem;
        flex-shrink: 0;
        background: var(--ep-primary-light);
        color: var(--ep-primary-dark);
    }

    .ep-toast.is-success .ep-toast-ico {
        background: #ecfdf5;
        color: #059669;
    }

    .ep-toast.is-error .ep-toast-ico {
        background: #fef2f2;
        color: #dc2626;
    }

    .ep-toast-body {
        min-width: 0;
        flex: 1;
    }

    .ep-toast-title {
        margin: 0;
        font-size: .82rem;
        font-weight: 700;
        color: var(--ep-ink);
        line-height: 1.3;
    }

    .ep-toast-desc {
        margin: .15rem 0 0;
        font-size: .75rem;
        color: var(--ep-muted);
        line-height: 1.4;
    }

    .ep-toast-close {
        background: none;
        border: none;
        color: var(--ep-faint);
        font-size: .85rem;
        padding: 2px 4px;
        cursor: pointer;
        line-height: 1;
    }

    .ep-toast-close:hover {
        color: var(--ep-ink);
    }

    @keyframes epToastIn {
        from {
            opacity: 0;
            transform: translateY(-8px) scale(.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .ep-row-error-msg {
        display: flex;
        align-items: flex-start;
        gap: .5rem;
        margin-top: .75rem;
        padding: .6rem .85rem;
        font-size: .78rem;
        font-weight: 500;
        line-height: 1.45;
        color: #b91c1c;
        background: #fee2e2;
        border: 1px solid #fca5a5;
        border-radius: 10px;
    }

    .ep-row-error-msg i {
        margin-top: .18rem;
        flex-shrink: 0;
    }

    .upload-zone.has-error {
        border-color: #ef4444 !important;
        background: #fef2f2 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.14) !important;
    }

    /* Quick Multi-File Dropzone & Bottom Add Strip */
    .ep-multi-drop {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem 1rem;
        padding: .9rem 1.1rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, var(--ep-primary-light) 0%, #ffffff 70%);
        border: 1.5px dashed var(--ep-peach-line);
        border-radius: 14px;
        cursor: pointer;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .ep-multi-drop:hover,
    .ep-multi-drop.is-dragover {
        border-color: var(--ep-primary);
        box-shadow: 0 0 0 4px var(--ep-ring);
        background: var(--ep-primary-light);
    }

    .ep-multi-drop-info {
        display: flex;
        align-items: center;
        gap: .75rem;
        min-width: 0;
        flex: 1 1 240px;
    }

    .ep-multi-drop-ico {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #fff;
        color: var(--ep-primary-dark);
        border: 1px solid var(--ep-peach-line);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .ep-multi-drop-title {
        margin: 0;
        font-size: .86rem;
        font-weight: 700;
        color: var(--ep-ink);
    }

    .ep-multi-drop-sub {
        margin: .1rem 0 0;
        font-size: .75rem;
        color: var(--ep-muted);
    }

    .ep-rows-footer-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .65rem;
        margin-top: .9rem;
    }

    .ep-add-row-footer-btn {
        flex: 1 1 220px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .75rem 1rem;
        font-size: .84rem;
        font-weight: 600;
        color: var(--ep-primary-dark);
        background: #fffaf7;
        border: 1.5px dashed var(--ep-peach-line);
        border-radius: 12px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .ep-add-row-footer-btn:hover {
        color: #fff;
        background: var(--ep-primary);
        border-style: solid;
        border-color: var(--ep-primary);
        box-shadow: 0 8px 18px -10px var(--ep-primary);
    }

    .ep-row-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: .85rem;
    }

    .ep-row-no {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .02em;
        color: var(--ep-primary-dark);
    }

    .ep-row-no::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--ep-primary);
    }

    .ep-file-grid {
        display: grid;
        grid-template-columns: minmax(0, 5fr) minmax(0, 6fr);
        align-items: start;
        gap: .85rem;
    }

    .ep-file-col {
        min-width: 0;
    }

    .ep-file-grid .form-label {
        margin-bottom: .4rem;
        font-size: .76rem;
    }

    .ep-file-grid .form-control,
    .ep-file-grid .form-select {
        padding: .62rem .85rem;
        font-size: .84rem;
    }

    .ep-page input[type="file"].form-control {
        padding: .4rem .5rem;
    }

    .ep-page input[type="file"]::file-selector-button {
        margin-right: .75rem;
        padding: .42rem .9rem;
        font-family: 'Poppins', sans-serif;
        font-size: .78rem;
        font-weight: 600;
        color: var(--ep-primary-dark);
        background: var(--ep-primary-light);
        border: 1px solid var(--ep-peach-line);
        border-radius: 8px;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .ep-page input[type="file"]::file-selector-button:hover {
        color: #fff;
        background: var(--ep-primary);
    }

    .ep-chip-slot:not(:empty) {
        margin-top: .8rem;
    }

    .file-picked-chip {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .4rem .5rem;
        max-width: 100%;
        padding: .4rem .75rem;
        font-size: .76rem;
        font-weight: 500;
        color: #065f46;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
    }

    .file-picked-chip .ep-chip-name {
        min-width: 0;
        max-width: 100%;
        overflow-wrap: anywhere;
        font-weight: 600;
    }

    .file-picked-chip .ep-chip-size {
        color: #047857;
        font-weight: 400;
    }

    .file-picked-chip .ep-chip-ext {
        padding: .05rem .5rem;
        font-weight: 700;
        color: var(--ep-ink);
        background: #fff;
        border: 1px solid #a7f3d0;
        border-radius: 6px;
    }

    /* ---------- Sidebar ---------- */
    .ep-record {
        background: var(--ep-soft);
        border: 1px solid var(--ep-line);
        border-radius: var(--ep-radius);
        padding: 1.25rem 1.4rem;
        margin-bottom: 1.5rem;
    }

    .ep-record-title {
        margin: 0 0 .5rem;
        font-size: .95rem;
        font-weight: 700;
        color: var(--ep-ink);
    }

    .ep-record-row {
        display: flex;
        flex-direction: column;
        gap: .15rem;
        padding: .65rem 0;
        border-bottom: 1px solid var(--ep-line);
    }

    .ep-record-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ep-record-label {
        font-size: .7rem;
        font-weight: 600;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: var(--ep-muted);
    }

    .ep-record-value {
        font-size: .84rem;
        font-weight: 500;
        color: var(--ep-ink);
        overflow-wrap: anywhere;
        word-break: break-all;
    }

    .ep-record-row .ep-record-date {
        word-break: normal;
    }

    .ep-publish {
        background: linear-gradient(135deg, var(--ep-primary-light), #fff 75%);
        border: 1px solid var(--ep-peach-line);
        border-radius: var(--ep-radius);
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .ep-publish-grid {
        display: grid;
        gap: .6rem;
    }

    .ep-publish-note {
        margin: 0 0 .75rem;
        text-align: center;
        font-size: .8rem;
        color: var(--ep-muted);
    }

    .ep-publish-note i {
        color: var(--ep-primary);
        margin-right: .25rem;
    }

    /* ---------- Mobile sticky action bar ---------- */
    .ep-mobilebar {
        display: none;
    }

    /* ==========================================================
       Upload loader modal
       ========================================================== */
    .ul-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(15, 23, 42, .72);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
        overflow-y: auto;
    }

    .ul-overlay.is-open {
        display: flex;
        animation: ulFade .25s ease-out;
    }

    @keyframes ulFade {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .ul-card {
        width: 100%;
        max-width: 440px;
        max-height: calc(100vh - 2rem);
        max-height: calc(100dvh - 2rem);
        overflow-y: auto;
        margin: auto;
        padding: clamp(1.25rem, 4vw, 1.9rem);
        text-align: center;
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 30px 70px -20px rgba(0, 0, 0, .45);
        animation: ulPop .3s cubic-bezier(.34, 1.4, .64, 1);
    }

    @keyframes ulPop {
        from {
            transform: translateY(16px) scale(.96);
            opacity: 0;
        }

        to {
            transform: none;
            opacity: 1;
        }
    }

    .ul-ring-wrap {
        position: relative;
        width: 132px;
        height: 132px;
        margin: 0 auto 1rem;
    }

    .ul-ring {
        width: 100%;
        height: 100%;
        display: block;
    }

    .ul-ring-track {
        fill: none;
        stroke: var(--ep-line-soft);
        stroke-width: 9;
    }

    .ul-ring-bar {
        fill: none;
        stroke-width: 9;
        stroke-linecap: round;
        transform: rotate(-90deg);
        transform-origin: 60px 60px;
        transition: stroke-dashoffset .3s ease, stroke .3s ease;
    }

    .ul-card[data-state="processing"] .ul-ring,
    .ul-card[data-state="saving"] .ul-ring {
        animation: ulSpin 1.1s linear infinite;
    }

    @keyframes ulSpin {
        to {
            transform: rotate(360deg);
        }
    }

    .ul-card[data-state="done"] .ul-ring-bar {
        stroke: #10b981;
    }

    .ul-ring-center {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .ul-percent {
        font-size: 1.7rem;
        font-weight: 700;
        line-height: 1;
        color: var(--ep-ink);
    }

    .ul-percent small {
        font-size: .85rem;
        font-weight: 600;
        color: var(--ep-muted);
        margin-left: 1px;
    }

    .ul-center-icon {
        display: none;
        font-size: 1.9rem;
        color: var(--ep-primary);
    }

    .ul-card[data-state="processing"] .ul-percent,
    .ul-card[data-state="saving"] .ul-percent,
    .ul-card[data-state="done"] .ul-percent {
        display: none;
    }

    .ul-card[data-state="processing"] .ul-center-icon,
    .ul-card[data-state="saving"] .ul-center-icon,
    .ul-card[data-state="done"] .ul-center-icon {
        display: block;
    }

    .ul-card[data-state="done"] .ul-center-icon {
        color: #10b981;
    }

    .ul-phase {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin-bottom: .55rem;
        padding: .25rem .8rem;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--ep-primary-dark);
        background: var(--ep-primary-light);
        border: 1px solid var(--ep-peach-line);
        border-radius: 999px;
    }

    .ul-card[data-state="done"] .ul-phase {
        color: #047857;
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .ul-title {
        margin: 0 0 .3rem;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--ep-ink);
    }

    .ul-count-pill {
        display: inline-block;
        padding: .1rem .7rem;
        color: var(--ep-primary-dark);
        background: var(--ep-primary-light);
        border: 1px solid var(--ep-peach-line);
        border-radius: 999px;
    }

    .ul-sub {
        margin: 0 0 1rem;
        font-size: .8rem;
        line-height: 1.55;
        color: var(--ep-muted);
    }

    .ul-steps {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: .5rem;
        margin-bottom: 1rem;
    }

    .ul-step {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: .35rem;
        font-size: .7rem;
        font-weight: 600;
        color: var(--ep-faint);
    }

    .ul-step::before {
        content: "";
        position: absolute;
        top: 13px;
        left: calc(-50% + 16px);
        right: calc(50% + 16px);
        height: 2px;
        background: var(--ep-line);
    }

    .ul-step:first-child::before {
        display: none;
    }

    .ul-step.is-done::before,
    .ul-step.is-active::before {
        background: var(--ep-primary);
    }

    .ul-step-dot {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        font-size: .72rem;
        color: var(--ep-faint);
        background: #fff;
        border: 2px solid var(--ep-line);
        border-radius: 50%;
        transition: all .25s ease;
    }

    .ul-step.is-active {
        color: var(--ep-primary-dark);
    }

    .ul-step.is-active .ul-step-dot {
        color: var(--ep-primary-dark);
        border-color: var(--ep-primary);
        box-shadow: 0 0 0 4px var(--ep-ring);
    }

    .ul-step.is-done {
        color: var(--ep-ink);
    }

    .ul-step.is-done .ul-step-dot {
        color: #fff;
        background: var(--ep-primary);
        border-color: var(--ep-primary);
    }

    .ul-bytes {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .5rem;
        margin-bottom: .65rem;
        padding: 0 .15rem;
        font-size: .74rem;
        font-weight: 600;
        color: var(--ep-muted);
    }

    .ul-bytes #uploadBytesText {
        color: var(--ep-ink);
    }

    .ul-tray {
        max-height: 190px;
        overflow-y: auto;
        display: grid;
        gap: .5rem;
        margin-bottom: 1rem;
        padding: .55rem;
        text-align: left;
        background: var(--ep-soft);
        border: 1px solid var(--ep-line-soft);
        border-radius: 14px;
    }

    .ul-file {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: .65rem;
        padding: .55rem .7rem;
        background: #fff;
        border: 1px solid var(--ep-line-soft);
        border-radius: 10px;
    }

    .ul-file-name {
        margin: 0;
        font-size: .78rem;
        font-weight: 600;
        color: var(--ep-ink);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ul-file-meta {
        margin: .1rem 0 .35rem;
        font-size: .68rem;
        color: var(--ep-muted);
    }

    .ul-file-bar {
        height: 4px;
        overflow: hidden;
        background: var(--ep-line-soft);
        border-radius: 4px;
    }

    .ul-file-bar>span {
        display: block;
        width: 0;
        height: 100%;
        background: linear-gradient(90deg, var(--ep-primary), var(--ep-primary-dark));
        border-radius: 4px;
        transition: width .25s ease;
    }

    .ul-file.is-done .ul-file-bar>span {
        background: #10b981;
    }

    .ul-file-state {
        width: 20px;
        text-align: center;
        font-size: .95rem;
        color: var(--ep-faint);
    }

    .ul-file.is-done .ul-file-state {
        color: #10b981;
    }

    .ul-tray-empty {
        padding: .6rem;
        text-align: center;
        font-size: .78rem;
        color: var(--ep-muted);
    }

    .ul-status {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .6rem;
        padding: .65rem 1rem;
        font-size: .78rem;
        font-weight: 500;
        line-height: 1.45;
        color: var(--ep-text);
        background: var(--ep-soft);
        border: 1px solid var(--ep-line);
        border-radius: 12px;
    }

    .ul-spinner {
        flex: 0 0 auto;
        width: 14px;
        height: 14px;
        border: 2px solid var(--ep-peach-line);
        border-top-color: var(--ep-primary);
        border-radius: 50%;
        animation: ulSpin .7s linear infinite;
    }

    .ul-card[data-state="done"] .ul-spinner {
        display: none;
    }

    /* ---------- Tablet & mobile ---------- */
    @media (max-width: 991.98px) {
        .ep-page {
            padding-bottom: 5.5rem;
        }

        .ep-header-actions {
            display: none;
        }

        .ep-mobilebar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1020;
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            gap: .6rem;
            padding: .7rem 1rem calc(.7rem + env(safe-area-inset-bottom, 0px));
            background: rgba(255, 255, 255, .94);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            border-top: 1px solid var(--ep-line);
            box-shadow: 0 -10px 30px -18px rgba(15, 23, 42, .35);
        }

        .ep-mobilebar .ep-btn {
            width: 100%;
            padding: .8rem 1rem;
        }
    }

    @media (max-width: 767.98px) {
        .ep-header {
            align-items: stretch;
            margin-bottom: 1.1rem;
        }

        .ep-page .ep-card,
        .ep-record,
        .ep-publish {
            margin-bottom: 1.1rem;
        }

        .ep-card-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .ep-card-head .ep-btn {
            width: 100%;
        }

        .preview-image {
            max-height: 220px;
        }

        .ep-file {
            grid-template-columns: auto minmax(0, 1fr);
            align-items: start;
            gap: .8rem;
            padding: .9rem;
        }

        .ep-file-actions {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .ep-file-actions .ep-btn,
        .ep-file-actions .ep-del {
            width: 100%;
            padding: .65rem .5rem;
        }

        .ep-ext {
            min-width: 54px;
            padding: .5rem .6rem;
            font-size: .76rem;
        }

        .ep-file-grid {
            grid-template-columns: 1fr;
        }

        .file-attachment-row {
            padding: .9rem;
        }

        .live-files-summary-bar {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .ul-ring-wrap {
            width: 112px;
            height: 112px;
        }

        .ul-percent {
            font-size: 1.45rem;
        }
    }

    @media (max-width: 380px) {
        .ep-file-actions {
            grid-template-columns: 1fr;
        }

        .ep-mobilebar {
            grid-template-columns: 1fr;
        }

        .ep-mobilebar .ep-btn-light {
            display: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .ul-card,
        .ul-overlay.is-open,
        .ul-ring,
        .upload-pulse-dot {
            animation: none !important;
        }
    }
</style>

<div class="ep-page">

    <!-- Page Header -->
    <div class="ep-header">
        <div class="ep-header-main">
            <a href="<?= base_url('product') ?>" class="ep-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Products
            </a>
            <h3 class="ep-title">Edit Product: <?= html_escape($product->name) ?></h3>
            <p class="ep-subtitle">Update product specifications, change preview image, and manage downloadable digital file formats.</p>
        </div>
        <div class="ep-header-actions">
            <a href="<?= base_url('product') ?>" class="ep-btn ep-btn-light">Cancel</a>
            <button type="submit" form="editProductForm" class="ep-btn ep-btn-primary">
                <i class="fa-solid fa-check"></i> Update Product
            </button>
        </div>
    </div>

    <form action="<?= base_url('product/save') ?>" method="POST" enctype="multipart/form-data" autocomplete="off" id="editProductForm" novalidate>
        <input type="hidden" name="product_id" value="<?= $product->id ?>">

        <div class="row g-4">
            <!-- Left Column: Media & Primary Details -->
            <div class="col-12 col-lg-8">

                <!-- 1. Product Image -->
                <div class="custom-card ep-card">
                    <div class="ep-card-head">
                        <div>
                            <h5 class="ep-card-title">
                                <span class="ep-ico"><i class="fa-solid fa-image"></i></span>Product Preview Image
                            </h5>
                        </div>
                        <span class="ep-tag">Catalog Thumbnail</span>
                    </div>

                    <div class="upload-zone" id="uploadDropzone" role="button" tabindex="0" aria-label="Upload product image">
                        <div id="previewContainer">
                            <?php if (!empty($product->image) && file_exists(FCPATH . $product->image)): ?>
                                <img src="<?= base_url($product->image) ?>" alt="<?= html_escape($product->name) ?>" class="preview-image" id="previewImage">
                                <span class="ep-replace-note">
                                    <i class="fa-solid fa-cloud-arrow-up"></i> Tap to replace this image (PNG, JPG, WEBP &bull; Max 10MB)
                                </span>
                            <?php else: ?>
                                <div id="uploadPrompt">
                                    <span class="ep-upload-badge"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                    <h6 class="ep-upload-title">Click to upload product image</h6>
                                    <p class="ep-upload-note">PNG, JPG, WEBP, or GIF &bull; Max 10MB</p>
                                </div>
                                <img src="" alt="Preview" class="preview-image d-none" id="previewImage">
                            <?php endif; ?>
                        </div>

                        <div class="ep-replace-note ep-new-image-note d-none" id="newImageNote">
                            <i class="fa-solid fa-circle-check"></i>
                            <span id="newImageNoteText"></span>
                        </div>

                        <input type="file" id="productImageInput" name="image" accept="image/*" class="d-none">
                    </div>
                    <div id="imageErrorSlot"></div>
                </div>

                <!-- 2. Basic Information Card -->
                <div class="custom-card ep-card">
                    <div class="ep-card-head">
                        <div>
                            <h5 class="ep-card-title">
                                <span class="ep-ico"><i class="fa-solid fa-info-circle"></i></span>Basic Information
                            </h5>
                        </div>
                    </div>

                    <div class="ep-field">
                        <label for="productName" class="form-label">Product Name <span class="ep-req">*</span></label>
                        <div class="ep-input-icon">
                            <i class="fa-solid fa-tag"></i>
                            <input type="text" class="form-control" id="productName" name="name" value="<?= html_escape($product->name) ?>" required>
                        </div>
                    </div>

                    <div class="ep-field">
                        <label for="productDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="productDescription" name="description" rows="4"><?= html_escape($product->description) ?></textarea>
                    </div>
                </div>

                <!-- 3. Currently Attached Files Card -->
                <div class="custom-card ep-card">
                    <div class="ep-card-head">
                        <div>
                            <h5 class="ep-card-title">
                                <span class="ep-ico"><i class="fa-solid fa-paperclip"></i></span>Currently Attached Files
                            </h5>
                        </div>
                        <span class="ep-tag ep-tag-accent">
                            <?= $epFilesCount ?> File<?= $epFilesCount > 1 ? 's' : '' ?> Attached
                        </span>
                    </div>

                    <?php if (!empty($product_files)): ?>
                        <div class="ep-files-list">
                            <?php foreach ($product_files as $f): ?>
                                <?php $sizeKb = ($f->file_size > 0) ? number_format($f->file_size / 1024, 1) . ' KB' : 'N/A'; ?>
                                <div class="ep-file">
                                    <span class="ep-ext"><?= html_escape($f->extension) ?></span>

                                    <div class="ep-file-info">
                                        <h6 class="ep-file-name"><?= html_escape($f->file_name) ?></h6>
                                        <div class="ep-file-meta">
                                            <span><?= html_escape($f->file_type_name) ?></span>
                                            <span class="ep-dot"></span>
                                            <span class="ep-size"><?= $sizeKb ?></span>
                                        </div>
                                    </div>

                                    <div class="ep-file-actions">
                                        <a href="<?= base_url($f->file_path) ?>" target="_blank" download="<?= html_escape($f->file_name) ?>" class="ep-btn ep-btn-sm ep-btn-outline">
                                            <i class="fa-solid fa-download"></i> Download
                                        </a>

                                        <label class="ep-del" for="delFile_<?= $f->id ?>">
                                            <input class="ep-del-check" type="checkbox" name="delete_files[]" value="<?= $f->id ?>" id="delFile_<?= $f->id ?>">
                                            <i class="fa-solid fa-trash-can"></i>
                                            <span class="ep-del-off">Delete</span>
                                            <span class="ep-del-on">Marked &bull; Undo</span>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="ep-warn">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Check "Delete" on any file you wish to permanently remove upon saving.</span>
                        </div>
                    <?php else: ?>
                        <div class="ep-empty">
                            <i class="fa-solid fa-file-circle-question"></i>
                            No downloadable files attached to this product yet.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 4. Attach Additional Files Card -->
                <div class="custom-card ep-card">
                    <div class="ep-card-head">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h5 class="ep-card-title mb-0">
                                    <span class="ep-ico"><i class="fa-solid fa-plus"></i></span>Attach More File Types
                                </h5>
                                <span id="newFilesCountBadge" class="ep-tag">
                                    <i class="fa-solid fa-paperclip"></i> 0 New Files
                                </span>
                            </div>
                            <p class="ep-card-sub">Upload additional digital file types (.cdr, .dxf, .ai, .svg, .zip, etc.).</p>
                        </div>
                        <button type="button" class="ep-btn ep-btn-sm ep-btn-outline" id="addFileRowBtn">
                            <i class="fa-solid fa-plus"></i> Add Another File Type
                        </button>
                    </div>

                    <!-- Live Files Summary (shown dynamically when new files are selected) -->
                    <div id="liveFilesSummaryBar" class="live-files-summary-bar mb-3 d-none align-items-center justify-content-between flex-wrap">
                        <div class="ep-sum-main">
                            <span class="upload-pulse-dot"></span>
                            <strong id="liveSummaryCount">0 New Files Selected</strong>
                            <span class="text-muted">&bull; Total payload: <strong id="liveSummarySize">0 KB</strong></span>
                        </div>
                        <div class="ep-sum-chips" id="liveSummaryChips">
                            <!-- Format pills injected via JS -->
                        </div>
                    </div>

                    <!-- Quick Multi-File Batch Drop / Picker -->
                    <div class="ep-multi-drop" id="multiFileDropzone" role="button" tabindex="0" aria-label="Drop or select multiple digital files">
                        <div class="ep-multi-drop-info">
                            <span class="ep-multi-drop-ico"><i class="fa-solid fa-layer-group"></i></span>
                            <div>
                                <p class="ep-multi-drop-title">Drop multiple files here or browse all at once</p>
                                <p class="ep-multi-drop-sub">Select multiple formats (.cdr, .dxf, .ai, .svg, .pdf, .zip) together — rows and types fill automatically.</p>
                            </div>
                        </div>
                        <button type="button" class="ep-btn ep-btn-sm ep-btn-outline" id="multiFileBrowseBtn">
                            <i class="fa-solid fa-folder-open"></i> Choose Multiple Files
                        </button>
                        <input type="file" id="multiFilePicker" multiple class="d-none">
                    </div>

                    <!-- Dynamic Rows Appended Here -->
                    <div id="fileRowsContainer"></div>

                    <!-- Bottom Action Bar (No scrolling back up!) -->
                    <div class="ep-rows-footer-actions">
                        <button type="button" class="ep-add-row-footer-btn" id="addFileRowBtnBottom">
                            <i class="fa-solid fa-plus"></i> Add Another File Type
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Taxonomy, Status & Actions -->
            <div class="col-12 col-lg-4">

                <!-- Taxonomy Card -->
                <div class="custom-card ep-card">
                    <div class="ep-card-head">
                        <div>
                            <h5 class="ep-card-title">
                                <span class="ep-ico"><i class="fa-solid fa-folder-tree"></i></span>Catalog Category
                            </h5>
                        </div>
                    </div>

                    <div class="ep-field">
                        <label for="categorySelect" class="form-label">Primary Category</label>
                        <select class="form-select" id="categorySelect" name="category_id">
                            <option value="">-- Select Category --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->id ?>" <?= ($product->category_id == $cat->id) ? 'selected' : '' ?>>
                                        <?= html_escape($cat->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="ep-field">
                        <label for="subcategorySelect" class="form-label">Subcategory</label>
                        <select class="form-select" id="subcategorySelect" name="subcategory_id">
                            <option value="">-- Select Subcategory --</option>
                            <?php if (!empty($subcategories)): ?>
                                <?php foreach ($subcategories as $sub): ?>
                                    <option value="<?= $sub->id ?>" <?= ($product->subcategory_id == $sub->id) ? 'selected' : '' ?>>
                                        <?= html_escape($sub->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <!-- Status & Visibility Card -->
                <div class="custom-card ep-card">
                    <div class="ep-card-head">
                        <div>
                            <h5 class="ep-card-title">
                                <span class="ep-ico"><i class="fa-solid fa-toggle-on"></i></span>Visibility &amp; Status
                            </h5>
                        </div>
                    </div>

                    <div class="ep-field">
                        <label for="productStatus" class="form-label">Status <span class="ep-req">*</span></label>
                        <select class="form-select" id="productStatus" name="status" required>
                            <option value="1" <?= ((int)$product->status === 1) ? 'selected' : '' ?>>Active (Visible in Catalog)</option>
                            <option value="0" <?= ((int)$product->status === 0) ? 'selected' : '' ?>>Inactive (Hidden)</option>
                        </select>
                    </div>
                </div>

                <!-- Product Details Summary -->
                <div class="ep-record">
                    <h6 class="ep-record-title">Record Info</h6>
                    <div class="ep-record-row">
                        <span class="ep-record-label">Slug</span>
                        <span class="ep-record-value"><?= html_escape($product->slug) ?></span>
                    </div>
                    <div class="ep-record-row">
                        <span class="ep-record-label">Created</span>
                        <span class="ep-record-value ep-record-date"><?= date('M d, Y h:i A', strtotime($product->created_at)) ?></span>
                    </div>
                    <div class="ep-record-row">
                        <span class="ep-record-label">Last Updated</span>
                        <span class="ep-record-value ep-record-date"><?= date('M d, Y h:i A', strtotime($product->updated_at)) ?></span>
                    </div>
                </div>

                <!-- Publish Card -->
                <div class="ep-publish">
                    <p id="publishFilesSummary" class="ep-publish-note d-none">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span id="publishFilesCountText" class="fw-semibold">0 files ready to upload</span>
                    </p>
                    <div class="ep-publish-grid">
                        <button type="submit" class="ep-btn ep-btn-primary ep-btn-block" id="updateProductBtn">
                            <i class="fa-solid fa-check"></i> Update Product
                        </button>
                        <a href="<?= base_url('product') ?>" class="ep-btn ep-btn-light ep-btn-block">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Mobile sticky action bar -->
    <div class="ep-mobilebar">
        <a href="<?= base_url('product') ?>" class="ep-btn ep-btn-light">Cancel</a>
        <button type="submit" form="editProductForm" class="ep-btn ep-btn-primary" data-submit-btn>
            <i class="fa-solid fa-check"></i> Update Product
        </button>
    </div>

    <!-- Upload Progress Modal -->
    <div id="uploadLoaderModal" class="ul-overlay" aria-hidden="true">
        <div class="ul-card" id="ulCard" data-state="uploading" role="dialog" aria-modal="true" aria-live="polite" aria-label="Saving product">

            <!-- Circular progress ring -->
            <div class="ul-ring-wrap">
                <svg class="ul-ring" viewBox="0 0 120 120" aria-hidden="true">
                    <defs>
                        <linearGradient id="ulGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" style="stop-color: var(--ep-primary, #ff6b35)"></stop>
                            <stop offset="1" style="stop-color: var(--ep-primary-dark, #e8501a)"></stop>
                        </linearGradient>
                    </defs>
                    <circle class="ul-ring-track" cx="60" cy="60" r="52"></circle>
                    <circle class="ul-ring-bar" id="uploadProgressBar" cx="60" cy="60" r="52" stroke="url(#ulGrad)" stroke-dasharray="326.73" stroke-dashoffset="326.73"></circle>
                </svg>
                <div class="ul-ring-center">
                    <span class="ul-percent"><span id="uploadPercentText">0</span><small>%</small></span>
                    <i class="fa-solid fa-gear ul-center-icon" id="ulCenterIcon"></i>
                </div>
            </div>

            <span class="ul-phase"><span class="upload-pulse-dot"></span><span id="loaderLiveStatusText">Uploading</span></span>
            <h4 class="ul-title">Saving <span id="loaderFileCountBadge" class="ul-count-pill">0 Files</span></h4>
            <p class="ul-sub" id="loaderSubtext">Updating product and uploading digital assets to server...</p>

            <!-- Steps -->
            <div class="ul-steps">
                <div class="ul-step is-active" id="ulStep1"><span class="ul-step-dot"><i class="fa-solid fa-arrow-up"></i></span>Upload</div>
                <div class="ul-step" id="ulStep2"><span class="ul-step-dot"><i class="fa-solid fa-gear"></i></span>Process</div>
                <div class="ul-step" id="ulStep3"><span class="ul-step-dot"><i class="fa-solid fa-check"></i></span>Done</div>
            </div>

            <div class="ul-bytes">
                <span>Transferred</span>
                <span id="uploadBytesText">0 B / 0 B</span>
            </div>

            <!-- Per-file breakdown -->
            <div class="ul-tray" id="loaderFilesList"></div>

            <div class="ul-status">
                <span class="ul-spinner"></span>
                <span id="loaderStatusText">Updating product record... Please keep this page open.</span>
            </div>
        </div>
    </div>
</div>

<script>
    const FILE_TYPES_OPTIONS = `
        <option value="">-- Choose File Type --</option>
        <?php if (!empty($file_types)): ?>
            <?php foreach ($file_types as $ft): ?>
                <?php $cleanExt = strtolower(ltrim($ft->extension, '.')); ?>
                <option value="<?= $ft->id ?>" data-ext="<?= $cleanExt ?>" data-name="<?= html_escape($ft->name) ?>">
                    <?= html_escape($ft->extension) ?> - <?= html_escape($ft->name) ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    `;

    const RING_CIRCUMFERENCE = 2 * Math.PI * 52;

    // Helper: format bytes into readable units (KB, MB)
    function formatBytes(bytes, decimals = 1) {
        if (!bytes || bytes <= 0) return '0 B';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['B', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    function htmlEscape(str) {
        return String(str).replace(/[&<>"']/g, s => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[s]);
    }

    // Helper: colour class for a format pill
    function pillClassFor(ext) {
        const e = String(ext || '').toLowerCase();
        return ['ai', 'cdr', 'dxf', 'eps', 'pdf', 'svg', 'zip'].includes(e) ? 'format-pill-' + e : 'format-pill-default';
    }

    // Helper: gather all newly selected files (new thumbnail image + new digital files)
    function getSelectedFilesInfo() {
        const files = [];

        // Check new thumbnail image
        const imgInput = document.getElementById('productImageInput');
        if (imgInput && imgInput.files && imgInput.files[0]) {
            const f = imgInput.files[0];
            const ext = f.name.split('.').pop().toUpperCase();
            files.push({
                name: f.name,
                size: f.size,
                ext: ext,
                type: 'New Product Image',
                isImage: true
            });
        }

        // Check new digital files
        const rows = document.querySelectorAll('.file-attachment-row');
        rows.forEach(row => {
            const fileInput = row.querySelector('.digital-file-input');
            const select = row.querySelector('.file-type-select');
            if (fileInput && fileInput.files && fileInput.files[0]) {
                const f = fileInput.files[0];
                const opt = select ? select.selectedOptions[0] : null;
                const ext = opt?.dataset?.ext ? opt.dataset.ext.toUpperCase() : f.name.split('.').pop().toUpperCase();
                const typeName = opt?.dataset?.name || 'Digital Format';
                files.push({
                    name: f.name,
                    size: f.size,
                    ext: ext,
                    type: typeName,
                    isImage: false
                });
            }
        });

        return files;
    }

    // Helper: keep "File #n" labels in order
    function renumberRows() {
        document.querySelectorAll('.file-attachment-row .ep-row-no').forEach((el, i) => {
            el.textContent = 'File #' + (i + 1);
        });
    }

    // Helper: update live files summary bar & counter badge in real-time
    function updateLiveFilesSummary() {
        const files = getSelectedFilesInfo();
        const count = files.length;
        const totalBytes = files.reduce((acc, f) => acc + f.size, 0);

        // 1. New Files Header Badge
        const badge = document.getElementById('newFilesCountBadge');
        if (badge) {
            if (count > 0) {
                badge.className = 'ep-tag ep-tag-active';
                badge.innerHTML = `<i class="fa-solid fa-paperclip"></i> ${count} New File${count > 1 ? 's' : ''} (${formatBytes(totalBytes)})`;
            } else {
                badge.className = 'ep-tag';
                badge.innerHTML = `<i class="fa-solid fa-paperclip"></i> 0 New Files`;
            }
        }

        // 2. Live Summary Bar above rows
        const liveBar = document.getElementById('liveFilesSummaryBar');
        if (liveBar) {
            if (count > 0) {
                liveBar.classList.remove('d-none');
                liveBar.classList.add('d-flex');
                document.getElementById('liveSummaryCount').textContent = `${count} New File${count > 1 ? 's' : ''} Ready`;
                document.getElementById('liveSummarySize').textContent = formatBytes(totalBytes);

                const chipsContainer = document.getElementById('liveSummaryChips');
                if (chipsContainer) {
                    chipsContainer.innerHTML = files.map(f => `
                        <span class="format-pill ${pillClassFor(f.ext)}">
                            ${f.isImage ? '<i class="fa-solid fa-image me-1"></i>' : ''}.${htmlEscape(f.ext.toLowerCase())}
                        </span>`).join('');
                }
            } else {
                liveBar.classList.add('d-none');
                liveBar.classList.remove('d-flex');
            }
        }

        // 3. Publish Card Summary
        const pubBox = document.getElementById('publishFilesSummary');
        if (pubBox) {
            if (count > 0) {
                pubBox.classList.remove('d-none');
                document.getElementById('publishFilesCountText').textContent = `${count} new file${count > 1 ? 's' : ''} to upload (${formatBytes(totalBytes)})`;
            } else {
                pubBox.classList.add('d-none');
            }
        }
    }

    // Compact sleek toast notification
    function showAxisToast(type, title, desc = '') {
        let stack = document.getElementById('epToastStack');
        if (!stack) {
            stack = document.createElement('div');
            stack.id = 'epToastStack';
            stack.className = 'ep-toast-stack';
            document.body.appendChild(stack);
        }
        const el = document.createElement('div');
        el.className = `ep-toast is-${type || 'info'}`;
        const iconClass = type === 'success'
            ? 'fa-solid fa-check'
            : (type === 'error' ? 'fa-solid fa-triangle-exclamation' : 'fa-solid fa-circle-info');
        el.innerHTML = `
            <span class="ep-toast-ico"><i class="${iconClass}"></i></span>
            <div class="ep-toast-body">
                <p class="ep-toast-title">${htmlEscape(title)}</p>
                ${desc ? `<p class="ep-toast-desc">${htmlEscape(desc)}</p>` : ''}
            </div>
            <button type="button" class="ep-toast-close" aria-label="Dismiss">&times;</button>
        `;
        el.querySelector('.ep-toast-close').addEventListener('click', () => el.remove());
        stack.appendChild(el);
        setTimeout(() => {
            if (el.parentNode) el.remove();
        }, 4200);
    }

    // Error highlighting helpers (never removes uploaded files)
    function clearAllFormErrors() {
        const dropzone = document.getElementById('uploadDropzone');
        const imgErrSlot = document.getElementById('imageErrorSlot');
        if (dropzone) dropzone.classList.remove('has-error');
        if (imgErrSlot) imgErrSlot.innerHTML = '';

        document.querySelectorAll('.file-attachment-row').forEach(row => {
            row.classList.remove('has-error');
            const slot = row.querySelector('.ep-row-error-slot');
            if (slot) slot.innerHTML = '';
        });

        const nameInput = document.getElementById('productName');
        if (nameInput) nameInput.classList.remove('is-invalid');
    }

    function setImageError(msg) {
        const dropzone = document.getElementById('uploadDropzone');
        const imgErrSlot = document.getElementById('imageErrorSlot');
        if (dropzone) dropzone.classList.add('has-error');
        if (imgErrSlot) {
            imgErrSlot.innerHTML = msg ? `<div class="ep-row-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>${htmlEscape(msg)}</span></div>` : '';
        }
    }

    function setRowError(row, msg) {
        if (!row) return;
        row.classList.add('has-error');
        const slot = row.querySelector('.ep-row-error-slot');
        if (slot) {
            slot.innerHTML = msg ? `<div class="ep-row-error-msg"><i class="fa-solid fa-circle-exclamation"></i><span>${htmlEscape(msg)}</span></div>` : '';
        }
    }

    function clearRowError(row) {
        if (!row) return;
        row.classList.remove('has-error');
        const slot = row.querySelector('.ep-row-error-slot');
        if (slot) slot.innerHTML = '';
    }

    // Attach sync & validation listeners to a file attachment row
    function setupFileRowEvents(row) {
        const select = row.querySelector('.file-type-select');
        const fileInput = row.querySelector('.digital-file-input');
        const chipSlot = row.querySelector('.ep-chip-slot');

        if (!select || !fileInput || !chipSlot) return;

        function updateRowChip(file, ext, isError = false) {
            if (file) {
                const iconHtml = isError
                    ? '<i class="fa-solid fa-circle-exclamation text-danger"></i>'
                    : '<i class="fa-solid fa-circle-check text-success"></i>';
                chipSlot.innerHTML = `
                    <div class="file-picked-chip">
                        ${iconHtml}
                        <span class="ep-chip-name">${htmlEscape(file.name)}</span>
                        <span class="ep-chip-size">(${formatBytes(file.size)})</span>
                        <span class="ep-chip-ext">.${htmlEscape(String(ext || 'unknown').toLowerCase())}</span>
                    </div>`;
            } else {
                chipSlot.innerHTML = '';
            }
        }

        function checkRowState(showSingleErrorToast) {
            clearRowError(row);
            const hasFile = Boolean(fileInput.files && fileInput.files[0]);
            const selectedOpt = select.selectedOptions[0];
            let expectedExt = selectedOpt?.dataset?.ext ? selectedOpt.dataset.ext.toLowerCase() : '';

            if (!hasFile) {
                updateRowChip(null);
                updateLiveFilesSummary();
                return null;
            }

            const file = fileInput.files[0];
            const fileName = file.name;
            const fileExt = fileName.includes('.') ? fileName.split('.').pop().toLowerCase() : '';
            const matchingOption = fileExt
                ? Array.from(select.options).find(opt => opt.dataset.ext === fileExt)
                : null;

            if (!expectedExt && matchingOption) {
                select.value = matchingOption.value;
                expectedExt = fileExt;
                fileInput.setAttribute('accept', '.' + fileExt);
            }

            let errMsg = '';
            if (file.size <= 0) {
                errMsg = `Empty file: '${fileName}' is 0 bytes and cannot be uploaded.`;
            } else if (file.size > 100 * 1024 * 1024) {
                errMsg = `File too large: '${fileName}' (${formatBytes(file.size)}) exceeds the 100 MB limit.`;
            } else if (!expectedExt) {
                errMsg = matchingOption
                    ? `Please select File Type '.${fileExt}' for '${fileName}'.`
                    : `Unsupported file format (.${fileExt || 'none'}): '.${fileExt || 'none'}' is not registered in File Types. Add it in File Types or remove this row.`;
            } else if (!fileExt || fileExt !== expectedExt) {
                errMsg = `Extension mismatch: selected .${expectedExt}, but uploaded '${fileName}' (.${fileExt || 'none'}).`;
            }

            updateRowChip(file, fileExt || expectedExt, Boolean(errMsg));

            if (errMsg) {
                setRowError(row, errMsg);
                if (showSingleErrorToast) {
                    showAxisToast('error', `File problem (.${fileExt || 'unknown'})`, errMsg);
                }
            }

            updateLiveFilesSummary();
            return errMsg || null;
        }

        // 1. When file type dropdown changes (keep selected file intact!)
        select.addEventListener('change', function() {
            const selectedOpt = this.selectedOptions[0];
            const ext = selectedOpt?.dataset?.ext ? selectedOpt.dataset.ext.toLowerCase() : '';
            if (ext) {
                fileInput.setAttribute('accept', '.' + ext);
            } else {
                fileInput.removeAttribute('accept');
            }
            checkRowState(false);
        });

        // 2. When file input changes (keep selected file intact!)
        fileInput.addEventListener('change', function(ev) {
            const isBatch = Boolean(ev && ev.detail && ev.detail.batch);
            checkRowState(!isBatch);
        });
    }

    /* ==========================================================
       Upload loader controller
       ========================================================== */
    const ULoader = {
        el: () => document.getElementById('uploadLoaderModal'),
        card: () => document.getElementById('ulCard'),

        setRing(percent) {
            const bar = document.getElementById('uploadProgressBar');
            const p = Math.max(0, Math.min(100, percent));
            bar.style.strokeDashoffset = RING_CIRCUMFERENCE * (1 - p / 100);
            document.getElementById('uploadPercentText').textContent = Math.round(p);
        },

        // phase: uploading | processing | saving | done
        setPhase(phase) {
            const card = this.card();
            card.dataset.state = phase;

            const s1 = document.getElementById('ulStep1');
            const s2 = document.getElementById('ulStep2');
            const s3 = document.getElementById('ulStep3');
            [s1, s2, s3].forEach(s => s.classList.remove('is-active', 'is-done'));

            const label = document.getElementById('loaderLiveStatusText');
            const icon = document.getElementById('ulCenterIcon');
            const bar = document.getElementById('uploadProgressBar');

            if (phase === 'uploading') {
                s1.classList.add('is-active');
                label.textContent = 'Uploading';
                bar.style.stroke = '';
            } else if (phase === 'processing' || phase === 'saving') {
                s1.classList.add('is-done');
                s2.classList.add('is-active');
                label.textContent = 'Processing';
                icon.className = 'fa-solid fa-gear ul-center-icon';
                // Partial arc that spins while the server works
                bar.style.strokeDashoffset = RING_CIRCUMFERENCE * 0.72;
            } else if (phase === 'done') {
                s1.classList.add('is-done');
                s2.classList.add('is-done');
                s3.classList.add('is-done');
                label.textContent = 'Completed';
                icon.className = 'fa-solid fa-check ul-center-icon';
                bar.style.strokeDashoffset = 0;
            }
        },

        updateFiles(loadedPayload, files) {
            let start = 0;
            document.querySelectorAll('#loaderFilesList .ul-file').forEach((item, i) => {
                const size = files[i] ? files[i].size : 0;
                const pct = size > 0 ? Math.max(0, Math.min(100, ((loadedPayload - start) / size) * 100)) : 100;
                item.querySelector('.ul-file-bar > span').style.width = pct + '%';
                if (pct >= 100) {
                    item.classList.add('is-done');
                    item.querySelector('.ul-file-state').innerHTML = '<i class="fa-solid fa-circle-check"></i>';
                }
                start += size;
            });
        },

        markAllDone() {
            document.querySelectorAll('#loaderFilesList .ul-file').forEach(item => {
                item.classList.add('is-done');
                item.querySelector('.ul-file-bar > span').style.width = '100%';
                item.querySelector('.ul-file-state').innerHTML = '<i class="fa-solid fa-circle-check"></i>';
            });
        },

        open() {
            const m = this.el();
            m.classList.add('is-open');
            m.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        },

        close() {
            const m = this.el();
            m.classList.remove('is-open');
            m.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    };

    function setSubmitButtonsDisabled(disabled) {
        document.querySelectorAll('#updateProductBtn, [data-submit-btn], .ep-header-actions button[type="submit"]').forEach(b => {
            b.disabled = disabled;
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Chained Category -> Subcategory dropdown
        const categorySelect = document.getElementById('categorySelect');
        const subcategorySelect = document.getElementById('subcategorySelect');

        if (categorySelect && subcategorySelect) {
            categorySelect.addEventListener('change', function() {
                const categoryId = this.value;
                subcategorySelect.innerHTML = '<option value="">-- Loading... --</option>';

                if (categoryId) {
                    fetch('<?= base_url("product/get_subcategories/") ?>' + categoryId)
                        .then(res => res.json())
                        .then(data => {
                            let options = '<option value="">-- Select Subcategory --</option>';
                            if (data.status && data.subcategories && data.subcategories.length > 0) {
                                data.subcategories.forEach(sub => {
                                    options += `<option value="${sub.id}">${htmlEscape(sub.name)}</option>`;
                                });
                            }
                            subcategorySelect.innerHTML = options;
                        })
                        .catch(() => {
                            subcategorySelect.innerHTML = '<option value="">-- Select Subcategory --</option>';
                        });
                } else {
                    subcategorySelect.innerHTML = '<option value="">-- Select Subcategory --</option>';
                }
            });
        }

        // Live Image Preview Handler
        const imageInput = document.getElementById('productImageInput');
        const previewImage = document.getElementById('previewImage');
        const uploadPrompt = document.getElementById('uploadPrompt');
        const newImageNote = document.getElementById('newImageNote');
        const newImageNoteText = document.getElementById('newImageNoteText');

        if (imageInput && previewImage) {
            imageInput.addEventListener('change', function(e) {
                const dropzone = document.getElementById('uploadDropzone');
                const imgErrSlot = document.getElementById('imageErrorSlot');
                if (dropzone) dropzone.classList.remove('has-error');
                if (imgErrSlot) imgErrSlot.innerHTML = '';

                if (e.target.files && e.target.files[0]) {
                    const picked = e.target.files[0];
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        previewImage.src = ev.target.result;
                        previewImage.classList.remove('d-none');
                        if (uploadPrompt) uploadPrompt.style.display = 'none';
                    };
                    reader.readAsDataURL(picked);

                    if (newImageNote && newImageNoteText) {
                        newImageNoteText.textContent = `New image selected: ${picked.name} (${formatBytes(picked.size)}) — replaces current on save`;
                        newImageNote.classList.remove('d-none');
                    }
                }
                updateLiveFilesSummary();
            });
        }

        // Click / keyboard / drag & drop support for the image zone
        const dropzone = document.getElementById('uploadDropzone');
        if (dropzone && imageInput) {
            dropzone.addEventListener('click', function(e) {
                if (e.target !== imageInput) imageInput.click();
            });
            dropzone.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    imageInput.click();
                }
            });
            ['dragenter', 'dragover'].forEach(evt => {
                dropzone.addEventListener(evt, function(e) {
                    e.preventDefault();
                    dropzone.classList.add('is-dragover');
                });
            });
            ['dragleave', 'drop'].forEach(evt => {
                dropzone.addEventListener(evt, function(e) {
                    e.preventDefault();
                    dropzone.classList.remove('is-dragover');
                });
            });
            dropzone.addEventListener('drop', function(e) {
                const droppedFile = e.dataTransfer && e.dataTransfer.files ? e.dataTransfer.files[0] : null;
                if (droppedFile && droppedFile.type.indexOf('image/') === 0) {
                    const dt = new DataTransfer();
                    dt.items.add(droppedFile);
                    imageInput.files = dt.files;
                    imageInput.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                }
            });
        }

        // Add Dynamic File Attachment Row (supports top button, bottom button & multi-file batch add)
        const addFileRowBtn = document.getElementById('addFileRowBtn');
        const addFileRowBtnBottom = document.getElementById('addFileRowBtnBottom');
        const fileRowsContainer = document.getElementById('fileRowsContainer');
        const multiDrop = document.getElementById('multiFileDropzone');
        const multiPicker = document.getElementById('multiFilePicker');
        const multiBrowseBtn = document.getElementById('multiFileBrowseBtn');

        function createFileRow(shouldScroll = true) {
            if (!fileRowsContainer) return null;
            const newRow = document.createElement('div');
            newRow.className = 'file-attachment-row';
            newRow.innerHTML = `
                <div class="ep-row-head">
                    <span class="ep-row-no">File</span>
                    <button type="button" class="ep-btn ep-btn-sm ep-btn-danger-soft remove-file-btn" title="Remove this file">
                        <i class="fa-solid fa-trash"></i> Remove
                    </button>
                </div>
                <div class="ep-file-grid">
                    <div class="ep-file-col">
                        <label class="form-label">File Type <span class="ep-req">*</span></label>
                        <select class="form-select file-type-select" name="file_types[]" required>
                            ${FILE_TYPES_OPTIONS}
                        </select>
                    </div>
                    <div class="ep-file-col">
                        <label class="form-label">Digital File <span class="ep-req">*</span></label>
                        <input type="file" class="form-control digital-file-input" name="files[]" required>
                    </div>
                </div>
                <div class="ep-chip-slot"></div>
                <div class="ep-row-error-slot"></div>
            `;
            fileRowsContainer.appendChild(newRow);
            setupFileRowEvents(newRow);
            renumberRows();
            updateLiveFilesSummary();
            if (shouldScroll) {
                newRow.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
            return newRow;
        }

        function attachBatchFiles(fileList) {
            if (!fileList || !fileList.length || !fileRowsContainer) return;
            const incoming = Array.from(fileList);
            let errorCount = 0;

            incoming.forEach((file) => {
                let targetRow = Array.from(fileRowsContainer.querySelectorAll('.file-attachment-row')).find((r) => {
                    const sel = r.querySelector('.file-type-select');
                    const inp = r.querySelector('.digital-file-input');
                    return sel && !sel.value && inp && (!inp.files || !inp.files.length);
                });

                if (!targetRow) {
                    targetRow = createFileRow(false);
                }

                if (targetRow) {
                    const inp = targetRow.querySelector('.digital-file-input');
                    if (inp) {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        inp.files = dt.files;
                        inp.dispatchEvent(new CustomEvent('change', { bubbles: true, detail: { batch: true } }));
                        if (targetRow.classList.contains('has-error')) {
                            errorCount++;
                        }
                    }
                }
            });

            if (multiPicker) multiPicker.value = '';
            const firstErrRow = fileRowsContainer.querySelector('.file-attachment-row.has-error');
            if (firstErrRow) {
                firstErrRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                showAxisToast(
                    'error',
                    `${errorCount} file${errorCount > 1 ? 's' : ''} need attention`,
                    `${incoming.length - errorCount} matched cleanly. Fix or remove highlighted red rows.`
                );
            } else {
                const lastRow = fileRowsContainer.querySelector('.file-attachment-row:last-child');
                if (lastRow) {
                    lastRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
                showAxisToast(
                    'success',
                    `${incoming.length} file${incoming.length > 1 ? 's' : ''} attached`,
                    'All file formats matched automatically.'
                );
            }
        }

        if (fileRowsContainer) {
            if (addFileRowBtn) {
                addFileRowBtn.addEventListener('click', () => createFileRow(true));
            }
            if (addFileRowBtnBottom) {
                addFileRowBtnBottom.addEventListener('click', () => createFileRow(true));
            }

            if (multiDrop && multiPicker) {
                multiDrop.addEventListener('click', function(e) {
                    if (e.target !== multiPicker) multiPicker.click();
                });
                if (multiBrowseBtn) {
                    multiBrowseBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        multiPicker.click();
                    });
                }
                multiDrop.addEventListener('keydown', function(e) {
                    if ((e.key === 'Enter' || e.key === ' ') && e.target === multiDrop) {
                        e.preventDefault();
                        multiPicker.click();
                    }
                });
                ['dragenter', 'dragover'].forEach(evt => {
                    multiDrop.addEventListener(evt, function(e) {
                        e.preventDefault();
                        multiDrop.classList.add('is-dragover');
                    });
                });
                ['dragleave', 'drop'].forEach(evt => {
                    multiDrop.addEventListener(evt, function(e) {
                        e.preventDefault();
                        multiDrop.classList.remove('is-dragover');
                    });
                });
                multiDrop.addEventListener('drop', function(e) {
                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                        attachBatchFiles(e.dataTransfer.files);
                    }
                });
                multiPicker.addEventListener('change', function() {
                    if (this.files && this.files.length > 0) {
                        attachBatchFiles(this.files);
                    }
                });
            }

            // Delegate removal of file row
            document.addEventListener('click', function(e) {
                const removeBtn = e.target.closest('.remove-file-btn');
                if (removeBtn) {
                    const row = removeBtn.closest('.file-attachment-row');
                    if (row) {
                        row.remove();
                        renumberRows();
                        updateLiveFilesSummary();
                    }
                }
            });
        }

        // Form Submit Handler: validate everything before upload/DB and keep files on error
        const editForm = document.getElementById('editProductForm');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                e.preventDefault();
                clearAllFormErrors();

                const errorList = [];
                let firstErrorEl = null;

                // 1. Check required basic fields
                const nameInput = document.getElementById('productName');
                if (!nameInput || !nameInput.value.trim()) {
                    if (nameInput) {
                        nameInput.classList.add('is-invalid');
                        firstErrorEl = firstErrorEl || nameInput;
                    }
                    errorList.push('Product Name is required.');
                }

                // 2. Check preview image if newly selected
                const imgInput = document.getElementById('productImageInput');
                if (imgInput && imgInput.files && imgInput.files[0]) {
                    const imgFile = imgInput.files[0];
                    const imgExt = imgFile.name.includes('.') ? imgFile.name.split('.').pop().toLowerCase() : '';
                    const allowedImgExts = ['gif', 'jpg', 'jpeg', 'png', 'webp'];
                    let imgErr = '';
                    if (imgFile.size <= 0) {
                        imgErr = `Image '${imgFile.name}' is empty (0 bytes).`;
                    } else if (imgFile.size > 10 * 1024 * 1024) {
                        imgErr = `Image '${imgFile.name}' exceeds the 10 MB limit.`;
                    } else if (!allowedImgExts.includes(imgExt)) {
                        imgErr = `Image '${imgFile.name}' has invalid extension (.${imgExt || 'none'}). Allowed: PNG, JPG, JPEG, WEBP, GIF.`;
                    }
                    if (imgErr) {
                        setImageError(imgErr);
                        errorList.push('Preview Image: ' + imgErr);
                        firstErrorEl = firstErrorEl || document.getElementById('uploadDropzone');
                    }
                }

                // 3. Validate EVERY newly added digital file row (keep all uploaded files intact)
                const rows = document.querySelectorAll('.file-attachment-row');
                rows.forEach((row, idx) => {
                    const select = row.querySelector('.file-type-select');
                    const fileInput = row.querySelector('.digital-file-input');
                    const hasFile = Boolean(fileInput && fileInput.files && fileInput.files[0]);
                    const selectedOpt = select ? select.selectedOptions[0] : null;
                    const expectedExt = selectedOpt?.dataset?.ext ? selectedOpt.dataset.ext.toLowerCase() : '';
                    const fileTypeId = select ? select.value : '';

                    let rowErr = '';
                    if (!fileTypeId && !hasFile) {
                        rowErr = 'Please select a File Type and Digital File, or remove this empty row.';
                    } else if (fileTypeId && !hasFile) {
                        rowErr = 'File Type selected, but no Digital File was chosen.';
                    } else if (!fileTypeId && hasFile) {
                        const fName = fileInput.files[0].name;
                        const fExt = fName.includes('.') ? fName.split('.').pop().toLowerCase() : '';
                        const hasOpt = fExt ? Array.from(select.options).some(opt => opt.dataset.ext === fExt) : false;
                        rowErr = hasOpt
                            ? `Please select File Type '.${fExt}' for '${fName}'.`
                            : `Unsupported file format (.${fExt || 'none'}): '.${fExt || 'none'}' is not registered in File Types. Add it in File Types or remove this row.`;
                    } else if (hasFile) {
                        const f = fileInput.files[0];
                        const fExt = f.name.includes('.') ? f.name.split('.').pop().toLowerCase() : '';
                        if (f.size <= 0) {
                            rowErr = `File '${f.name}' is empty (0 bytes).`;
                        } else if (f.size > 100 * 1024 * 1024) {
                            rowErr = `File '${f.name}' exceeds the 100 MB limit.`;
                        } else if (expectedExt && fExt !== expectedExt) {
                            rowErr = `Extension mismatch: selected .${expectedExt}, but uploaded '${f.name}' (.${fExt || 'none'}).`;
                        }
                    }

                    if (rowErr) {
                        setRowError(row, rowErr);
                        errorList.push(`File #${idx + 1}: ${rowErr}`);
                        firstErrorEl = firstErrorEl || row;
                    }
                });

                if (errorList.length > 0) {
                    if (firstErrorEl) {
                        firstErrorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Please Fix File / Form Errors',
                        html: `<div style="text-align:left;font-size:.86rem;">${errorList.map(err => `<div class="mb-1">&bull; ${htmlEscape(err)}</div>`).join('')}</div>`,
                        confirmButtonColor: '#ff6b35'
                    });
                    return false;
                }

                // 4. Calculate selected files and sizes
                const files = getSelectedFilesInfo();
                const totalFiles = files.length;
                const totalBytes = files.reduce((acc, f) => acc + f.size, 0);

                // 5. Setup and open upload loader modal
                const fileCountBadge = document.getElementById('loaderFileCountBadge');
                const subtext = document.getElementById('loaderSubtext');
                const bytesText = document.getElementById('uploadBytesText');
                const tray = document.getElementById('loaderFilesList');
                const statusText = document.getElementById('loaderStatusText');

                ULoader.setRing(0);

                if (totalFiles > 0) {
                    ULoader.setPhase('uploading');
                    fileCountBadge.textContent = `${totalFiles} New File${totalFiles > 1 ? 's' : ''}`;
                    subtext.textContent = `Uploading ${totalFiles} file${totalFiles > 1 ? 's' : ''} (${formatBytes(totalBytes)} total) to secure storage`;

                    tray.innerHTML = files.map(f => `
                        <div class="ul-file">
                            <span class="format-pill ${pillClassFor(f.ext)}">.${htmlEscape(f.ext.toLowerCase())}</span>
                            <div style="min-width:0">
                                <p class="ul-file-name">${htmlEscape(f.name)}</p>
                                <p class="ul-file-meta">${htmlEscape(f.type)} &bull; ${formatBytes(f.size)}</p>
                                <div class="ul-file-bar"><span></span></div>
                            </div>
                            <span class="ul-file-state"><i class="fa-regular fa-clock"></i></span>
                        </div>`).join('');
                    tray.style.display = '';
                    bytesText.textContent = `0 B / ${formatBytes(totalBytes)}`;
                    statusText.textContent = 'Connecting & transferring new files to server...';
                } else {
                    ULoader.setPhase('saving');
                    fileCountBadge.textContent = 'Product Updates';
                    subtext.textContent = 'Saving product updates to database...';
                    tray.innerHTML = '';
                    tray.style.display = 'none';
                    bytesText.textContent = 'No files to upload';
                    statusText.textContent = 'Saving changes to database...';
                }

                // Show modal & prevent navigation
                ULoader.open();
                setSubmitButtonsDisabled(true);

                window.onbeforeunload = function() {
                    return 'Changes are currently being saved. Are you sure you want to exit?';
                };

                // 6. Submit form using XMLHttpRequest with JSON expectation
                const xhr = new XMLHttpRequest();
                xhr.open('POST', editForm.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');

                if (xhr.upload && totalBytes > 0) {
                    xhr.upload.addEventListener('progress', function(ev) {
                        if (ev.lengthComputable) {
                            const percent = Math.min(99, Math.round((ev.loaded / ev.total) * 100));
                            ULoader.setRing(percent);
                            bytesText.textContent = `${formatBytes(Math.min(ev.loaded, totalBytes))} / ${formatBytes(totalBytes)}`;
                            ULoader.updateFiles((ev.loaded / ev.total) * totalBytes, files);
                            statusText.textContent = `Uploading files (${percent}%)... Please do not close this window.`;
                        }
                    });

                    xhr.upload.addEventListener('load', function() {
                        bytesText.textContent = `${formatBytes(totalBytes)} / ${formatBytes(totalBytes)}`;
                        ULoader.markAllDone();
                        ULoader.setPhase('processing');
                        statusText.textContent = 'Upload complete! Validating all files before updating database...';
                    });
                }

                xhr.addEventListener('load', function() {
                    window.onbeforeunload = null;
                    let res = null;
                    try {
                        res = JSON.parse(xhr.responseText);
                    } catch (err) {
                        res = null;
                    }

                    if (xhr.status >= 200 && xhr.status < 400 && res && res.status === true) {
                        ULoader.setPhase('done');
                        statusText.textContent = res.message || 'Product updated successfully. Redirecting...';

                        setTimeout(function() {
                            window.location.href = res.redirect_url || '<?= base_url("product") ?>';
                        }, 700);
                        return;
                    }

                    // Validation or file error from server — keep ALL uploaded files intact and highlight exact error rows
                    ULoader.close();
                    setSubmitButtonsDisabled(false);

                    if (res && res.status === false) {
                        const serverMsgs = [];
                        let focusTarget = null;

                        if (Array.isArray(res.field_errors)) {
                            res.field_errors.forEach(fe => serverMsgs.push(fe));
                        }
                        if (res.image_error) {
                            setImageError(res.image_error);
                            serverMsgs.push('Preview Image: ' + res.image_error);
                            focusTarget = focusTarget || document.getElementById('uploadDropzone');
                        }
                        if (Array.isArray(res.file_errors)) {
                            const domRows = document.querySelectorAll('.file-attachment-row');
                            res.file_errors.forEach(fe => {
                                const rowEl = domRows[fe.row_index];
                                if (rowEl) {
                                    setRowError(rowEl, fe.error);
                                    focusTarget = focusTarget || rowEl;
                                }
                                serverMsgs.push(`File #${fe.file_number}${fe.file_name ? ` (${fe.file_name})` : ''}: ${fe.error}`);
                            });
                        }

                        if (focusTarget) {
                            focusTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Update Validation Failed',
                            html: `<div style="text-align:left;font-size:.86rem;">${
                                (serverMsgs.length > 0 ? serverMsgs : [res.message || 'Please check highlighted rows.'])
                                    .map(m => `<div class="mb-1">&bull; ${htmlEscape(m)}</div>`).join('')
                            }</div>`,
                            confirmButtonColor: '#ff6b35'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Update Failed',
                            text: 'An unexpected server error occurred. Your selected files have been kept—please try again.',
                            confirmButtonColor: '#ff6b35'
                        });
                    }
                });

                xhr.addEventListener('error', function() {
                    window.onbeforeunload = null;
                    ULoader.close();
                    setSubmitButtonsDisabled(false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Connection failed during update. Please check your connection and try again.',
                        confirmButtonColor: '#ff6b35'
                    });
                });

                const formData = new FormData(editForm);
                xhr.send(formData);
            });
        }
    });
</script>