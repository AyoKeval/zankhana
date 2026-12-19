@extends('layouts.web')

@section('styles')
@endsection

@section('content')
    <main class="max-w-7xl mx-auto w-full px-4 py-8 md:py-12 font-sans">

        <!-- Breadcrumb & Header -->
        <div class="mb-8 border-b border-gray-200 pb-4">
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-ugcOrange mb-1">
                <a href="{{ url('/home') }}" class="hover:underline">Home</a>
                <span>/</span>
                <span>Policies</span>
                <span>/</span>
                <span>Plagiarism Policy</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">Plagiarism Policy</h1>
            <p class="text-gray-600 text-sm mt-1">
                Guidelines on originality, similarity screening, attribution, and research misconduct for Zankhana
                International E-Journal.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

            @include('web.privacy.aside', [
                'activePolicy' => 'plagiarism-policy',
            ])

            <!-- Main Content (8 cols) -->
            <div class="lg:col-span-8 space-y-4">

                <!-- Core Highlight Banner -->
                <div
                    class="bg-gradient-to-r from-orange-50 to-white rounded-xl border border-orange-200 p-4 sm:p-8 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-ugcOrange/10 text-ugcOrange flex items-center justify-center font-bold text-2xl shrink-0">
                            🛡️
                        </div>
                        <div class="flex-1">
                            <h2 class="h-12 text-xl font-bold text-gray-900 mb-2">Originality & Academic Integrity</h2>
                            <p class="text-gray-700 text-sm sm:text-base leading-relaxed -ml-16 lg:ml-0 mb-3">
                                <strong>ZANKHANA International E-Journal</strong> is committed to maintaining academic
                                integrity,
                                originality, and ethical standards in scholarly publishing.
                            </p>
                            <p class="text-gray-700 text-sm sm:text-base leading-relaxed -ml-16 lg:ml-0 mb-4">
                                All manuscripts submitted to the journal are subject to an editorial screening process to
                                identify
                                possible plagiarism, inappropriate text similarities, duplicate publication, and other forms
                                of
                                academic misconduct.
                            </p>
                            <div class="flex flex-wrap gap-2 -ml-16 lg:ml-0">
                                <a href="{{ asset('uploads/web/policy/plagiarism-policy.pdf') }}" download
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-ugcOrange hover:bg-ugcDark text-white font-bold text-xs shadow-sm transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Download PDF
                                </a>
                                <a href="{{ asset('uploads/web/policy/plagiarism-policy.pdf') }}" target="_blank"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-white border border-gray-300 text-gray-700 hover:text-ugcOrange hover:border-ugcOrange font-bold text-xs shadow-sm transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    View in Browser
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6 Points Grid / List -->
                <div class="space-y-4">

                    <!-- 1. Plagiarism Screening -->
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-8">
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="w-7 h-7 rounded-lg bg-orange-100 text-ugcOrange font-bold text-xs flex items-center justify-center shrink-0">1</span>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900">Plagiarism Screening</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed pl-0 lg:pl-10">
                            All submitted manuscripts may be checked using available plagiarism detection tools and other
                            appropriate methods before being considered for publication.
                        </p>
                    </section>

                    <!-- 2. Similarity Assessment -->
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-8">
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="w-7 h-7 rounded-lg bg-orange-100 text-ugcOrange font-bold text-xs flex items-center justify-center shrink-0">2</span>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900">Similarity Assessment</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed pl-0 lg:pl-10">
                            The editorial team evaluates the similarity results carefully. Similarity percentages are not
                            considered the sole criterion for determining plagiarism. Properly cited quotations, references,
                            commonly used terminology, and standard academic expressions are also taken into consideration.
                        </p>
                    </section>

                    <!-- 3. Author Responsibility -->
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-8">
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="w-7 h-7 rounded-lg bg-orange-100 text-ugcOrange font-bold text-xs flex items-center justify-center shrink-0">3</span>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900">Author Responsibility</h3>
                        </div>
                        <div class="text-gray-700 text-sm sm:text-base leading-relaxed pl-0 lg:pl-10 space-y-2">
                            <p>Authors are responsible for ensuring that:</p>
                            <ul class="list-disc pl-5 space-y-1">
                                <li>The submitted manuscript is original.</li>
                                <li>All sources are properly cited and acknowledged.</li>
                                <li>Direct quotations are appropriately identified.</li>
                                <li>Previously published material is properly referenced.</li>
                                <li>The manuscript does not contain plagiarized or improperly reproduced content.</li>
                            </ul>
                        </div>
                    </section>

                    <!-- 4. Similarity Threshold -->
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-8">
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="w-7 h-7 rounded-lg bg-orange-100 text-ugcOrange font-bold text-xs flex items-center justify-center shrink-0">4</span>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900">Similarity Threshold</h3>
                        </div>
                        <div class="text-gray-700 text-sm sm:text-base leading-relaxed pl-0 lg:pl-10 space-y-2">
                            <p>
                                The journal evaluates each manuscript individually based on the nature, extent, and context
                                of textual similarity.
                            </p>
                            <p>
                                No manuscript is accepted or rejected solely on the basis of a similarity percentage.
                            </p>
                        </div>
                    </section>

                    <!-- 5. Revision and Rejection -->
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-8">
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="w-7 h-7 rounded-lg bg-orange-100 text-ugcOrange font-bold text-xs flex items-center justify-center shrink-0">5</span>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900">Revision and Rejection</h3>
                        </div>
                        <div class="text-gray-700 text-sm sm:text-base leading-relaxed pl-0 lg:pl-10 space-y-2">
                            <p>
                                If significant unattributed similarities or other forms of academic misconduct are
                                identified, the editorial team may:
                            </p>
                            <ul class="list-disc pl-5 space-y-1">
                                <li>Request clarification from the author.</li>
                                <li>Ask for appropriate corrections and revisions.</li>
                                <li>Reject the manuscript.</li>
                                <li>
                                    Take further action in accordance with the journal's
                                    <a href="{{ route('privacy', 'publication-ethics') }}"
                                        class="text-ugcOrange font-semibold hover:underline">publication ethics policy</a>.
                                </li>
                            </ul>
                        </div>
                    </section>

                    <!-- 6. Editorial Decision -->
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-8">
                        <div class="flex items-center gap-2 mb-2">
                            <span
                                class="w-7 h-7 rounded-lg bg-orange-100 text-ugcOrange font-bold text-xs flex items-center justify-center shrink-0">6</span>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900">Editorial Decision</h3>
                        </div>
                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed pl-0 lg:pl-10">
                            The final decision regarding plagiarism and manuscript suitability rests with the editorial team
                            of <strong>ZANKHANA International E-Journal</strong>.
                        </p>
                    </section>

                </div>

                <!-- Recommended Pre-Submission Plagiarism Check Tools -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sm:p-8 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-gray-900">Recommended Plagiarism Checker Tools</h3>
                            <p class="text-xs sm:text-sm text-gray-500">
                                Authors may use these online similarity-checking tools to verify manuscript originality prior to submission.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach (\App\Services\PlagiarismService::tools() as $tool)
                            <a href="{{ $tool['url'] }}" target="_blank" rel="noopener noreferrer"
                                class="group flex items-start justify-between gap-3 p-3.5 rounded-lg border border-gray-200 hover:border-ugcOrange hover:bg-orange-50/40 transition">
                                <div class="min-w-0">
                                    <div class="font-bold text-sm text-gray-900 group-hover:text-ugcOrange transition">
                                        {{ $tool['name'] }}
                                    </div>
                                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">
                                        {{ $tool['description'] }}
                                    </p>
                                </div>
                                <span class="text-xs font-semibold text-ugcOrange shrink-0">Visit →</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Policy Review Notice -->
                <div
                    class="p-4 bg-gray-50 border border-gray-200 rounded-xl text-xs sm:text-sm text-gray-600 leading-relaxed italic">
                    <strong>Policy Review:</strong> Zankhana International E-Journal may revise this policy when necessary
                    to reflect changes in its publication practices and applicable academic standards.
                </div>

            </div>
        </div>

    </main>
@endsection

@section('scripts')
@endsection
