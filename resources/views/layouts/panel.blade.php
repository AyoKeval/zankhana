<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="dark" dir="ltr" lang="en">

<head>
    <title>{{ $pageTitle ?? 'Panel' }} | Zankhana International E-Journal</title>
    @include('layouts.panel.head')
    @yield('styles')
</head>

<body
    class="antialiased flex h-full text-base text-foreground bg-background [--header-height:60px] [--sidebar-width:270px] lg:overflow-hidden bg-muted">

    <!-- Page Base -->
    <div class="flex grow h-full overflow-hidden">

        <!-- Mobile Header -->
        @include('layouts.panel.header')

        <!-- Metronic Sidebar -->
        @include('layouts.panel.sidebar')

        <!-- Content Area Wrapper -->
        <div class="flex flex-col lg:flex-row grow pt-(--header-height) lg:pt-0 h-full overflow-hidden">
            <div
                class="flex flex-col grow items-stretch rounded-xl bg-background border border-input lg:ms-(--sidebar-width) mt-4 m-4 overflow-hidden shadow-xs">

                <!-- Scrollable Content -->
                <div class="flex flex-col grow kt-scrollable-y-auto [--kt-scrollbar-width:auto]" id="scrollable_content">
                    <main class="kt-container-fixed w-full grow p-4" role="content">
                        @yield('content')
                    </main>

                    @include('layouts.panel.footer')
                </div>

            </div>
        </div>

    </div>

    <!-- Metronic Core Scripts -->
    <script src="{{ asset('dist/assets/js/core.bundle.js') }}"></script>
    <script src="{{ asset('dist/assets/vendors/ktui/ktui.min.js') }}"></script>
    <script src="{{ asset('dist/assets/vendors/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('dist/assets/js/widgets/general.js') }}"></script>

    <script>
        const BASE_URL = "{{ url('/') }}";

        function resolvePanelTheme(mode) {
            if (mode === 'system') {
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            return mode === 'dark' ? 'dark' : 'light';
        }

        function syncPanelThemeUI(mode) {
            const resolved = resolvePanelTheme(mode);
            const label = document.getElementById('panelThemeLabel');
            const toggle = document.getElementById('panelDarkModeToggle');

            if (label) {
                label.textContent = mode.charAt(0).toUpperCase() + mode.slice(1);
            }

            if (toggle) {
                toggle.checked = (resolved === 'dark');
            }

            document.querySelectorAll('[data-panel-theme-check]').forEach(function(icon) {
                icon.classList.toggle('hidden', icon.getAttribute('data-panel-theme-check') !== mode);
            });
        }

        function setPanelTheme(mode) {
            localStorage.setItem('kt-theme', mode);

            const resolved = resolvePanelTheme(mode);
            document.documentElement.classList.remove('light', 'dark');
            document.documentElement.classList.add(resolved);
            document.documentElement.setAttribute('data-kt-theme-mode', mode);

            syncPanelThemeUI(mode);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const savedMode = localStorage.getItem('kt-theme') ||
                document.documentElement.getAttribute('data-kt-theme-mode') ||
                'light';

            syncPanelThemeUI(savedMode);

            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function() {
                if (localStorage.getItem('kt-theme') === 'system') {
                    setPanelTheme('system');
                }
            });
        });
    </script>

    @yield('scripts')
</body>

</html>
