@extends('layouts.panel')

@section('content')
    <!-- Page Header -->
    <x-ui.page-header
        title="Edit Board Member"
        description="Update profile, committee assignment, and academic links for {{ $member->name }}."
        :breadcrumbs="[
            'Dashboard' => route('panel.dashboard'),
            'Editorial Board' => route('panel.board'),
            $member->name => route('panel.board.show', $member->id),
            'Edit' => ''
        ]"
    >
        <x-slot:actions>
            <x-ui.button variant="outline" size="sm" icon="eye" href="{{ route('panel.board.show', $member->id) }}">
                View Details
            </x-ui.button>
            <x-ui.button variant="outline" size="sm" icon="arrow-left" href="{{ route('panel.board') }}">
                Back to List
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Edit Form Card -->
    <div class="max-w-4xl">
        <x-ui.card title="Edit Scholar Information" description="Modify any fields below and save changes.">
            @include('panel.board._form', ['member' => $member, 'boardTypes' => $boardTypes])
        </x-ui.card>
    </div>
@endsection
