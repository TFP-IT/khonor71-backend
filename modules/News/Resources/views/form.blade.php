@push('css')
<style>
    /* =====================================================================
       Newsroom Editorial Workspace (.k-news-shell)
       Scoped styles harmonized with Khobor71 admin palette & modern CSS
       ===================================================================== */
    .k-news-shell {
        --k-ink: #0f172a;
        --k-ink-soft: #334155;
        --k-muted: #64748b;
        --k-line: #e2e8f0;
        --k-line-strong: #cbd5e1;
        --k-surface: #ffffff;
        --k-soft: #f8fafc;
        --k-soft-alt: #f1f5f9;
        --k-brand: #188753;
        --k-brand-dark: #146c43;
        --k-brand-soft: #ecfdf5;
        --k-blue: #2563eb;
        --k-blue-soft: #eff6ff;
        --k-amber: #d97706;
        --k-amber-soft: #fffbeb;
        --k-rose: #dc2626;
        --k-rose-soft: #fef2f2;
        --k-focus: #1d4ed8;
        --k-radius: 14px;
        --k-radius-sm: 10px;
        --k-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
        color: var(--k-ink);
        font-family: inherit, 'Hind Siliguri', 'Noto Sans Bengali', 'SolaimanLipi', sans-serif;
    }

    /* Visually hidden utility (keeps accessibility tree & keyboard flow intact) */
    .k-news-shell .visually-hidden:where(:not(:focus-within, :active)) {
        position: absolute !important;
        clip-path: inset(50%) !important;
        overflow: hidden !important;
        width: 1px !important;
        height: 1px !important;
        margin: -1px !important;
        padding: 0 !important;
        border: 0 !important;
        white-space: nowrap !important;
    }

    /* Top Studio Header */
    .k-news-topbar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem 1.5rem;
        background: var(--k-surface);
        border: 1px solid var(--k-line);
        border-radius: var(--k-radius);
        padding: 1.15rem 1.4rem;
        margin-block-end: 1.25rem;
        box-shadow: var(--k-shadow);
    }

    .k-news-topbar-main {
        min-inline-size: 0;
        flex: 1 1 360px;
    }

    .k-news-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.8125rem;
        color: var(--k-muted);
        margin-block-end: 0.35rem;
    }

    .k-back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--k-ink-soft);
        font-weight: 600;
        text-decoration: none;
        padding: 0.15rem 0.45rem;
        margin-inline-start: -0.45rem;
        border-radius: 6px;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .k-back-link:hover {
        background-color: var(--k-soft-alt);
        color: var(--k-brand);
    }

    .k-news-title-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
    }

    .k-news-heading {
        font-size: clamp(1.25rem, 1.05rem + 0.65vw, 1.55rem);
        font-weight: 700;
        color: var(--k-ink);
        margin: 0;
        line-height: 1.25;
        letter-spacing: -0.01em;
    }

    .k-news-subtitle {
        color: var(--k-muted);
        font-size: 0.875rem;
        margin: 0.35rem 0 0;
    }

    .k-edit-meta-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem 0.85rem;
        margin-block-start: 0.45rem;
        font-size: 0.8125rem;
        color: var(--k-muted);
    }

    .k-meta-title {
        color: var(--k-ink-soft);
        font-weight: 600;
        max-inline-size: 62ch;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .k-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: var(--k-soft);
        border: 1px solid var(--k-line);
        border-radius: 999px;
        padding: 0.15rem 0.6rem;
        font-variant-numeric: tabular-nums;
    }

    .k-mode-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        border: 1px solid transparent;
    }

    .k-mode-create {
        background: var(--k-blue-soft);
        color: #1d4ed8;
        border-color: #bfdbfe;
    }

    .k-mode-published {
        background: var(--k-brand-soft);
        color: #15803d;
        border-color: #bbf7d0;
    }

    .k-mode-scheduled {
        background: #ecfeff;
        color: #0e7490;
        border-color: #a5f3fc;
    }

    .k-mode-draft {
        background: var(--k-amber-soft);
        color: #b45309;
        border-color: #fde68a;
    }

    .k-news-topbar-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.55rem;
    }

    .k-news-topbar-actions .btn,
    .k-action-footer .btn {
        min-block-size: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        border-radius: var(--k-radius-sm);
        font-weight: 600;
        font-size: 0.875rem;
        padding-inline: 1rem;
    }

    .k-btn-ghost {
        background: var(--k-soft);
        border: 1px solid var(--k-line-strong);
        color: var(--k-ink-soft);
    }

    .k-btn-ghost:hover {
        background: var(--k-soft-alt);
        color: var(--k-ink);
    }

    .k-btn-primary {
        background: var(--k-brand);
        border-color: var(--k-brand);
        color: #fff;
        box-shadow: 0 2px 6px rgba(24, 135, 83, 0.22);
    }

    .k-btn-primary:hover {
        background: var(--k-brand-dark);
        border-color: var(--k-brand-dark);
    }

    /* Segmented Tabs (Edit Mode) */
    .k-edit-tabs-wrap {
        margin-block-end: 1.1rem;
    }

    .k-segmented-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        background: var(--k-surface);
        border: 1px solid var(--k-line);
        border-radius: 12px;
        padding: 0.3rem;
        box-shadow: var(--k-shadow);
    }

    .k-segmented-tabs .nav-link {
        border: 0;
        border-radius: 9px;
        color: var(--k-muted);
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.5rem 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        min-block-size: 40px;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .k-segmented-tabs .nav-link:hover {
        color: var(--k-ink);
        background: var(--k-soft);
    }

    .k-segmented-tabs .nav-link.active {
        background: var(--k-ink);
        color: #fff;
    }

    .k-tab-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-inline-size: 1.35rem;
        block-size: 1.35rem;
        padding-inline: 0.4rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: rgba(148, 163, 184, 0.25);
        color: inherit;
    }

    /* Two-Column Editorial Grid */
    .k-editor-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
        align-items: start;
    }

    @media (min-width: 1120px) {
        .k-editor-grid {
            grid-template-columns: minmax(0, 1.85fr) minmax(330px, 1fr);
        }

        .k-editor-aside {
            position: sticky;
            inset-block-start: 1rem;
        }
    }

    .k-editor-main,
    .k-editor-aside {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        min-inline-size: 0;
    }

    /* Workspace Cards */
    .k-card {
        background: var(--k-surface);
        border: 1px solid var(--k-line);
        border-radius: var(--k-radius);
        box-shadow: var(--k-shadow);
        overflow: visible;
    }

    .k-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        border-block-end: 1px solid var(--k-line);
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-start-start-radius: var(--k-radius);
        border-start-end-radius: var(--k-radius);
    }

    .k-card-title {
        font-size: 0.98rem;
        font-weight: 700;
        color: var(--k-ink);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .k-card-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 1.9rem;
        block-size: 1.9rem;
        border-radius: 8px;
        background: var(--k-soft-alt);
        color: var(--k-brand);
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .k-card-sub {
        font-size: 0.78rem;
        color: var(--k-muted);
    }

    .k-card-body {
        padding: 1.25rem 1.3rem;
    }

    /* Form Controls & Typography */
    .k-news-shell .form-group {
        margin-block-end: 1.15rem;
    }

    .k-news-shell .form-group:last-child {
        margin-block-end: 0;
    }

    .k-field-header {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.5rem;
        margin-block-end: 0.4rem;
    }

    .k-news-shell .col-form-label,
    .k-news-shell .form-label {
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--k-ink-soft);
        padding: 0;
        margin-block-end: 0.38rem;
        display: inline-block;
    }

    .k-field-header .col-form-label,
    .k-field-header .form-label {
        margin-block-end: 0;
    }

    .k-counter-pill {
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--k-muted);
        background: var(--k-soft-alt);
        border: 1px solid var(--k-line);
        border-radius: 999px;
        padding: 0.1rem 0.55rem;
        font-variant-numeric: tabular-nums;
    }

    .k-counter-pill.is-optimal {
        background: var(--k-brand-soft);
        color: #15803d;
        border-color: #bbf7d0;
    }

    .k-counter-pill.is-warning {
        background: var(--k-amber-soft);
        color: #b45309;
        border-color: #fde68a;
    }

    .k-news-shell .form-control,
    .k-news-shell .form-select {
        border: 1px solid #94a3b8;
        border-radius: var(--k-radius-sm);
        min-block-size: 44px;
        padding: 0.55rem 0.85rem;
        font-size: max(1rem, 0.94rem);
        color: var(--k-ink);
        background-color: var(--k-surface);
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .k-news-shell textarea.form-control {
        min-block-size: 88px;
        resize: vertical;
        line-height: 1.55;
    }

    .k-news-shell .k-headline-input {
        font-size: clamp(1.08rem, 1rem + 0.35vw, 1.28rem);
        font-weight: 700;
        min-block-size: 52px;
        padding-block: 0.7rem;
        line-height: 1.35;
    }

    .k-news-shell .form-control:hover,
    .k-news-shell .form-select:hover {
        border-color: #64748b;
    }

    .k-news-shell .form-control:focus,
    .k-news-shell .form-select:focus {
        border-color: var(--k-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .k-news-shell :is(input, select, textarea, button, a, summary):focus-visible {
        outline: 3px solid var(--k-focus);
        outline-offset: 2px;
    }

    .k-hint {
        display: block;
        color: var(--k-muted);
        font-size: 0.78rem;
        margin-block-end: 0.38rem;
        line-height: 1.4;
    }

    /* Slug Live Preview Bar */
    .k-slug-preview {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-block-start: 0.55rem;
        padding: 0.48rem 0.75rem;
        background: var(--k-soft);
        border: 1px dashed var(--k-line-strong);
        border-radius: 8px;
        font-size: 0.78rem;
    }

    .k-slug-url {
        color: var(--k-ink-soft);
        word-break: break-all;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    .k-slug-url strong {
        color: var(--k-brand);
    }

    .k-slug-edit-btn {
        border: 1px solid var(--k-line-strong);
        background: var(--k-surface);
        color: var(--k-ink-soft);
        border-radius: 6px;
        padding: 0.2rem 0.6rem;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
    }

    .k-slug-edit-btn:hover {
        border-color: var(--k-blue);
        color: var(--k-blue);
    }

    /* Editor Toolbar & AI Writer Button */
    .k-editor-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        margin-block-end: 0.5rem;
    }

    .k-editor-stats {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.78rem;
        color: var(--k-muted);
        font-variant-numeric: tabular-nums;
    }

    .k-ai-trigger {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        min-block-size: 36px;
        padding: 0.35rem 0.9rem;
        border-radius: 999px;
        border: 1px solid #4338ca;
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .k-ai-trigger:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.32);
        color: #ffffff;
    }

    /* Select2 Harmonization */
    .k-news-shell .select2-container {
        inline-size: 100% !important;
    }

    .k-news-shell .select2-container--default .select2-selection--single {
        min-block-size: 44px;
        border: 1px solid #94a3b8;
        border-radius: var(--k-radius-sm);
        display: flex;
        align-items: center;
        padding-inline: 0.4rem;
        background-color: var(--k-surface);
    }

    .k-news-shell .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--k-ink);
        line-height: 1.4;
        padding-inline-start: 0.35rem;
        padding-inline-end: 1.75rem;
    }

    .k-news-shell .select2-container--default.select2-container--focus .select2-selection--single,
    .k-news-shell .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--k-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .k-reporter-flex {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
    }

    .k-reporter-select-wrap {
        flex: 1 1 auto;
        min-inline-size: 0;
    }

    .k-add-reporter-btn {
        min-block-size: 44px;
        min-inline-size: 44px;
        border-radius: var(--k-radius-sm);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Bootstrap Tagsinput Modernization */
    .k-news-shell .bootstrap-tagsinput {
        width: 100%;
        min-block-size: 44px;
        border: 1px solid #94a3b8;
        border-radius: var(--k-radius-sm);
        padding: 0.35rem 0.65rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.35rem;
        box-shadow: none;
        background-color: var(--k-surface);
    }

    .k-news-shell .bootstrap-tagsinput:focus-within {
        border-color: var(--k-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .k-news-shell .bootstrap-tagsinput input {
        min-inline-size: 140px;
        flex: 1 1 120px;
        font-size: 0.9rem;
        color: var(--k-ink);
        padding: 0.2rem 0.25rem;
    }

    .k-news-shell .bootstrap-tagsinput .tag {
        background: #0f172a;
        color: #ffffff;
        border-radius: 999px;
        padding: 0.22rem 0.65rem;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin: 0;
        line-height: 1.3;
    }

    .k-news-shell .bootstrap-tagsinput .tag [data-role="remove"] {
        margin-inline-start: 0.2rem;
        opacity: 0.8;
    }

    .k-news-shell .bootstrap-tagsinput .tag [data-role="remove"]:hover {
        opacity: 1;
        box-shadow: none;
    }

    /* Featured Image Dropzone (16:9 aspect-ratio prevents CLS) */
    .k-media-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
        align-items: start;
    }

    @media (min-width: 768px) {
        .k-media-grid {
            grid-template-columns: minmax(260px, 0.95fr) minmax(0, 1.25fr);
        }
    }

    .k-dropzone {
        position: relative;
        border: 2px dashed var(--k-line-strong);
        border-radius: 12px;
        background: var(--k-soft);
        padding: 0.75rem;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .k-dropzone.is-dragover {
        border-color: var(--k-brand);
        background: var(--k-brand-soft);
    }

    .k-dropzone-stage {
        position: relative;
        aspect-ratio: 16 / 9;
        inline-size: 100%;
        border-radius: 8px;
        overflow: hidden;
        background: #eef2f6;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-block-end: 0.75rem;
    }

    .k-dropzone-stage img {
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        display: block;
    }

    .k-dropzone-empty {
        text-align: center;
        padding: 1rem;
        color: var(--k-muted);
    }

    .k-dropzone-empty i {
        font-size: 2rem;
        color: #94a3b8;
        margin-block-end: 0.45rem;
        display: block;
    }

    .k-dropzone-empty strong {
        display: block;
        color: var(--k-ink-soft);
        font-size: 0.86rem;
    }

    .k-dropzone-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    .k-file-meta {
        font-size: 0.76rem;
        color: var(--k-muted);
        margin-block-start: 0.45rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    /* SEO Disclosure Accordion & Google Snippet Preview */
    .k-disclosure-summary {
        list-style: none;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        cursor: pointer;
        user-select: none;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-radius: var(--k-radius);
        font-weight: 700;
        color: var(--k-ink);
    }

    .k-disclosure[open] > .k-disclosure-summary {
        border-block-end: 1px solid var(--k-line);
        border-end-start-radius: 0;
        border-end-end-radius: 0;
    }

    .k-disclosure-summary-left {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
    }

    .k-disclosure-summary-left::before {
        content: "";
        inline-size: 0.55rem;
        block-size: 0.55rem;
        border-inline-end: 2px solid currentColor;
        border-block-end: 2px solid currentColor;
        transform: rotate(-45deg);
        margin-inline-end: 0.25rem;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    [dir="rtl"] .k-disclosure-summary-left::before {
        transform: rotate(135deg);
    }

    .k-disclosure[open] .k-disclosure-summary-left::before {
        transform: rotate(45deg);
    }

    .k-disclosure::details-content {
        interpolate-size: allow-keywords;
        overflow: clip;
        contain: layout;
    }

    .k-disclosure:not([open])::details-content {
        block-size: 0;
    }

    @media (prefers-reduced-motion: no-preference) {
        .k-disclosure::details-content {
            transition: block-size 0.25s ease-in-out, content-visibility 0.25s ease-in-out;
            transition-behavior: allow-discrete;
        }
    }

    .k-seo-score-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .k-seo-score-pill.score-good { background: var(--k-brand-soft); color: #15803d; border: 1px solid #bbf7d0; }
    .k-seo-score-pill.score-mid  { background: var(--k-amber-soft); color: #b45309; border: 1px solid #fde68a; }
    .k-seo-score-pill.score-low  { background: var(--k-rose-soft); color: #b91c1c; border: 1px solid #fecaca; }

    .k-serp-preview {
        background: var(--k-soft);
        border: 1px solid var(--k-line);
        border-radius: 12px;
        padding: 0.95rem 1.1rem;
        margin-block-end: 1.1rem;
    }

    .k-serp-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--k-muted);
        font-weight: 700;
        margin-block-end: 0.4rem;
    }

    .k-serp-url {
        font-size: 0.78rem;
        color: #15803d;
        margin-block-end: 0.2rem;
        word-break: break-all;
    }

    .k-serp-title {
        font-size: 1.05rem;
        font-weight: 600;
        color: #1a0dab;
        margin-block-end: 0.2rem;
        line-height: 1.3;
    }

    .k-serp-desc {
        font-size: 0.84rem;
        color: #475569;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-clamp: 2;
        overflow: clip;
    }

    .k-seo-checks {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-block-start: 0.75rem;
    }

    .k-seo-check-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.18rem 0.55rem;
        border-radius: 999px;
        background: var(--k-surface);
        border: 1px solid var(--k-line-strong);
        color: var(--k-muted);
    }

    .k-seo-check-chip.is-pass {
        border-color: #86efac;
        background: var(--k-brand-soft);
        color: #15803d;
    }

    /* Fieldsets & Segmented Schedule Toggle */
    .k-fieldset {
        border: 0;
        margin: 0;
        padding: 0;
        min-inline-size: 0;
    }

    .k-fieldset legend {
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--k-ink-soft);
        margin-block-end: 0.45rem;
        float: none;
        width: auto;
        padding: 0;
    }

    .k-segmented-radio {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem;
        background: var(--k-soft-alt);
        padding: 0.3rem;
        border-radius: 10px;
        border: 1px solid var(--k-line);
    }

    .k-segmented-option {
        position: relative;
        margin: 0;
    }

    .k-segmented-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        min-block-size: 40px;
        padding: 0.4rem 0.65rem;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--k-ink-soft);
        cursor: pointer;
        text-align: center;
        border: 1px solid transparent;
        transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }

    .k-segmented-option input:checked + .k-segmented-label {
        background: var(--k-surface);
        color: var(--k-brand);
        border-color: var(--k-line-strong);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }

    .k-segmented-option input:focus-visible + .k-segmented-label {
        outline: 3px solid var(--k-focus);
        outline-offset: 2px;
    }

    /* Live Publication Summary Banner */
    .k-publish-summary {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        padding: 0.7rem 0.85rem;
        border-radius: 10px;
        font-size: 0.82rem;
        line-height: 1.4;
        margin-block-end: 1rem;
        border: 1px solid var(--k-line);
        background: var(--k-soft);
    }

    .k-publish-summary.state-draft {
        background: var(--k-amber-soft);
        border-color: #fde68a;
        color: #92400e;
    }

    .k-publish-summary.state-live {
        background: var(--k-brand-soft);
        border-color: #bbf7d0;
        color: #166534;
    }

    .k-publish-summary.state-scheduled {
        background: #ecfeff;
        border-color: #a5f3fc;
        color: #155e75;
    }

    /* Accessible Switch Controls (native HTML `switch` + progressive fallback) */
    .k-switch-list {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .k-switch-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        padding: 0.62rem 0.8rem;
        border: 1px solid var(--k-line);
        border-radius: 10px;
        background: var(--k-soft);
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .k-switch-item:hover {
        border-color: var(--k-line-strong);
        background: #ffffff;
    }

    .k-switch-item.is-breaking {
        border-color: #fecdd3;
        background: #fff1f2;
    }

    .k-switch-label {
        flex: 1 1 auto;
        cursor: pointer;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.12rem;
    }

    .k-switch-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--k-ink);
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .k-switch-desc {
        font-size: 0.74rem;
        color: var(--k-muted);
        line-height: 1.35;
    }

    .k-switch-input {
        accent-color: var(--k-brand);
        cursor: pointer;
        flex-shrink: 0;
        margin: 0;
        inline-size: 1.25rem;
        block-size: 1.25rem;
    }

    /* Progressive CSS switch visual when browser lacks native HTML switch attribute */
    .k-switch-input.k-switch-polyfilled {
        -webkit-appearance: none;
        appearance: none;
        inline-size: 2.65rem;
        block-size: 1.5rem;
        border-radius: 999px;
        background: #cbd5e1;
        border: 1px solid #94a3b8;
        position: relative;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .k-switch-input.k-switch-polyfilled::before {
        content: "";
        position: absolute;
        inset-block-start: 50%;
        inset-inline-start: 2px;
        inline-size: 1.12rem;
        block-size: 1.12rem;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.25);
        transform: translateY(-50%);
        transition: inset-inline-start 0.2s ease;
    }

    .k-switch-input.k-switch-polyfilled:checked {
        background: var(--k-brand);
        border-color: var(--k-brand-dark);
    }

    .k-switch-input.k-switch-polyfilled:checked::before {
        inset-inline-start: calc(100% - 1.12rem - 2px);
    }

    .k-switch-input.k-switch-polyfilled.is-danger-switch:checked {
        background: #e11d48;
        border-color: #be123c;
    }

    @media (prefers-reduced-motion: reduce) {
        .k-switch-input.k-switch-polyfilled,
        .k-switch-input.k-switch-polyfilled::before,
        .k-disclosure-summary-left::before {
            transition: none;
        }
    }

    /* Validation States (after interaction via :user-invalid + custom.js .is-invalid) */
    .k-news-shell :is(.form-control, .form-select):is(:user-invalid, .is-invalid, .user-invalid-fallback) {
        border-color: var(--k-rose) !important;
        background-color: #fffafa;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important;
    }

    .k-news-shell :is(.form-control, .form-select):is(:user-invalid, .user-invalid-fallback) ~ .invalid-feedback {
        display: block;
    }

    .k-news-shell .select2-container.is-invalid .select2-selection,
    .k-news-shell .is-invalid + .select2-container .select2-selection {
        border-color: var(--k-rose) !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important;
    }

    .k-news-shell .cke.is-invalid,
    .k-news-shell #cke_details_news.is-invalid {
        border: 2px solid var(--k-rose) !important;
        border-radius: 8px;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important;
    }

    .k-news-shell .bootstrap-tagsinput.is-invalid {
        border-color: var(--k-rose) !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important;
    }

    .k-news-shell .invalid-feedback {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--k-rose);
        margin-block-start: 0.3rem;
    }

    .k-news-shell .invalid-feedback.d-block {
        display: block !important;
    }

    .k-news-shell .invalid-feedback:empty {
        display: none !important;
    }

    @keyframes errorPulseHighlight {
        0% { box-shadow: 0 0 0 0.4rem rgba(220, 38, 38, 0.42); }
        50% { box-shadow: 0 0 0 0.6rem rgba(220, 38, 38, 0.18); }
        100% { box-shadow: 0 0 0 0.25rem rgba(220, 38, 38, 0.22); }
    }

    .highlight-error-pulse {
        animation: errorPulseHighlight 0.9s ease-in-out;
    }

    /* AI Prompt Chips */
    .k-ai-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-block-end: 0.65rem;
    }

    .k-ai-chip {
        border: 1px solid var(--k-line-strong);
        background: var(--k-soft);
        color: var(--k-ink-soft);
        border-radius: 999px;
        padding: 0.25rem 0.7rem;
        font-size: 0.76rem;
        font-weight: 600;
        cursor: pointer;
    }

    .k-ai-chip:hover {
        border-color: var(--k-blue);
        color: var(--k-blue);
        background: var(--k-blue-soft);
    }

    /* Bottom Action Footer (especially helpful on mobile/tablet) */
    .k-action-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        background: var(--k-surface);
        border: 1px solid var(--k-line);
        border-radius: var(--k-radius);
        padding: 1rem 1.3rem;
        margin-block-start: 1.25rem;
        box-shadow: var(--k-shadow);
    }

    @media (pointer: coarse) {
        .k-news-shell .form-control,
        .k-news-shell .form-select,
        .k-news-topbar-actions .btn,
        .k-action-footer .btn {
            min-block-size: 48px;
        }
    }
