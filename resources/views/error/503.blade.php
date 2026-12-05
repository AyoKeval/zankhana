@extends('error.layout')

@section('title', '503 - Service Unavailable')
@section('code', '503')
@section('badge_class', 'bg-emerald-50 text-emerald-800 border border-emerald-200')
@section('dot_class', 'bg-emerald-500 animate-pulse')
@section('badge_text', '503 • System Maintenance')

@section('icon')
    <div class="relative w-24 h-24 sm:w-28 sm:h-28 mx-auto flex items-center justify-center">
        <div class="absolute inset-0 rounded-full bg-emerald-100/60 animate-pulse opacity-40"></div>
        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-tr from-emerald-600 via-teal-600 to-ugcOrange flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
            <!-- Maintenance Gear SVG -->
            <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-white shadow border border-emerald-200 flex items-center justify-center text-xs font-bold text-emerald-700">
            ⚙️
        </div>
    </div>
@endsection

@section('headline', 'Under Scheduled Maintenance')

@section('description')
    The Zankhana International E-Journal platform is currently undergoing scheduled platform upgrades and database optimizations. We will be back online shortly. Thank you for your patience.
@endsection

@section('actions')
    <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-ugcOrange hover:bg-ugcDark text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:shadow-orange-500/30 transition-all cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        <span>Check Again</span>
    </button>
@endsection
