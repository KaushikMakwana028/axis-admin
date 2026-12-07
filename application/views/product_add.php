<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* ==========================================================
       Add Product — page scoped (.ap-page), Poppins only
       Colors come from the theme variables
       (--primary, --primary-light, --primary-dark) with fallbacks.
       ========================================================== */
    .ap-page {
        --ap-primary: var(--primary, #ff6b35);
        --ap-primary-light: var(--primary-light, #fff1ea);
        --ap-primary-dark: var(--primary-dark, #e8501a);
        --ap-ink: #0f172a;
        --ap-text: #334155;
        --ap-muted: #64748b;
        --ap-faint: #94a3b8;
        --ap-line: #e2e8f0;
        --ap-line-soft: #f1f5f9;
        --ap-soft: #f8fafc;
        --ap-peach-line: #ffd4c2;
        --ap-danger: #dc2626;
        --ap-ring: color-mix(in srgb, var(--ap-primary) 16%, transparent);
        --ap-radius: 18px;
        --ap-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px -8px rgba(15, 23, 42, .08);

        font-family: 'Poppins', sans-serif;
        color: var(--ap-text);
        -webkit-font-smoothing: antialiased;
        padding-bottom: 1rem;
    }

    .ap-page *,
    .ap-page *::before,
    .ap-page *::after {
        box-sizing: border-box;
    }

    .ap-page h1,
    .ap-page h2,
    .ap-page h3,
    .ap-page h4,
    .ap-page h5,
    .ap-page h6,
    .ap-page p,
    .ap-page span,
    .ap-page a,
    .ap-page button,
    .ap-page label,
    .ap-page small,
    .ap-page div,
    .ap-page input,
    .ap-page select,
    .ap-page textarea {
        font-family: 'Poppins', sans-serif;
    }

    /* ---------- Page header ---------- */
    .ap-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .ap-header-main {
        min-width: 0;
        flex: 1 1 380px;
    }

    .ap-back {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .35rem .85rem;
        margin-bottom: .75rem;
        font-size: .8rem;
        font-weight: 600;
        color: var(--ap-muted);
        background: #fff;
        border: 1px solid var(--ap-line);
        border-radius: 999px;
        text-decoration: none;
        transition: all .2s ease;
    }

    .ap-back:hover {
        color: var(--ap-primary-dark);
        background: var(--ap-primary-light);
        border-color: var(--ap-peach-line);
    }

    .ap-title {
        margin: 0 0 .35rem;
        font-size: clamp(1.25rem, 1rem + 1.3vw, 1.8rem);
        font-weight: 700;
        line-height: 1.3;
        letter-spacing: -.01em;
        color: var(--ap-ink);
    }

    .ap-subtitle {
        margin: 0;
        font-size: .86rem;
        line-height: 1.6;
        color: var(--ap-muted);
    }

    .ap-header-actions {
        display: flex;
        align-items: center;
        gap: .6rem;
        flex-wrap: wrap;
    }

    /* ---------- Buttons ---------- */
    .ap-btn {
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

    .ap-btn:active {
        transform: translateY(1px);
    }

    .ap-btn:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .ap-btn-primary {
        color: #fff;
        background: linear-gradient(135deg, var(--ap-primary), var(--ap-primary-dark));
        box-shadow: 0 6px 16px -6px var(--ap-primary);
    }

    .ap-btn-primary:hover:not(:disabled) {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 10px 22px -8px var(--ap-primary);
    }

    .ap-btn-light {
        color: var(--ap-text);
        background: #fff;
        border-color: var(--ap-line);
    }

    .ap-btn-light:hover {
        color: var(--ap-ink);
        background: var(--ap-soft);
        border-color: #cbd5e1;
    }

    .ap-btn-outline {
        color: var(--ap-primary-dark);
        background: #fff;
        border-color: var(--ap-peach-line);
    }

    .ap-btn-outline:hover {
        color: #fff;
        background: var(--ap-primary);
        border-color: var(--ap-primary);
    }

    .ap-btn-danger-soft {
        color: var(--ap-danger);
        background: #fff;
        border-color: #fecaca;
    }

    .ap-btn-danger-soft:hover {
        color: #fff;
        background: var(--ap-danger);
        border-color: var(--ap-danger);
    }

    .ap-btn-sm {
        padding: .5rem .95rem;
        font-size: .8rem;
        border-radius: 10px;
    }

    .ap-btn-block {
        width: 100%;
    }

    /* ---------- Cards ---------- */
    .ap-page .ap-card {
        background: #fff;
        border: 1px solid var(--ap-line);
        border-radius: var(--ap-radius);
        box-shadow: var(--ap-shadow);
        padding: clamp(1rem, .6rem + 1.6vw, 1.75rem);
        margin-bottom: 1.5rem;
    }

    .ap-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem 1rem;
        margin-bottom: 1.25rem;
    }

    .ap-card-head>div:first-child {
        min-width: 0;
        flex: 1 1 240px;
    }

    .ap-card-title {
        display: flex;
        align-items: center;
        gap: .65rem;
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: var(--ap-ink);
    }

    .ap-ico {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        font-size: .88rem;
        color: var(--ap-primary-dark);
        background: var(--ap-primary-light);
        border-radius: 10px;
    }

    .ap-card-sub {
        margin: .5rem 0 0;
        font-size: .82rem;
        line-height: 1.6;
        color: var(--ap-muted);
    }

    .ap-tag {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .35rem .8rem;
        font-size: .74rem;
        font-weight: 600;
        color: var(--ap-muted);
        background: var(--ap-soft);
        border: 1px solid var(--ap-line);
        border-radius: 999px;
        white-space: nowrap;
    }

    .ap-tag-active {
        color: #fff;
        background: linear-gradient(135deg, var(--ap-primary), var(--ap-primary-dark));
        border-color: transparent;
    }

    /* ---------- Form fields ---------- */
    .ap-field {
        margin-bottom: 1.15rem;
    }

    .ap-field:last-child {
        margin-bottom: 0;
    }

    .ap-page .form-label {
        display: block;
        margin-bottom: .45rem;
        font-size: .82rem;
        font-weight: 600;
        color: var(--ap-ink);
    }

    .ap-req {
        color: #ef4444;
        margin-left: 2px;
    }

    .ap-page .form-control,
    .ap-page .form-select {
        width: 100%;
        padding: .72rem .95rem;
        font-size: .9rem;
        font-weight: 400;
        line-height: 1.5;
        color: var(--ap-ink);
        background-color: #fff;
        border: 1px solid var(--ap-line);
        border-radius: 12px;
        box-shadow: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .ap-page .form-select {
        padding-right: 2.4rem;
        text-overflow: ellipsis;
    }

    .ap-page .form-control::placeholder {
        color: var(--ap-faint);
        font-weight: 400;
    }

    .ap-page .form-control:hover,
    .ap-page .form-select:hover {
        border-color: #cbd5e1;
    }

    .ap-page .form-control:focus,
    .ap-page .form-select:focus {
        outline: 0;
        border-color: var(--ap-primary);
        box-shadow: 0 0 0 4px var(--ap-ring);
    }

    .ap-page textarea.form-control {
        resize: vertical;
        min-height: 120px;
        line-height: 1.7;
    }

    .ap-hint {
        margin-top: .4rem;
        font-size: .76rem;
        color: var(--ap-faint);
    }

    .ap-input-icon {
        position: relative;
    }

    .ap-input-icon>i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: .9rem;
        color: var(--ap-faint);
        pointer-events: none;
        transition: color .2s ease;
    }

    .ap-input-icon .form-control {
        padding-left: 2.6rem;
    }

    .ap-input-icon:focus-within>i {
        color: var(--ap-primary);
    }

    /* ---------- Image upload ---------- */
    .upload-zone {
        position: relative;
        padding: clamp(1.25rem, 4vw, 2.25rem) 1.1rem;
        text-align: center;
        cursor: pointer;
        background: radial-gradient(circle at 50% 0%, var(--ap-primary-light), transparent 65%), var(--ap-soft);
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .upload-zone:hover,
    .upload-zone:focus-visible,
    .upload-zone.is-dragover {
        outline: 0;
        border-color: var(--ap-primary);
        box-shadow: 0 0 0 4px var(--ap-ring);
    }

    .ap-upload-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin-bottom: .9rem;
        font-size: 1.6rem;
        color: var(--ap-primary-dark);
        background: #fff;
        border: 1px solid var(--ap-peach-line);
        border-radius: 50%;
        box-shadow: 0 8px 20px -10px var(--ap-primary);
    }

    .ap-upload-title {
        margin: 0 0 .3rem;
        font-size: .98rem;
        font-weight: 600;
        color: var(--ap-ink);
    }

    .ap-upload-note {
        margin: 0;
        font-size: .8rem;
        color: var(--ap-muted);
    }

    .preview-image-container {
        display: none;
        position: relative;
        text-align: center;
    }

    .preview-image {
        display: block;
        margin: 0 auto;
        max-width: 100%;
        max-height: 260px;
        object-fit: contain;
        background: #fff;
        border: 1px solid var(--ap-line);
        border-radius: 12px;
        box-shadow: 0 12px 28px -14px rgba(15, 23, 42, .3);
    }

    .preview-image-container .ap-btn {
        margin-top: 1rem;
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
        border: 1px solid var(--ap-peach-line);
        border-radius: 14px;
    }

    .ap-sum-main {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .35rem .6rem;
        font-size: .82rem;
    }

    .ap-sum-main strong {
        color: var(--ap-ink);
        font-weight: 600;
    }

    .ap-sum-chips {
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
        animation: apPulse 1.8s infinite;
    }

    @keyframes apPulse {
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

    /* ---------- File rows ---------- */
    #fileRowsContainer {
        display: grid;
        gap: .85rem;
    }

    #fileRowsContainer:empty::before {
        content: "No files added yet. Tap \201CAdd Another File Type\201D to attach a format.";
        display: block;
        padding: 1.25rem 1rem;
        text-align: center;
        font-size: .82rem;
        line-height: 1.6;
        color: var(--ap-muted);
        background: var(--ap-soft);
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
    }

    .file-attachment-row {
        padding: 1rem 1.1rem 1.1rem;
        background: var(--ap-soft);
        border: 1px solid var(--ap-line);
        border-radius: 14px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .file-attachment-row:hover,
    .file-attachment-row:focus-within {
        background: #fff;
        border-color: var(--ap-peach-line);
        box-shadow: 0 10px 24px -14px rgba(15, 23, 42, .2);
    }

    .ap-row-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: .85rem;
    }

    .ap-row-no {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .02em;
        color: var(--ap-primary-dark);
    }

    .ap-row-no::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--ap-primary);
    }

    .ap-file-grid {
        display: grid;
        grid-template-columns: minmax(0, 5fr) minmax(0, 6fr);
        align-items: start;
        gap: .85rem;
    }

    .ap-file-col {
        min-width: 0;
    }

    .ap-file-grid .form-label {
        margin-bottom: .4rem;
        font-size: .76rem;
    }

    .ap-file-grid .form-control,
    .ap-file-grid .form-select {
        padding: .62rem .85rem;
        font-size: .84rem;
    }

    .ap-page input[type="file"].form-control {
        padding: .4rem .5rem;
    }

    .ap-page input[type="file"]::file-selector-button {
        margin-right: .75rem;
        padding: .42rem .9rem;
        font-family: 'Poppins', sans-serif;
        font-size: .78rem;
        font-weight: 600;
        color: var(--ap-primary-dark);
        background: var(--ap-primary-light);
        border: 1px solid var(--ap-peach-line);
        border-radius: 8px;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .ap-page input[type="file"]::file-selector-button:hover {
        color: #fff;
        background: var(--ap-primary);
    }

    .ap-chip-slot:not(:empty) {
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

    .file-picked-chip .ap-chip-name {
        min-width: 0;
        max-width: 100%;
        overflow-wrap: anywhere;
        font-weight: 600;
    }

    .file-picked-chip .ap-chip-size {
        color: #047857;
        font-weight: 400;
    }

    .file-picked-chip .ap-chip-ext {
        padding: .05rem .5rem;
        font-weight: 700;
        color: var(--ap-ink);
        background: #fff;
        border: 1px solid #a7f3d0;
        border-radius: 6px;
    }

    /* ---------- Publish card ---------- */
    .ap-publish {
        background: linear-gradient(135deg, var(--ap-primary-light), #fff 75%);
        border: 1px solid var(--ap-peach-line);
        border-radius: var(--ap-radius);
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .ap-publish-grid {
        display: grid;
        gap: .6rem;
    }

    .ap-publish-note {
        margin: 0 0 .75rem;
        text-align: center;
        font-size: .8rem;
        color: var(--ap-muted);
    }

    .ap-publish-note i {
        color: var(--ap-primary);
        margin-right: .25rem;
    }

    /* ---------- Mobile sticky action bar ---------- */
    .ap-mobilebar {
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
        stroke: var(--ap-line-soft);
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
        color: var(--ap-ink);
    }

    .ul-percent small {
        font-size: .85rem;
        font-weight: 600;
        color: var(--ap-muted);
        margin-left: 1px;
    }

    .ul-center-icon {
        display: none;
        font-size: 1.9rem;
        color: var(--ap-primary);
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
        color: var(--ap-primary-dark);
        background: var(--ap-primary-light);
        border: 1px solid var(--ap-peach-line);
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
        color: var(--ap-ink);
    }

    .ul-count-pill {
        display: inline-block;
        padding: .1rem .7rem;
        color: var(--ap-primary-dark);
        background: var(--ap-primary-light);
        border: 1px solid var(--ap-peach-line);
        border-radius: 999px;
    }

    .ul-sub {
        margin: 0 0 1rem;
        font-size: .8rem;
        line-height: 1.55;
        color: var(--ap-muted);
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
        color: var(--ap-faint);
    }

    .ul-step::before {
        content: "";
        position: absolute;
        top: 13px;
        left: calc(-50% + 16px);
        right: calc(50% + 16px);
        height: 2px;
        background: var(--ap-line);
    }

    .ul-step:first-child::before {
        display: none;
    }

    .ul-step.is-done::before,
    .ul-step.is-active::before {
        background: var(--ap-primary);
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
        color: var(--ap-faint);
        background: #fff;
        border: 2px solid var(--ap-line);
        border-radius: 50%;
        transition: all .25s ease;
    }

    .ul-step.is-active {
        color: var(--ap-primary-dark);
    }

    .ul-step.is-active .ul-step-dot {
        color: var(--ap-primary-dark);
        border-color: var(--ap-primary);
        box-shadow: 0 0 0 4px var(--ap-ring);
    }

    .ul-step.is-done {
        color: var(--ap-ink);
    }

    .ul-step.is-done .ul-step-dot {
        color: #fff;
        background: var(--ap-primary);
        border-color: var(--ap-primary);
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
        color: var(--ap-muted);
    }

    .ul-bytes #uploadBytesText {
        color: var(--ap-ink);
    }

    .ul-tray {
        max-height: 190px;
        overflow-y: auto;
        display: grid;
        gap: .5rem;
        margin-bottom: 1rem;
        padding: .55rem;
        text-align: left;
        background: var(--ap-soft);
        border: 1px solid var(--ap-line-soft);
        border-radius: 14px;
    }

    .ul-file {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: .65rem;
        padding: .55rem .7rem;
        background: #fff;
        border: 1px solid var(--ap-line-soft);
        border-radius: 10px;
    }

    .ul-file-name {
        margin: 0;
        font-size: .78rem;
        font-weight: 600;
        color: var(--ap-ink);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ul-file-meta {
        margin: .1rem 0 .35rem;
        font-size: .68rem;
        color: var(--ap-muted);
    }

    .ul-file-bar {
        height: 4px;
        overflow: hidden;
        background: var(--ap-line-soft);
        border-radius: 4px;
    }

    .ul-file-bar>span {
        display: block;
        width: 0;
        height: 100%;
        background: linear-gradient(90deg, var(--ap-primary), var(--ap-primary-dark));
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
        color: var(--ap-faint);
    }

    .ul-file.is-done .ul-file-state {
        color: #10b981;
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
        color: var(--ap-text);
        background: var(--ap-soft);
        border: 1px solid var(--ap-line);
        border-radius: 12px;
    }

    .ul-spinner {
        flex: 0 0 auto;
        width: 14px;
        height: 14px;
        border: 2px solid var(--ap-peach-line);
        border-top-color: var(--ap-primary);
        border-radius: 50%;
        animation: ulSpin .7s linear infinite;
    }

    .ul-card[data-state="done"] .ul-spinner {
        display: none;
    }

    /* ---------- Tablet & mobile ---------- */
    @media (max-width: 991.98px) {
        .ap-page {
            padding-bottom: 5.5rem;
        }

        .ap-header-actions {
            display: none;
        }

        .ap-mobilebar {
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
            border-top: 1px solid var(--ap-line);
            box-shadow: 0 -10px 30px -18px rgba(15, 23, 42, .35);
        }

        .ap-mobilebar .ap-btn {
            width: 100%;
            padding: .8rem 1rem;
        }
    }

    @media (max-width: 767.98px) {
        .ap-header {
            align-items: stretch;
            margin-bottom: 1.1rem;
        }

        .ap-page .ap-card,
        .ap-publish {
            margin-bottom: 1.1rem;
        }

        .ap-card-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .ap-card-head .ap-btn {
            width: 100%;
        }

        .ap-file-grid {
            grid-template-columns: 1fr;
        }

        .file-attachment-row {
            padding: .9rem;
        }

        .preview-image {
            max-height: 220px;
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
        .ap-mobilebar {
            grid-template-columns: 1fr;
        }

        .ap-mobilebar .ap-btn-light {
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

<div class="ap-page">

    <!-- Page Header -->
    <div class="ap-header">
        <div class="ap-header-main">
            <a href="<?= base_url('product') ?>" class="ap-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Products
            </a>
            <h3 class="ap-title">Add New Product</h3>
            <p class="ap-subtitle">Create a digital catalog product, upload preview image, and attach downloadable file types.</p>
        </div>
        <div class="ap-header-actions">
            <a href="<?= base_url('product') ?>" class="ap-btn ap-btn-light">Cancel</a>
            <button type="submit" form="addProductForm" class="ap-btn ap-btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Save Product
            </button>
        </div>
    </div>

    <form action="<?= base_url('product/save') ?>" method="POST" enctype="multipart/form-data" autocomplete="off" id="addProductForm">
        <div class="row g-4">
            <!-- Left Column: Media & Primary Details -->
            <div class="col-12 col-lg-8">

                <!-- 1. Product Image Upload -->
                <div class="custom-card ap-card">
                    <div class="ap-card-head">
                        <div>
                            <h5 class="ap-card-title">
                                <span class="ap-ico"><i class="fa-solid fa-image"></i></span>Product Preview Image
                            </h5>
                        </div>
                        <span class="ap-tag">Catalog Thumbnail</span>
                    </div>

                    <div class="upload-zone" id="uploadDropzone" role="button" tabindex="0" aria-label="Upload product image">
                        <div id="uploadPrompt">
                            <span class="ap-upload-badge"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                            <h6 class="ap-upload-title">Tap or drag image here to upload</h6>
                            <p class="ap-upload-note">PNG, JPG, WEBP, or GIF &bull; Max 10MB</p>
                        </div>

                        <div class="preview-image-container" id="previewContainer">
                            <img src="" alt="Preview" class="preview-image" id="previewImage">
                            <div>
                                <button type="button" class="ap-btn ap-btn-sm ap-btn-danger-soft" id="removeImageBtn" onclick="event.stopPropagation(); removeSelectedImage();">
                                    <i class="fa-solid fa-trash"></i> Change Image
                                </button>
                            </div>
                        </div>

                        <input type="file" id="productImageInput" name="image" accept="image/*" class="d-none">
                    </div>
                </div>

                <!-- 2. Basic Information Card -->
                <div class="custom-card ap-card">
                    <div class="ap-card-head">
                        <div>
                            <h5 class="ap-card-title">
                                <span class="ap-ico"><i class="fa-solid fa-info-circle"></i></span>Basic Information
                            </h5>
                        </div>
                    </div>

                    <div class="ap-field">
                        <label for="productName" class="form-label">Product Name <span class="ap-req">*</span></label>
                        <div class="ap-input-icon">
                            <i class="fa-solid fa-tag"></i>
                            <input type="text" class="form-control" id="productName" name="name" placeholder="e.g. Mandala Laser Cutting Wall Art Vector Design" required autofocus>
                        </div>
                    </div>

                    <div class="ap-field">
                        <label for="productDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="productDescription" name="description" rows="4" placeholder="Enter product description, cut thickness, dimensions, machine compatibility..."></textarea>
                    </div>
                </div>

                <!-- 3. Digital Files & Multiple File Types Card -->
                <div class="custom-card ap-card">
                    <div class="ap-card-head">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h5 class="ap-card-title mb-0">
                                    <span class="ap-ico"><i class="fa-solid fa-file-arrow-up"></i></span>Downloadable Digital Files
                                </h5>
                                <span id="digitalFilesCountBadge" class="ap-tag">
                                    <i class="fa-solid fa-paperclip"></i> 0 Files Attached
                                </span>
                            </div>
                            <p class="ap-card-sub">Attach multiple file formats (.cdr, .dxf, .ai, .svg, .zip, etc.) for this product.</p>
                        </div>
                        <button type="button" class="ap-btn ap-btn-sm ap-btn-outline" id="addFileRowBtn">
                            <i class="fa-solid fa-plus"></i> Add Another File Type
                        </button>
                    </div>

                    <!-- Live Files Summary (shown dynamically when files are selected) -->
                    <div id="liveFilesSummaryBar" class="live-files-summary-bar mb-3 d-none align-items-center justify-content-between flex-wrap">
                        <div class="ap-sum-main">
                            <span class="upload-pulse-dot"></span>
                            <strong id="liveSummaryCount">0 Files Selected</strong>
                            <span class="text-muted">&bull; Total payload: <strong id="liveSummarySize">0 KB</strong></span>
                        </div>
                        <div class="ap-sum-chips" id="liveSummaryChips">
                            <!-- Format pills injected via JS -->
                        </div>
                    </div>

                    <div id="fileRowsContainer">
                        <!-- Default Initial File Row -->
                        <div class="file-attachment-row">
                            <div class="ap-row-head">
                                <span class="ap-row-no">File #1</span>
                                <button type="button" class="ap-btn ap-btn-sm ap-btn-danger-soft remove-file-btn" title="Remove this file">
                                    <i class="fa-solid fa-trash"></i> Remove
                                </button>
                            </div>
                            <div class="ap-file-grid">
                                <div class="ap-file-col">
                                    <label class="form-label">File Type <span class="ap-req">*</span></label>
                                    <select class="form-select file-type-select" name="file_types[]" required>
                                        <option value="">-- Choose File Type --</option>
                                        <?php if (!empty($file_types)): ?>
                                            <?php foreach ($file_types as $ft): ?>
                                                <?php $cleanExt = strtolower(ltrim($ft->extension, '.')); ?>
                                                <option value="<?= $ft->id ?>" data-ext="<?= $cleanExt ?>" data-name="<?= html_escape($ft->name) ?>">
                                                    <?= html_escape($ft->extension) ?> - <?= html_escape($ft->name) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="ap-file-col">
                                    <label class="form-label">Digital File <span class="ap-req">*</span></label>
                                    <input type="file" class="form-control digital-file-input" name="files[]" required>
                                </div>
                            </div>
                            <div class="ap-chip-slot"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Taxonomy, Status & Actions -->
            <div class="col-12 col-lg-4">

                <!-- Taxonomy Card -->
                <div class="custom-card ap-card">
                    <div class="ap-card-head">
                        <div>
                            <h5 class="ap-card-title">
                                <span class="ap-ico"><i class="fa-solid fa-folder-tree"></i></span>Catalog Category
                            </h5>
                        </div>
                    </div>

                    <div class="ap-field">
                        <label for="categorySelect" class="form-label">Primary Category</label>
                        <select class="form-select" id="categorySelect" name="category_id">
                            <option value="">-- Select Category --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->id ?>"><?= html_escape($cat->name) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="ap-field">
                        <label for="subcategorySelect" class="form-label">Subcategory</label>
                        <select class="form-select" id="subcategorySelect" name="subcategory_id">
                            <option value="">-- Select Subcategory --</option>
                        </select>
                        <div class="ap-hint">Auto-filtered by category.</div>
                    </div>
                </div>

                <!-- Status & Visibility Card -->
                <div class="custom-card ap-card">
                    <div class="ap-card-head">
                        <div>
                            <h5 class="ap-card-title">
                                <span class="ap-ico"><i class="fa-solid fa-toggle-on"></i></span>Visibility &amp; Status
                            </h5>
                        </div>
                    </div>

                    <div class="ap-field">
                        <label for="productStatus" class="form-label">Status <span class="ap-req">*</span></label>
                        <select class="form-select" id="productStatus" name="status" required>
                            <option value="1" selected>Active (Visible in Catalog)</option>
                            <option value="0">Inactive (Hidden)</option>
                        </select>
                    </div>
                </div>

                <!-- Publish Card -->
                <div class="ap-publish">
                    <p id="publishFilesSummary" class="ap-publish-note d-none">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span id="publishFilesCountText" class="fw-semibold">0 files ready to upload</span>
                    </p>
                    <div class="ap-publish-grid">
                        <button type="submit" class="ap-btn ap-btn-primary ap-btn-block" id="saveProductBtn">
                            <i class="fa-solid fa-floppy-disk"></i> Save &amp; Publish Product
                        </button>
                        <a href="<?= base_url('product') ?>" class="ap-btn ap-btn-light ap-btn-block">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Mobile sticky action bar -->
    <div class="ap-mobilebar">
        <a href="<?= base_url('product') ?>" class="ap-btn ap-btn-light">Cancel</a>
        <button type="submit" form="addProductForm" class="ap-btn ap-btn-primary" data-submit-btn>
            <i class="fa-solid fa-floppy-disk"></i> Save Product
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
                            <stop offset="0" style="stop-color: var(--ap-primary, #ff6b35)"></stop>
                            <stop offset="1" style="stop-color: var(--ap-primary-dark, #e8501a)"></stop>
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
            <h4 class="ul-title">Adding <span id="loaderFileCountBadge" class="ul-count-pill">0 Files</span></h4>
            <p class="ul-sub" id="loaderSubtext">Transferring digital vector files to server...</p>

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
                <span id="loaderStatusText">Uploading digital assets... Please keep this page open.</span>
            </div>
        </div>
    </div>
</div>

<script>
    // Registered File Types Options HTML for Dynamic Repeater Rows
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

    // Helper: gather all currently selected files (product image + digital files)
    function getSelectedFilesInfo() {
        const files = [];

        // Check thumbnail image
        const imgInput = document.getElementById('productImageInput');
        if (imgInput && imgInput.files && imgInput.files[0]) {
            const f = imgInput.files[0];
            const ext = f.name.split('.').pop().toUpperCase();
            files.push({
                name: f.name,
                size: f.size,
                ext: ext,
                type: 'Product Thumbnail',
                isImage: true
            });
        }

        // Check digital files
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
        document.querySelectorAll('.file-attachment-row .ap-row-no').forEach((el, i) => {
            el.textContent = 'File #' + (i + 1);
        });
    }

    // Helper: update live files summary bar & counter badge in real-time
    function updateLiveFilesSummary() {
        const files = getSelectedFilesInfo();
        const count = files.length;
        const totalBytes = files.reduce((acc, f) => acc + f.size, 0);

        // 1. Digital Files Header Badge
        const badge = document.getElementById('digitalFilesCountBadge');
        if (badge) {
            if (count > 0) {
                badge.className = 'ap-tag ap-tag-active';
                badge.innerHTML = `<i class="fa-solid fa-paperclip"></i> ${count} File${count > 1 ? 's' : ''} Attached (${formatBytes(totalBytes)})`;
            } else {
                badge.className = 'ap-tag';
                badge.innerHTML = `<i class="fa-solid fa-paperclip"></i> 0 Files Attached`;
            }
        }

        // 2. Live Summary Bar above rows
        const liveBar = document.getElementById('liveFilesSummaryBar');
        if (liveBar) {
            if (count > 0) {
                liveBar.classList.remove('d-none');
                liveBar.classList.add('d-flex');
                document.getElementById('liveSummaryCount').textContent = `${count} File${count > 1 ? 's' : ''} Ready`;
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
                document.getElementById('publishFilesCountText').textContent = `${count} file${count > 1 ? 's' : ''} ready to upload (${formatBytes(totalBytes)})`;
            } else {
                pubBox.classList.add('d-none');
            }
        }
    }

    // Attach sync, validation, and chip listeners to a file attachment row
    function setupFileRowEvents(row) {
        const select = row.querySelector('.file-type-select');
        const fileInput = row.querySelector('.digital-file-input');
        const chipSlot = row.querySelector('.ap-chip-slot');

        if (!select || !fileInput || !chipSlot) return;

        function updateRowChip(file, ext) {
            if (file) {
                chipSlot.innerHTML = `
                    <div class="file-picked-chip">
                        <i class="fa-solid fa-circle-check text-success"></i>
                        <span class="ap-chip-name">${htmlEscape(file.name)}</span>
                        <span class="ap-chip-size">(${formatBytes(file.size)})</span>
                        <span class="ap-chip-ext">.${htmlEscape(String(ext).toLowerCase())}</span>
                    </div>`;
            } else {
                chipSlot.innerHTML = '';
            }
        }

        // 1. When file type dropdown changes:
        select.addEventListener('change', function() {
            const selectedOpt = this.selectedOptions[0];
            const ext = selectedOpt?.dataset?.ext ? selectedOpt.dataset.ext.toLowerCase() : '';

            if (ext) {
                fileInput.setAttribute('accept', '.' + ext);
            } else {
                fileInput.removeAttribute('accept');
            }

            // If file already chosen, validate it
            if (fileInput.files && fileInput.files[0]) {
                const fileName = fileInput.files[0].name;
                const fileExt = fileName.split('.').pop().toLowerCase();
                if (ext && fileExt !== ext) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Type Mismatch',
                        html: `Selected format is <strong>.${ext}</strong> (${htmlEscape(selectedOpt.dataset.name)}), but your uploaded file is <strong>.${htmlEscape(fileExt)}</strong> ('${htmlEscape(fileName)}').<br><br>Please select a matching <strong>.${ext}</strong> file.`,
                        confirmButtonColor: '#ff6b35'
                    });
                    fileInput.value = '';
                    updateRowChip(null);
                } else {
                    updateRowChip(fileInput.files[0], ext || fileExt);
                }
            }
            updateLiveFilesSummary();
        });

        // 2. When file input changes:
        fileInput.addEventListener('change', function() {
            if (!this.files || !this.files[0]) {
                updateRowChip(null);
                updateLiveFilesSummary();
                return;
            }

            const file = this.files[0];
            const fileName = file.name;
            const fileExt = fileName.split('.').pop().toLowerCase();
            const selectedOpt = select.selectedOptions[0];
            const expectedExt = selectedOpt?.dataset?.ext ? selectedOpt.dataset.ext.toLowerCase() : '';

            if (expectedExt) {
                if (fileExt !== expectedExt) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File Format',
                        html: `You selected <strong>.${expectedExt}</strong> format, but chosen file is '<strong>${htmlEscape(fileName)}</strong>' (.${htmlEscape(fileExt)}).<br><br>Please choose a valid <strong>.${expectedExt}</strong> file.`,
                        confirmButtonColor: '#ff6b35'
                    });
                    this.value = '';
                    updateRowChip(null);
                    updateLiveFilesSummary();
                    return;
                }
                updateRowChip(file, expectedExt);
            } else {
                // Auto-detect format from file extension and auto-select dropdown
                const matchingOption = Array.from(select.options).find(opt => opt.dataset.ext === fileExt);
                if (matchingOption) {
                    select.value = matchingOption.value;
                    this.setAttribute('accept', '.' + fileExt);
                    updateRowChip(file, fileExt);

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2500
                    });
                    Toast.fire({
                        icon: 'info',
                        title: `Auto-selected .${fileExt} format`
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Unsupported File Format',
                        html: `The file extension <strong>.${htmlEscape(fileExt)}</strong> is not among the allowed File Types.`,
                        confirmButtonColor: '#ff6b35'
                    });
                    this.value = '';
                    updateRowChip(null);
                }
            }
            updateLiveFilesSummary();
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
        document.querySelectorAll('#saveProductBtn, [data-submit-btn], .ap-header-actions button[type="submit"]').forEach(b => {
            b.disabled = disabled;
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Setup initial file row
        const initialRow = document.querySelector('.file-attachment-row');
        if (initialRow) {
            setupFileRowEvents(initialRow);
        }
        renumberRows();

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
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        const uploadPrompt = document.getElementById('uploadPrompt');

        if (imageInput) {
            imageInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        previewImage.src = ev.target.result;
                        previewContainer.style.display = 'block';
                        uploadPrompt.style.display = 'none';
                    };
                    reader.readAsDataURL(e.target.files[0]);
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
                if ((e.key === 'Enter' || e.key === ' ') && e.target === dropzone) {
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

        // Add Dynamic File Attachment Row
        const addFileRowBtn = document.getElementById('addFileRowBtn');
        const fileRowsContainer = document.getElementById('fileRowsContainer');

        if (addFileRowBtn && fileRowsContainer) {
            addFileRowBtn.addEventListener('click', function() {
                const newRow = document.createElement('div');
                newRow.className = 'file-attachment-row';
                newRow.innerHTML = `
                    <div class="ap-row-head">
                        <span class="ap-row-no">File</span>
                        <button type="button" class="ap-btn ap-btn-sm ap-btn-danger-soft remove-file-btn" title="Remove this file">
                            <i class="fa-solid fa-trash"></i> Remove
                        </button>
                    </div>
                    <div class="ap-file-grid">
                        <div class="ap-file-col">
                            <label class="form-label">File Type <span class="ap-req">*</span></label>
                            <select class="form-select file-type-select" name="file_types[]" required>
                                ${FILE_TYPES_OPTIONS}
                            </select>
                        </div>
                        <div class="ap-file-col">
                            <label class="form-label">Digital File <span class="ap-req">*</span></label>
                            <input type="file" class="form-control digital-file-input" name="files[]" required>
                        </div>
                    </div>
                    <div class="ap-chip-slot"></div>
                `;
                fileRowsContainer.appendChild(newRow);
                setupFileRowEvents(newRow);
                renumberRows();
                updateLiveFilesSummary();
                newRow.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            });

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

        // Form Submit Handler with Upload Loader & Real Progress
        const addForm = document.getElementById('addProductForm');
        if (addForm) {
            addForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // 1. Validate Extension Mismatches
                const rows = document.querySelectorAll('.file-attachment-row');
                for (let row of rows) {
                    const select = row.querySelector('.file-type-select');
                    const fileInput = row.querySelector('.digital-file-input');
                    if (select && fileInput && fileInput.files && fileInput.files[0]) {
                        const ext = select.selectedOptions[0]?.dataset?.ext?.toLowerCase();
                        const fileExt = fileInput.files[0].name.split('.').pop().toLowerCase();
                        if (ext && fileExt !== ext) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Extension Mismatch',
                                html: `File '<strong>${htmlEscape(fileInput.files[0].name)}</strong>' does not match selected format <strong>.${ext}</strong>. Please upload the matching file.`,
                                confirmButtonColor: '#ff6b35'
                            });
                            return false;
                        }
                    }
                }

                // 2. HTML5 Constraint Validation Check
                if (!addForm.checkValidity()) {
                    addForm.reportValidity();
                    return false;
                }

                // 3. Calculate selected files and sizes
                const files = getSelectedFilesInfo();
                const totalFiles = files.length;
                const totalBytes = files.reduce((acc, f) => acc + f.size, 0);

                // 4. Setup and open upload loader modal
                const fileCountBadge = document.getElementById('loaderFileCountBadge');
                const subtext = document.getElementById('loaderSubtext');
                const bytesText = document.getElementById('uploadBytesText');
                const tray = document.getElementById('loaderFilesList');
                const statusText = document.getElementById('loaderStatusText');

                ULoader.setRing(0);

                if (totalFiles > 0) {
                    ULoader.setPhase('uploading');
                    fileCountBadge.textContent = `${totalFiles} File${totalFiles > 1 ? 's' : ''}`;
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
                    statusText.textContent = 'Connecting & transferring files to server...';
                } else {
                    ULoader.setPhase('saving');
                    fileCountBadge.textContent = 'Product Details';
                    subtext.textContent = 'Saving product catalog record to database...';
                    tray.innerHTML = '';
                    tray.style.display = 'none';
                    bytesText.textContent = 'No files to upload';
                    statusText.textContent = 'Saving product data...';
                }

                // Show modal & prevent navigation
                ULoader.open();
                setSubmitButtonsDisabled(true);

                window.onbeforeunload = function() {
                    return 'Files are currently being uploaded. Are you sure you want to exit?';
                };

                // 5. Submit form using XMLHttpRequest for real-time upload progress
                const xhr = new XMLHttpRequest();
                xhr.open('POST', addForm.action, true);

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
                        // All bytes uploaded to server, now processing
                        bytesText.textContent = `${formatBytes(totalBytes)} / ${formatBytes(totalBytes)}`;
                        ULoader.markAllDone();
                        ULoader.setPhase('processing');
                        statusText.textContent = 'Upload complete! Validating formats and finalizing database entries...';
                    });
                }

                xhr.addEventListener('load', function() {
                    window.onbeforeunload = null;
                    if (xhr.status >= 200 && xhr.status < 400) {
                        ULoader.setPhase('done');
                        statusText.textContent = 'Success! Product created successfully. Redirecting...';

                        setTimeout(function() {
                            window.location.href = xhr.responseURL || '<?= base_url("product") ?>';
                        }, 750);
                    } else {
                        ULoader.close();
                        setSubmitButtonsDisabled(false);
                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: 'An unexpected server error occurred. Please try again.',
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
                        text: 'Upload connection failed. Please check your network and try again.',
                        confirmButtonColor: '#ff6b35'
                    });
                });

                const formData = new FormData(addForm);
                xhr.send(formData);
            });
        }
    });

    function removeSelectedImage() {
        const imageInput = document.getElementById('productImageInput');
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        const uploadPrompt = document.getElementById('uploadPrompt');

        imageInput.value = '';
        previewImage.src = '';
        previewContainer.style.display = 'none';
        uploadPrompt.style.display = 'block';
        updateLiveFilesSummary();
    }
</script>