</style>
@endpush

@php
    $isEditMode = isset($newsMst);
    $currentStatus = $isEditMode ? (int) $newsMst->status : 0;
    $isFutureScheduled = $isEditMode && $newsMst->publish_date && $newsMst->publish_date->isFuture();
    $defaultPublishType = old('publish_type', $isFutureScheduled ? 'schedule' : 'immediate');
    $defaultDraftChecked = old('status_confirmed', $isEditMode ? ($currentStatus === 0 ? 1 : 0) : 1) == 1;

    $currentCategoryId = old('other_page', $newsMst->category_id ?? null);
    $isSaradesh = false;
    if (isset($categories)) {
        foreach ($categories as $cat) {
            if ($cat->id == $currentCategoryId) {
                $isSaradesh = (trim($cat->category_name) === 'সারাদেশ');
                break;
            }
        }
    }
    if (!$isSaradesh && $isEditMode && ($newsMst->division_id || $newsMst->district_id)) {
        $isSaradesh = true;
    }

    $existingTags = old('post_tag', ($isEditMode && $newsMst->postTags) ? implode(',', $newsMst->postTags->pluck('tag')->toArray()) : null);
    $existingMetaKeywords = old('meta_keyword', $newsMst->postSeoOnpage->meta_keyword ?? null);
    $existingMetaDescription = old('meta_description', $newsMst->postSeoOnpage->meta_description ?? null);
    $existingCaption = old('caption', old('image_title', $newsMst->image_title ?? null));
    $existingImageUrl = ($isEditMode && $newsMst->photoLibrary) ? ($newsMst->photoLibrary->image_base_url ?? null) : null;
