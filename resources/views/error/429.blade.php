@extends('error.layout')

@section('title', '429 - Too Many Requests')
@section('code', '429')
@section('badge_class', 'bg-amber-50 text-amber-800 border border-amber-200')
@section('dot_class', 'bg-amber-600')
@section('badge_text', '429 • Rate Limit Exceeded')

@section('icon')
    <div class="relative w-24 h-24 sm:w-28 sm:h-28 mx-auto flex items-center justify-center">
        <div class="absolute inset-0 rounded-full bg-amber-100/60 animate-pulse opacity-40"></div>
        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-tr from-amber-600 via-orange-500 to-ugcOrange flex items-center justify-center text-white shadow-lg shadow-amber-500/20">
            <!-- Speedometer SVG -->
            <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <div class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-white shadow border border-amber-100 flex items-center justify-center text-xs font-bold text-amber-600">
            ⚡
        </div>
    </div>
@endsection

@section('headline', 'Too Many Requests')

@section('description')
    You have submitted too many requests in a short time frame. To ensure fair access and security across all academic users, please pause for a moment before refreshing.
@endsection

@section('actions')
    <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-ugcOrange hover:bg-ugcDark text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:shadow-orange-500/30 transition-all cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        <span>Try Again</span>
    </button>

    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm transition-colors cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span>Return to Homepage</span>
    </a>
@endsection
