<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Error') | Zankhana International E-Journal</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ugcOrange: '#f37021',
                        ugcDark: '#d95a15',
                        ugcLight: '#fff5ee',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Inline Fallback Styles -->
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .bg-pattern {
            background-color: #fafaf9;
            background-image: radial-gradient(#f3712080 0.5px, transparent 1.5px), radial-gradient(#d95a1580 0.5px, #fafaf9 1.5px);
            background-size: 40px 40px;
            background-position: 0 0, 20px 20px;
            background-opacity: 0.04;
        }
    </style>
    @yield('styles')
</head>

<body class="bg-pattern min-h-screen flex flex-col justify-between selection:bg-orange-100 selection:text-ugcOrange">

    <!-- Top Header -->
    <header class="w-full bg-white/90 backdrop-blur-md border-b border-gray-200 py-3.5 px-4 sm:px-8">
        <div class="max-w-6xl mx-auto flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div
                    class="w-9 h-9 rounded-xl bg-gradient-to-tr from-ugcDark to-ugcOrange flex items-center justify-center text-white font-black text-lg shadow-sm shadow-orange-300">
                    Z
                </div>
                <div>
                    <h1
                        class="text-sm sm:text-base font-bold text-gray-900 group-hover:text-ugcOrange transition-colors leading-tight">
                        ZANKHANA
                    </h1>
                    <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 tracking-wider uppercase">
                        International E-Journal
                    </p>
                </div>
            </a>

            <div class="hidden sm:flex items-center gap-3 text-xs">
                <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-orange-50 text-ugcOrange border border-orange-200 font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-ugcOrange animate-pulse"></span>
                    ISSN: 2350-0271
                </span>
                <span class="text-gray-400 font-medium">Peer-Reviewed Monthly</span>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow flex items-center justify-center p-4 sm:p-8">
        <div
            class="w-full max-w-6xl bg-white rounded-3xl shadow-xl shadow-orange-500/5 border border-gray-100 p-4 sm:p-8 md:p-12 text-center relative overflow-hidden">

            <!-- Watermark Background Code -->
            <div
                class="absolute -top-6 -right-6 select-none pointer-events-none opacity-[0.03] text-gray-900 font-black text-[140px] sm:text-[180px] leading-none font-mono">
                @yield('code', '500')
            </div>

            <!-- Error Code Pill -->
            <div
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-widest mb-6 @yield('badge_class', 'bg-orange-50 text-ugcOrange border border-orange-200')">
                <span class="w-2 h-2 rounded-full @yield('dot_class', 'bg-ugcOrange')"></span>
                <span>@yield('badge_text', 'Status ' . ($__env->yieldContent('code') ?: '500'))</span>
            </div>

            <!-- Dynamic Illustration / Icon Slot -->
            <div class="mb-6 flex justify-center">
                @yield('icon')
            </div>

            <!-- Headline -->
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight mb-3">
                @yield('headline', 'An Unexpected Error Occurred')
            </h2>

            <!-- Description -->
            <p class="text-sm sm:text-base text-gray-600 max-w-3xl mx-auto leading-relaxed mb-8">
                @yield('description', 'We encountered an unexpected condition while processing your request. Please try again or return to the homepage.')
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center justify-center gap-3 mb-6">
                @section('actions')
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-ugcOrange hover:bg-ugcDark text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:shadow-orange-500/30 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Return to Homepage</span>
                    </a>

                    <button type="button" onclick="window.location.reload()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Try Again</span>
                    </button>

                    <button type="button" onclick="window.history.back()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-500 font-semibold text-sm border border-gray-200 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Go Back</span>
                    </button>
                @show
            </div>

            <!-- Extra Assistance Info / Technical Details Drawer -->
            @yield('extra')

        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full bg-white border-t border-gray-200 py-4 px-4 text-center text-xs text-gray-500">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <p>© {{ date('Y') }} <strong class="font-bold text-gray-700">Zankhana International E-Journal</strong>
                (v{{ config('app.version') }}). All rights reserved.</p>
            <p>Published by <span class="font-semibold text-gray-700">Madhav Publication</span>, Gujarat, India.</p>
        </div>
    </footer>

    @yield('scripts')
</body>

</html>