@endphp

<input type="hidden" value="0" name="confirm_dynamic_static" id="confirm_dynamic_static">
<input type="hidden" name="ref_date" id="ref_date" value="{{ date('Y-m-d', time() + 6 * 60 * 60) }}">

{{-- Centralized polite live region for accessible validation & status announcements --}}
<div id="k-form-announcer" class="visually-hidden" aria-live="polite"></div>

<div class="k-editor-grid">
    {{-- ================================================================ --}}
    {{-- LEFT / MAIN WRITING CANVAS                                       --}}
    {{-- ================================================================ --}}
    <div class="k-editor-main">

        {{-- 1. Story Content Card --}}
        <section class="k-card" aria-labelledby="section-story-heading">
            <div class="k-card-head">
                <h2 id="section-story-heading" class="k-card-title">
                    <span class="k-card-icon" aria-hidden="true"><i class="fas fa-newspaper"></i></span>
                    <span>Story Content</span>
                </h2>
                <span class="k-card-sub">Headline, optional kicker, and full article body</span>
            </div>

            <div class="k-card-body">
                {{-- Short Head (Optional Kicker) --}}
                <div class="form-group">
                    <div class="k-field-header">
                        <label for="short_head" class="col-form-label">{{ localize_uc('short_head') }}</label>
                        <span class="k-counter-pill" id="short_head_counter" aria-live="off">0 chars</span>
                    </div>
                    <input type="text"
                           name="short_head"
                           id="short_head"
                           class="form-control @error('short_head') is-invalid @enderror"
                           placeholder="{{ localize_uc('enter_short_head') }}"
                           data-error="short_head_error"
                           value="{{ old('short_head', $newsMst->stitle ?? null) }}">
                    <div id="short_head_error" class="invalid-feedback error">@error('short_head'){{ $message }}@enderror</div>
                </div>

                {{-- Headline --}}
                <div class="form-group">
                    <div class="k-field-header">
                        <label for="head_line" class="col-form-label">
                            {{ localize_uc('head_line') }} <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <span class="k-counter-pill" id="head_line_counter" aria-live="off">0 / 70 ideal</span>
                    </div>
                    <span id="head_line_hint" class="k-hint">Clear, engaging headline (30–70 characters recommended for search & social cards).</span>
                    <input type="text"
                           name="head_line"
                           id="head_line"
                           class="form-control k-headline-input @error('head_line') is-invalid @enderror"
                           placeholder="{{ localize_uc('enter_head_line') }}"
                           aria-describedby="head_line_hint"
                           data-error="head_line_error"
                           value="{{ old('head_line', $newsMst->title ?? null) }}"
                           required>
                    <div id="head_line_error" class="invalid-feedback error">@error('head_line'){{ $message }}@enderror</div>

                    {{-- Live URL Slug Preview --}}
                    <div class="k-slug-preview">
                        <div class="k-slug-url">
                            <i class="fas fa-link text-muted me-1" aria-hidden="true"></i>
                            <span>{{ rtrim(url('/'), '/') }}/</span><strong id="live_slug_preview">{{ old('custom_url', $newsMst->encode_title ?? 'article-url-slug') }}</strong>
                        </div>
                        <button type="button" class="k-slug-edit-btn" id="jump_to_slug_btn">
                            <i class="fas fa-pen me-1" aria-hidden="true"></i>Customize URL
                        </button>
                    </div>
                </div>

                {{-- Article Body (CKEditor + AI Writer) --}}
                <div class="form-group">
                    <div class="k-editor-toolbar">
                        <label for="details_news" class="col-form-label m-0">
                            {{ localize_uc('details') }} <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="k-editor-stats" id="body_word_stats" aria-live="off">
                                <span class="k-counter-pill" id="body_word_count">0 words</span>
                                <span class="k-counter-pill" id="body_read_time">0 min read</span>
                            </div>
                            <button type="button" class="k-ai-trigger" data-bs-toggle="modal" data-bs-target="#aiWriterModal">
                                <i class="fas fa-magic" aria-hidden="true"></i>
                                <span>✨ {{ localize_uc('AI Writer') }}</span>
                            </button>
                        </div>
                    </div>

                    <textarea name="details_news"
                              id="details_news"
                              class="form-control @error('details_news') is-invalid @enderror"
                              placeholder="{{ localize_uc('enter_details_news') }}"
                              data-error="details_news_error"
                              rows="12"
                              cols="80"
                              required>{{ old('details_news', $newsMst->news ?? null) }}</textarea>
                    <div id="details_news_error" class="invalid-feedback error">@error('details_news'){{ $message }}@enderror</div>
                </div>
            </div>
        </section>

        {{-- 2. Featured Image & Media Card --}}
        <section class="k-card" aria-labelledby="section-media-heading">
            <div class="k-card-head">
                <h2 id="section-media-heading" class="k-card-title">
                    <span class="k-card-icon" aria-hidden="true"><i class="fas fa-photo-video"></i></span>
                    <span>Featured {{ localize_uc('image') }} &amp; Media</span>
                </h2>
                <span class="k-card-sub">1200 × 675 WebP auto-optimized · Max 5 MB</span>
            </div>

            <div class="k-card-body">
                <div class="k-media-grid">
                    {{-- Left: 16:9 Dropzone --}}
                    <div class="form-group mb-0">
                        <label class="col-form-label" for="image_file">{{ localize('image') }}</label>
                        <span id="image_file_hint" class="k-hint">Drag &amp; drop or choose an image (JPG, PNG, WebP, GIF, BMP · 16:9 recommended).</span>

                        <div class="k-dropzone" id="image_dropzone">
                            <div class="k-dropzone-stage" id="photo-library-preview">
                                @if ($existingImageUrl)
                                    <img src="{{ $existingImageUrl }}"
                                         alt="{{ $newsMst->photoLibrary->title ?? $newsMst->title ?? 'Featured article image' }}" />
                                @else
                                    <div class="k-dropzone-empty">
                                        <i class="fas fa-cloud-upload-alt" aria-hidden="true"></i>
                                        <strong>Drop cover image here</strong>
                                        <span class="small">Resized to 1200 × 675 WebP without cropping</span>
                                    </div>
                                @endif
                            </div>

                            <input type="file"
                                   name="image_file"
                                   id="image_file"
                                   class="form-control @error('image_file') is-invalid @enderror"
                                   aria-describedby="image_file_hint"
                                   data-error="image_file_error"
                                   accept="image/jpeg,image/png,image/webp,image/gif,image/bmp" />

                            <div class="k-file-meta">
                                <span id="selected_image_info">
                                    {{ $existingImageUrl ? 'Current featured image loaded' : 'No file selected' }}
                                </span>
                                <button type="button"
                                        class="btn btn-sm btn-link text-danger p-0 text-decoration-none d-none"
                                        id="clear_selected_image_btn">
                                    <i class="fas fa-times me-1" aria-hidden="true"></i>Revert selection
                                </button>
                            </div>
                        </div>

                        <div id="image_file_error" class="invalid-feedback error">@error('image_file'){{ $message }}@enderror</div>
                    </div>

                    {{-- Right: Image Metadata + Video URL --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="caption" class="col-form-label">{{ localize_uc('caption') }}</label>
                                <span id="caption_hint" class="k-hint">Visible image caption / ছবির ক্যাপশন</span>
                                <input type="text"
                                       id="caption"
                                       name="caption"
                                       class="form-control @error('caption') is-invalid @enderror"
                                       placeholder="{{ localize_uc('enter_caption') }}"
                                       aria-describedby="caption_hint"
                                       data-error="caption_error"
                                       value="{{ $existingCaption }}">
                                <div id="caption_error" class="invalid-feedback error">@error('caption'){{ $message }}@enderror</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="reference" class="col-form-label">{{ localize_uc('reference') }}</label>
                                <span id="reference_hint" class="k-hint">Photo credit / source / ছবির সৌজন্য</span>
                                <input type="text"
                                       id="reference"
                                       name="reference"
                                       class="form-control @error('reference') is-invalid @enderror"
                                       placeholder="{{ localize_uc('enter_reference') }}"
                                       aria-describedby="reference_hint"
                                       data-error="reference_error"
                                       value="{{ old('reference', $newsMst->reference ?? null) }}">
                                <div id="reference_error" class="invalid-feedback error">@error('reference'){{ $message }}@enderror</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="image_alt" class="col-form-label">{{ localize_uc('image_alt') }}</label>
                                <span id="image_alt_hint" class="k-hint">Alt text for screen readers &amp; SEO</span>
                                <input type="text"
                                       id="image_alt"
                                       name="image_alt"
                                       class="form-control @error('image_alt') is-invalid @enderror"
                                       placeholder="{{ localize_uc('enter_image_alt') }}"
                                       aria-describedby="image_alt_hint"
                                       data-error="image_alt_error"
                                       value="{{ old('image_alt', $newsMst->image_alt ?? null) }}">
                                <div id="image_alt_error" class="invalid-feedback error">@error('image_alt'){{ $message }}@enderror</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <div class="k-field-header">
                                    <label for="image_title" class="col-form-label">{{ localize_uc('image_title') }}</label>
                                    <span class="k-counter-pill" id="image_title_sync_badge">Auto-sync</span>
                                </div>
                                <span id="image_title_hint" class="k-hint">Tooltip title / ইমেজ টাইটেল</span>
                                <input type="text"
                                       id="image_title"
                                       name="image_title"
                                       class="form-control @error('image_title') is-invalid @enderror"
                                       placeholder="{{ localize_uc('enter_image_title') }}"
                                       aria-describedby="image_title_hint"
                                       data-error="image_title_error"
                                       value="{{ old('image_title', old('caption', $newsMst->image_title ?? null)) }}">
                                <div id="image_title_error" class="invalid-feedback error">@error('image_title'){{ $message }}@enderror</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label for="videos" class="col-form-label">
                                    <i class="fab fa-youtube text-danger me-1" aria-hidden="true"></i>{{ localize_uc('video_url') }}
                                </label>
                                <span id="videos_hint" class="k-hint">Optional YouTube or Vimeo link to embed alongside the story.</span>
                                <input type="url"
                                       id="videos"
                                       name="videos"
                                       class="form-control @error('videos') is-invalid @enderror"
                                       placeholder="https://www.youtube.com/watch?v=..."
                                       autocomplete="off"
                                       autocorrect="off"
                                       autocapitalize="none"
                                       spellcheck="false"
                                       aria-describedby="videos_hint"
                                       data-error="videos_error"
                                       value="{{ old('videos', $newsMst->videos ?? null) }}">
                                <div id="videos_error" class="invalid-feedback error">@error('videos'){{ $message }}@enderror</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. SEO & Search Discovery (Native Accessible Disclosure) --}}
        <details class="k-card k-disclosure" id="seo-disclosure" open>
            <summary class="k-disclosure-summary">
                <span class="k-disclosure-summary-left">
                    <i class="fas fa-search text-primary" aria-hidden="true"></i>
                    <span>Search Engine Optimization (SEO) &amp; Tags</span>
                </span>
                <span class="k-seo-score-pill score-low" id="seo_score_badge">
                    <i class="fas fa-chart-line" aria-hidden="true"></i>
                    <span id="seo_score_text">SEO Score: 0/100</span>
                </span>
            </summary>

            <div class="k-card-body">
                {{-- Live Google Search Snippet Preview --}}
                <div class="k-serp-preview" aria-label="Search engine result preview">
                    <div class="k-serp-label">Google Search Preview</div>
                    <div class="k-serp-url" id="serp_url_preview">{{ rtrim(url('/'), '/') }}/article-url-slug</div>
                    <div class="k-serp-title" id="serp_title_preview">{{ old('seo_title', $newsMst->seo_title ?? old('head_line', $newsMst->title ?? 'Your news headline appears here')) }}</div>
                    <div class="k-serp-desc" id="serp_desc_preview">{{ $existingMetaDescription ?: 'Write a compelling meta description (120–160 characters) to improve click-through rate from search results.' }}</div>

                    <div class="k-seo-checks" id="seo_checklist">
                        <span class="k-seo-check-chip" data-check="seo_title"><i class="far fa-circle" aria-hidden="true"></i> SEO Title (30–60)</span>
                        <span class="k-seo-check-chip" data-check="meta_desc"><i class="far fa-circle" aria-hidden="true"></i> Meta Desc (120–160)</span>
                        <span class="k-seo-check-chip" data-check="keywords"><i class="far fa-circle" aria-hidden="true"></i> Keywords</span>
                        <span class="k-seo-check-chip" data-check="image_alt"><i class="far fa-circle" aria-hidden="true"></i> Image &amp; Alt</span>
                        <span class="k-seo-check-chip" data-check="words"><i class="far fa-circle" aria-hidden="true"></i> 300+ Words</span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label for="custom_url" class="col-form-label">{{ localize_uc('custom_url') }}</label>
                            <span id="custom_url_hint" class="k-hint">
                                Auto-generated from headline if blank. Avoid special characters (<code>.,@$</code>).
                            </span>
                            <input type="text"
                                   id="custom_url"
                                   name="custom_url"
                                   class="form-control @error('custom_url') is-invalid @enderror"
                                   placeholder="{{ localize_lower('example') }}-{{ localize_lower('url') }}"
                                   autocomplete="off"
                                   autocorrect="off"
                                   autocapitalize="none"
                                   spellcheck="false"
                                   aria-describedby="custom_url_hint"
                                   data-error="custom_url_error"
                                   value="{{ old('custom_url', $newsMst->encode_title ?? null) }}">
                            <div id="custom_url_warn" class="text-warning small mt-1 d-none">
                                <i class="fas fa-exclamation-triangle me-1" aria-hidden="true"></i>
                                {{ localize('special_character') }} (e.g .,@$) {{ localize_lower('not_allowed_in_this_field') }}
                            </div>
                            <div id="custom_url_error" class="invalid-feedback error">@error('custom_url'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <div class="k-field-header">
                                <label for="seo_title" class="col-form-label">{{ localize_uc('seo_title') }}</label>
                                <span class="k-counter-pill" id="seo_title_counter" aria-live="off">0 / 60</span>
                            </div>
                            <span id="seo_title_hint" class="k-hint">Ideal length: 30–60 characters for search snippets.</span>
                            <input type="text"
                                   id="seo_title"
                                   name="seo_title"
                                   class="form-control @error('seo_title') is-invalid @enderror"
                                   placeholder="{{ localize_uc('enter_seo_title') }}"
                                   aria-describedby="seo_title_hint"
                                   data-error="seo_title_error"
                                   value="{{ old('seo_title', $newsMst->seo_title ?? null) }}">
                            <div id="seo_title_error" class="invalid-feedback error">@error('seo_title'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group mb-0">
                            <div class="k-field-header">
                                <label for="meta_description" class="col-form-label">{{ localize_uc('meta_description') }}</label>
                                <span class="k-counter-pill" id="meta_desc_counter" aria-live="off">0 / 160</span>
                            </div>
                            <span id="meta_description_hint" class="k-hint">Concise summary shown in Google search results (120–160 chars ideal).</span>
                            <textarea name="meta_description"
                                      id="meta_description"
                                      class="form-control @error('meta_description') is-invalid @enderror"
                                      placeholder="{{ localize_uc('enter_meta_description') }}"
                                      aria-describedby="meta_description_hint"
                                      data-error="meta_description_error"
                                      rows="3">{{ $existingMetaDescription }}</textarea>
                            <div id="meta_description_error" class="invalid-feedback error">@error('meta_description'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label for="post_tag" class="col-form-label">{{ localize('post_tag') }}</label>
                            <span id="post_tag_hint" class="k-hint">Press Enter or comma after each tag.</span>
                            <input type="text"
                                   id="post_tag"
                                   name="post_tag"
                                   class="form-control @error('post_tag') is-invalid @enderror"
                                   value="{{ $existingTags }}"
                                   placeholder="{{ localize_uc('tag1') }},{{ localize_uc('tag2') }}"
                                   aria-describedby="post_tag_hint"
                                   data-error="post_tag_error"
                                   data-role="tagsinput">
                            <div id="post_tag_error" class="invalid-feedback error">@error('post_tag'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label for="meta_keyword" class="col-form-label">{{ localize('meta_keyword') }}</label>
                            <span id="meta_keyword_hint" class="k-hint">Press Enter or comma after each keyword.</span>
                            <input type="text"
                                   id="meta_keyword"
                                   name="meta_keyword"
                                   class="form-control @error('meta_keyword') is-invalid @enderror"
                                   value="{{ $existingMetaKeywords }}"
                                   placeholder="{{ localize_uc('keyword1') }},{{ localize_uc('keyword2') }}"
                                   aria-describedby="meta_keyword_hint"
                                   data-error="meta_keyword_error"
                                   data-role="tagsinput">
                            <div id="meta_keyword_error" class="invalid-feedback error">@error('meta_keyword'){{ $message }}@enderror</div>
                        </div>
                    </div>
                </div>
            </div>
        </details>

    </div>

    {{-- ================================================================ --}}
    {{-- RIGHT / STICKY EDITORIAL INSPECTOR SIDEBAR                     --}}
    {{-- ================================================================ --}}
    <aside class="k-editor-aside" aria-label="Publishing and taxonomy settings">

        {{-- 1. Publish & Schedule Card --}}
        <section class="k-card" aria-labelledby="section-publish-heading">
            <div class="k-card-head">
                <h2 id="section-publish-heading" class="k-card-title">
                    <span class="k-card-icon" aria-hidden="true"><i class="fas fa-paper-plane"></i></span>
                    <span>Publishing &amp; Schedule</span>
                </h2>
            </div>

            <div class="k-card-body">
                {{-- Live Publication Outcome Banner --}}
                <div class="k-publish-summary state-draft" id="live_publish_summary">
                    <i class="fas fa-info-circle mt-1" aria-hidden="true"></i>
                    <div id="live_publish_summary_text">
                        Ready to configure publication mode.
                    </div>
                </div>

                {{-- Publication Mode Radios --}}
                <div class="form-group">
                    <fieldset class="k-fieldset">
                        <legend>
                            {{ localize_uc('publication_schedule') ?: 'Publication Schedule' }}
                            <span class="text-danger" aria-hidden="true">*</span>
                        </legend>

                        <div class="k-segmented-radio">
                            <div class="k-segmented-option">
                                <input type="radio"
                                       name="publish_type"
                                       id="publish_type_immediate"
                                       value="immediate"
                                       class="visually-hidden"
                                       @checked($defaultPublishType === 'immediate')>
                                <label for="publish_type_immediate" class="k-segmented-label" id="btn_publish_immediate">
                                    <i class="fas fa-bolt" aria-hidden="true"></i>
                                    <span>{{ localize('publish_immediately') ?: 'Immediate' }}</span>
                                </label>
                            </div>

                            <div class="k-segmented-option">
                                <input type="radio"
                                       name="publish_type"
                                       id="publish_type_schedule"
                                       value="schedule"
                                       class="visually-hidden"
                                       @checked($defaultPublishType === 'schedule')>
                                <label for="publish_type_schedule" class="k-segmented-label" id="btn_publish_schedule">
                                    <i class="fas fa-clock" aria-hidden="true"></i>
                                    <span>{{ localize('schedule_publication') ?: 'Schedule' }}</span>
                                </label>
                            </div>
                        </div>
                    </fieldset>
                </div>

                {{-- Scheduled Post Banner (Edit Mode) --}}
                @if ($isFutureScheduled)
                    <div class="alert alert-info d-flex align-items-center justify-content-between gap-2 py-2 px-3 mb-3" id="scheduled_banner" role="status">
                        <div class="small">
                            <i class="fas fa-clock me-1" aria-hidden="true"></i>
                            <strong>{{ localize('scheduled') ?: 'Scheduled' }}:</strong>
                            {{ $newsMst->publish_date->format('d M Y, h:i A') }}
                        </div>
                        <button type="button" class="btn btn-sm btn-success flex-shrink-0" id="btn_publish_now">
                            <i class="fas fa-bolt me-1" aria-hidden="true"></i>{{ localize('publish_now') ?: 'Publish Now' }}
                        </button>
                    </div>
                @endif

                {{-- Schedule Date & Time Fields --}}
                <div class="row g-2 mb-3" id="schedule_fields" style="{{ $defaultPublishType === 'schedule' ? '' : 'display:none;' }}">
                    <div class="col-sm-6">
                        <div class="form-group mb-0">
                            <label for="publish_date" class="form-label small">
                                {{ localize('publication_date') ?: 'Publication Date' }}
                                <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input type="date"
                                   name="publish_date"
                                   id="publish_date"
                                   class="form-control @error('publish_date') is-invalid @enderror"
                                   data-error="publish_date_error"
                                   value="{{ old('publish_date', ($isEditMode && $newsMst->publish_date) ? $newsMst->publish_date->format('Y-m-d') : date('Y-m-d')) }}"
                                   required>
                            <div id="publish_date_error" class="invalid-feedback error">@error('publish_date'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group mb-0">
                            <label for="publish_time" class="form-label small">
                                {{ localize('publication_time') ?: 'Publication Time' }}
                            </label>
                            <input type="time"
                                   name="publish_time"
                                   id="publish_time"
                                   class="form-control @error('publish_time') is-invalid @enderror"
                                   data-error="publish_time_error"
                                   value="{{ old('publish_time', ($isEditMode && $newsMst->publish_date) ? $newsMst->publish_date->format('H:i') : date('H:i')) }}">
                            <div id="publish_time_error" class="invalid-feedback error">@error('publish_time'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-12 mt-2" id="schedule_preview" style="display:none;">
                        <span class="badge bg-info bg-opacity-10 text-info border border-info px-2 py-2 w-100 text-start">
                            <i class="fas fa-calendar-check me-1" aria-hidden="true"></i>
                            <span id="schedule_preview_text"></span>
                        </span>
                    </div>
                </div>

                {{-- Draft / Unpublished Switch (preserves status_confirmed backend logic) --}}
                <div class="form-group">
                    <div class="k-switch-item">
                        <label for="status_confirmed" class="k-switch-label">
                            <span class="k-switch-title">Save as Draft (Unpublished)</span>
                            <span class="k-switch-desc">
                                @if (($auth_user->post_ap_status ?? 0) != 0)
                                    Your account requires editor approval before going live.
                                @else
                                    On = keep hidden as draft. Off = publish live (or on schedule).
                                @endif
                            </span>
                        </label>
                        <input type="checkbox"
                               switch
                               name="status_confirmed"
                               id="status_confirmed"
                               value="1"
                               class="k-switch-input"
                               @checked($defaultDraftChecked) />
                    </div>
                </div>

                {{-- Primary Submit Bar in Sticky Sidebar --}}
                <div class="d-flex gap-2 pt-2 border-top">
                    <button type="reset" class="btn btn-outline-danger k-btn-reset" title="{{ localize('reset') }}">
                        <i class="fas fa-undo-alt" aria-hidden="true"></i>
                        <span class="visually-hidden">{{ localize('reset') }}</span>
                    </button>
                    <button type="submit" class="btn btn-success k-btn-primary flex-grow-1 actionBtn" value="{{ $isEditMode ? 'update' : 'save' }}">
                        <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-check-circle' }} me-1" aria-hidden="true"></i>
                        <span>{{ $isEditMode ? localize('update') : localize('save') }}</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- 2. Category, Location & Placement Card --}}
        <section class="k-card" aria-labelledby="section-taxonomy-heading">
            <div class="k-card-head">
                <h2 id="section-taxonomy-heading" class="k-card-title">
                    <span class="k-card-icon" aria-hidden="true"><i class="fas fa-sitemap"></i></span>
                    <span>Category &amp; Placement</span>
                </h2>
            </div>

            <div class="k-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="form-group mb-0">
                            <label for="language_id" class="col-form-label">
                                {{ localize_uc('language') }} <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <select name="language_id"
                                    id="language_id"
                                    class="form-control select-basic-single @error('language_id') is-invalid @enderror"
                                    data-error="language_id_error"
                                    required>
                                @foreach ($languages as $language)
                                    <option value="{{ $language->id }}" @selected(old('language_id', $newsMst->language_id ?? get_language_id()) == $language->id)>
                                        {{ $language->langname }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="language_id_error" class="invalid-feedback error d-block">@error('language_id'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group mb-0">
                            <label for="other_page" class="col-form-label">
                                {{ localize_uc('category') }} <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <select name="other_page"
                                    id="other_page"
                                    class="form-control select-basic-single @error('other_page') is-invalid @enderror"
                                    data-placeholder="{{ localize_uc('select_category') }}"
                                    data-error="other_page_error"
                                    required>
                                <option value=""></option>
                                @if (isset($categories))
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('other_page', $newsMst->category_id ?? null) == $category->id)>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <div id="other_page_error" class="invalid-feedback error d-block">@error('other_page'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group mb-0">
                            <label for="sub_category_id" class="col-form-label">{{ localize_uc('sub_category') }}</label>
                            <select name="sub_category_id"
                                    id="sub_category_id"
                                    class="form-control select-basic-single @error('sub_category_id') is-invalid @enderror"
                                    data-placeholder="{{ localize_uc('select_sub_category') }}"
                                    data-error="sub_category_id_error">
                                <option value=""></option>
                                @if (isset($subCategories))
                                    @foreach ($subCategories as $subCategory)
                                        <option value="{{ $subCategory->id }}" @selected(old('sub_category_id', $newsMst->sub_category_id ?? null) == $subCategory->id)>
                                            {{ $subCategory->category_name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <div id="sub_category_id_error" class="invalid-feedback error d-block">@error('sub_category_id'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    {{-- Conditional Saradesh Division & District Fields --}}
                    <div class="col-12" id="location_fields_row" style="{{ $isSaradesh ? '' : 'display: none;' }}">
                        <fieldset class="k-fieldset p-3 rounded border bg-light">
                            <legend class="mb-2 text-primary">
                                <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i>সারাদেশ Location
                            </legend>
                            <div class="row g-2">
                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label for="division_id" class="col-form-label">{{ localize_uc('division') }} (বিভাগ)</label>
                                        <select name="division_id"
                                                id="division_id"
                                                class="form-control select-basic-single @error('division_id') is-invalid @enderror"
                                                data-allow-clear="true"
                                                data-placeholder="{{ localize_uc('select_division') }}"
                                                data-error="division_id_error">
                                            <option value=""></option>
                                            @if (isset($divisions))
                                                @foreach ($divisions as $division)
                                                    <option value="{{ $division->id }}" @selected(old('division_id', $newsMst->division_id ?? null) == $division->id)>
                                                        {{ $division->bn_name }} ({{ $division->name }})
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <div id="division_id_error" class="invalid-feedback error d-block">@error('division_id'){{ $message }}@enderror</div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label for="district_id" class="col-form-label">{{ localize_uc('district') }} (জেলা)</label>
                                        <select name="district_id"
                                                id="district_id"
                                                class="form-control select-basic-single @error('district_id') is-invalid @enderror"
                                                data-allow-clear="true"
                                                data-placeholder="{{ localize_uc('select_district') }}"
                                                data-error="district_id_error">
                                            <option value=""></option>
                                            @if (isset($districts))
                                                @foreach ($districts as $district)
                                                    <option value="{{ $district->id }}" @selected(old('district_id', $newsMst->district_id ?? null) == $district->id)>
                                                        {{ $district->bn_name }} ({{ $district->name }})
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <div id="district_id_error" class="invalid-feedback error d-block">@error('district_id'){{ $message }}@enderror</div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group mb-0">
                            <label for="home_page" class="col-form-label">{{ localize_uc('home_position') }}</label>
                            <select name="home_page"
                                    id="home_page"
                                    class="form-control select-basic-single @error('home_page') is-invalid @enderror"
                                    data-allow-clear="true"
                                    data-placeholder="{{ localize_uc('select_home_page') }}"
                                    data-error="home_page_error">
                                <option value=""></option>
                                @foreach ($homeSliderPositions as $homeSliderPosition)
                                    <option value="{{ $homeSliderPosition }}" @selected(old('home_page', $newsMst->homeNewsPosition->position ?? null) == $homeSliderPosition)>
                                        {{ $homeSliderPosition }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="home_page_error" class="invalid-feedback error d-block">@error('home_page'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group mb-0">
                            <label for="other_position" class="col-form-label">{{ localize_uc('category_position') }}</label>
                            <select name="other_position"
                                    id="other_position"
                                    class="form-control select-basic-single @error('other_position') is-invalid @enderror"
                                    data-allow-clear="true"
                                    data-placeholder="{{ localize_uc('select_other_position') }}"
                                    data-error="other_position_error">
                                <option value=""></option>
                                @foreach ($categoryPositions as $categoryPosition)
                                    <option value="{{ $categoryPosition }}" @selected(old('other_position', $newsMst->otherNewsPosition->position ?? null) == $categoryPosition)>
                                        {{ $categoryPosition }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="other_position_error" class="invalid-feedback error d-block">@error('other_position'){{ $message }}@enderror</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group mb-0">
                            <label for="post_date" class="col-form-label">{{ localize_uc('post_date') ?: 'Post Date' }}</label>
                            <input type="date"
                                   name="post_date"
                                   id="post_date"
                                   class="form-control @error('post_date') is-invalid @enderror"
                                   data-error="post_date_error"
                                   value="{{ old('post_date', ($isEditMode && $newsMst->post_date) ? $newsMst->post_date->format('Y-m-d') : date('Y-m-d')) }}">
                            <div id="post_date_error" class="invalid-feedback error">@error('post_date'){{ $message }}@enderror</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Reporter & Editorial Notes Card --}}
        <section class="k-card" aria-labelledby="section-reporter-heading">
            <div class="k-card-head">
                <h2 id="section-reporter-heading" class="k-card-title">
                    <span class="k-card-icon" aria-hidden="true"><i class="fas fa-user-edit"></i></span>
                    <span>Reporter &amp; Notes</span>
                </h2>
            </div>

            <div class="k-card-body">
                @if ($auth_user->user_type_id == 1)
                    <div class="form-group">
                        <label class="col-form-label" for="reporter_id">
                            {{ localize_uc('reporter') }} <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <div class="k-reporter-flex">
                            <div class="k-reporter-select-wrap">
                                <select name="reporter_id"
                                        id="reporter_id"
                                        class="select-basic-single form-control @error('reporter_id') is-invalid @enderror"
                                        data-placeholder="{{ localize_uc('select_reporter') }}"
                                        data-allow-clear="true"
                                        data-error="reporter_id_error"
                                        required>
                                    <option value=""></option>
                                    @foreach ($reporters as $reporter)
                                        <option value="{{ $reporter->id }}" @selected(old('reporter_id', $newsMst->reporter_id ?? null) == $reporter->id)>
                                            {{ $reporter->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="reporter_id_error" class="invalid-feedback error d-block">@error('reporter_id'){{ $message }}@enderror</div>
                            </div>
                            <button type="button"
                                    class="btn btn-outline-primary k-add-reporter-btn show-common-modal"
                                    data-modal_id="report_modal"
                                    aria-label="Add new reporter"
                                    title="Add new reporter">
                                <i class="fas fa-plus" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                @endif

                <div class="form-group mb-0">
                    <label for="reporter_message" class="col-form-label">{{ localize_uc('reporter_message') }}</label>
                    <span id="reporter_message_hint" class="k-hint">Internal desk instructions or attribution note.</span>
                    <textarea class="form-control @error('reporter_message') is-invalid @enderror"
                              name="reporter_message"
                              id="reporter_message"
                              aria-describedby="reporter_message_hint"
                              data-error="reporter_message_error"
                              rows="2">{{ old('reporter_message', $newsMst->reporter_message ?? null) }}</textarea>
                    <div id="reporter_message_error" class="invalid-feedback error">@error('reporter_message'){{ $message }}@enderror</div>
                </div>
            </div>
        </section>

        {{-- 4. Visibility, Highlights & Distribution Card --}}
        <section class="k-card" aria-labelledby="section-flags-heading">
            <div class="k-card-head">
                <h2 id="section-flags-heading" class="k-card-title">
                    <span class="k-card-icon" aria-hidden="true"><i class="fas fa-sliders-h"></i></span>
                    <span>Highlights &amp; Distribution</span>
                </h2>
            </div>

            <div class="k-card-body">
                <fieldset class="k-fieldset">
                    <legend class="visually-hidden">Article display flags and distribution</legend>
                    <div class="k-switch-list">
                        <div class="k-switch-item">
                            <label for="latest_confirmed" class="k-switch-label">
                                <span class="k-switch-title">{{ localize('latest_post') }}</span>
                                <span class="k-switch-desc">Include in latest news feeds</span>
                            </label>
                            <input type="checkbox"
                                   switch
                                   name="latest_confirmed"
                                   id="latest_confirmed"
                                   value="1"
                                   class="k-switch-input"
                                   @checked(old('latest_confirmed', $newsMst->is_latest ?? 1) == 1)>
                        </div>

                        <div class="k-switch-item is-breaking">
                            <label for="breaking_confirmed" class="k-switch-label">
                                <span class="k-switch-title">
                                    <i class="fas fa-bolt text-danger" aria-hidden="true"></i>
                                    <span>{{ localize('breaking_post') }}</span>
                                </span>
                                <span class="k-switch-desc">Show in the breaking news ticker</span>
                            </label>
                            <input type="checkbox"
                                   switch
                                   name="breaking_confirmed"
                                   id="breaking_confirmed"
                                   value="1"
                                   class="k-switch-input is-danger-switch"
                                   @checked(old('breaking_confirmed', isset($newsMst->breakingNews) ? $newsMst->breakingNews->status : null) == 1)>
                        </div>

                        <div class="k-switch-item">
                            <label for="feature_news" class="k-switch-label">
                                <span class="k-switch-title">{{ localize('feature_post') }}</span>
                                <span class="k-switch-desc">Feature in editorial showcase blocks</span>
                            </label>
                            <input type="checkbox"
                                   switch
                                   name="feature_news"
                                   id="feature_news"
                                   value="1"
                                   class="k-switch-input"
                                   @checked(old('feature_news', $newsMst->is_featured ?? 1) == 1)>
                        </div>

                        <div class="k-switch-item">
                            <label for="recommanded_news" class="k-switch-label">
                                <span class="k-switch-title">{{ localize('recommanded_post') }}</span>
                                <span class="k-switch-desc">Surface in recommended reading widgets</span>
                            </label>
                            <input type="checkbox"
                                   switch
                                   name="recommanded_news"
                                   id="recommanded_news"
                                   value="1"
                                   class="k-switch-input"
                                   @checked(old('recommanded_news', $newsMst->is_recommanded ?? 1) == 1)>
                        </div>

                        <div class="k-switch-item">
                            <label for="is_auto_post" class="k-switch-label">
                                <span class="k-switch-title">{{ localize('auto_social_post') }}</span>
                                <span class="k-switch-desc">Share automatically to connected social channels</span>
                            </label>
                            <input type="checkbox"
                                   switch
                                   name="is_auto_post"
                                   id="is_auto_post"
                                   value="1"
                                   class="k-switch-input"
                                   @checked(old('is_auto_post', $newsMst->is_auto_post ?? 1) == 1)>
                        </div>

                        <div class="k-switch-item">
                            <label for="schemasetup" class="k-switch-label">
                                <span class="k-switch-title">{{ localize('schema_setup') }}</span>
                                <span class="k-switch-desc">
                                    {{ localize('after_post_publish') }}, {{ localize('schema_will_be_editable_from_post_update') }}
                                </span>
                            </label>
                            <input type="checkbox"
                                   switch
                                   name="schemasetup"
                                   id="schemasetup"
                                   value="1"
                                   class="k-switch-input"
                                   @checked(old('schemasetup', $isEditMode && $newsMst->schemaPost ? 1 : null) == 1) />
                        </div>
                    </div>
                </fieldset>
            </div>
        </section>

    </aside>
</div>

{{-- Bottom Action Bar --}}
<div class="k-action-footer">
    <div class="small text-muted">
        <i class="fas fa-shield-alt me-1 text-success" aria-hidden="true"></i>
        Fields marked <span class="text-danger fw-bold">*</span> are required before saving.
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="reset" class="btn btn-outline-danger k-btn-reset" title="{{ localize('reset') }}">
            <i class="fas fa-undo-alt me-1" aria-hidden="true"></i>
            <span>{{ localize('reset') }}</span>
        </button>
        <button type="submit" class="btn btn-success k-btn-primary actionBtn" value="{{ $isEditMode ? 'update' : 'save' }}">
            <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-check-circle' }} me-1" aria-hidden="true"></i>
            <span>{{ $isEditMode ? localize('update') : localize('save') }}</span>
        </button>
    </div>
</div>

<!-- AI Writer Modal -->
<div class="modal fade" id="aiWriterModal" tabindex="-1" aria-labelledby="aiWriterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="aiWriterModalLabel">
                    <span class="badge bg-primary rounded-pill"><i class="fas fa-robot" aria-hidden="true"></i></span>
                    <span>{{ localize('AI Writer') }}</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div id="aiConfig"
                data-generate-url="{{ route('admin.ai.generate') }}"
                data-csrf-token="{{ csrf_token() }}">
            </div>

            <div class="modal-body p-4">
                <div class="mb-2">
                    <span class="small fw-semibold text-muted d-block mb-2">Quick editorial prompts:</span>
                    <div class="k-ai-chips">
                        <button type="button" class="k-ai-chip" data-prompt-template="Write a crisp, factual Bengali news report based on the current headline with an inverted-pyramid lead paragraph.">
                            Draft full article from headline
                        </button>
                        <button type="button" class="k-ai-chip" data-prompt-template="Summarize the key points into a concise 3-paragraph news brief in neutral journalistic Bengali.">
                            3-paragraph brief
                        </button>
                        <button type="button" class="k-ai-chip" data-prompt-template="Suggest 3 alternative engaging Bengali headlines and a 150-character SEO meta description.">
                            Headline &amp; SEO ideas
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="aiCommand" class="form-label fw-bold">{{ localize('Your Command / Prompt') }}</label>
                    <textarea class="form-control" id="aiCommand" rows="3" placeholder="Describe the news story, facts, quotes, or angle you want AI to draft..."></textarea>
                </div>

                <div class="d-flex align-items-center gap-2 mb-3">
                    <button type="button" id="generateTextBtn" class="btn btn-primary">
                        <i class="fas fa-magic me-1" aria-hidden="true"></i> {{ localize('Generate Text') }}
                    </button>
                    <span class="small text-muted" id="aiStatusText" aria-live="polite"></span>
                </div>

                <div id="aiResponseArea" class="border rounded-3 p-3 bg-light" style="min-height: 160px; max-height: 320px; overflow-y: auto;">
                    <em class="text-muted">AI generated content will appear here...</em>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ localize('close') }}</button>
                <button type="button" id="useTextBtn" class="btn btn-success">
                    <i class="fas fa-check me-1" aria-hidden="true"></i> {{ localize('Use Text') }}
                </button>
            </div>
        </div>
    </div>
</div>
