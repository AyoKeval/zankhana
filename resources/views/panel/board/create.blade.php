@extends('layouts.panel')

@section('content')
    <!-- Page Header -->
    <x-ui.page-header
        title="Add Editorial Board Member"
        description="Register a new scholar, advisor, or reviewer across journal committees."
        :breadcrumbs="['Dashboard' => route('panel.dashboard'), 'Editorial Board' => route('panel.board'), 'Add Member' => '']"
    >
        <x-slot:actions>
            <x-ui.button variant="outline" size="sm" icon="arrow-left" href="{{ route('panel.board') }}">
                Back to List
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Create Form Card -->
    <div class="max-w-4xl">
        <x-ui.card title="Scholar & Board Details" description="Fill out the scholar profile and committee assignment below.">
            @include('panel.board._form', ['boardTypes' => $boardTypes])
        </x-ui.card>
    </div>
@endsection
