@extends('layouts.panel')

@section('content')
    <!-- Page Header -->
    <x-ui.page-header title="{{ $pageTitle ?? 'Editorial Board Members' }}"
        description="Manage editorial, overseas, advisory, and review committee scholars." :breadcrumbs="['Dashboard' => route('panel.dashboard'), 'Editorial Board' => '']">
        <x-slot:actions>
            <x-ui.button variant="primary" size="sm" icon="plus" href="{{ route('panel.board.create') }}">
                Add Board Member
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Filter / Stats Pills -->
    <div class="flex items-center gap-2 mb-5 flex-wrap">
        <a href="{{ route('panel.board') }}"
            class="kt-btn kt-btn-sm {{ empty($selectedType) ? 'kt-btn-primary' : 'kt-btn-outline' }} rounded-lg font-medium inline-flex items-center gap-2">
            <span>All Members</span>
            <span
                class="kt-badge kt-badge-sm {{ empty($selectedType) ? '' : 'kt-badge-outline' }} rounded-md">{{ $totalCount ?? 0 }}</span>
        </a>
        @foreach ($boardTypes as $typeKey => $typeLabel)
            <a href="{{ route('panel.board', ['board_type' => $typeKey]) }}"
                class="kt-btn kt-btn-sm {{ ($selectedType ?? '') === $typeKey ? 'kt-btn-primary' : 'kt-btn-outline' }} rounded-lg font-medium inline-flex items-center gap-2">
                <span>{{ $typeLabel }}</span>
            </a>
        @endforeach
        <div class="kt-btn kt-btn-sm kt-btn-outline rounded-lg font-medium inline-flex items-center gap-2 ms-auto">
            <span class="size-2 rounded-full bg-green-500"></span>
            <span>Active</span>
            <span class="kt-badge kt-badge-sm kt-badge-success kt-badge-outline rounded-md"
                id="activeCount">{{ $activeCount ?? 0 }}</span>
        </div>
        <div class="kt-btn kt-btn-sm kt-btn-outline rounded-lg font-medium inline-flex items-center gap-2">
            <span class="size-2 rounded-full bg-yellow-500"></span>
            <span>Hidden</span>
            <span class="kt-badge kt-badge-sm kt-badge-warning kt-badge-outline rounded-md"
                id="inactiveCount">{{ $inactiveCount ?? 0 }}</span>
        </div>
    </div>

    <!-- Main Card & Table -->
    <x-ui.card>
        <!-- Card Toolbar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div class="kt-input max-w-sm w-full">
                <i class="ki-filled ki-magnifier text-muted-foreground"></i>
                <input type="text" id="tableSearchInput" placeholder="Search name, designation, institution..."
                    class="grow bg-transparent text-sm text-foreground focus:outline-none min-w-0" />
            </div>
            <div class="flex items-center gap-2 text-xs text-muted-foreground">
                <i class="ki-filled ki-information-2 text-sm"></i>
                Toggle switch to show or hide a scholar on the public site
            </div>
        </div>

        <!-- Table Responsive Container -->
        <div class="overflow-x-auto">
            <table class="kt-table w-full text-left border-collapse" id="boardTable">
                <thead>
                    <tr
                        class="border-b border-border text-xs uppercase tracking-wider text-muted-foreground font-semibold bg-muted/20">
                        <th class="py-3.5 px-4 w-12 text-center">#</th>
                        <th class="py-3.5 px-4">Expert Name</th>
                        <th class="py-3.5 px-4">Board Type</th>
                        <th class="py-3.5 px-4">Designation &amp; Institution</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border text-sm">
                    @forelse ($members as $index => $member)
                        <tr class="hover:bg-muted/30 transition group board-row"
                            data-search="{{ strtolower($member->name . ' ' . $member->designation . ' ' . $member->institution . ' ' . ($member->university ?? '') . ' ' . ($member->email ?? '') . ' ' . $member->board_type) }}">
                            <td class="py-3.5 px-4 text-center text-xs text-muted-foreground font-mono">
                                {{ $members->firstItem() + $index }}
                            </td>

                            <!-- Name & Email -->
                            <td class="py-3.5 px-4 font-medium">
                                <a href="{{ route('panel.board.show', $member->id) }}"
                                    class="text-foreground hover:text-primary font-semibold transition leading-snug block">
                                    {{ $member->name }}
                                </a>
                                @if ($member->email)
                                    <span class="inline-flex items-center gap-1 text-[11px] text-muted-foreground mt-0.5">
                                        <i class="ki-filled ki-sms text-primary/70"></i> {{ $member->email }}
                                    </span>
                                @endif
                            </td>

                            <!-- Board Type -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-ui.badge :variant="$member->board_type === 'advisory' ? 'info' : 'primary'" outline="true">
                                    {{ $boardTypes[$member->board_type] ?? ucfirst($member->board_type) }}
                                </x-ui.badge>
                            </td>

                            <!-- Designation & Institution -->
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-foreground">{{ $member->designation }}</div>
                                <div class="text-xs text-muted-foreground line-clamp-1">{{ $member->institution }}</div>
                            </td>

                            <!-- Status Toggle -->
                            <td class="py-3.5 px-4 text-center">
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" class="kt-switch status-toggle" data-id="{{ $member->id }}"
                                        {{ $member->is_active ? 'checked' : '' }} />
                                    <span
                                        class="text-xs font-medium status-label {{ $member->is_active ? 'text-green-600' : 'text-muted-foreground' }}">
                                        {{ $member->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </label>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-end">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('panel.board.show', $member->id) }}"
                                        class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm size-8 text-secondary-foreground hover:text-primary"
                                        title="View Details">
                                        <i class="ki-filled ki-eye text-base"></i>
                                    </a>
                                    <a href="{{ route('panel.board.edit', $member->id) }}"
                                        class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm size-8 text-secondary-foreground hover:text-primary"
                                        title="Edit Member">
                                        <i class="ki-filled ki-notepad-edit text-base"></i>
                                    </a>
                                    <form action="{{ route('panel.board.destroy', $member->id) }}" method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Are you sure you want to remove this board member?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="kt-btn kt-btn-icon kt-btn-ghost kt-btn-sm size-8 text-secondary-foreground hover:text-destructive cursor-pointer"
                                            title="Delete">
                                            <i class="ki-filled ki-trash text-base"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-muted-foreground">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="ki-filled ki-people text-4xl text-muted-foreground/40"></i>
                                    <span class="text-base font-semibold text-foreground">No board members found</span>
                                    <p class="text-xs text-muted-foreground">Add your first editorial or advisory board
                                        scholar to display on the public portal.</p>
                                    <div class="mt-2">
                                        <x-ui.button variant="primary" size="sm" icon="plus"
                                            href="{{ route('panel.board.create') }}">
                                            Add Board Member
                                        </x-ui.button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination & Footer -->
        <x-slot:footer>
            <div class="text-xs text-muted-foreground font-medium">
                Showing <span class="text-foreground font-semibold">{{ $members->firstItem() ?? 0 }}</span> to <span
                    class="text-foreground font-semibold">{{ $members->lastItem() ?? 0 }}</span> of <span
                    class="text-foreground font-semibold">{{ $members->total() ?? 0 }}</span> records
            </div>
            <div>
                {{ $members->links('vendor.pagination') }}
            </div>
        </x-slot:footer>
    </x-ui.card>
@endsection

@section('scripts')
    <script>
        const searchInput = document.getElementById('tableSearchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                document.querySelectorAll('.board-row').forEach(row => {
                    const haystack = row.getAttribute('data-search') || '';
                    row.style.display = haystack.includes(query) ? '' : 'none';
                });
            });
        }

        document.querySelectorAll('.status-toggle').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const id = this.dataset.id;
                const status = this.checked ? 1 : 0;
                const el = this;
                const label = el.closest('label').querySelector('.status-label');

                el.disabled = true;

                fetch(`{{ url('panel/board') }}/${id}/status/${status}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            el.checked = !el.checked;
                            alert(data.message || 'Failed to update status.');
                        } else {
                            if (label) {
                                label.textContent = el.checked ? 'Active' : 'Hidden';
                                label.className = 'text-xs font-medium status-label ' + (el.checked ?
                                    'text-green-600' : 'text-muted-foreground');
                            }

                            const activeEl = document.getElementById('activeCount');
                            const inactiveEl = document.getElementById('inactiveCount');
                            if (activeEl && inactiveEl) {
                                let active = parseInt(activeEl.textContent.replace(/\D/g, '')) || 0;
                                let inactive = parseInt(inactiveEl.textContent.replace(/\D/g, '')) || 0;

                                if (status === 1) {
                                    active++;
                                    inactive = Math.max(0, inactive - 1);
                                } else {
                                    active = Math.max(0, active - 1);
                                    inactive++;
                                }

                                activeEl.textContent = active;
                                inactiveEl.textContent = inactive;
                            }
                        }
                    })
                    .catch(() => {
                        el.checked = !el.checked;
                        alert('Server error. Please try again.');
                    })
                    .finally(() => {
                        el.disabled = false;
                    });
            });
        });
    </script>
@endsection
