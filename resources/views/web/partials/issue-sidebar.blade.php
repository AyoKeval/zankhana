@php
    use Illuminate\Support\Facades\DB;

    // Fetch publication stats grouped by year and month from DB
    $issueStats = DB::table('tbl_books')
        ->where('is_del', 0)
        ->where('is_active', 1)
        ->whereNotNull('published_at')
        ->when(!empty($selectedType), fn($q) => $q->where('category', $selectedType))
        ->selectRaw('YEAR(published_at) AS year, MONTH(published_at) AS month, COUNT(*) AS total_books')
        ->groupByRaw('YEAR(published_at), MONTH(published_at)')
        ->orderByRaw('year ASC, month ASC')
        ->get();

    $baseIssueRoute = !empty($selectedType) ? route('book', $selectedType) : route('book.index');

    // Dynamic array of distinct years present in the database: e.g. [1923, 1924, 1925, 1926, 2026]
    $years = $issueStats->pluck('year')->unique()->values()->all();

    if (empty($years)) {
        $years = [(int) date('Y')];
    }

    // Map publication counts: [year][month] => count, and total per year
    $monthCounts = [];
    $yearTotals = [];

    foreach ($issueStats as $stat) {
        $y = (int) $stat->year;
        $m = (int) $stat->month;
        $total = (int) $stat->total_books;

        $monthCounts[$y][$m] = $total;
        $yearTotals[$y] = ($yearTotals[$y] ?? 0) + $total;
    }

    $selectedYear = request('year');
    $selectedMonth = request('month');
    $selectedVolume = request('volume');
    $selectedIssue = request('issue');

    // Determine active expanded year in accordion
    $activeYear = $selectedYear
        ? (int) $selectedYear
        : ($selectedVolume && isset($years[(int) $selectedVolume - 1])
            ? (int) $years[(int) $selectedVolume - 1]
            : null);

    $monthNames = [
        1 => 'January',
        2 => 'February',
        3 => 'March',
        4 => 'April',
        5 => 'May',
        6 => 'June',
        7 => 'July',
        8 => 'August',
        9 => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December',
    ];
@endphp

<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden" id="issueArchiveWidget">
    <!-- Header with Orange Academic Journal Theme -->
    <div
        class="bg-ugcOrange text-white px-4 py-3 flex items-center justify-between border-b border-orange-600/30 shadow-inner">
        <div class="flex items-center gap-2">
            <svg class="size-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
            </svg>
            <h3 class="font-bold text-sm sm:text-base tracking-wide text-white">Issue</h3>
        </div>
    </div>

    <!-- Volumes Accordion List (Generated dynamically from database years) -->
    <div class="p-2 space-y-1 bg-stone-50/50 max-h-[500px] overflow-y-auto">
        @foreach ($years as $index => $y)
            @php
                $volNum = $index + 1;
                $volTotal = $yearTotals[$y] ?? 0;
                $isExpanded = $activeYear === $y;
            @endphp
            <div
                class="volume-item rounded-lg border border-gray-200/80 bg-white overflow-hidden shadow-2xs transition">
                <!-- Volume Header Button -->
                <button type="button" onclick="toggleVolumeAccordion({{ $volNum }})"
                    id="volume-btn-{{ $volNum }}"
                    class="w-full text-left px-3 py-2 flex items-center justify-between gap-2 text-xs sm:text-sm font-semibold transition hover:bg-orange-50/60 {{ $isExpanded ? 'bg-orange-50/80 text-ugcOrange border-b border-gray-100' : 'text-gray-800' }}">
                    <div class="flex items-center gap-2 truncate">
                        <svg id="volume-arrow-{{ $volNum }}"
                            class="size-3.5 shrink-0 transition-transform duration-200 {{ $isExpanded ? 'rotate-90 text-ugcOrange' : 'text-gray-400' }}"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="truncate">Volume {{ $volNum }} - year {{ $y }}</span>
                    </div>
                    <span
                        class="text-[10px] font-mono font-normal shrink-0 {{ $isExpanded ? 'text-ugcOrange font-bold' : ($volTotal > 0 ? 'text-gray-700 font-semibold' : 'text-gray-400') }}">
                        ({{ sprintf('%02d', $volTotal) }})
                    </span>
                </button>

                <!-- 12 Issues List (Month 1-12) -->
                <div id="volume-panel-{{ $volNum }}"
                    class="volume-panel px-2 py-2 bg-white space-y-1 border-t border-gray-50 {{ $isExpanded ? '' : 'hidden' }}">
                    <ul class="space-y-0.5 text-xs font-medium">
                        @for ($m = 1; $m <= 12; $m++)
                            @php
                                $count = $monthCounts[$y][$m] ?? 0;
                                $isSelected =
                                    ($selectedYear == $y || $selectedVolume == $volNum) &&
                                    ($selectedMonth == $m || $selectedIssue == $m);
                            @endphp
                            <li>
                                <a href="{{ $baseIssueRoute }}?year={{ $y }}&month={{ $m }}&volume={{ $volNum }}&issue={{ $m }}"
                                    class="group flex items-center justify-between px-2.5 py-1 rounded transition-colors {{ $isSelected ? 'bg-ugcOrange text-white font-bold shadow-xs' : 'hover:bg-orange-50 hover:text-ugcOrange' }}">
                                    <span class="flex items-center gap-1.5">
                                        <span class="text-[11px]">•</span>
                                        <span>Issue {{ $m }}</span>
                                    </span>

                                    <span class="text-[10px] font-mono font-normal">
                                        ({{ sprintf('%02d', $count) }})
                                    </span>
                                </a>
                            </li>
                        @endfor
                    </ul>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Quick Footer Action -->
    @if ($selectedYear || $selectedMonth || $selectedVolume || $selectedIssue)
        <div class="p-2 border-t border-gray-100 bg-gray-50 text-center">
            <a href="{{ $baseIssueRoute }}"
                class="text-xs font-semibold text-ugcOrange hover:underline inline-flex items-center gap-1">
                <span>✕ Clear Volume/Issue Filter</span>
            </a>
        </div>
    @endif
</div>

<script>
    function toggleVolumeAccordion(volNum) {
        const panel = document.getElementById(`volume-panel-${volNum}`);
        const arrow = document.getElementById(`volume-arrow-${volNum}`);
        const btn = document.getElementById(`volume-btn-${volNum}`);

        if (!panel) return;

        const isHidden = panel.classList.contains('hidden');

        // Toggle clicked panel
        if (isHidden) {
            panel.classList.remove('hidden');
            arrow.classList.add('rotate-90', 'text-ugcOrange');
            arrow.classList.remove('text-gray-400');
            btn.classList.add('bg-orange-50/80', 'text-ugcOrange', 'border-b', 'border-gray-100');
        } else {
            panel.classList.add('hidden');
            arrow.classList.remove('rotate-90', 'text-ugcOrange');
            arrow.classList.add('text-gray-400');
            btn.classList.remove('bg-orange-50/80', 'text-ugcOrange', 'border-b', 'border-gray-100');
        }
    }
</script>
