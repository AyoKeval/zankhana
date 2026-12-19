@extends('layouts.panel')

@section('content')
    <!-- Page Header -->
    <x-ui.page-header title="Book Details"
        description="Comprehensive information and document inspection for {{ $book->title }}." :breadcrumbs="[
            'Dashboard' => route('panel.dashboard'),
            'Books' => route('panel.books'),
            $book->title => '',
        ]">
        <x-slot:actions>
            <x-ui.button variant="primary" size="sm" icon="notepad-edit" href="{{ route('panel.books.edit', $book->id) }}">
                Edit Book
            </x-ui.button>
            <x-ui.button variant="outline" size="sm" icon="arrow-left" href="{{ route('panel.books') }}">
                Back to List
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Main Content 2-Column Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Book Metadata -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            <x-ui.card title="Manuscript Information" description="Editorial metadata and publication status.">
                <x-slot:toolbar>
                    <x-ui.badge :variant="$book->is_active ? 'success' : 'warning'" outline="true">
                        {{ $book->is_active ? 'Published' : 'Draft' }}
                    </x-ui.badge>
                </x-slot:toolbar>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Title -->
                    <div class="sm:col-span-2 p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Title of Work
                        </span>
                        <h2 class="text-lg font-bold text-foreground leading-snug">{{ $book->title }}</h2>
                    </div>

                    <!-- Author -->
                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Author(s)
                        </span>
                        <div class="text-base font-semibold text-foreground flex items-center gap-2">
                            <i class="ki-filled ki-profile-circle text-primary"></i>
                            {{ $book->author }}
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Category
                        </span>
                        <div class="mt-1">
                            <x-ui.badge :variant="$book->category === 'volume' ? 'info' : 'primary'">
                                {{ ucfirst($book->category ?? 'article') }}
                            </x-ui.badge>
                        </div>
                    </div>

                    <!-- Published Date -->
                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Published Date
                        </span>
                        <div class="text-sm font-semibold text-foreground flex items-center gap-2">
                            <i class="ki-filled ki-calendar-8 text-primary"></i>
                            {{ $book->published_at ? $book->published_at->format('M d, Y') : '—' }}
                        </div>
                    </div>

                    <!-- Sell Count / Downloads -->
                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Downloads & Read Count
                        </span>
                        <div class="text-xl font-bold font-mono text-foreground flex items-center gap-2">
                            <i class="ki-filled ki-file-down text-sky-500"></i>
                            {{ number_format($book->sell_count ?? 0) }}
                        </div>
                    </div>

                    <!-- Publisher IP -->
                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Uploader IP Address
                        </span>
                        <div class="text-sm font-mono text-foreground flex items-center gap-2">
                            <i class="ki-filled ki-shield-tick text-muted-foreground"></i>
                            {{ $book->ip_address ?? '—' }}
                        </div>
                    </div>

                    <!-- Status Switch -->
                    <div
                        class="p-3.5 rounded-lg border border-border bg-muted/20 sm:col-span-2 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-0.5">
                                Public Availability Status
                            </span>
                            <span class="text-xs text-muted-foreground">
                                Active status makes the manuscript publicly discoverable and downloadable.
                            </span>
                        </div>
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" class="kt-switch status-toggle" data-id="{{ $book->id }}"
                                {{ $book->is_active ? 'checked' : '' }} />
                            <span
                                class="text-sm font-semibold status-label {{ $book->is_active ? 'text-green-600' : 'text-muted-foreground' }}">
                                {{ $book->is_active ? 'Live / Published' : 'Draft Mode' }}
                            </span>
                        </label>
                    </div>

                    <!-- Dates -->
                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Registered On
                        </span>
                        <div class="text-sm font-medium text-foreground">
                            {{ $book->created_at ? $book->created_at->format('d M, Y - h:i A') : '—' }}
                        </div>
                    </div>

                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Last Updated
                        </span>
                        <div class="text-sm font-medium text-foreground">
                            {{ $book->updated_at ? $book->updated_at->format('d M, Y - h:i A') : '—' }}
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Right: Manuscript PDF & Document -->
        <div class="flex flex-col gap-6">
            <x-ui.card title="Manuscript Document" description="Direct PDF file access and preview.">
                @if ($book->pdf_file)
                    <div class="flex flex-col gap-4">
                        <div class="p-4 rounded-xl border border-border bg-muted/30 flex items-center gap-3">
                            <div
                                class="size-11 rounded-lg bg-red-500/10 text-red-600 flex items-center justify-center shrink-0">
                                <i class="ki-filled ki-file text-2xl"></i>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-sm font-semibold text-foreground truncate"
                                    title="{{ basename($book->pdf_file) }}">
                                    {{ basename($book->pdf_file) }}
                                </span>
                                <span class="text-xs text-muted-foreground">PDF Research Paper</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ asset('uploads/pdfs/' . $book->pdf_file) }}" target="_blank"
                                class="kt-btn kt-btn-primary kt-btn-sm grow justify-center inline-flex items-center gap-2">
                                <i class="ki-filled ki-eye"></i>
                                View in New Tab
                            </a>
                            <a href="{{ asset('uploads/pdfs/' . $book->pdf_file) }}" download
                                class="kt-btn kt-btn-outline kt-btn-sm inline-flex items-center gap-2">
                                <i class="ki-filled ki-file-down"></i>
                                Download
                            </a>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-8 text-muted-foreground">
                        <i class="ki-filled ki-file-slash text-4xl mb-2 text-muted-foreground/50"></i>
                        <p class="text-sm font-medium text-foreground">No PDF attached</p>
                        <p class="text-xs text-muted-foreground mt-1">Edit this book to attach a PDF manuscript.</p>
                        <div class="mt-4">
                            <x-ui.button variant="outline" size="sm" icon="notepad-edit"
                                href="{{ route('panel.books.edit', $book->id) }}">
                                Attach Document
                            </x-ui.button>
                        </div>
                    </div>
                @endif
            </x-ui.card>

            @php
                $currentPlagStatus = $book->plagiarism_status ?? 'pending';
                $statusMeta = $plagiarismStatuses[$currentPlagStatus] ?? $plagiarismStatuses['pending'];
            @endphp

            <!-- Plagiarism Check & Verification Card -->
            <x-ui.card title="Plagiarism Check &amp; Verification"
                description="Follow these 3 simple steps to screen and verify originality before publishing.">
                <x-slot:toolbar>
                    <span id="plagiarismStatusBadge">
                        <x-ui.badge :variant="$statusMeta['variant']" outline="true">
                            {{ $statusMeta['short'] }}@if ($book->similarity_score !== null) ({{ number_format($book->similarity_score, 1) }}%)@endif
                        </x-ui.badge>
                    </span>
                </x-slot:toolbar>

                <div class="flex flex-col gap-5">
                    <!-- Step 1: Extract & Copy PDF Text -->
                    <div class="p-3.5 rounded-xl border border-border bg-muted/20 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-start gap-2.5">
                                <span
                                    class="size-6 rounded-full bg-primary text-primary-foreground text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                    1
                                </span>
                                <div>
                                    <h4 class="text-xs font-bold text-foreground">Get Text from PDF</h4>
                                    <p class="text-[11px] text-muted-foreground leading-relaxed mt-0.5">
                                        @if ($book->pdf_file)
                                            Pull readable text from the PDF so you can copy &amp; paste it into a checker.
                                        @else
                                            Attach a PDF file above first to extract text for checking.
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @if ($book->pdf_file)
                                <button type="button" id="extractPdfTextBtn" onclick="extractBookPdfText()"
                                    class="kt-btn kt-btn-outline kt-btn-xs inline-flex items-center gap-1.5 shrink-0">
                                    <i class="ki-filled ki-text-align-left text-xs"></i>
                                    <span>Get PDF Text</span>
                                </button>
                            @endif
                        </div>

                        @if ($book->pdf_file)
                            <div id="extractedTextBox" class="hidden space-y-2 pt-1">
                                <textarea id="extractedTextArea" rows="5"
                                    class="kt-textarea w-full rounded-md border border-input bg-background px-3 py-2 text-xs text-foreground focus:outline-none focus:border-primary"
                                    readonly></textarea>
                                <div class="flex items-center justify-between text-[11px] text-muted-foreground">
                                    <span id="extractedWordCount">0 words</span>
                                    <button type="button" id="copyExtractedBtn" onclick="copyExtractedText()"
                                        class="kt-btn kt-btn-primary kt-btn-xs inline-flex items-center gap-1">
                                        <i class="ki-filled ki-copy text-xs"></i>
                                        <span>Copy Text</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Step 2: Check Using Online Tool -->
                    <div class="p-3.5 rounded-xl border border-border bg-muted/20 space-y-2.5">
                        <div class="flex items-start gap-2.5">
                            <span
                                class="size-6 rounded-full bg-primary text-primary-foreground text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                2
                            </span>
                            <div>
                                <h4 class="text-xs font-bold text-foreground">Check Using an Online Tool</h4>
                                <p class="text-[11px] text-muted-foreground leading-relaxed mt-0.5">
                                    Open any tool below, paste your copied text (or upload the PDF), and note the similarity percentage.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-0.5">
                            @foreach ($plagiarismTools as $tool)
                                <a href="{{ $tool['url'] }}" target="_blank" rel="noopener noreferrer"
                                    class="kt-btn kt-btn-outline kt-btn-sm justify-between px-3 text-xs bg-background"
                                    title="{{ $tool['description'] }}">
                                    <span class="truncate font-semibold">{{ $tool['name'] }}</span>
                                    <i class="ki-filled ki-exit-up-right text-xs text-muted-foreground shrink-0"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 3: Save Verification Result -->
                    <form id="plagiarismForm" class="p-3.5 rounded-xl border border-border bg-muted/20 space-y-3">
                        @csrf
                        <div class="flex items-start gap-2.5">
                            <span
                                class="size-6 rounded-full bg-primary text-primary-foreground text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                3
                            </span>
                            <div>
                                <h4 class="text-xs font-bold text-foreground">Save Your Verification</h4>
                                <p class="text-[11px] text-muted-foreground leading-relaxed mt-0.5">
                                    Record the % match you saw and mark whether this paper is verified to publish.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="similarity_score"
                                    class="text-xs font-semibold text-foreground tracking-wide block mb-1">
                                    Matched / Similarity (%)
                                </label>
                                <div class="kt-input w-full">
                                    <input type="number" step="0.01" min="0" max="100"
                                        name="similarity_score" id="similarity_score"
                                        value="{{ $book->similarity_score }}"
                                        placeholder="e.g. 0 or 8.5"
                                        class="grow bg-transparent text-sm text-foreground focus:outline-none min-w-0" />
                                </div>
                                <p id="similarity_score_error" class="text-xs text-destructive mt-1 hidden"></p>
                            </div>

                            <div>
                                <label for="plagiarism_status"
                                    class="text-xs font-semibold text-foreground tracking-wide block mb-1">
                                    Verification Status
                                </label>
                                <select name="plagiarism_status" id="plagiarism_status"
                                    class="w-full h-9 rounded-md border border-input bg-background px-3 text-sm text-foreground leading-normal focus:outline-none focus:border-primary">
                                    @foreach ($plagiarismStatuses as $statusKey => $meta)
                                        <option value="{{ $statusKey }}"
                                            {{ $currentPlagStatus === $statusKey ? 'selected' : '' }}>
                                            {{ $meta['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                                <p id="plagiarism_status_error" class="text-xs text-destructive mt-1 hidden"></p>
                            </div>
                        </div>

                        <div>
                            <label for="plagiarism_notes"
                                class="text-xs font-semibold text-foreground tracking-wide block mb-1">
                                Verification Notes (Optional)
                            </label>
                            <textarea name="plagiarism_notes" id="plagiarism_notes" rows="2"
                                placeholder="e.g. Checked with DupliChecker — 0% copied, 100% unique."
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs text-foreground focus:outline-none focus:border-primary">{{ $book->plagiarism_notes }}</textarea>
                            <p id="plagiarism_notes_error" class="text-xs text-destructive mt-1 hidden"></p>
                        </div>

                        <div id="plagiarismSaveNotice" class="hidden text-xs text-green-600 font-medium"></div>

                        <div class="flex items-center justify-between gap-2 pt-1">
                            <span id="plagiarismCheckedAt" class="text-[11px] text-muted-foreground">
                                @if ($book->plagiarism_checked_at)
                                    Verified on: {{ $book->plagiarism_checked_at->format('d M, Y') }}
                                @else
                                    Not verified yet
                                @endif
                            </span>
                            <button type="button" id="savePlagiarismBtn" onclick="submitPlagiarismCheck()"
                                class="kt-btn kt-btn-primary kt-btn-sm inline-flex items-center gap-1.5">
                                <i class="ki-filled ki-check"></i>
                                <span>Save Verification</span>
                            </button>
                        </div>
                    </form>
                </div>
            </x-ui.card>
        </div>

    </div>
@endsection

@section('scripts')
    <script>
        document.querySelectorAll('.status-toggle').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const id = this.dataset.id;
                const status = this.checked ? 1 : 0;
                const el = this;
                const label = el.closest('label').querySelector('.status-label');

                el.disabled = true;

                fetch(`{{ url('panel/books') }}/${id}/status/${status}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            el.checked = !el.checked;
                            alert(data.message || 'Failed to update status.');
                        } else {
                            if (label) {
                                label.textContent = el.checked ? 'Live / Published' : 'Draft Mode';
                                label.className = 'text-sm font-semibold status-label ' + (el.checked ?
                                    'text-green-600' : 'text-muted-foreground');
                            }
                        }
                    })
                    .catch(() => {
                        el.checked = !el.checked;
                        alert('Server error. Please try again.');
                    })
                    .finally(() => {
                        el.disabled = false;
                    });
            });
        });

        async function extractBookPdfText() {
            const btn = document.getElementById('extractPdfTextBtn');
            const box = document.getElementById('extractedTextBox');
            const textarea = document.getElementById('extractedTextArea');
            const countEl = document.getElementById('extractedWordCount');
            if (!btn || !box || !textarea) return;

            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span>Extracting...</span>';

            try {
                if (!window.pdfjsLib) {
                    await new Promise((resolve, reject) => {
                        const script = document.createElement('script');
                        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
                        script.onload = resolve;
                        script.onerror = reject;
                        document.head.appendChild(script);
                    });
                    window.pdfjsLib.GlobalWorkerOptions.workerSrc =
                        'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                }

                const pdfUrl = @json($book->pdf_file ? asset('uploads/pdfs/' . $book->pdf_file) : '');
                const pdf = await window.pdfjsLib.getDocument(pdfUrl).promise;
                const chunks = [];

                for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                    const page = await pdf.getPage(pageNum);
                    const content = await page.getTextContent();
                    const pageText = content.items.map(item => item.str).join(' ');
                    chunks.push(pageText);
                }

                const fullText = chunks.join('\n\n').replace(/\s+\n/g, '\n').trim();
                const words = fullText ? fullText.split(/\s+/).length : 0;

                textarea.value = fullText || 'No selectable text detected (PDF may be scanned images).';
                countEl.textContent = words.toLocaleString() + ' words (' + pdf.numPages + ' pages)';
                box.classList.remove('hidden');
            } catch (err) {
                alert('Unable to extract PDF text automatically. Please open the PDF in a new tab to copy text.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        function copyExtractedText() {
            const textarea = document.getElementById('extractedTextArea');
            const copyBtn = document.getElementById('copyExtractedBtn');
            if (!textarea || !textarea.value) return;

            const markCopied = () => {
                if (!copyBtn) return;
                const oldHtml = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="ki-filled ki-check text-xs"></i><span>Copied!</span>';
                setTimeout(() => { copyBtn.innerHTML = oldHtml; }, 1800);
            };

            if (navigator.clipboard) {
                navigator.clipboard.writeText(textarea.value).then(markCopied).catch(() => {
                    textarea.select();
                    document.execCommand('copy');
                    markCopied();
                });
            } else {
                textarea.select();
                document.execCommand('copy');
                markCopied();
            }
        }

        function submitPlagiarismCheck() {
            const form = document.getElementById('plagiarismForm');
            const btn = document.getElementById('savePlagiarismBtn');
            const checkedAtEl = document.getElementById('plagiarismCheckedAt');
            const badgeWrap = document.getElementById('plagiarismStatusBadge');
            const noticeEl = document.getElementById('plagiarismSaveNotice');

            document.querySelectorAll('#plagiarismForm [id$="_error"]').forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });
            if (noticeEl) {
                noticeEl.classList.add('hidden');
                noticeEl.textContent = '';
            }

            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span>Saving...</span>';

            fetch('{{ route('panel.books.plagiarism', $book->id) }}', {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (checkedAtEl && data.checked_at) {
                        checkedAtEl.textContent = 'Verified on: ' + data.checked_at;
                    }
                    if (badgeWrap) {
                        const variants = {
                            pending: 'kt-badge-warning',
                            cleared: 'kt-badge-success',
                            flagged: 'kt-badge-destructive',
                        };
                        const labels = {
                            pending: 'Pending',
                            cleared: 'Verified',
                            flagged: 'Flagged',
                        };
                        const scoreSuffix = data.similarity_score !== null
                            ? ' (' + Number(data.similarity_score).toFixed(1) + '%)'
                            : '';
                        const cls = variants[data.plagiarism_status] || 'kt-badge-warning';
                        const label = labels[data.plagiarism_status] || 'Pending';
                        badgeWrap.innerHTML = `<span class="kt-badge kt-badge-sm kt-badge-outline ${cls}">${label}${scoreSuffix}</span>`;
                    }
                    if (noticeEl) {
                        noticeEl.textContent = '✓ ' + data.message;
                        noticeEl.classList.remove('hidden');
                    }
                } else if (data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        const errorEl = document.getElementById(field + '_error');
                        if (errorEl) {
                            errorEl.textContent = data.errors[field][0];
                            errorEl.classList.remove('hidden');
                        }
                    });
                } else {
                    alert(data.message || 'Failed to save screening result.');
                }
            })
            .catch(() => {
                alert('Server error while saving plagiarism screening result.');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }
    </script>
@endsection
