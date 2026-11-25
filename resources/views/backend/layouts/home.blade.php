@extends('backend.layouts.app')
@section('title', localize('dashboard'))
@push('css')
    <link href="{{ asset('backend/assets/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/plugins/apexcharts/dist/apexcharts.css') }}" rel="stylesheet">
    <style>
        .k71 {
            --k-ink: #0f172a;
            --k-muted: #64748b;
            --k-line: #e7ebf1;
            --k-surface: #ffffff;
            --k-soft: #f6f8fb;
            --k-blue: #2563eb;
            --k-teal: #0d9488;
            --k-amber: #d97706;
            --k-violet: #7c3aed;
            --k-rose: #e11d48;
            --k-green: #16a34a;
            --k-slate: #475569;
            --k-radius: 14px;
            color: var(--k-ink);
            font-family: inherit, 'Hind Siliguri', 'Noto Sans Bengali', 'SolaimanLipi', sans-serif;
        }
        .k71 .k-card {
            background: var(--k-surface);
            border: 1px solid var(--k-line);
            border-radius: var(--k-radius);
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .k71 .k-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            padding: 1rem 1.25rem .5rem;
        }
        .k71 .k-card-head h6 {
            font-size: 15px;
            font-weight: 600;
            margin: 0;
            color: var(--k-ink);
        }
        .k71 .k-card-head .k-sub {
            font-size: 12px;
            color: var(--k-muted);
        }
        .k71 .k-card-body { padding: .5rem 1.25rem 1.25rem; flex: 1; }
        .k71 .k-link { font-size: 12px; font-weight: 600; color: var(--k-blue); text-decoration: none; white-space: nowrap; }
        .k71 .k-link:hover { text-decoration: underline; }

        /* Hero */
        .k71 .k-hero {
            background: linear-gradient(120deg, #0f172a 0%, #1e293b 55%, #7f1d1d 130%);
            color: #fff;
            border-radius: var(--k-radius);
            padding: 1.5rem 1.75rem;
            position: relative;
            overflow: hidden;
        }
        .k71 .k-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(225, 29, 72, .35), transparent 70%);
        }
        .k71 .k-hero h4 { color: #fff; font-weight: 700; margin: 0 0 .25rem; font-size: 22px; }
        .k71 .k-hero .k-hero-sub { color: #cbd5e1; font-size: 13px; }
        .k71 .k-hero .k-range-pill {
            display: inline-flex; align-items: center; gap: .4rem;
            background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .15);
            padding: .3rem .75rem; border-radius: 999px; font-size: 12px; color: #e2e8f0;
        }
        .k71 .k-hero .btn { border-radius: 10px; font-size: 13px; font-weight: 600; position: relative; z-index: 1; }
        .k71 .k-hero .btn-ghost { background: rgba(255, 255, 255, .1); color: #fff; border: 1px solid rgba(255, 255, 255, .2); }
        .k71 .k-hero .btn-ghost:hover { background: rgba(255, 255, 255, .2); }
        .k71 .k-hero .btn-cta { background: #e11d48; color: #fff; border: 0; }
        .k71 .k-hero .btn-cta:hover { background: #be123c; }

        /* Today strip */
        .k71 .k-today {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0;
            margin-top: 1.25rem;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 12px;
            position: relative; z-index: 1;
        }
        .k71 .k-today > div { padding: .8rem 1rem; border-inline-start: 1px solid rgba(255, 255, 255, .08); }
        .k71 .k-today > div:first-child { border-inline-start: 0; }
        .k71 .k-today .lbl { font-size: 11px; text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; }
        .k71 .k-today .val { font-size: 20px; font-weight: 700; color: #fff; font-variant-numeric: tabular-nums; }
        @media (max-width: 767px) {
            .k71 .k-today { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .k71 .k-today > div { border-inline-start: 0; border-top: 1px solid rgba(255, 255, 255, .08); }
        }

        /* Filters */
        .k71 .k-filter { background: var(--k-surface); border: 1px solid var(--k-line); border-radius: var(--k-radius); padding: 1rem 1.25rem; }
        .k71 .k-filter .form-label { font-size: 12px; font-weight: 600; color: var(--k-muted); margin-bottom: .3rem; }
        .k71 .k-chip-group { display: flex; flex-wrap: wrap; gap: .4rem; }
        .k71 .k-chip {
            border: 1px solid var(--k-line); background: var(--k-soft); color: var(--k-slate);
            font-size: 12px; font-weight: 600; padding: .35rem .8rem; border-radius: 999px; text-decoration: none;
        }
        .k71 .k-chip:hover { border-color: #cbd5e1; color: var(--k-ink); }
        .k71 .k-chip.active { background: var(--k-ink); border-color: var(--k-ink); color: #fff; }

        /* KPI cards */
        .k71 .k-kpi { padding: 1.1rem 1.25rem .25rem; }
        .k71 .k-kpi .top { display: flex; align-items: center; justify-content: space-between; }
        .k71 .k-kpi .lbl { font-size: 13px; color: var(--k-muted); font-weight: 500; }
        .k71 .k-kpi .val { font-size: 28px; font-weight: 700; line-height: 1.2; margin-top: .35rem; font-variant-numeric: tabular-nums; }
        .k71 .k-kpi .meta { font-size: 12px; color: var(--k-muted); margin-top: .15rem; }
        .k71 .k-icon {
            width: 40px; height: 40px; border-radius: 11px; display: inline-flex;
            align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;
        }
        .k71 .tone-blue { background: #eff6ff; color: var(--k-blue); }
        .k71 .tone-teal { background: #f0fdfa; color: var(--k-teal); }
        .k71 .tone-amber { background: #fffbeb; color: var(--k-amber); }
        .k71 .tone-violet { background: #f5f3ff; color: var(--k-violet); }
        .k71 .tone-rose, .k71 .tone-danger { background: #fff1f2; color: var(--k-rose); }
        .k71 .tone-green { background: #f0fdf4; color: var(--k-green); }
        .k71 .tone-slate { background: #f1f5f9; color: var(--k-slate); }
        .k71 .tone-warning { background: #fffbeb; color: var(--k-amber); }
        .k71 .tone-info { background: #eff6ff; color: var(--k-blue); }
        .k71 .k-delta { display: inline-flex; align-items: center; gap: .2rem; font-size: 12px; font-weight: 600; padding: .1rem .45rem; border-radius: 6px; }
        .k71 .k-delta.up { background: #f0fdf4; color: var(--k-green); }
        .k71 .k-delta.down { background: #fff1f2; color: var(--k-rose); }
        .k71 .k-delta.flat { background: #f1f5f9; color: var(--k-slate); }
        .k71 .k-spark { margin-top: auto; overflow: hidden; border-radius: 0 0 var(--k-radius) var(--k-radius); }

        /* Mini stat tiles */
        .k71 .k-mini { display: flex; align-items: center; gap: .85rem; padding: 1rem 1.1rem; }
        .k71 .k-mini .lbl { font-size: 12px; color: var(--k-muted); }
        .k71 .k-mini .val { font-size: 19px; font-weight: 700; font-variant-numeric: tabular-nums; line-height: 1.25; }
        .k71 .k-mini .meta { font-size: 11px; color: var(--k-muted); }

        /* Lists / bars */
        .k71 .k-bar { height: 6px; background: #eef2f7; border-radius: 999px; overflow: hidden; }
        .k71 .k-bar > span { display: block; height: 100%; border-radius: 999px; background: var(--k-blue); }
        .k71 .k-row { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
        .k71 .k-health-item + .k-health-item { margin-top: .9rem; }
        .k71 .k-health-item .name { font-size: 13px; color: var(--k-slate); }
        .k71 .k-health-item .num { font-size: 13px; font-weight: 600; font-variant-numeric: tabular-nums; }
        .k71 .k-action {
            display: flex; align-items: center; gap: .75rem; padding: .65rem .75rem;
            border: 1px solid var(--k-line); border-radius: 10px; text-decoration: none; color: var(--k-ink);
            transition: border-color .15s, background .15s;
        }
        .k71 .k-action:hover { border-color: #cbd5e1; background: var(--k-soft); color: var(--k-ink); }
        .k71 .k-action + .k-action { margin-top: .5rem; }
        .k71 .k-action .k-icon { width: 34px; height: 34px; font-size: 14px; border-radius: 9px; }
        .k71 .k-action .name { font-size: 13px; flex: 1; }
        .k71 .k-action .num { font-size: 15px; font-weight: 700; font-variant-numeric: tabular-nums; }
        .k71 .k-action.is-zero { opacity: .55; }

        /* Tables */
        .k71 .k-table { width: 100%; font-size: 13px; margin: 0; }
        .k71 .k-table th {
            font-size: 11px; text-transform: uppercase; letter-spacing: .05em; color: var(--k-muted);
            font-weight: 600; padding: .55rem .5rem; border-bottom: 1px solid var(--k-line); background: transparent; white-space: nowrap;
        }
        .k71 .k-table td { padding: .65rem .5rem; border-bottom: 1px solid #f1f4f8; vertical-align: middle; }
        .k71 .k-table tr:last-child td { border-bottom: 0; }
        .k71 .k-table tbody tr:hover td { background: #fafbfd; }
        .k71 .k-table .num { text-align: end; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .k71 .k-title-cell a, .k71 .k-title-cell span.t { color: var(--k-ink); font-weight: 500; text-decoration: none; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .k71 .k-title-cell a:hover { color: var(--k-blue); }
        .k71 .k-title-cell small { color: var(--k-muted); font-size: 11.5px; }
        .k71 .k-rank {
            width: 24px; height: 24px; border-radius: 7px; background: var(--k-soft); color: var(--k-slate);
            display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700;
        }
        .k71 .k-rank.gold { background: #fef3c7; color: #b45309; }
        .k71 .k-rank.silver { background: #e2e8f0; color: #334155; }
        .k71 .k-rank.bronze { background: #ffedd5; color: #c2410c; }
        .k71 .k-avatar {
            width: 34px; height: 34px; border-radius: 50%; background: #e0e7ff; color: #3730a3;
            display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0;
        }
        .k71 .k-badge { font-size: 11px; font-weight: 600; padding: .2rem .5rem; border-radius: 6px; }
        .k71 .k-badge.ok { background: #f0fdf4; color: var(--k-green); }
        .k71 .k-badge.wait { background: #fffbeb; color: var(--k-amber); }
        .k71 .k-empty { text-align: center; color: var(--k-muted); font-size: 13px; padding: 1.5rem 0; }

        /* Tabs */
        .k71 .k-tabs { border: 0; gap: .25rem; background: var(--k-soft); padding: .25rem; border-radius: 10px; display: inline-flex; flex-wrap: wrap; }
        .k71 .k-tabs .nav-link { border: 0; border-radius: 8px; font-size: 12.5px; font-weight: 600; color: var(--k-muted); padding: .35rem .8rem; }
        .k71 .k-tabs .nav-link.active { background: #fff; color: var(--k-ink); box-shadow: 0 1px 2px rgba(15, 23, 42, .08); }
        .k71 .pagination { margin: 0; font-size: 12px; }

        /* Timeline */
        .k71 .k-timeline { list-style: none; padding: 0; margin: 0; }
        .k71 .k-timeline li { position: relative; padding-inline-start: 1.25rem; padding-bottom: .9rem; font-size: 12.5px; }
        .k71 .k-timeline li::before { content: ''; position: absolute; inset-inline-start: 3px; top: 6px; width: 8px; height: 8px; border-radius: 50%; background: var(--k-blue); }
        .k71 .k-timeline li::after { content: ''; position: absolute; inset-inline-start: 6.5px; top: 16px; bottom: 0; width: 1px; background: var(--k-line); }
        .k71 .k-timeline li:last-child::after { display: none; }
        .k71 .k-timeline li.fail::before { background: var(--k-rose); }
        .k71 .k-timeline .when { color: var(--k-muted); font-size: 11px; }

        .k71 .k-section-title { font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--k-muted); margin: 1.75rem 0 .75rem; }
        .k71 .k-legend-dot { width: 10px; height: 10px; border-radius: 3px; display: inline-block; }

        @media print {
            .sidebar, .navbar-custom-menu, .footer, .k-no-print { display: none !important; }
            .content-wrapper { margin: 0 !important; padding: 0 !important; }
            .k71 .k-card, .k71 .k-hero { break-inside: avoid; box-shadow: none; }
            .k71 .k-hero { background: #0f172a !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
@endpush
@section('content')
    @include('backend.layouts.common.message')
    @php
        $num = fn ($n) => number_format((float) $n);
        $compact = function ($n) {
            $n = (float) $n;
            if ($n >= 1000000) return round($n / 1000000, 1) . 'M';
            if ($n >= 1000) return round($n / 1000, 1) . 'K';
            return number_format($n);
        };
        $pct = fn ($part, $whole) => $whole > 0 ? round($part / $whole * 100) : 0;
        $delta = function ($d) {
            if ($d === null) return '';
            $cls = $d > 0 ? 'up' : ($d < 0 ? 'down' : 'flat');
            $icon = $d > 0 ? 'fa-arrow-up' : ($d < 0 ? 'fa-arrow-down' : 'fa-minus');
            return '<span class="k-delta ' . $cls . '"><i class="fas ' . $icon . '"></i>' . abs($d) . '%</span>';
        };
        $postUrl = function ($post) use ($appSettings) {
            if (! $appSettings || ! $post->language) return null;
            return __url(($appSettings->language_id == $post->language->id ? null : $post->language->value . '/') . $post->encode_title);
        };
        $currentRange = $filters['range'] ?? '30d';
        $hasPrev = $kpis['posts']['prev'] !== null;
        $hour = (int) now()->format('H');
        $greeting = $hour < 12 ? localize('good_morning', 'Good morning') : ($hour < 17 ? localize('good_afternoon', 'Good afternoon') : localize('good_evening', 'Good evening'));
        $queryWithout = fn (array $keys) => collect(request()->query())->except($keys)->all();
    @endphp

    <div class="k71">

        {{-- ================= HERO ================= --}}
        <div class="k-hero mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 position-relative" style="z-index:1">
                <div>
                    <h4>{{ $greeting }}, {{ auth()->user()->full_name ?? auth()->user()->user_name }}</h4>
                    <div class="k-hero-sub mb-2">{{ localize('newsroom_overview', 'Here is how your newsroom is performing.') }}</div>
                    <span class="k-range-pill"><i class="far fa-calendar"></i> {{ $rangeLabel }}</span>
                </div>
                <div class="d-flex flex-wrap gap-2 k-no-print">
                    @if (Route::has('news.create'))
                        <a href="{{ route('news.create') }}" class="btn btn-cta"><i class="fas fa-plus me-1"></i>{{ localize('new_post', 'New post') }}</a>
                    @endif
                    @if (Route::has('news.breaking-news.index'))
                        <a href="{{ route('news.breaking-news.index') }}" class="btn btn-ghost"><i class="fas fa-bolt me-1"></i>{{ localize('breaking_news', 'Breaking news') }}</a>
                    @endif
                    <a href="{{ route('home', array_merge(request()->query(), ['export' => 'csv'])) }}" class="btn btn-ghost"><i class="fas fa-file-csv me-1"></i>{{ localize('export_csv', 'Export CSV') }}</a>
                    <button type="button" onclick="window.print()" class="btn btn-ghost"><i class="fas fa-print me-1"></i>{{ localize('print', 'Print') }}</button>
                </div>
            </div>
            <div class="k-today">
                <div><div class="lbl">{{ localize('today_posts', "Today's posts") }}</div><div class="val">{{ $num($today['posts']) }}</div></div>
                <div><div class="lbl">{{ localize('today_views', "Today's views") }}</div><div class="val">{{ $compact($today['views']) }}</div></div>
                <div><div class="lbl">{{ localize('today_comments', "Today's comments") }}</div><div class="val">{{ $num($today['comments']) }}</div></div>
                <div><div class="lbl">{{ localize('new_subscribers', 'New subscribers') }}</div><div class="val">{{ $num($today['subscribers']) }}</div></div>
                <div><div class="lbl">{{ localize('breaking_today', 'Breaking today') }}</div><div class="val">{{ $num($today['breaking']) }}</div></div>
            </div>
        </div>

        {{-- ================= FILTERS ================= --}}
        <form method="GET" action="{{ route('home') }}" class="k-filter mb-3 k-no-print">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="k-chip-group">
                    @foreach (['today' => localize('today'), '7d' => localize('last_7_days'), '30d' => localize('last_30_days'), '90d' => localize('last_90_days'), 'ytd' => localize('year_to_date'), 'all' => localize('all')] as $key => $label)
                        <a href="{{ route('home', array_merge($queryWithout(['range', 'from_date', 'to_date', 'latest_posts_page', 'popular_posts_page', 'latest_drafts_page']), ['range' => $key])) }}"
                            class="k-chip {{ $currentRange === $key && empty($filters['from_date']) ? 'active' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>
                <a class="k-link" data-bs-toggle="collapse" href="#advancedFilters" role="button" aria-expanded="false">
                    <i class="fas fa-sliders me-1"></i>{{ localize('more_filters', 'More filters') }}
                </a>
            </div>
            @php $advancedOpen = !empty($filters['from_date']) || !empty($filters['category_id']) || !empty($filters['reporter_id']) || request()->has('language_id'); @endphp
            <div class="collapse {{ $advancedOpen ? 'show' : '' }}" id="advancedFilters">
                <input type="hidden" name="range" value="{{ $currentRange }}">
                <div class="row g-3 align-items-end">
                    <div class="col-xl-2 col-md-4 col-6">
                        <label class="form-label">{{ localize('from_date') }}</label>
                        <input type="text" name="from_date" class="form-control date_picker" value="{{ $filters['from_date'] ?? '' }}" placeholder="{{ localize('from_date') }}" autocomplete="off">
                    </div>
                    <div class="col-xl-2 col-md-4 col-6">
                        <label class="form-label">{{ localize('to_date') }}</label>
                        <input type="text" name="to_date" class="form-control date_picker" value="{{ $filters['to_date'] ?? '' }}" placeholder="{{ localize('to_date') }}" autocomplete="off">
                    </div>
                    <div class="col-xl-2 col-md-4 col-12">
                        <label class="form-label">{{ localize('language') }}</label>
                        <select name="language_id" class="form-control select-basic-single">
                            <option value="">{{ localize('all') }}</option>
                            @foreach ($languages as $language)
                                <option value="{{ $language->id }}" @selected(($filters['language_id'] ?? null) == $language->id)>{{ $language->langname ?? $language->name ?? $language->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4 col-12">
                        <label class="form-label">{{ localize('category') }}</label>
                        <select name="category_id" class="form-control select-basic-single">
                            <option value="">{{ localize('all') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? null) == $category->id)>{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4 col-12">
                        <label class="form-label">{{ localize('reporter') }}</label>
                        <select name="reporter_id" class="form-control select-basic-single">
                            <option value="">{{ localize('all') }}</option>
                            @foreach ($reporters as $reporter)
                                <option value="{{ $reporter->id }}" @selected(($filters['reporter_id'] ?? null) == $reporter->id)>{{ $reporter->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4 col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-dark flex-fill"><i class="fas fa-filter me-1"></i>{{ localize('filter') }}</button>
                        <a href="{{ route('home') }}" class="btn btn-light border">{{ localize('reset') }}</a>
                    </div>
                </div>
            </div>
        </form>

        {{-- ================= KPIs ================= --}}
        <div class="row g-3">
            @php
                $kpiCards = [
                    ['key' => 'views', 'label' => localize('total_views'), 'icon' => 'fa-eye', 'tone' => 'blue', 'meta' => localize('lifetime_reads_of_period_posts', 'Lifetime reads of posts in period') . ': ' . $compact($totalViews), 'series' => $trendViews, 'color' => '#2563eb'],
                    ['key' => 'posts', 'label' => localize('total_posts'), 'icon' => 'fa-newspaper', 'tone' => 'rose', 'meta' => localize('publish') . ' ' . $num($publishedPosts) . ' · ' . localize('unpublish') . ' ' . $num($draftPosts), 'series' => $trendPosts, 'color' => '#e11d48'],
                    ['key' => 'comments', 'label' => localize('comments'), 'icon' => 'fa-comments', 'tone' => 'teal', 'meta' => localize('pending_comments') . ': ' . $num($pendingComments), 'series' => $trendComments, 'color' => '#0d9488'],
                    ['key' => 'subscribers', 'label' => localize('new_subscribers', 'New subscribers'), 'icon' => 'fa-user-plus', 'tone' => 'amber', 'meta' => localize('total') . ': ' . $num($totalSubscribers) . ' · ' . localize('active') . ' ' . $num($activeSubscribers), 'series' => null, 'color' => '#d97706'],
                ];
            @endphp
            @foreach ($kpiCards as $i => $card)
                <div class="col-xl-3 col-md-6">
                    <div class="k-card">
                        <div class="k-kpi">
                            <div class="top">
                                <span class="lbl">{{ $card['label'] }}</span>
                                <span class="k-icon tone-{{ $card['tone'] }}"><i class="fas {{ $card['icon'] }}"></i></span>
                            </div>
                            <div class="val" title="{{ $num($kpis[$card['key']]['value']) }}">{{ $compact($kpis[$card['key']]['value']) }}</div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                {!! $delta($kpis[$card['key']]['delta']) !!}
                                @if ($hasPrev)
                                    <span class="meta">{{ localize('vs_previous_period', 'vs previous period') }}</span>
                                @endif
                            </div>
                            <div class="meta mt-1 mb-2">{{ $card['meta'] }}</div>
                        </div>
                        @if ($card['series'])
                            <div class="k-spark" id="spark{{ $i }}" data-color="{{ $card['color'] }}" data-series='@json($card['series'])'></div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-3 mt-0">
            @php
                $miniTiles = [
                    ['label' => localize('video_news'), 'val' => $totalVideos, 'meta' => $compact($totalVideoViews) . ' ' . localize('views', 'views'), 'icon' => 'fa-video', 'tone' => 'rose'],
                    ['label' => localize('story_manage'), 'val' => $totalStories, 'meta' => $compact($totalStoryViews) . ' ' . localize('views', 'views'), 'icon' => 'fa-circle-play', 'tone' => 'violet'],
                    ['label' => localize('opinion', 'Opinion'), 'val' => $totalOpinions, 'meta' => localize('in_period', 'in period'), 'icon' => 'fa-pen-nib', 'tone' => 'teal'],
                    ['label' => localize('breaking_news', 'Breaking news'), 'val' => $totalBreaking, 'meta' => localize('in_period', 'in period'), 'icon' => 'fa-bolt', 'tone' => 'amber'],
                    ['label' => localize('scheduled_posts'), 'val' => $scheduledPosts, 'meta' => localize('upcoming', 'upcoming'), 'icon' => 'fa-clock', 'tone' => 'blue'],
                    ['label' => localize('reporters', 'Reporters'), 'val' => $activeReporters, 'meta' => localize('of', 'of') . ' ' . $num($totalReporters) . ' · ' . $num($activeUsers) . ' ' . localize('active_users', 'active users'), 'icon' => 'fa-id-badge', 'tone' => 'slate'],
                ];
            @endphp
            @foreach ($miniTiles as $tile)
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="k-card">
                        <div class="k-mini">
                            <span class="k-icon tone-{{ $tile['tone'] }}"><i class="fas {{ $tile['icon'] }}"></i></span>
                            <div class="min-w-0">
                                <div class="lbl text-truncate">{{ $tile['label'] }}</div>
                                <div class="val">{{ $num($tile['val']) }}</div>
                                <div class="meta text-truncate">{{ $tile['meta'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ================= TRAFFIC ================= --}}
        <div class="k-section-title">{{ localize('traffic_and_publishing', 'Traffic & publishing') }}</div>
        <div class="row g-3">
            <div class="col-xl-8">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('posts_trend') }}</h6>
                            <div class="k-sub">
                                {{ localize('views_posts_comments_over_time', 'Views, posts and comments over time') }}
                                · {{ ['hour' => localize('hourly', 'Hourly'), 'day' => localize('daily', 'Daily'), 'week' => localize('weekly', 'Weekly'), 'month' => localize('monthly', 'Monthly')][$trendGranularity] }}
                            </div>
                            @if ($viewsPartial)
                                <div class="k-sub mt-1" style="color:#b45309"><i class="fas fa-circle-info me-1"></i>{{ localize('views_tracked_since', 'Views are counted from') }} {{ $viewsTrackedSince->format('d M Y') }}</div>
                            @endif
                        </div>
                        <div class="k-sub text-end">
                            <strong class="text-dark">{{ $postsPerDay }}</strong> {{ localize('posts_per_day', 'posts / day') }}
                        </div>
                    </div>
                    <div class="k-card-body"><div id="trendChart" style="min-height:330px"></div></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('content_mix', 'Content mix') }}</h6>
                            <div class="k-sub">{{ localize('items_published_in_period', 'Items published in period') }}</div>
                        </div>
                    </div>
                    <div class="k-card-body"><div id="mixChart" style="min-height:330px"></div></div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('publishing_heatmap', 'Publishing heatmap') }}</h6>
                            <div class="k-sub">{{ localize('heatmap_hint', 'Published posts by weekday and hour') }}</div>
                        </div>
                        <div class="d-flex gap-3 text-end">
                            <div>
                                <div class="k-sub">{{ localize('peak_hour', 'Peak hour') }}</div>
                                <strong>{{ $peakHour !== null ? str_pad($peakHour, 2, '0', STR_PAD_LEFT) . ':00' : '—' }}</strong>
                            </div>
                            <div>
                                <div class="k-sub">{{ localize('busiest_day', 'Busiest day') }}</div>
                                <strong>{{ $peakDay ?? '—' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="k-card-body"><div id="heatmapChart" style="min-height:290px"></div></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('content_health', 'Content health') }}</h6>
                            <div class="k-sub">{{ localize('share_of_posts_in_period', 'Share of posts in period') }} ({{ $num($totalPosts) }})</div>
                        </div>
                    </div>
                    <div class="k-card-body">
                        @php
                            $healthRows = [
                                ['label' => localize('published', 'Published'), 'n' => $health->published, 'color' => '#16a34a'],
                                ['label' => localize('search_indexed', 'Indexed in search'), 'n' => $health->indexed, 'color' => '#2563eb'],
                                ['label' => localize('shared_to_social', 'Shared to social'), 'n' => $health->social, 'color' => '#7c3aed'],
                                ['label' => localize('auto_posts', 'Auto / AI posts'), 'n' => $health->auto_posts, 'color' => '#0d9488'],
                                ['label' => localize('featured', 'Featured'), 'n' => $health->featured, 'color' => '#d97706'],
                                ['label' => localize('without_image', 'Without image'), 'n' => $health->no_image, 'color' => '#e11d48'],
                                ['label' => localize('zero_views', 'Zero views'), 'n' => $health->zero_views, 'color' => '#94a3b8'],
                            ];
                        @endphp
                        @foreach ($healthRows as $row)
                            <div class="k-health-item">
                                <div class="k-row mb-1">
                                    <span class="name">{{ $row['label'] }}</span>
                                    <span class="num">{{ $num($row['n']) }} <span class="text-muted fw-normal">· {{ $pct($row['n'], $totalPosts) }}%</span></span>
                                </div>
                                <div class="k-bar"><span style="width: {{ $pct($row['n'], $totalPosts) }}%; background: {{ $row['color'] }}"></span></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= PERFORMANCE ================= --}}
        <div class="k-section-title">{{ localize('performance', 'Performance') }}</div>
        <div class="row g-3">
            <div class="col-xl-7">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('top_posts', 'Top posts') }}</h6>
                            <div class="k-sub">{{ localize('most_read_in_period', 'Most read in the selected period') }}</div>
                        </div>
                    </div>
                    <div class="k-card-body table-responsive">
                        <table class="k-table">
                            <thead><tr><th style="width:36px">#</th><th>{{ localize('title') }}</th><th class="num">{{ localize('read_hit') }}</th></tr></thead>
                            <tbody>
                                @php $maxHit = max(1, (int) ($topPosts->max('reader_hit') ?? 1)); @endphp
                                @forelse ($topPosts as $i => $post)
                                    <tr>
                                        <td><span class="k-rank {{ ['gold', 'silver', 'bronze'][$i] ?? '' }}">{{ $i + 1 }}</span></td>
                                        <td class="k-title-cell">
                                            @if ($url = $postUrl($post))
                                                <a href="{{ $url }}" target="_blank">{!! strip_tags($post->title) !!}</a>
                                            @else
                                                <span class="t">{!! strip_tags($post->title) !!}</span>
                                            @endif
                                            <small>{{ $post->category?->category_name ?? '—' }} · {{ $post->reporterBy?->name ?? '—' }} · {{ $post->publish_date?->format('d M, H:i') }}</small>
                                        </td>
                                        <td class="num" style="min-width:110px">
                                            <strong>{{ $num($post->reader_hit ?? 0) }}</strong>
                                            <div class="k-bar mt-1"><span style="width: {{ round(($post->reader_hit ?? 0) / $maxHit * 100) }}%"></span></div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="k-empty">{{ localize('empty_data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('top_categories') }}</h6>
                            <div class="k-sub">{{ localize('category_share_of_views', 'Share of total views') }}</div>
                        </div>
                        @if (Route::has('category.index'))
                            <a href="{{ route('category.index') }}" class="k-link">{{ localize('manage', 'Manage') }} →</a>
                        @endif
                    </div>
                    <div class="k-card-body table-responsive">
                        <table class="k-table">
                            <thead><tr><th>{{ localize('category') }}</th><th class="num">{{ localize('posts') }}</th><th class="num">{{ localize('avg', 'Avg') }}</th><th class="num">{{ localize('total_views') }}</th></tr></thead>
                            <tbody>
                                @forelse ($topCategories as $cat)
                                    @php $share = $pct($cat->total_views, $totalViews); @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="k-legend-dot" style="background: {{ $cat->color_code ?: '#2563eb' }}"></span>
                                                <span class="fw-medium">{{ $cat->category_name }}</span>
                                            </div>
                                            <div class="k-bar mt-1"><span style="width: {{ $share }}%; background: {{ $cat->color_code ?: '#2563eb' }}"></span></div>
                                        </td>
                                        <td class="num">{{ $num($cat->total_posts) }}</td>
                                        <td class="num">{{ $compact($cat->total_posts ? $cat->total_views / $cat->total_posts : 0) }}</td>
                                        <td class="num"><strong>{{ $compact($cat->total_views) }}</strong> <small class="text-muted">{{ $share }}%</small></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="k-empty">{{ localize('empty_data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('top_reporters') }}</h6>
                            <div class="k-sub">{{ localize('reporter_leaderboard', 'Leaderboard by views') }}</div>
                        </div>
                        @if (Route::has('reporter.index'))
                            <a href="{{ route('reporter.index') }}" class="k-link">{{ localize('all_reporters', 'All reporters') }} →</a>
                        @endif
                    </div>
                    <div class="k-card-body table-responsive">
                        <table class="k-table">
                            <thead><tr><th>{{ localize('reporter') }}</th><th class="num">{{ localize('posts') }}</th><th class="num">{{ localize('avg', 'Avg') }}</th><th class="num">{{ localize('total_views') }}</th></tr></thead>
                            <tbody>
                                @forelse ($topReporters as $i => $rep)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="k-avatar">{{ mb_strtoupper(mb_substr($rep->name ?? '?', 0, 1)) }}</span>
                                                <div class="min-w-0">
                                                    <div class="fw-medium text-truncate">{{ $rep->name }}</div>
                                                    <small class="text-muted">{{ $rep->designation ?: '—' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="num">{{ $num($rep->total_posts) }}</td>
                                        <td class="num">{{ $compact($rep->total_posts ? $rep->total_views / $rep->total_posts : 0) }}</td>
                                        <td class="num"><strong>{{ $compact($rep->total_views) }}</strong></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="k-empty">{{ localize('empty_data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-7">
                <div class="k-card">
                    <div class="k-card-head flex-wrap">
                        <div>
                            <h6>{{ localize('area_wise_views') }}</h6>
                            <div class="k-sub">{{ localize('area_views_hint', 'Views grouped by reporter location') }}</div>
                        </div>
                        <ul class="nav k-tabs" role="tablist">
                            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#area-country" type="button">{{ localize('country_wise_views') }}</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#area-division" type="button">{{ localize('division_wise_views') }}</button></li>
                        </ul>
                    </div>
                    <div class="k-card-body tab-content">
                        <div class="tab-pane fade show active" id="area-country"><div id="countryViewChart" style="min-height:300px"></div></div>
                        <div class="tab-pane fade" id="area-division">
                            <div class="k-sub mb-1">{{ localize('bangladesh_only') }}</div>
                            <div id="divisionViewChart" style="min-height:300px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= NEWSROOM ================= --}}
        <div class="k-section-title">{{ localize('newsroom', 'Newsroom') }}</div>
        <div class="row g-3">
            <div class="col-xl-8">
                <div class="k-card">
                    <div class="k-card-head flex-wrap">
                        <h6>{{ localize('posts') }}</h6>
                        <ul class="nav k-tabs" id="postTabs" role="tablist">
                            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-latest" data-page-key="latest_posts_page" type="button">{{ localize('latest_posts') }}</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-popular" data-page-key="popular_posts_page" type="button">{{ localize('popular_posts') }}</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-drafts" data-page-key="latest_drafts_page" type="button">{{ localize('latest_drafts') }} <span class="badge bg-secondary ms-1">{{ $latestDrafts->total() }}</span></button></li>
                        </ul>
                    </div>
                    <div class="k-card-body tab-content">
                        @foreach (['latest' => [$latestPosts, 'latest_posts_page'], 'popular' => [$popularPosts, 'popular_posts_page'], 'drafts' => [$latestDrafts, 'latest_drafts_page']] as $tab => [$list, $pageKey])
                            <div class="tab-pane fade {{ $tab === 'latest' ? 'show active' : '' }}" id="tab-{{ $tab }}">
                                <div class="table-responsive">
                                    <table class="k-table">
                                        <thead>
                                            <tr>
                                                <th>{{ localize('title') }}</th>
                                                <th>{{ localize('category') }}</th>
                                                <th>{{ $tab === 'drafts' ? localize('post_date') : localize('publish_date', 'Published') }}</th>
                                                @if ($tab !== 'drafts')<th class="num">{{ localize('read_hit') }}</th>@endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($list as $post)
                                                <tr>
                                                    <td class="k-title-cell" style="max-width:420px">
                                                        @if ($tab !== 'drafts' && ($url = $postUrl($post)))
                                                            <a href="{{ $url }}" target="_blank">{!! strip_tags($post->title) !!}</a>
                                                        @else
                                                            <span class="t">{!! strip_tags($post->title) !!}</span>
                                                        @endif
                                                        <small>{{ $post->reporterBy?->name ?? '—' }}</small>
                                                    </td>
                                                    <td>{{ $post->category?->category_name ?? '—' }}</td>
                                                    <td class="text-nowrap text-muted">{{ ($tab === 'drafts' ? $post->created_at : $post->publish_date)?->format('d M Y, H:i') ?? '—' }}</td>
                                                    @if ($tab !== 'drafts')<td class="num"><strong>{{ $num($post->reader_hit ?? 0) }}</strong></td>@endif
                                                </tr>
                                            @empty
                                                <tr><td colspan="4" class="k-empty">{{ localize('empty_data') }}</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if ($list->hasPages())
                                    <div class="pt-3 k-no-print">{{ $list->appends(request()->except($pageKey))->links() }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('action_center', 'Action center') }}</h6>
                            <div class="k-sub">{{ localize('needs_attention', 'Items that need attention') }}</div>
                        </div>
                    </div>
                    <div class="k-card-body">
                        @foreach ($actionItems as $item)
                            <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}" class="k-action {{ $item['count'] ? '' : 'is-zero' }}">
                                <span class="k-icon tone-{{ $item['tone'] }}"><i class="fas {{ $item['icon'] }}"></i></span>
                                <span class="name">{{ $item['label'] }}</span>
                                <span class="num">{{ $num($item['count']) }}</span>
                                <i class="fas fa-chevron-right text-muted small"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('recent_comments') }}</h6>
                            <div class="k-sub">{{ $num($totalComments) }} {{ localize('in_period', 'in period') }} · {{ $num($pendingComments) }} {{ localize('pending', 'pending') }}</div>
                        </div>
                        @if (Route::has('comments.comments_manage'))
                            <a href="{{ route('comments.comments_manage') }}" class="k-link">{{ localize('moderate', 'Moderate') }} →</a>
                        @endif
                    </div>
                    <div class="k-card-body table-responsive">
                        <table class="k-table">
                            <tbody>
                                @forelse ($recentComments as $comment)
                                    <tr>
                                        <td style="width:40px"><span class="k-avatar">{{ mb_strtoupper(mb_substr($comment->user?->name ?? '?', 0, 1)) }}</span></td>
                                        <td class="k-title-cell">
                                            <span class="t">{{ \Illuminate\Support\Str::limit($comment->comment, 110) }}</span>
                                            <small>{{ $comment->user?->name ?? localize('guest', 'Guest') }} · {{ \Illuminate\Support\Str::limit(strip_tags($comment->newsMst?->title ?? '—'), 50) }} · {{ $comment->created_at?->diffForHumans() }}</small>
                                        </td>
                                        <td class="num">
                                            @if ($comment->is_approved)
                                                <span class="k-badge ok">{{ localize('approved') }}</span>
                                            @else
                                                <span class="k-badge wait">{{ localize('pending') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td class="k-empty">{{ localize('empty_data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('ai_news_pipeline', 'AI news pipeline') }}</h6>
                            <div class="k-sub">{{ $num($aiPipeline['total']) }} {{ localize('candidates_in_period', 'candidates in period') }}</div>
                        </div>
                        @if (Route::has('ai-news.index'))
                            <a href="{{ route('ai-news.index') }}" class="k-link">{{ localize('open', 'Open') }} →</a>
                        @endif
                    </div>
                    <div class="k-card-body">
                        <div id="aiChart" style="min-height:200px"></div>
                        @foreach ([['draft', localize('awaiting_review', 'Awaiting review'), '#7c3aed'], ['imported', localize('published', 'Published'), '#16a34a'], ['failed', localize('failed', 'Failed'), '#e11d48']] as [$k, $label, $color])
                            <div class="k-row mt-2" style="font-size:13px">
                                <span><span class="k-legend-dot me-2" style="background: {{ $color }}"></span>{{ $label }}</span>
                                <strong>{{ $num($aiPipeline[$k]) }}</strong>
                            </div>
                        @endforeach
                        <div class="k-row mt-2" style="font-size:12px">
                            <span class="text-muted">{{ localize('conversion_rate', 'Conversion rate') }}</span>
                            <strong>{{ $pct($aiPipeline['imported'], $aiPipeline['total']) }}%</strong>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('active_polls', 'Active polls') }}</h6>
                            <div class="k-sub">{{ localize('live_reader_votes', 'Live reader votes') }}</div>
                        </div>
                        @if (Route::has('poll.index'))
                            <a href="{{ route('poll.index') }}" class="k-link">{{ localize('all', 'All') }} →</a>
                        @endif
                    </div>
                    <div class="k-card-body">
                        @forelse ($activePolls as $poll)
                            @php $votes = max(1, $poll->options->sum('total_vote')); @endphp
                            <div class="{{ $loop->last ? '' : 'mb-3 pb-3 border-bottom' }}">
                                <div class="fw-medium mb-2" style="font-size:13px">{{ \Illuminate\Support\Str::limit($poll->question, 80) }}</div>
                                @foreach ($poll->options->sortByDesc('total_vote')->take(4) as $opt)
                                    <div class="k-health-item" style="margin-top:.45rem">
                                        <div class="k-row" style="font-size:12px">
                                            <span class="text-truncate">{{ $opt->name }}</span>
                                            <span class="fw-semibold">{{ $pct($opt->total_vote, $votes) }}%</span>
                                        </div>
                                        <div class="k-bar"><span style="width: {{ $pct($opt->total_vote, $votes) }}%; background:#0d9488"></span></div>
                                    </div>
                                @endforeach
                                <div class="k-sub mt-2">{{ $num($poll->options->sum('total_vote')) }} {{ localize('votes', 'votes') }}</div>
                            </div>
                        @empty
                            <div class="k-empty">{{ localize('no_active_polls', 'No active polls') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= SYSTEM ================= --}}
        <div class="k-section-title">{{ localize('system_and_security', 'System & security') }}</div>
        <div class="row g-3 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="k-card">
                    <div class="k-card-head"><h6>{{ localize('platform_summary', 'Platform summary') }}</h6></div>
                    <div class="k-card-body">
                        @php
                            $sysRows = [
                                ['fa-users', 'blue', localize('total_users'), $num($totalUsers), $num($activeUsers) . ' ' . localize('active', 'active')],
                                ['fa-id-badge', 'slate', localize('reporters', 'Reporters'), $num($totalReporters), $num($activeReporters) . ' ' . localize('active', 'active')],
                                ['fa-envelope-open-text', 'amber', localize('subscribers'), $num($totalSubscribers), $num($activeSubscribers) . ' ' . localize('active', 'active')],
                                ['fa-rectangle-ad', 'violet', localize('advertisement', 'Ad slots'), $num($adStats['total']), $num($adStats['desktop']) . ' ' . localize('desktop_ads', 'desktop') . ' · ' . $num($adStats['mobile']) . ' ' . localize('mobile_ads', 'mobile')],
                                ['fa-globe', 'teal', localize('probashi_janala', 'Probashi'), $num($totalProbashi), $compact($totalProbashiViews) . ' ' . localize('views', 'views')],
                                ['fa-images', 'rose', localize('photo_news', 'Photo news'), $num($totalPhotoPosts), localize('in_period', 'in period')],
                            ];
                        @endphp
                        @foreach ($sysRows as [$icon, $tone, $label, $value, $meta])
                            <div class="d-flex align-items-center gap-3 {{ $loop->last ? '' : 'mb-3' }}">
                                <span class="k-icon tone-{{ $tone }}" style="width:34px;height:34px;font-size:14px"><i class="fas {{ $icon }}"></i></span>
                                <div class="flex-fill min-w-0">
                                    <div style="font-size:13px">{{ $label }}</div>
                                    <div class="k-sub text-truncate">{{ $meta }}</div>
                                </div>
                                <strong style="font-variant-numeric:tabular-nums">{{ $value }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('security', 'Security') }}</h6>
                            <div class="k-sub">{{ localize('sign_ins_in_period', 'Sign-ins in period') }}</div>
                        </div>
                    </div>
                    <div class="k-card-body">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="p-3 rounded-3 tone-green">
                                    <div style="font-size:12px">{{ localize('successful_logins', 'Successful logins') }}</div>
                                    <div class="fs-4 fw-bold">{{ $num($security['logins']) }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3 tone-rose">
                                    <div style="font-size:12px">{{ localize('failed_logins', 'Failed logins') }}</div>
                                    <div class="fs-4 fw-bold">{{ $num($security['failed']) }}</div>
                                </div>
                            </div>
                        </div>
                        @php $totalAttempts = $security['logins'] + $security['failed']; @endphp
                        <div class="k-row mb-1" style="font-size:12px">
                            <span class="text-muted">{{ localize('failure_rate', 'Failure rate') }}</span>
                            <strong>{{ $pct($security['failed'], $totalAttempts) }}%</strong>
                        </div>
                        <div class="k-bar"><span style="width: {{ $pct($security['failed'], $totalAttempts) }}%; background:#e11d48"></span></div>
                        <div class="d-flex gap-2 mt-3 flex-wrap">
                            @if (Route::has('activity_log'))
                                <a href="{{ route('activity_log') }}" class="btn btn-sm btn-light border">{{ localize('access_log', 'Access log') }}</a>
                            @endif
                            @if (Route::has('reporter.last_20_access'))
                                <a href="{{ route('reporter.last_20_access') }}" class="btn btn-sm btn-light border">{{ localize('reporter_access', 'Reporter access') }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="k-card">
                    <div class="k-card-head">
                        <div>
                            <h6>{{ localize('recent_activity', 'Recent activity') }}</h6>
                            <div class="k-sub">{{ localize('latest_admin_events', 'Latest admin events') }}</div>
                        </div>
                        @if (Route::has('activity.tracking.index'))
                            <a href="{{ route('activity.tracking.index') }}" class="k-link">{{ localize('view_all', 'View all') }} →</a>
                        @endif
                    </div>
                    <div class="k-card-body">
                        <ul class="k-timeline">
                            @forelse ($recentActivities as $act)
                                <li class="{{ $act->event === 'failed_login' ? 'fail' : '' }}">
                                    <div>{{ \Illuminate\Support\Str::limit($act->description, 70) }}</div>
                                    <div class="when">{{ $act->user?->full_name ?? localize('system', 'System') }} · {{ \Carbon\Carbon::parse($act->created_at)->diffForHumans() }}</div>
                                </li>
                            @empty
                                <li class="k-empty" style="padding-inline-start:0">{{ localize('empty_data') }}</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/assets/plugins/apexcharts/dist/apexcharts.js') }}"></script>
    <script>
        (function () {
            const font = 'inherit';
            const grid = { borderColor: '#eef2f7', strokeDashArray: 4 };
            const axisLabels = { style: { colors: '#64748b', fontSize: '11px' } };
            const fmt = (v) => {
                v = Number(v) || 0;
                if (v >= 1e6) return (v / 1e6).toFixed(1) + 'M';
                if (v >= 1e3) return (v / 1e3).toFixed(1) + 'K';
                return Math.round(v).toLocaleString();
            };
            const render = (sel, opts) => {
                const el = document.querySelector(sel);
                if (!el) return null;
                const chart = new ApexCharts(el, opts);
                chart.render();
                return chart;
            };
            const emptyText = @json(localize('empty_data'));

            // Sparklines in KPI cards
            document.querySelectorAll('.k-spark').forEach((el) => {
                const data = JSON.parse(el.dataset.series || '[]');
                new ApexCharts(el, {
                    series: [{ data }],
                    chart: { type: 'area', height: 56, sparkline: { enabled: true }, animations: { enabled: false } },
                    stroke: { curve: 'straight', width: 2 },
                    yaxis: { min: 0 },
                    fill: { type: 'gradient', gradient: { opacityFrom: .25, opacityTo: 0 } },
                    colors: [el.dataset.color],
                    tooltip: { enabled: false }
                }).render();
            });

            // Trend: views on the right axis, posts/comments on the left
            render('#trendChart', {
                series: [
                    { name: @json(localize('read_hit')), type: 'area', data: @json($trendViews) },
                    { name: @json(localize('posts')), type: 'column', data: @json($trendPosts) },
                    { name: @json(localize('comments')), type: 'line', data: @json($trendComments) }
                ],
                chart: { height: 330, toolbar: { show: false }, fontFamily: font, zoom: { enabled: false } },
                colors: ['#2563eb', '#e11d48', '#0d9488'],
                stroke: { curve: 'straight', width: [2, 0, 2] },
                fill: { type: ['gradient', 'solid', 'solid'], gradient: { opacityFrom: .3, opacityTo: .02 } },
                plotOptions: { bar: { columnWidth: '45%', borderRadius: 3 } },
                dataLabels: { enabled: false },
                labels: @json($trendLabels),
                xaxis: { labels: { ...axisLabels, rotate: -45, hideOverlappingLabels: true }, tickAmount: 12, axisBorder: { show: false } },
                yaxis: [
                    { seriesName: @json(localize('read_hit')), opposite: true, min: 0, forceNiceScale: true, labels: { ...axisLabels, formatter: fmt }, title: { text: @json(localize('read_hit')), style: { color: '#2563eb', fontWeight: 500 } } },
                    { seriesName: @json(localize('posts')), min: 0, max: (m) => Math.max(4, Math.ceil(m)), tickAmount: 4, labels: { ...axisLabels, formatter: (v) => Math.round(v) }, title: { text: @json(localize('posts') . ' / ' . localize('comments')), style: { color: '#64748b', fontWeight: 500 } } },
                    { seriesName: @json(localize('posts')), min: 0, max: (m) => Math.max(4, Math.ceil(m)), tickAmount: 4, show: false }
                ],
                grid,
                legend: { position: 'top', horizontalAlign: 'left', fontSize: '12px' },
                tooltip: { shared: true, intersect: false, y: { formatter: (v) => (Number(v) || 0).toLocaleString() } },
                noData: { text: emptyText }
            });

            // Content mix donut
            const mix = @json($contentMix);
            render('#mixChart', {
                series: Object.values(mix),
                labels: Object.keys(mix),
                chart: { type: 'donut', height: 330, fontFamily: font },
                colors: ['#e11d48', '#2563eb', '#7c3aed', '#0d9488', '#d97706', '#64748b'],
                legend: { position: 'bottom', fontSize: '12px' },
                dataLabels: { enabled: false },
                stroke: { width: 2, colors: ['#fff'] },
                plotOptions: { pie: { donut: { size: '68%', labels: { show: true, total: { show: true, label: @json(localize('total')), formatter: (w) => w.globals.seriesTotals.reduce((a, b) => a + b, 0).toLocaleString() } } } } },
                noData: { text: emptyText }
            });

            // Publishing heatmap
            render('#heatmapChart', {
                series: @json($heatmapSeries),
                chart: { type: 'heatmap', height: 290, toolbar: { show: false }, fontFamily: font },
                dataLabels: { enabled: false },
                colors: ['#e11d48'],
                plotOptions: { heatmap: { radius: 3, shadeIntensity: .6, enableShades: true, colorScale: { ranges: [{ from: 0, to: 0, color: '#f1f5f9', name: '0' }] } } },
                stroke: { width: 2, colors: ['#fff'] },
                xaxis: { labels: axisLabels, axisBorder: { show: false }, axisTicks: { show: false } },
                yaxis: { labels: axisLabels },
                legend: { show: false },
                tooltip: { y: { formatter: (v) => v + ' ' + @json(localize('posts')) } }
            });

            // AI pipeline radial
            const ai = @json($aiPipeline);
            render('#aiChart', {
                series: [ai.draft, ai.imported, ai.failed],
                labels: [@json(localize('awaiting_review', 'Awaiting review')), @json(localize('published', 'Published')), @json(localize('failed', 'Failed'))],
                chart: { type: 'donut', height: 200, fontFamily: font },
                colors: ['#7c3aed', '#16a34a', '#e11d48'],
                legend: { show: false },
                dataLabels: { enabled: false },
                stroke: { width: 2, colors: ['#fff'] },
                plotOptions: { pie: { donut: { size: '72%', labels: { show: true, total: { show: true, label: @json(localize('total')), formatter: () => (ai.total || 0).toLocaleString() } } } } },
                noData: { text: emptyText }
            });

            // Area-wise views
            const barOpts = (labels, values, color) => ({
                series: [{ name: @json(localize('total_views')), data: values }],
                chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: font },
                plotOptions: { bar: { horizontal: true, barHeight: '55%', borderRadius: 4 } },
                dataLabels: { enabled: true, formatter: fmt, style: { fontSize: '11px', colors: ['#334155'] }, offsetX: 28 },
                xaxis: { categories: labels, labels: { ...axisLabels, formatter: fmt } },
                yaxis: { labels: axisLabels },
                colors: [color],
                grid,
                tooltip: { y: { formatter: (v) => (Number(v) || 0).toLocaleString() } },
                noData: { text: emptyText }
            });
            const countryChart = render('#countryViewChart', barOpts(@json($countryViewLabels), @json($countryViewValues), '#2563eb'));
            const divisionChart = render('#divisionViewChart', barOpts(@json($divisionViewLabels), @json($divisionViewValues), '#0d9488'));
            document.querySelectorAll('[data-bs-target="#area-country"], [data-bs-target="#area-division"]').forEach((btn) => {
                btn.addEventListener('shown.bs.tab', () => window.dispatchEvent(new Event('resize')));
            });

            // Keep the posts tab that is being paginated open after reload
            const params = new URLSearchParams(window.location.search);
            document.querySelectorAll('#postTabs [data-page-key]').forEach((btn) => {
                if (params.has(btn.dataset.pageKey) && btn.dataset.pageKey !== 'latest_posts_page' && window.bootstrap) {
                    bootstrap.Tab.getOrCreateInstance(btn).show();
                }
            });
        })();
    </script>
@endpush
