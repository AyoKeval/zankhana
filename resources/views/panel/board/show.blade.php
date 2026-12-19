@extends('layouts.panel')

@section('content')
    <!-- Page Header -->
    <x-ui.page-header title="Board Member Details"
        description="Complete academic profile and committee details for {{ $member->name }}."
        :breadcrumbs="[
            'Dashboard' => route('panel.dashboard'),
            'Editorial Board' => route('panel.board'),
            $member->name => '',
        ]">
        <x-slot:actions>
            <x-ui.button variant="primary" size="sm" icon="notepad-edit" href="{{ route('panel.board.edit', $member->id) }}">
                Edit Member
            </x-ui.button>
            <x-ui.button variant="outline" size="sm" icon="arrow-left" href="{{ route('panel.board') }}">
                Back to List
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Profile Details -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            <x-ui.card title="Scholar Profile" description="Academic credentials and affiliation metadata.">
                <x-slot:toolbar>
                    <x-ui.badge :variant="$member->is_active ? 'success' : 'warning'" outline="true">
                        {{ $member->is_active ? 'Active' : 'Hidden' }}
                    </x-ui.badge>
                </x-slot:toolbar>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2 p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Name of Expert
                        </span>
                        <h2 class="text-lg font-bold text-foreground leading-snug">{{ $member->name }}</h2>
                    </div>

                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Board / Committee Type
                        </span>
                        <div class="mt-1">
                            <x-ui.badge :variant="$member->board_type === 'advisory' ? 'info' : 'primary'">
                                {{ $boardTypes[$member->board_type] ?? ucfirst($member->board_type) }}
                            </x-ui.badge>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Designation
                        </span>
                        <div class="text-sm font-semibold text-foreground">{{ $member->designation }}</div>
                    </div>

                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Name of Institution
                        </span>
                        <div class="text-sm font-medium text-foreground">{{ $member->institution }}</div>
                    </div>

                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            University Name
                        </span>
                        <div class="text-sm font-medium text-foreground">{{ $member->university ?: 'N/A' }}</div>
                    </div>

                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Subject / Area of Expertise
                        </span>
                        <div class="text-sm font-medium text-foreground">{{ $member->expertise ?: 'N/A' }}</div>
                    </div>

                    <div class="p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            E-mail ID
                        </span>
                        <div class="text-sm font-medium text-foreground">
                            @if ($member->email)
                                <a href="mailto:{{ $member->email }}" class="text-primary hover:underline">{{ $member->email }}</a>
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    <div class="sm:col-span-2 p-3.5 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Residential Address
                        </span>
                        <div class="text-sm text-foreground">{{ $member->address ?: 'N/A' }}</div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Right: Academic Profiles & Danger Actions -->
        <div class="flex flex-col gap-6">
            <x-ui.card title="Academic &amp; Research Links" description="External scholar identifiers.">
                <div class="space-y-3 text-sm">
                    <div class="p-3 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Google Scholar Profile
                        </span>
                        @if ($member->google_scholar && str_starts_with($member->google_scholar, 'http'))
                            <a href="{{ $member->google_scholar }}" target="_blank" class="text-primary hover:underline break-all text-xs">
                                {{ $member->google_scholar }}
                            </a>
                        @else
                            <span class="text-xs text-foreground">{{ $member->google_scholar ?: 'N/A' }}</span>
                        @endif
                    </div>

                    <div class="p-3 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            ResearchGate Profile
                        </span>
                        @if ($member->researchgate && str_starts_with($member->researchgate, 'http'))
                            <a href="{{ $member->researchgate }}" target="_blank" class="text-primary hover:underline break-all text-xs">
                                {{ $member->researchgate }}
                            </a>
                        @else
                            <span class="text-xs text-foreground">{{ $member->researchgate ?: 'N/A' }}</span>
                        @endif
                    </div>

                    <div class="p-3 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Scopus ID
                        </span>
                        <span class="text-xs font-mono text-foreground">{{ $member->scopus_id ?: 'N/A' }}</span>
                    </div>

                    <div class="p-3 rounded-lg border border-border bg-muted/20">
                        <span class="text-xs font-semibold text-muted-foreground uppercase tracking-wider block mb-1">
                            Other
                        </span>
                        <span class="text-xs text-foreground break-words">{{ $member->other ?: 'N/A' }}</span>
                    </div>
                </div>

                <x-slot:footer>
                    <form action="{{ route('panel.board.destroy', $member->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to remove this board member?');" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="kt-btn kt-btn-outline text-destructive hover:bg-destructive/10 w-full">
                            <i class="ki-filled ki-trash"></i>
                            <span>Remove Member</span>
                        </button>
                    </form>
                </x-slot:footer>
            </x-ui.card>
        </div>
    </div>
@endsection
