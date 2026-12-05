@extends('error.layout')

@section('title', 'Database Connection Error')
@section('code', 'DB')
@section('badge_class', 'bg-amber-50 text-amber-800 border border-amber-200')
@section('dot_class', 'bg-amber-500 animate-ping')
@section('badge_text', 'Database Server Unavailable')

@section('icon')
    <div class="relative w-24 h-24 sm:w-28 sm:h-28 mx-auto flex items-center justify-center">
        <!-- Pulse Glow -->
        <div class="absolute inset-0 rounded-full bg-amber-100/70 animate-pulse opacity-50"></div>
        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-tr from-amber-600 via-orange-500 to-ugcOrange flex items-center justify-center text-white shadow-lg shadow-amber-500/20">
            <!-- Database Cylinder SVG -->
            <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
            </svg>
        </div>
        <div class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-white shadow-md border border-amber-200 flex items-center justify-center text-xs font-bold text-amber-600">
            ⚡
        </div>
    </div>
@endsection

@section('headline', 'Database Connection Unavailable')

@section('description')
    The journal platform is currently unable to establish a secure connection to the database server. This issue is usually temporary and occurs when the database service is paused, undergoing maintenance, or restarting.
@endsection

@section('actions')
    <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-ugcOrange hover:bg-ugcDark text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:shadow-orange-500/30 transition-all cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        <span>Retry Connection</span>
    </button>

    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm transition-colors cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span>Return to Homepage</span>
    </a>
@endsection

@section('extra')
    <!-- Administrator & Developer Guidance Box -->
    <div class="mt-8 text-left bg-amber-50/70 border border-amber-200/80 rounded-2xl p-5">
        <h4 class="text-xs font-bold uppercase tracking-wider text-amber-900 flex items-center gap-2 mb-2">
            <span>🛠️</span>
            <span>Administrator Troubleshooting Checklist</span>
        </h4>
        <ul class="text-xs text-amber-900/90 space-y-1.5 list-disc list-inside">
            <li>Ensure the <strong>MySQL / MariaDB</strong> service is started (e.g. via <em>XAMPP Control Panel</em>, <em>Laragon</em>, or Windows <em>Services.msc</em>).</li>
            <li>Check that port <strong>3306</strong> (or your configured port) is active and listening for local connections.</li>
            <li>Verify database credentials in your <code class="bg-amber-100 px-1 py-0.5 rounded font-mono text-[11px]">.env</code> file (e.g. <code class="font-mono text-[11px]">DB_HOST</code>, <code class="font-mono text-[11px]">DB_DATABASE</code>, <code class="font-mono text-[11px]">DB_USERNAME</code>).</li>
        </ul>

        @if(isset($exception) && config('app.debug'))
            <details class="mt-4 pt-3 border-t border-amber-200 text-xs text-gray-700">
                <summary class="font-bold text-amber-900 cursor-pointer select-none flex items-center justify-between">
                    <span>Developer Exception Trace (APP_DEBUG=true)</span>
                    <span class="text-ugcOrange font-mono">Expand ▾</span>
                </summary>
                <div class="mt-2.5 p-3 bg-white/80 rounded-xl border border-amber-100 font-mono text-[11px] text-gray-700 space-y-1 break-all">
                    <p><strong class="text-amber-800">Error:</strong> {{ $exception->getMessage() }}</p>
                    <p><strong class="text-gray-500">Code:</strong> {{ $exception->getCode() }}</p>
                </div>
            </details>
        @endif
    </div>
@endsection
