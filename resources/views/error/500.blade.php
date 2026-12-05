@extends('error.layout')

@section('title', '500 - Internal Server Error')
@section('code', '500')
@section('badge_class', 'bg-rose-50 text-rose-700 border border-rose-200')
@section('dot_class', 'bg-rose-600')
@section('badge_text', '500 • Internal Server Error')

@section('icon')
    <div class="relative w-24 h-24 sm:w-28 sm:h-28 mx-auto flex items-center justify-center">
        <div class="absolute inset-0 rounded-full bg-rose-100/60 animate-ping opacity-30"></div>
        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-tr from-rose-600 via-red-500 to-orange-500 flex items-center justify-center text-white shadow-lg shadow-rose-500/20">
            <!-- Server / Alert Gear SVG -->
            <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-white shadow border border-rose-100 flex items-center justify-center text-xs font-bold text-rose-600">
            !
        </div>
    </div>
@endsection

@section('headline', 'Internal Server Error')

@section('description')
    Our servers encountered an unexpected condition that prevented them from fulfilling your request. Our technical staff has been automatically alerted and is working to resolve this.
@endsection

@section('extra')
    @if(isset($exception) && config('app.debug'))
        <div class="mt-8 text-left">
            <details class="bg-gray-50 border border-gray-200 rounded-2xl p-4 text-xs text-gray-700 transition">
                <summary class="font-bold text-gray-800 cursor-pointer select-none flex items-center justify-between">
                    <span>Developer Diagnostic Details (APP_DEBUG=true)</span>
                    <span class="text-ugcOrange font-mono">View ▾</span>
                </summary>
                <div class="mt-3 pt-3 border-t border-gray-200 space-y-2 font-mono text-[11px] break-all">
                    <p><strong class="text-rose-600">Exception:</strong> {{ get_class($exception) }}</p>
                    <p><strong class="text-gray-800">Message:</strong> {{ $exception->getMessage() }}</p>
                    <p><strong class="text-gray-500">File:</strong> {{ $exception->getFile() }}:{{ $exception->getLine() }}</p>
                </div>
            </details>
        </div>
    @else
        <div class="mt-8 pt-6 border-t border-gray-100 text-xs text-gray-500 flex flex-wrap items-center justify-center gap-4">
            <span>Need immediate academic assistance?</span>
            <a href="mailto:zankhanaejournal@gmail.com" class="font-semibold text-ugcOrange hover:underline">Email Support →</a>
            <span class="text-gray-300">•</span>
            <a href="{{ url('/contact') }}" class="font-semibold text-ugcOrange hover:underline">Publisher Contact →</a>
        </div>
    @endif
@endsection
