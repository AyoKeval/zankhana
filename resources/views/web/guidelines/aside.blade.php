@php
    $currentPage = $activeGuideline ?? request()->route('page');

    $guidelines = [
        'author-guidelines' => [
            'label' => 'Author Guidelines',
            'pdf' => 'uploads/web/guidelines/author-guidelines.pdf',
            'docHeading' => 'Official Document',
            'docDescription' => 'Download the authenticated PDF version of the Author Guidelines.',
            'docButton' => 'Download Guidelines PDF',
            'emailLabel' => 'Submission Email:',
        ],
        'manuscript-template-part-a' => [
            'label' => 'Manuscript Template Part A',
            'pdf' => 'uploads/web/guidelines/manuscript-template-part-a.pdf',
            'docHeading' => 'Official Template PDF',
            'docDescription' => 'Download Part A Title Page & Author Declaration template.',
            'docButton' => 'Download Part A (.pdf)',
            'emailLabel' => 'Submission Contact:',
        ],
        'manuscript-template-part-b' => [
            'label' => 'Manuscript Template Part B',
            'pdf' => 'uploads/web/guidelines/manuscript-template-part-b.pdf',
            'docHeading' => 'Official Template PDF',
            'docDescription' => 'Download Part B Anonymized Main Manuscript template.',
            'docButton' => 'Download Part B (.pdf)',
            'emailLabel' => 'Submission Contact:',
        ],
    ];

    $activeConfig = $guidelines[$currentPage] ?? [];
    $currentPdf = $pdfFile ?? ($activeConfig['pdf'] ?? null);
    $docHeading = $activeConfig['docHeading'] ?? 'Official Document';
    $docDescription = $activeConfig['docDescription'] ?? 'Download the authenticated PDF document.';
    $docButton = $activeConfig['docButton'] ?? 'Download PDF';
    $officeEmailLabel = $emailLabel ?? ($activeConfig['emailLabel'] ?? 'Submission Contact:');
@endphp

<!-- Sidebar (4 cols) -->
<aside class="lg:col-span-4 space-y-4 lg:sticky lg:top-4 self-start">

    <!-- Guidelines Navigation Box -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">Guidelines &amp; Templates</h3>
        <div class="">
            @foreach ($guidelines as $slug => $guideline)
                @php
                    $isActive = $currentPage === $slug;
                @endphp
                <a href="{{ route('guidelines', $slug) }}"
                    class="{{ $isActive
                        ? 'block px-3 py-2 rounded-lg text-sm font-bold bg-orange-50 text-ugcOrange border border-orange-200'
                        : 'block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-ugcOrange transition' }}">
                    {{ $guideline['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Document Download Box -->
    @if ($currentPdf)
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 space-y-2">
            <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">{{ $docHeading }}</h3>
            <p class="text-xs text-gray-500 leading-relaxed">{{ $docDescription }}</p>
            <a href="{{ asset($currentPdf) }}" download
                class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-ugcOrange hover:bg-ugcDark text-white font-bold text-xs shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                {{ $docButton }}
            </a>
        </div>
    @endif

    <!-- Context Notice / Quick Checklist Box -->
    @if ($currentPage === 'author-guidelines')
        <div class="bg-orange-50/60 rounded-xl border border-orange-200 p-4 space-y-2 text-xs">
            <h3 class="font-bold text-ugcOrange uppercase tracking-wider text-xs">Quick Submission Checklist</h3>
            <ul class="space-y-1.5 text-gray-700">
                <li class="flex items-start gap-1.5">
                    <span class="text-ugcOrange font-bold">✓</span> File in Microsoft Word (.docx) format
                </li>
                <li class="flex items-start gap-1.5">
                    <span class="text-ugcOrange font-bold">✓</span> Margins 0.5" all sides, 1.5 line spacing
                </li>
                <li class="flex items-start gap-1.5">
                    <span class="text-ugcOrange font-bold">✓</span> Part A: Title page &amp; signed declaration
                </li>
                <li class="flex items-start gap-1.5">
                    <span class="text-ugcOrange font-bold">✓</span> Part B: Anonymized main manuscript
                </li>
                <li class="flex items-start gap-1.5">
                    <span class="text-ugcOrange font-bold">✓</span> APA 7th referencing style
                </li>
            </ul>
        </div>
    @elseif ($currentPage === 'manuscript-template-part-a')
        <div class="bg-orange-50/70 border border-orange-200 rounded-xl p-4 text-xs text-gray-700 space-y-2">
            <p class="font-bold text-ugcOrange uppercase tracking-wider text-xs">Double-Blind Review Notice</p>
            <p class="leading-relaxed">
                To maintain impartial evaluation, submit Part A separately. Do not include author names,
                affiliations, or institutional identifiers in Part B (the main manuscript).
            </p>
        </div>
    @elseif ($currentPage === 'manuscript-template-part-b')
        <div class="bg-orange-50/70 border border-orange-200 rounded-xl p-4 text-xs text-gray-700 space-y-2">
            <p class="font-bold text-ugcOrange uppercase tracking-wider text-xs">Anonymization Requirement</p>
            <p class="leading-relaxed">
                Do <strong>NOT</strong> include author names, designations, institutional names, or acknowledgements
                in this file. All identifying information must be submitted exclusively in Part A.
            </p>
        </div>
    @endif

    <!-- Journal Summary Box -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 space-y-2 text-xs sm:text-sm">
        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Journal Details</h3>
        <div>
            <span class="text-gray-400 text-xs block">Journal:</span>
            <span class="font-bold text-gray-900">Zankhana International E-Journal</span>
        </div>
        <div>
            <span class="text-gray-400 text-xs block">ISSN (Online):</span>
            <span class="font-bold text-ugcOrange">2350-0271</span>
        </div>
        <div>
            <span class="text-gray-400 text-xs block">Publisher:</span>
            <span class="font-bold text-gray-900">Madhav Publication</span>
        </div>
        <div>
            <span class="text-gray-400 text-xs block">{{ $officeEmailLabel }}</span>
            <a href="mailto:zankhanaejournal@gmail.com" class="font-bold text-ugcOrange hover:underline">
                zankhanaejournal@gmail.com
            </a>
        </div>
    </div>

</aside>
