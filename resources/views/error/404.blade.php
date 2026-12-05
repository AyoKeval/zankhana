@extends('error.layout')

@section('title', '404 - Page Not Found')
@section('code', '404')
@section('badge_class', 'bg-orange-50 text-ugcOrange border border-ugcOrange')
@section('dot_class', 'bg-ugcOrange')
@section('badge_text', '404 • Lost in Space')

@section('icon')
    <div class="relative w-24 h-24 sm:w-28 sm:h-28 mx-auto flex items-center justify-center">
        <!-- Floating Planet Glow -->
        <div class="absolute inset-0 rounded-full bg-ugcOrange/60 animate-ping opacity-40"></div>
        <div
            class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-tr from-ugcOrange via-ugcOrange to-ugcOrange flex items-center justify-center text-white shadow-lg shadow-ugcOrange20">
            <!-- Rocket / Compass SVG -->
            <svg class="w-10 h-10 sm:w-12 sm:h-12 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
            </svg>
        </div>
        <div
            class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-white shadow border border-ugcOrange flex items-center justify-center text-xs font-bold text-ugcOrange">
            ?
        </div>
    </div>
@endsection

@section('headline', 'Lost in Space • Page Not Found')

@section('description')
    The academic resource, manuscript, author guideline, or page you are looking for has either been moved, renamed, or does
    not exist. Please check the URL or return to our homepage.
@endsection

@section('extra')
    <div class="mt-8 pt-6 border-t border-gray-100 text-xs text-gray-500 flex flex-wrap items-center justify-center gap-4">
        <span>Looking for something specific?</span>
        <a href="{{ url('/books') }}" class="font-semibold text-ugcOrange hover:underline">Browse Publications →</a>
        <span class="text-gray-300">•</span>
        <a href="{{ url('/board') }}" class="font-semibold text-ugcOrange hover:underline">Editorial Board →</a>
        <span class="text-gray-300">•</span>
        <a href="{{ url('/contact') }}" class="font-semibold text-ugcOrange hover:underline">Contact Office →</a>
    </div>
@endsection
