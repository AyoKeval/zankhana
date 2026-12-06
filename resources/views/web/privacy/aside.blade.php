@php
    $currentPage = $activePolicy ?? request()->route('page');

    $policies = [
        'publication-ethics' => [
            'label' => 'Publication Ethics',
            'pdf' => 'uploads/web/policy/publication-ethics.pdf',
        ],
        'plagiarism-policy' => [
            'label' => 'Plagiarism Policy',
            'pdf' => 'uploads/web/policy/plagiarism-policy.pdf',
        ],
        'copyright-policy' => [
            'label' => 'Copyright Policy',
            'pdf' => 'uploads/web/policy/copyright-policy.pdf',
        ],
    ];

    $currentPdf = $pdfFile ?? ($policies[$currentPage]['pdf'] ?? null);
    $officeEmailLabel = $emailLabel ?? 'Editorial Office Email:';
@endphp

<!-- Sidebar (4 cols) -->
<aside class="lg:col-span-4 space-y-4 lg:sticky lg:top-4 self-start">

    <!-- Policies Navigation Box -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">All Policies</h3>
        <div class="">
            @foreach ($policies as $slug => $policy)
                @php
                    $isActive = $currentPage === $slug;
                @endphp
                <a href="{{ route('privacy', $slug) }}"
                    class="{{ $isActive
                        ? 'block px-3 py-2 rounded-lg text-sm font-bold bg-orange-50 text-ugcOrange border border-orange-200'
                        : 'block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-ugcOrange transition' }}">
                    {{ $policy['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Document Download Box -->
    @if ($currentPdf)
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 space-y-2">
            <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Official Document</h3>
            <p class="text-xs text-gray-500 leading-relaxed">Download the authenticated PDF version of this policy
                document.</p>
            <a href="{{ asset($currentPdf) }}" download
                class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-ugcOrange hover:bg-ugcDark text-white font-bold text-xs shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Download Policy PDF
            </a>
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
