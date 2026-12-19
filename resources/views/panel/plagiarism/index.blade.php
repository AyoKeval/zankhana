@extends('layouts.panel')

@section('content')
    <!-- Page Header -->
    <x-ui.page-header title="{{ $pageTitle ?? 'Plagiarism Checker Tools' }}"
        description="Launch external plagiarism scanners, inspect manuscript text word counts, and track originality clearance."
        :breadcrumbs="['Dashboard' => route('panel.dashboard'), 'Plagiarism Tools' => '']">
        <x-slot:actions>
            <x-ui.button variant="outline" size="sm" icon="book-open" href="{{ route('panel.books') }}">
                All Books
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Status Summary Pills -->
    <div class="flex items-center gap-2 mb-6 flex-wrap">
        <a href="{{ route('panel.plagiarism') }}"
            class="kt-btn kt-btn-sm {{ empty($selectedStatus) ? 'kt-btn-primary' : 'kt-btn-outline' }} rounded-lg font-medium inline-flex items-center gap-2">
            <span>All Manuscripts</span>
            <span class="kt-badge kt-badge-sm {{ empty($selectedStatus) ? '' : 'kt-badge-outline' }} rounded-md">
                {{ ($pendingCount ?? 0) + ($clearedCount ?? 0) + ($flaggedCount ?? 0) }}
            </span>
        </a>
        <a href="{{ route('panel.plagiarism', ['status' => 'pending']) }}"
            class="kt-btn kt-btn-sm {{ ($selectedStatus ?? '') === 'pending' ? 'kt-btn-primary' : 'kt-btn-outline' }} rounded-lg font-medium inline-flex items-center gap-2">
            <span class="size-2 rounded-full bg-yellow-500"></span>
            <span>Pending</span>
            <span class="kt-badge kt-badge-sm kt-badge-warning kt-badge-outline rounded-md">{{ $pendingCount ?? 0 }}</span>
        </a>
        <a href="{{ route('panel.plagiarism', ['status' => 'cleared']) }}"
            class="kt-btn kt-btn-sm {{ ($selectedStatus ?? '') === 'cleared' ? 'kt-btn-primary' : 'kt-btn-outline' }} rounded-lg font-medium inline-flex items-center gap-2">
            <span class="size-2 rounded-full bg-green-500"></span>
            <span>Cleared</span>
            <span class="kt-badge kt-badge-sm kt-badge-success kt-badge-outline rounded-md">{{ $clearedCount ?? 0 }}</span>
        </a>
        <a href="{{ route('panel.plagiarism', ['status' => 'flagged']) }}"
            class="kt-btn kt-btn-sm {{ ($selectedStatus ?? '') === 'flagged' ? 'kt-btn-primary' : 'kt-btn-outline' }} rounded-lg font-medium inline-flex items-center gap-2">
            <span class="size-2 rounded-full bg-red-500"></span>
            <span>Flagged</span>
            <span
                class="kt-badge kt-badge-sm kt-badge-destructive kt-badge-outline rounded-md">{{ $flaggedCount ?? 0 }}</span>
        </a>
    </div>

    <!-- External Plagiarism Checker Tools Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        @foreach ($tools as $tool)
            <div class="p-4 rounded-xl border border-border bg-background shadow-2xs flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <h3 class="text-sm font-bold text-foreground">{{ $tool['name'] }}</h3>
                        <span class="kt-badge kt-badge-xs kt-badge-primary kt-badge-outline">{{ $tool['badge'] }}</span>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {{ $tool['description'] }}
                    </p>
                </div>
                <a href="{{ $tool['url'] }}" target="_blank" rel="noopener noreferrer"
                    class="kt-btn kt-btn-outline kt-btn-sm justify-between w-full">
                    <span>Open Checker</span>
                    <i class="ki-filled ki-exit-up-right text-xs"></i>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Quick Text & Word-Count Scratchpad -->
    <div class="mb-6">
        <x-ui.card title="Manuscript Text Scratchpad"
            description="Paste manuscript text below to check word count before pasting into online plagiarism tools.">
            <div class="space-y-3">
                <textarea id="plagiarismScratchpad" rows="4"
                    placeholder="Paste abstract or manuscript paragraphs here to inspect word count and copy cleanly..."
                    class="w-full rounded-lg border border-input bg-background px-3.5 py-2.5 text-sm text-foreground focus:outline-none focus:border-primary"></textarea>
                <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-muted-foreground">
                    <div class="flex items-center gap-4">
                        <span>Words: <strong id="scratchWordCount" class="text-foreground">0</strong></span>
                        <span>Characters: <strong id="scratchCharCount" class="text-foreground">0</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="clearScratchpad()" class="kt-btn kt-btn-outline kt-btn-xs">
                            Clear
                        </button>
                        <button type="button" onclick="copyScratchpad()" class="kt-btn kt-btn-primary kt-btn-xs">
                            <i class="ki-filled ki-copy"></i>
                            <span>Copy Text</span>
                        </button>
                    </div>
                </div>
            </div>
        </x-ui.card>
    </div>

    <!-- Manuscripts Screening Queue -->
    <x-ui.card title="Manuscript Screening Queue"
        description="Open any manuscript to extract PDF text and record its verified similarity percentage.">
        <div class="overflow-x-auto">
            <table class="kt-table w-full text-left border-collapse">
                <thead>
                    <tr
                        class="border-b border-border text-xs uppercase tracking-wider text-muted-foreground font-semibold bg-muted/20">
                        <th class="py-3.5 px-4 w-12 text-center">#</th>
                        <th class="py-3.5 px-4">Title &amp; Author</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Similarity</th>
                        <th class="py-3.5 px-4">Checked On</th>
                        <th class="py-3.5 px-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($books as $index => $book)
                        @php
                            $pStatus = $book->plagiarism_status ?? 'pending';
                            $pMeta = $statuses[$pStatus] ?? $statuses['pending'];
                        @endphp
                        <tr class="hover:bg-muted/30 transition">
                            <td class="py-3.5 px-4 text-center text-xs text-muted-foreground font-mono">
                                {{ $books->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-4">
                                <a href="{{ route('panel.books.show', $book->id) }}"
                                    class="font-semibold text-foreground hover:text-primary transition block">
                                    {{ $book->title }}
                                </a>
                                <span class="text-xs text-muted-foreground">by {{ $book->author }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <x-ui.badge :variant="$pMeta['variant']" outline="true">
                                    {{ $pMeta['label'] }}
                                </x-ui.badge>
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono font-semibold text-foreground">
                                {{ $book->similarity_score !== null ? number_format($book->similarity_score, 1) . '%' : '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-muted-foreground whitespace-nowrap">
                                {{ $book->plagiarism_checked_at ? $book->plagiarism_checked_at->format('d M, Y') : 'Not checked' }}
                            </td>
                            <td class="py-3.5 px-4 text-end">
                                <x-ui.button variant="outline" size="xs" icon="eye"
                                    href="{{ route('panel.books.show', $book->id) }}#plagiarismForm">
                                    Screen &amp; Log
                                </x-ui.button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-muted-foreground text-sm">
                                No manuscripts found for this filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-slot:footer>
            <div class="text-xs text-muted-foreground font-medium">
                Showing <span class="text-foreground font-semibold">{{ $books->firstItem() ?? 0 }}</span> to
                <span class="text-foreground font-semibold">{{ $books->lastItem() ?? 0 }}</span> of
                <span class="text-foreground font-semibold">{{ $books->total() ?? 0 }}</span> records
            </div>
            <div>
                {{ $books->links('vendor.pagination') }}
            </div>
        </x-slot:footer>
    </x-ui.card>
@endsection

@section('scripts')
    <script>
        const scratchpad = document.getElementById('plagiarismScratchpad');
        const wordEl = document.getElementById('scratchWordCount');
        const charEl = document.getElementById('scratchCharCount');

        function updateScratchCounts() {
            const text = scratchpad.value;
            const trimmed = text.trim();
            wordEl.textContent = trimmed ? trimmed.split(/\s+/).length.toLocaleString() : '0';
            charEl.textContent = text.length.toLocaleString();
        }

        if (scratchpad) {
            scratchpad.addEventListener('input', updateScratchCounts);
        }

        function clearScratchpad() {
            scratchpad.value = '';
            updateScratchCounts();
        }

        function copyScratchpad() {
            if (!scratchpad.value.trim()) return;
            navigator.clipboard.writeText(scratchpad.value).then(() => {
                alert('Text copied to clipboard.');
            });
        }
    </script>
@endsection
