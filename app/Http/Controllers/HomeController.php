<?php

namespace App\Http\Controllers;

use App\Models\NewsComment;
use Carbon\Carbon;
use App\Models\User;
use App\Models\NewsMst;
use App\Models\Subscriber;
use App\Models\CommentsInfo;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\BreakingNews;
use App\Models\PhotoPost;
use Modules\Advertisement\Entities\Advertisement;
use Modules\Opinion\Entities\Opinion;
use Modules\Poll\Entities\Poll;
use Modules\ProbashiJanala\Entities\ProbashiNews;
use Modules\Setting\Entities\ActivityLog;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;
use Modules\Category\Entities\Category;
use Modules\Localize\Entities\Language;
use Modules\Reporter\Entities\Reporter;
use Modules\Setting\Entities\Application;
use Modules\Story\Entities\Story;
use Modules\VideoNews\Entities\VideoNews;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware('permission:read_dashboard')->only('index');
        $this->middleware(['demo'])->only(['allClear']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $range = $request->input('range', '30d');
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        // An explicit empty value means "all languages"; no value at all means the current language.
        $languageId = $request->has('language_id') ? ($request->input('language_id') ?: null) : get_language_id();
        $categoryId = $request->input('category_id');
        $reporterId = $request->input('reporter_id');

        [$start, $end] = $this->resolveDateRange($range, $fromDate, $toDate);
        [$prevStart, $prevEnd] = $this->previousPeriod($start, $end);

        $filters = [
            'range' => $range,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'language_id' => $languageId,
            'category_id' => $categoryId,
            'reporter_id' => $reporterId,
        ];

        $postBaseQuery = NewsMst::query()
            ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($reporterId, fn ($q) => $q->where('reporter_id', $reporterId));

        $postRangeQuery = (clone $postBaseQuery)
            ->when($start && $end, fn ($q) => $q->whereBetween('publish_date', [$start, $end]));

        // ---- Post KPIs + content health (one aggregate query) ----
        $health = (clone $postRangeQuery)->selectRaw('
            COUNT(*) as total,
            COALESCE(SUM(reader_hit), 0) as views,
            COALESCE(SUM(status = 1), 0) as published,
            COALESCE(SUM(status = 0), 0) as drafts,
            COALESCE(SUM(is_featured = 1), 0) as featured,
            COALESCE(SUM(is_recommanded = 1), 0) as recommended,
            COALESCE(SUM(is_auto_post = 1), 0) as auto_posts,
            COALESCE(SUM(is_indexed = 1), 0) as indexed,
            COALESCE(SUM(is_posted_to_social = 1), 0) as social,
            COALESCE(SUM(image IS NULL OR image = ""), 0) as no_image,
            COALESCE(SUM(reporter_id IS NULL), 0) as no_reporter,
            COALESCE(SUM(COALESCE(reader_hit, 0) = 0), 0) as zero_views,
            MAX(reader_hit) as max_views
        ')->first();

        $totalPosts = (int) $health->total;
        $publishedPosts = (int) $health->published;
        $draftPosts = (int) $health->drafts;
        $totalViews = (int) $health->views;
        $avgViews = $totalPosts ? round($totalViews / $totalPosts, 1) : 0;
        $scheduledPosts = (clone $postBaseQuery)->where('status', 1)->where('publish_date', '>', Carbon::now())->count();

        // Views that actually happened in the period (from the per-hour view log), filtered to matching posts.
        $periodViews = $this->trackedViews($postBaseQuery, $start, $end);
        $prevPosts = null;
        $prevViews = $prevStart ? $this->trackedViews($postBaseQuery, $prevStart, $prevEnd) : null;
        if ($prevStart) {
            $prev = (clone $postBaseQuery)
                ->whereBetween('publish_date', [$prevStart, $prevEnd])
                ->selectRaw('COUNT(*) as total, COALESCE(SUM(reader_hit), 0) as views')
                ->first();
            $prevPosts = (int) $prev->total;
        }

        // ---- Comments ----
        $commentBaseQuery = NewsComment::query()
            ->whereNotNull('news_mst_id')
            ->whereIn('news_mst_id', (clone $postBaseQuery)->select('id'));
        $commentRangeQuery = (clone $commentBaseQuery)
            ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]));

        $totalComments = (clone $commentRangeQuery)->count();
        $pendingComments = (clone $commentRangeQuery)->where('is_approved', 0)->count();
        $allPendingComments = (clone $commentBaseQuery)->where('is_approved', 0)->count();
        $prevComments = $prevStart
            ? (clone $commentBaseQuery)->whereBetween('created_at', [$prevStart, $prevEnd])->count()
            : null;

        // ---- Audience ----
        $totalSubscribers = Subscriber::count();
        $activeSubscribers = Subscriber::where('status', 1)->count();
        $newSubscribers = $start && $end
            ? Subscriber::whereBetween('created_at', [$start, $end])->count()
            : $totalSubscribers;
        $prevSubscribers = $prevStart ? Subscriber::whereBetween('created_at', [$prevStart, $prevEnd])->count() : null;

        $totalUsers = User::count();
        $activeUsers = User::where('is_active', 1)->count();
        $totalReporters = Reporter::count();
        $activeReporters = Reporter::where('status', 1)->count();

        // ---- Other content types ----
        $videoRangeQuery = VideoNews::query()
            ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
            ->when($reporterId, fn ($q) => $q->where('reporter_id', $reporterId))
            ->when($start && $end, fn ($q) => $q->whereBetween('publish_date', [$start->toDateString(), $end->toDateString()]));
        $totalVideos = (clone $videoRangeQuery)->count();
        $totalVideoViews = (int) (clone $videoRangeQuery)->sum('total_view');

        $storyRangeQuery = Story::query()
            ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
            ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]));
        $totalStories = (clone $storyRangeQuery)->count();
        $totalStoryViews = (int) (clone $storyRangeQuery)->sum('views');

        $totalOpinions = Opinion::query()
            ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
            ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]))
            ->count();

        $probashiQuery = ProbashiNews::query()
            ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
            ->when($start && $end, fn ($q) => $q->whereBetween('publish_date', [$start->toDateString(), $end->toDateString()]));
        $totalProbashi = (clone $probashiQuery)->count();
        $totalProbashiViews = (int) (clone $probashiQuery)->sum('total_view');

        $totalPhotoPosts = PhotoPost::query()
            ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
            ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]))
            ->count();

        $totalBreaking = BreakingNews::query()
            ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
            ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]))
            ->count();

        $contentMix = [
            localize('news', 'News') => $totalPosts,
            localize('video_news', 'Video News') => $totalVideos,
            localize('story_manage', 'Stories') => $totalStories,
            localize('opinion', 'Opinion') => $totalOpinions,
            localize('probashi_janala', 'Probashi') => $totalProbashi,
            localize('photo_news', 'Photo News') => $totalPhotoPosts,
        ];

        // ---- Today snapshot (independent of the selected range) ----
        $todayStart = Carbon::today();
        $todayEnd = Carbon::now()->endOfDay();
        $todayPostsRow = (clone $postBaseQuery)
            ->where('status', 1)
            ->whereBetween('publish_date', [$todayStart, $todayEnd])
            ->selectRaw('COUNT(*) as total, COALESCE(SUM(reader_hit), 0) as views')
            ->first();
        $today = [
            'posts' => (int) $todayPostsRow->total,
            'views' => $this->trackedViews($postBaseQuery, $todayStart, $todayEnd),
            'comments' => (clone $commentBaseQuery)->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
            'subscribers' => Subscriber::whereBetween('created_at', [$todayStart, $todayEnd])->count(),
            'breaking' => BreakingNews::query()
                ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->count(),
        ];

        // ---- Trend ----
        // "All time" spans from the first published post, so the chart matches the KPI cards.
        $firstPublish = $start ? null : (clone $postBaseQuery)->where('status', 1)->min('publish_date');
        $trendStart = $start ?: ($firstPublish ? Carbon::parse($firstPublish)->startOfDay() : Carbon::now()->subDays(29)->startOfDay());
        $trendEnd = $end ?: Carbon::now()->endOfDay();
        [$trendLabels, $trendPosts, $trendViews, $trendComments, $trendGranularity, $viewsTrackedSince] = $this->buildTrendData(
            clone $postBaseQuery,
            clone $commentBaseQuery,
            $trendStart,
            $trendEnd
        );

        // Views are only recorded per hour since news_view_stats was introduced; flag ranges that start earlier.
        $viewsPartial = $viewsTrackedSince && $trendStart->lt($viewsTrackedSince);

        // ---- Publishing heatmap (weekday x hour) ----
        $heatRows = (clone $postRangeQuery)
            ->where('status', 1)
            ->selectRaw('DAYOFWEEK(publish_date) as dow, HOUR(publish_date) as hr, COUNT(*) as total')
            ->groupBy('dow', 'hr')
            ->get();
        $heatMatrix = array_fill(1, 7, array_fill(0, 24, 0));
        foreach ($heatRows as $row) {
            $heatMatrix[(int) $row->dow][(int) $row->hr] = (int) $row->total;
        }
        $dayNames = [1 => 'Sun', 2 => 'Mon', 3 => 'Tue', 4 => 'Wed', 5 => 'Thu', 6 => 'Fri', 7 => 'Sat'];
        $heatmapSeries = [];
        // Saturday first (Bangladesh work week), listed top-to-bottom.
        foreach ([6, 5, 4, 3, 2, 1, 7] as $dow) {
            $heatmapSeries[] = [
                'name' => $dayNames[$dow],
                'data' => collect($heatMatrix[$dow])->map(fn ($v, $h) => ['x' => str_pad($h, 2, '0', STR_PAD_LEFT), 'y' => $v])->values(),
            ];
        }
        $hourTotals = array_fill(0, 24, 0);
        $dayTotals = [];
        foreach ($heatMatrix as $dow => $hours) {
            $dayTotals[$dayNames[$dow]] = array_sum($hours);
            foreach ($hours as $h => $v) {
                $hourTotals[$h] += $v;
            }
        }
        $peakHour = array_sum($hourTotals) ? array_search(max($hourTotals), $hourTotals) : null;
        $peakDay = array_sum($dayTotals) ? array_search(max($dayTotals), $dayTotals) : null;
        $trendDays = max(1, (int) round($trendStart->diffInDays($trendEnd)));
        $postsPerDay = round(array_sum($trendPosts) / $trendDays, 1);

        // ---- Post lists ----
        $topPosts = (clone $postRangeQuery)
            ->with(['category', 'language', 'reporterBy'])
            ->orderByDesc('reader_hit')
            ->limit(10)
            ->get();

        $latestPosts = (clone $postRangeQuery)
            ->with(['category', 'language', 'reporterBy'])
            ->where('status', 1)
            ->orderByDesc('publish_date')
            ->paginate(10, ['*'], 'latest_posts_page');

        $popularPosts = (clone $postRangeQuery)
            ->with(['category', 'language', 'reporterBy'])
            ->where('status', 1)
            ->orderByDesc('reader_hit')
            ->paginate(10, ['*'], 'popular_posts_page');

        $latestDrafts = (clone $postBaseQuery)
            ->where('status', 0)
            ->with(['reporterBy', 'category'])
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'latest_drafts_page');

        $recentComments = (clone $commentRangeQuery)
            ->with(['user', 'newsMst'])
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        // ---- Category & reporter performance ----
        $applyJoinFilters = function ($query) use ($languageId, $categoryId, $reporterId, $start, $end) {
            return $query
                ->when($languageId, fn ($q) => $q->where('news_msts.language_id', $languageId))
                ->when($categoryId, fn ($q) => $q->where('news_msts.category_id', $categoryId))
                ->when($reporterId, fn ($q) => $q->where('news_msts.reporter_id', $reporterId))
                ->when($start && $end, fn ($q) => $q->whereBetween('news_msts.publish_date', [$start, $end]));
        };

        $topCategories = $applyJoinFilters(Category::select(
            'categories.id',
            'categories.category_name',
            'categories.color_code',
            DB::raw('COUNT(news_msts.id) as total_posts'),
            DB::raw('COALESCE(SUM(news_msts.reader_hit), 0) as total_views')
        )->join('news_msts', 'news_msts.category_id', '=', 'categories.id'))
            ->groupBy('categories.id', 'categories.category_name', 'categories.color_code')
            ->orderByDesc('total_views')
            ->limit(10)
            ->get();

        $topReporters = $applyJoinFilters(Reporter::select(
            'reporters.id',
            'reporters.name',
            'reporters.photo',
            'reporters.designation',
            DB::raw('COUNT(news_msts.id) as total_posts'),
            DB::raw('COALESCE(SUM(news_msts.reader_hit), 0) as total_views')
        )->join('news_msts', 'news_msts.reporter_id', '=', 'reporters.id'))
            ->groupBy('reporters.id', 'reporters.name', 'reporters.photo', 'reporters.designation')
            ->orderByDesc('total_views')
            ->limit(8)
            ->get();

        $categoryChartLabels = $topCategories->pluck('category_name')->toArray();
        $categoryChartViews = $topCategories->pluck('total_views')->map(fn ($val) => (int) $val)->toArray();

        // ---- Area-wise views (by reporter location) ----
        $countryViews = $applyJoinFilters(DB::table('news_msts')
            ->leftJoin('reporters', 'reporters.id', '=', 'news_msts.reporter_id')
            ->selectRaw('TRIM(reporters.country) as area')
            ->selectRaw('SUM(news_msts.reader_hit) as total_views')
            ->whereNotNull('reporters.country')
            ->whereRaw("TRIM(reporters.country) != ''")
            ->whereRaw("LOWER(TRIM(reporters.country)) != 'unknown'"))
            ->groupBy('area')
            ->orderByDesc('total_views')
            ->limit(8)
            ->get();
        $countryViewLabels = $countryViews->pluck('area')->toArray();
        $countryViewValues = $countryViews->pluck('total_views')->map(fn ($val) => (int) $val)->toArray();

        $divisionViews = $applyJoinFilters(DB::table('news_msts')
            ->leftJoin('reporters', 'reporters.id', '=', 'news_msts.reporter_id')
            ->selectRaw("COALESCE(NULLIF(reporters.state, ''), 'Unknown') as area")
            ->selectRaw('SUM(news_msts.reader_hit) as total_views')
            ->whereRaw('LOWER(reporters.country) = ?', ['bangladesh']))
            ->groupBy('area')
            ->orderByDesc('total_views')
            ->limit(8)
            ->get();
        $divisionViewLabels = $divisionViews->pluck('area')->toArray();
        $divisionViewValues = $divisionViews->pluck('total_views')->map(fn ($val) => (int) $val)->toArray();

        // ---- AI news pipeline ----
        $aiPipeline = ['total' => 0, 'draft' => 0, 'imported' => 0, 'failed' => 0, 'other' => 0];
        if (Schema::hasTable('ai_news_candidates')) {
            $aiRows = DB::table('ai_news_candidates')
                ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
                ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]))
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');
            foreach ($aiRows as $status => $count) {
                $key = array_key_exists($status, $aiPipeline) && $status !== 'total' ? $status : 'other';
                $aiPipeline[$key] += (int) $count;
                $aiPipeline['total'] += (int) $count;
            }
        }

        // ---- Polls & ads ----
        $activePolls = Poll::with('options')
            ->where('status', '1')
            ->when($languageId, fn ($q) => $q->where('language_id', $languageId))
            ->latest()
            ->limit(2)
            ->get();
        $adStats = [
            'total' => Advertisement::count(),
            'desktop' => Advertisement::where('large_status', 1)->count(),
            'mobile' => Advertisement::where('mobile_status', 1)->count(),
        ];

        // ---- Security & activity ----
        $security = ['logins' => 0, 'failed' => 0];
        $recentActivities = collect();
        if (Schema::hasTable('activity_log')) {
            $activityRange = DB::table('activity_log')
                ->when($start && $end, fn ($q) => $q->whereBetween('created_at', [$start, $end]));
            $security['failed'] = (clone $activityRange)->where('event', 'failed_login')->count();
            $security['logins'] = (clone $activityRange)
                ->where(fn ($q) => $q->where('event', 'login')->orWhere('log_name', 'Login'))
                ->count();
            $recentActivities = ActivityLog::with('user')->orderByDesc('id')->limit(7)->get();
        }

        // ---- Action center: things an editor should look at ----
        $allDrafts = (clone $postBaseQuery)->where('status', 0)->count();
        $actionItems = [
            ['label' => localize('pending_comments', 'Pending comments'), 'count' => $allPendingComments, 'icon' => 'fa-comment-dots', 'route' => 'comments.comments_manage', 'tone' => 'warning'],
            ['label' => localize('draft_posts', 'Draft posts'), 'count' => $allDrafts, 'icon' => 'fa-file-pen', 'route' => 'news.index', 'tone' => 'info'],
            ['label' => localize('ai_drafts_to_review', 'AI drafts to review'), 'count' => $aiPipeline['draft'], 'icon' => 'fa-robot', 'route' => 'ai-news.index', 'tone' => 'violet'],
            ['label' => localize('ai_generation_failed', 'AI generation failed'), 'count' => $aiPipeline['failed'], 'icon' => 'fa-triangle-exclamation', 'route' => 'ai-news.index', 'tone' => 'danger'],
            ['label' => localize('posts_without_image', 'Posts without image'), 'count' => (int) $health->no_image, 'icon' => 'fa-image', 'route' => 'news.index', 'tone' => 'danger'],
            ['label' => localize('failed_logins', 'Failed login attempts'), 'count' => $security['failed'], 'icon' => 'fa-shield-halved', 'route' => 'activity_log', 'tone' => 'danger'],
        ];

        $kpis = [
            'posts' => ['value' => $totalPosts, 'prev' => $prevPosts, 'delta' => $this->percentChange($totalPosts, $prevPosts)],
            'views' => ['value' => $periodViews, 'prev' => $prevViews, 'delta' => $this->percentChange($periodViews, $prevViews)],
            'comments' => ['value' => $totalComments, 'prev' => $prevComments, 'delta' => $this->percentChange($totalComments, $prevComments)],
            'subscribers' => ['value' => $newSubscribers, 'prev' => $prevSubscribers, 'delta' => $this->percentChange($newSubscribers, $prevSubscribers)],
        ];

        $rangeLabel = $start && $end
            ? $start->format('d M Y') . ' – ' . $end->format('d M Y')
            : localize('all_time', 'All time');

        $languages = Language::all();
        $categories = Category::onlyParents()->get();
        $reporters = Reporter::where('status', 1)->orderBy('name')->get();
        $appSettings = Application::first();

        if ($request->input('export') === 'csv') {
            return $this->exportDashboardCsv(compact(
                'rangeLabel', 'kpis', 'health', 'avgViews', 'scheduledPosts', 'pendingComments',
                'totalSubscribers', 'contentMix', 'totalVideoViews', 'totalStoryViews', 'totalProbashiViews',
                'totalBreaking', 'aiPipeline', 'security', 'topPosts', 'topCategories', 'topReporters'
            ));
        }

        return view('backend.layouts.home', compact(
            'filters',
            'rangeLabel',
            'languages',
            'categories',
            'reporters',
            'kpis',
            'today',
            'health',
            'totalPosts',
            'publishedPosts',
            'draftPosts',
            'scheduledPosts',
            'totalViews',
            'avgViews',
            'totalComments',
            'pendingComments',
            'totalSubscribers',
            'activeSubscribers',
            'newSubscribers',
            'totalUsers',
            'activeUsers',
            'totalReporters',
            'activeReporters',
            'totalVideos',
            'totalVideoViews',
            'totalStories',
            'totalStoryViews',
            'totalOpinions',
            'totalProbashi',
            'totalProbashiViews',
            'totalPhotoPosts',
            'totalBreaking',
            'contentMix',
            'trendLabels',
            'trendPosts',
            'trendViews',
            'trendComments',
            'trendGranularity',
            'viewsTrackedSince',
            'viewsPartial',
            'heatmapSeries',
            'peakHour',
            'peakDay',
            'postsPerDay',
            'categoryChartLabels',
            'categoryChartViews',
            'countryViews',
            'countryViewLabels',
            'countryViewValues',
            'divisionViewLabels',
            'divisionViewValues',
            'topPosts',
            'latestPosts',
            'popularPosts',
            'latestDrafts',
            'recentComments',
            'topCategories',
            'topReporters',
            'aiPipeline',
            'activePolls',
            'adStats',
            'security',
            'recentActivities',
            'actionItems',
            'appSettings'
        ));
    }

    /**
     * The period of equal length immediately before [start, end], used for "vs previous period" deltas.
     */
    private function previousPeriod(?Carbon $start, ?Carbon $end): array
    {
        if (! $start || ! $end) {
            return [null, null];
        }

        $days = max(1, (int) round($start->diffInDays($end)));

        return [$start->copy()->subDays($days), $start->copy()->subSecond()];
    }

    /**
     * Sum of recorded views between two moments for posts matching the base query's filters.
     * A null range means all time.
     */
    private function trackedViews($postBaseQuery, ?Carbon $from, ?Carbon $to): int
    {
        if (! Schema::hasTable('news_view_stats')) {
            return 0;
        }

        return (int) DB::table('news_view_stats')
            ->whereIn('news_mst_id', (clone $postBaseQuery)->select('id'))
            ->when($from && $to, fn ($q) => $q
                ->whereBetween('view_date', [$from->toDateString(), $to->toDateString()])
                ->whereRaw('TIMESTAMP(view_date, MAKETIME(view_hour, 0, 0)) BETWEEN ? AND ?', [$from->copy()->startOfHour(), $to]))
            ->sum('views');
    }

    private function percentChange(int|float $current, int|float|null $previous): ?float
    {
        if ($previous === null) {
            return null;
        }
        if ((float) $previous === 0.0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round(($current - $previous) / $previous * 100, 1);
    }

    private function exportDashboardCsv(array $d)
    {
        $filename = 'dashboard-report-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel renders Bangla correctly

            fputcsv($out, ['Dashboard report', $d['rangeLabel']]);
            fputcsv($out, ['Generated at', now()->format('Y-m-d H:i')]);
            fputcsv($out, []);

            fputcsv($out, ['Summary', 'Current period', 'Previous period', 'Change %']);
            foreach (['posts' => 'Posts', 'views' => 'Views', 'comments' => 'Comments', 'subscribers' => 'New subscribers'] as $key => $label) {
                $k = $d['kpis'][$key];
                fputcsv($out, [$label, $k['value'], $k['prev'] ?? '-', $k['delta'] ?? '-']);
            }
            fputcsv($out, []);

            $h = $d['health'];
            fputcsv($out, ['Content health', 'Count']);
            foreach ([
                'Published' => $h->published, 'Drafts' => $h->drafts, 'Scheduled' => $d['scheduledPosts'],
                'Featured' => $h->featured, 'Recommended' => $h->recommended, 'Auto posts' => $h->auto_posts,
                'Indexed' => $h->indexed, 'Shared to social' => $h->social, 'Without image' => $h->no_image,
                'Without reporter' => $h->no_reporter, 'Zero views' => $h->zero_views, 'Average views' => $d['avgViews'],
                'Pending comments' => $d['pendingComments'], 'Total subscribers' => $d['totalSubscribers'],
                'Breaking news' => $d['totalBreaking'], 'Video views' => $d['totalVideoViews'],
                'Story views' => $d['totalStoryViews'], 'Probashi views' => $d['totalProbashiViews'],
                'Failed logins' => $d['security']['failed'],
            ] as $label => $value) {
                fputcsv($out, [$label, $value]);
            }
            fputcsv($out, []);

            fputcsv($out, ['Content mix', 'Count']);
            foreach ($d['contentMix'] as $label => $value) {
                fputcsv($out, [$label, $value]);
            }
            fputcsv($out, []);

            fputcsv($out, ['AI pipeline', 'Count']);
            foreach ($d['aiPipeline'] as $label => $value) {
                fputcsv($out, [ucfirst($label), $value]);
            }
            fputcsv($out, []);

            fputcsv($out, ['Top posts', 'Category', 'Reporter', 'Published', 'Views']);
            foreach ($d['topPosts'] as $post) {
                fputcsv($out, [
                    strip_tags($post->title),
                    $post->category?->category_name,
                    $post->reporterBy?->name,
                    optional($post->publish_date)->format('Y-m-d H:i') ?? $post->publish_date,
                    (int) $post->reader_hit,
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['Category', 'Posts', 'Views', 'Avg views']);
            foreach ($d['topCategories'] as $cat) {
                fputcsv($out, [$cat->category_name, $cat->total_posts, $cat->total_views, $cat->total_posts ? round($cat->total_views / $cat->total_posts) : 0]);
            }
            fputcsv($out, []);

            fputcsv($out, ['Reporter', 'Posts', 'Views', 'Avg views']);
            foreach ($d['topReporters'] as $rep) {
                fputcsv($out, [$rep->name, $rep->total_posts, $rep->total_views, $rep->total_posts ? round($rep->total_views / $rep->total_posts) : 0]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function staffHome()
    {
        return redirect()->route('myProfile');
    }

    public function empProfile()
    {
        return view('auth.profile-info');
    }

    public function allClear()
    {
        Artisan::call('route:clear');
        Artisan::call('optimize:clear');
        Artisan::call('storage:unlink');
        Artisan::call('module:asset-link');
        Artisan::call('storage:link');

        return redirect()->intended();
    }

    // myProfile
    public function myProfile()
    {
        $months           = '';
        $readHit          = '';
        $yearlyPost       = '';
        $monthly_comments = '';
        $year             = date('Y');
        $numbery          = date('y');
        $prevyear         = $numbery - 1;
        $prevyearformat   = $year - 1;
        $syear            = '';
        $syearformat      = '';

        $month_names    = [];
        $read_hits_data = [];

        for ($k = 1; $k < 13; $k++) {

            $month = date('m', strtotime("+$k month"));
            $gety  = date('y', strtotime("+$k month"));

            if ($gety == $numbery) {
                $syear       = $prevyear;
                $syearformat = $prevyearformat;
            } else {
                $syear       = $numbery;
                $syearformat = $year;
            }

            $monthlyReadHit = $this->readHit($syearformat, $month);
            $comments       = $this->comments($syearformat, $month);

            $monthly_comments .= ($comments->total_comment ? $comments->total_comment : 0) . ', ';

            if ($readHit == '') {
                $readHit .= $monthlyReadHit->read_hit ? $monthlyReadHit->read_hit : 0;
                $read_hits_data[] = $monthlyReadHit->read_hit ? (int) $monthlyReadHit->read_hit : 0;
            } else {
                $readHit .= ', ' . ($monthlyReadHit->read_hit ? $monthlyReadHit->read_hit : 0);
                $read_hits_data[] = $monthlyReadHit->read_hit ? (int) $monthlyReadHit->read_hit : 0;
            }

            $yearlyPost .= ($monthlyReadHit->total_post ? $monthlyReadHit->total_post : 0) . ', ';

            if ($months == '') {
                $months .= "'" . date("F-" . $syear, strtotime("+$k month")) . "'";
                $month_names[] = date("F-" . $syear, strtotime("+$k month"));
            } else {
                $months .= " , '" . date("F-" . $syear, strtotime("+$k month")) . "'";
                $month_names[] = date("F-" . $syear, strtotime("+$k month"));
            }

        }

        $data["monthly_comments"]  = $monthly_comments  = trim($monthly_comments, ',');
        $data["yearlyPost"]        = $yearlyPost        = trim($yearlyPost, ',');
        $data["readHit"]           = $readHit           = trim($readHit, ',');
        $data["months"]            = $months            = trim($months, ',');
        $data['total_comment']     = $total_comment     = $this->last_year_comments();
        $data['yearly_total_post'] = $yearly_total_post = $this->last_year_readhit_totapost();

        $date               = date('y-m-d');
        $data['total_post'] = $total_post = NewsMst::count();

        $data['today_post'] = $today_post = NewsMst::where('publish_date', $date)->count();

        $data['total_subscribers'] = $total_subscribers = Subscription::count();
        $data['today_subscribers'] = $today_subscribers = Subscription::whereRaw('DATE(subscription_date) = ?', [date('Y-m-d')])->count();

        $data['total_comments'] = $total_comments = CommentsInfo::count();
        $data['today_comments'] = $today_comments = CommentsInfo::whereRaw('DATE(com_date_time) = ?', [date('Y-m-d')])->count();

        $data['total_hit'] = $total_hit = NewsMst::select(DB::raw('SUM(reader_hit) as total'))->first();

        $data['user'] = $user = $this->user_reporter();

        $data['latest_post']  = $latest_posts  = $this->latest_post();
        $data['populer_post'] = $populer_posts = $this->populer_post();

        $data['lastWeekPost']     = $lastWeekPost     = $this->lastWeekPost();
        $data['lastWeekComments'] = $lastWeekComments = $this->lastWeekComments();

        $data['month_names']    = $month_names    = json_encode($month_names);
        $data['read_hits_data'] = $read_hits_data = json_encode($read_hits_data);

        return view('backend.layouts.emp-dashboard', compact(
            'monthly_comments',
            'yearlyPost',
            'readHit',
            'months',
            'total_comment',
            'yearly_total_post',
            'total_post',
            'today_post',
            'total_subscribers',
            'today_subscribers',
            'total_comments',
            'today_comments',
            'total_hit',
            'user',
            'latest_posts',
            'populer_posts',
            'lastWeekPost',
            'lastWeekComments',
            'month_names',
            'read_hits_data'
        ));
    }

    // editMyProfile
    public function editMyProfile()
    {
        return view('auth.edit-profile');
    }

    public function lastWeekComments()
    {
        $oneWeekAgo = Carbon::now()->subWeek()->toDateTimeString();
        $now        = Carbon::now()->toDateTimeString();

        $numRows = NewsComment::whereRaw('DATE(created_at) BETWEEN ? AND ?', [$oneWeekAgo, $now])->count();

        return $numRows;
    }

    public function lastWeekPost()
    {
        $oneWeekAgo = Carbon::now()->subWeek()->toDateTimeString();
        $now        = Carbon::now()->toDateTimeString();

        $result = NewsMst::select(
            DB::raw('SUM(reader_hit) as read_hit'),
            DB::raw('COUNT(news_id) as total_post')
        )
            ->whereBetween('publish_date', [$oneWeekAgo, $now])
            ->first();

        if ($result) {
            return $result;
        }

        return (object) ['total_post' => 0, 'read_hit' => 0];

    }

    public function populer_post()
    {
        $today_date = date('Y-m-d');

        $result = NewsMst::select(
            'news_msts.reader_hit',
            'news_msts.news_id',
            'news_msts.encode_title',
            'news_msts.stitle',
            'news_msts.title',
            'news_msts.page',
            'news_msts.image',
            'news_msts.videos',
            'news_msts.reader_hit',
            'news_msts.time_stamp',
            'news_msts.image_alt',
            'news_msts.reader_hit',
            'news_msts.post_date',
            'news_msts.news',
            'users.id as user_id',
            'users.full_name as name',
            'news_msts.image_base_url',
            'users.profile_image as photo',
            'categories.category_name',
            'photo_libraries.thumb_image'
        )
            ->join('users', 'users.id', '=', 'news_msts.post_by')
            ->join('categories', function ($join) {
                $join->on('categories.slug', '=', 'news_msts.page')
                    ->where('categories.language_id', get_language_id());
            })
            ->leftJoin('photo_libraries', 'photo_libraries.actual_image_name', '=', 'news_msts.image')
            ->where('news_msts.publish_date', $today_date)
            ->orderBy('news_msts.reader_hit', 'desc')
            ->limit(30)
            ->get();

        if ($result->isNotEmpty()) {

            return $result;

        } else {

            $result = NewsMst::select(
                'news_msts.reader_hit',
                'news_msts.news_id',
                'news_msts.encode_title',
                'news_msts.stitle',
                'news_msts.title',
                'news_msts.page',
                'news_msts.image',
                'news_msts.videos',
                'news_msts.reader_hit',
                'news_msts.time_stamp',
                'news_msts.image_alt',
                'news_msts.reader_hit',
                'news_msts.post_date',
                'news_msts.news',
                'users.id as user_id',
                'users.full_name as name',
                'news_msts.image_base_url',
                'users.profile_image as photo',
                'categories.category_name',
                'photo_libraries.thumb_image'
            )
                ->join('users', 'users.id', '=', 'news_msts.post_by')
                ->join('categories', function ($join) {
                    $join->on('categories.slug', '=', 'news_msts.page')
                        ->where('categories.language_id', get_language_id());
                })
                ->leftJoin('photo_libraries', 'photo_libraries.actual_image_name', '=', 'news_msts.image')
                ->orderBy('news_msts.reader_hit', 'desc')
                ->limit(30)
                ->get();

            return $result;
        }

    }

    public function latest_post()
    {
        $result = NewsMst::select(
            'news_msts.image_base_url',
            'news_msts.news_id',
            'news_msts.encode_title',
            'news_msts.title',
            'news_msts.image',
            'news_msts.reader_hit',
            'news_msts.videos',
            'news_msts.page',
            'news_msts.time_stamp',
            'news_msts.post_date',
            'news_msts.news',
            'news_msts.post_by',
            'news_msts.image_alt',
            'users.id',
            'users.profile_image as photo',
            'users.full_name as name',
            'users.id as user_id',
            'categories.category_name',
            'photo_libraries.thumb_image'
        )
            ->join('users', 'users.id', '=', 'news_msts.post_by')
            ->join('categories', function ($join) {
                $join->on('categories.slug', '=', 'news_msts.page')
                    ->where('categories.language_id', get_language_id());
            })
            ->leftJoin('photo_libraries', 'photo_libraries.actual_image_name', '=', 'news_msts.image')
            ->where('news_msts.is_latest', 1)
            ->where('news_msts.status', 1)
            ->orderBy('news_msts.publish_date', 'desc')
            ->limit(30)
            ->get();

        return $result;
    }

    public function user_reporter()
    {
        $totalCounts = User::select(
            DB::raw("COUNT(IF(user_type_id = 1, user_type_id, NULL)) AS total_users"),
            DB::raw("COUNT(IF(user_type_id = 2, user_type_id, NULL)) AS total_reporter")
        )->first();

        return $totalCounts;
    }

    public function last_year_readhit_totapost()
    {
        $result = NewsMst::select(DB::raw('SUM(reader_hit) as read_hit, COUNT(news_id) as total_post'))
            ->whereRaw('`publish_date` BETWEEN DATE_SUB(NOW(), INTERVAL 1 YEAR) AND NOW()')
            ->first();

        if ($result) {
            return $result;
        }

        return (object) ['read_hit' => 0, 'total_post' => 0];
    }

    public function last_year_comments()
    {
        $result = NewsComment::select(DB::raw('COUNT(id) as comments'))
            ->where('created_at', '>=', DB::raw('NOW() - INTERVAL 1 YEAR'))
            ->first();

        return $result;
    }

    public function readHit($year, $month)
    {

        $result = NewsMst::select(DB::raw('SUM(reader_hit) as read_hit'), DB::raw('COUNT(news_id) as total_post'))
            ->whereYear('publish_date', $year)
            ->whereMonth('publish_date', $month)
            ->groupBy(DB::raw('YEAR(publish_date), MONTH(publish_date)'))
            ->first();

        if ($result) {
            return (object) ['read_hit' => $result->read_hit, 'total_post' => $result->total_post];
            return $result;
        }

        return (object) ['read_hit' => 0, 'total_post' => 0];
    }

    public function comments($year, $month)
    {

        $result = NewsComment::select(DB::raw('COUNT(id) as total_comment'))
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->groupBy(DB::raw('YEAR(created_at), MONTH(created_at)'))
            ->first();

        if ($result) {
            return $result;
        }

        return (object) ['total_comment' => 0];
    }

    private function resolveDateRange(?string $range, ?string $fromDate, ?string $toDate): array
    {
        if ($fromDate && $toDate) {
            try {
                $start = Carbon::parse($fromDate)->startOfDay();
                $end = Carbon::parse($toDate)->endOfDay();
                return [$start, $end];
            } catch (\Throwable $e) {
                // fall back to range presets
            }
        }

        $range = $range ?: '30d';
        $now = Carbon::now();

        switch ($range) {
            case 'today':
                return [$now->copy()->startOfDay(), $now->copy()->endOfDay()];
            case '7d':
                return [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()];
            case '30d':
                return [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay()];
            case '90d':
                return [$now->copy()->subDays(89)->startOfDay(), $now->copy()->endOfDay()];
            case 'ytd':
                return [$now->copy()->startOfYear(), $now->copy()->endOfDay()];
            case 'all':
                return [null, null];
            default:
                return [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay()];
        }
    }

    /**
     * Build the posts / views / comments trend with a bucket size that fits the range:
     * hourly (<= 2 days), daily (<= 62 days), weekly (<= 210 days), otherwise monthly.
     *
     * Views come from news_view_stats (actual reads per hour), not from news_msts.reader_hit,
     * which is a lifetime counter with no time dimension.
     */
    private function buildTrendData($postQuery, $commentQuery, Carbon $start, Carbon $end): array
    {
        $spanDays = $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) + 1;
        $granularity = match (true) {
            $spanDays <= 2 => 'hour',
            $spanDays <= 62 => 'day',
            $spanDays <= 210 => 'week',
            default => 'month',
        };

        // Bucket key for any timestamp, and the ordered list of buckets with labels.
        $keyFor = function (Carbon $dt) use ($granularity) {
            return match ($granularity) {
                'hour' => $dt->format('Y-m-d H'),
                'day' => $dt->format('Y-m-d'),
                'week' => $dt->copy()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d'),
                'month' => $dt->format('Y-m'),
            };
        };

        $buckets = [];
        $cursor = match ($granularity) {
            'hour' => $start->copy()->startOfHour(),
            'day' => $start->copy()->startOfDay(),
            'week' => $start->copy()->startOfWeek(Carbon::SATURDAY),
            'month' => $start->copy()->startOfMonth(),
        };
        while ($cursor <= $end) {
            $label = match ($granularity) {
                'hour' => $spanDays > 1 ? $cursor->format('d M, H:00') : $cursor->format('H:00'),
                'day' => $cursor->format('d M'),
                'week' => $cursor->format('d M'),
                'month' => $cursor->format('M Y'),
            };
            $buckets[$keyFor($cursor)] = ['label' => $label, 'posts' => 0, 'views' => 0, 'comments' => 0];
            match ($granularity) {
                'hour' => $cursor->addHour(),
                'day' => $cursor->addDay(),
                'week' => $cursor->addWeek(),
                'month' => $cursor->addMonthNoOverflow(),
            };
        }

        $add = function ($rows, string $metric) use (&$buckets, $keyFor) {
            foreach ($rows as $row) {
                $key = $keyFor(Carbon::parse($row->bucket_at));
                if (isset($buckets[$key])) {
                    $buckets[$key][$metric] += (int) $row->total;
                }
            }
        };

        // Aggregate in SQL at hour (hourly mode) or day level, then fold into buckets in PHP.
        $postExpr = $granularity === 'hour'
            ? "DATE_FORMAT(publish_date, '%Y-%m-%d %H:00:00')"
            : 'DATE(publish_date)';
        $add((clone $postQuery)
            ->where('status', 1)
            ->whereBetween('publish_date', [$start, $end])
            ->selectRaw("$postExpr as bucket_at, COUNT(*) as total")
            ->groupBy('bucket_at')
            ->toBase()
            ->get(), 'posts');

        $commentExpr = $granularity === 'hour'
            ? "DATE_FORMAT(created_at, '%Y-%m-%d %H:00:00')"
            : 'DATE(created_at)';
        $add((clone $commentQuery)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw("$commentExpr as bucket_at, COUNT(*) as total")
            ->groupBy('bucket_at')
            ->toBase()
            ->get(), 'comments');

        $viewsTrackedSince = null;
        if (Schema::hasTable('news_view_stats')) {
            $viewExpr = $granularity === 'hour'
                ? "CONCAT(view_date, ' ', LPAD(view_hour, 2, '0'), ':00:00')"
                : 'view_date';
            $viewRows = DB::table('news_view_stats')
                ->whereIn('news_mst_id', (clone $postQuery)->select('id'))
                ->whereBetween('view_date', [$start->toDateString(), $end->toDateString()])
                ->when($granularity === 'hour', function ($q) use ($start, $end) {
                    // Trim partial first/last days to the exact hours in range.
                    $q->whereRaw('TIMESTAMP(view_date, MAKETIME(view_hour, 0, 0)) BETWEEN ? AND ?', [
                        $start->copy()->startOfHour(), $end,
                    ]);
                })
                ->selectRaw("$viewExpr as bucket_at, SUM(views) as total")
                ->groupBy('bucket_at')
                ->get();
            $add($viewRows, 'views');

            $firstTracked = DB::table('news_view_stats')->min('view_date');
            $viewsTrackedSince = $firstTracked ? Carbon::parse($firstTracked) : Carbon::today();
        }

        return [
            array_column($buckets, 'label'),
            array_column($buckets, 'posts'),
            array_column($buckets, 'views'),
            array_column($buckets, 'comments'),
            $granularity,
            $viewsTrackedSince,
        ];
    }

}
