@extends('error.layout')

@section('title', '403 - Access Forbidden')
@section('code', '403')
@section('badge_class', 'bg-red-50 text-red-700 border border-red-200')
@section('dot_class', 'bg-red-600')
@section('badge_text', '403 • Access Restricted')

@section('icon')
    <div class="relative w-24 h-24 sm:w-28 sm:h-28 mx-auto flex items-center justify-center">
        <div class="absolute inset-0 rounded-full bg-red-100/60 animate-pulse opacity-40"></div>
        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-tr from-red-600 via-rose-600 to-amber-500 flex items-center justify-center text-white shadow-lg shadow-red-500/20">
            <!-- Shield Lock SVG -->
            <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <div class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-white shadow border border-red-100 flex items-center justify-center text-xs font-bold text-red-600">
            🔒
        </div>
    </div>
@endsection

@section('headline', 'Access Forbidden • Restricted Area')

@section('description')
    You do not possess the required academic administrative clearance or credentials to access this protected area. If you believe this is in error, please sign in with an authorized account.
@endsection

@section('extra')
    <div class="mt-8 pt-6 border-t border-gray-100 text-xs text-gray-500 flex flex-wrap items-center justify-center gap-4">
        <span>Are you an administrator?</span>
        <a href="{{ url('/panel/login') }}" class="font-semibold text-ugcOrange hover:underline">Editorial Sign In →</a>
        <span class="text-gray-300">•</span>
        <a href="{{ url('/contact') }}" class="font-semibold text-ugcOrange hover:underline">Request Permissions →</a>
    </div>
@endsection
