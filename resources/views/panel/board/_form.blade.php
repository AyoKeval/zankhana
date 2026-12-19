@php
    $isEdit = isset($member) && $member !== null;
@endphp

<form id="board_member_form">
    @csrf
    @if ($isEdit)
        <input type="hidden" name="id" value="{{ $member->id }}" />
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Name of Expert -->
        <div>
            <x-ui.input
                label="Name of Expert"
                name="name"
                id="name"
                :value="old('name', $member->name ?? '')"
                placeholder="e.g. Dr. Prashant K. Chauhan"
                icon="profile-circle"
                maxlength="40"
                :required="true"
                help="Full name with academic title (max 40 chars)."
            />
        </div>

        <!-- Board Type -->
        <div>
            <x-ui.select
                label="Board / Committee Type"
                name="board_type"
                id="board_type"
                :required="true"
                help="Select the board section where this member will appear."
            >
                <option value="" disabled {{ !$isEdit ? 'selected' : '' }}>-- Select Board Type --</option>
                @foreach ($boardTypes as $typeKey => $typeLabel)
                    <option value="{{ $typeKey }}"
                        {{ old('board_type', $member->board_type ?? 'editorial') === $typeKey ? 'selected' : '' }}>
                        {{ $typeLabel }}
                    </option>
                @endforeach
            </x-ui.select>
        </div>

        <!-- Designation -->
        <div>
            <x-ui.input
                label="Designation"
                name="designation"
                id="designation"
                :value="old('designation', $member->designation ?? '')"
                placeholder="e.g. Assistant Professor, Editor-in-Chief"
                icon="award"
                maxlength="40"
                :required="true"
                help="Academic or editorial position (max 40 chars)."
            />
        </div>

        <!-- Subject / Expertise -->
        <div>
            <x-ui.input
                label="Subject / Area of Expertise"
                name="expertise"
                id="expertise"
                :value="old('expertise', $member->expertise ?? '')"
                placeholder="e.g. Methodology of English, Commerce"
                icon="book-open"
                maxlength="80"
                help="Primary research subject or specialization."
            />
        </div>

        <!-- Name of Institution -->
        <div>
            <x-ui.input
                label="Name of Institution"
                name="institution"
                id="institution"
                :value="old('institution', $member->institution ?? '')"
                placeholder="e.g. Institute of Language Teaching, Rajkot"
                icon="bank"
                maxlength="100"
                :required="true"
                help="College, institute, or organization name."
            />
        </div>

        <!-- University Name -->
        <div>
            <x-ui.input
                label="University Name"
                name="university"
                id="university"
                :value="old('university', $member->university ?? '')"
                placeholder="e.g. Saurashtra University, Rajkot"
                icon="teacher"
                maxlength="100"
                help="Affiliated university (optional)."
            />
        </div>

        <!-- E-mail ID -->
        <div>
            <x-ui.input
                label="E-mail ID"
                name="email"
                id="email"
                type="email"
                :value="old('email', $member->email ?? '')"
                placeholder="e.g. scholar@university.edu"
                icon="sms"
                maxlength="40"
                help="Official contact email address."
            />
        </div>

        <!-- Scopus ID -->
        <div>
            <x-ui.input
                label="Scopus ID"
                name="scopus_id"
                id="scopus_id"
                :value="old('scopus_id', $member->scopus_id ?? '')"
                placeholder="e.g. 57201234567"
                icon="abstract-26"
                maxlength="40"
                help="Scopus Author Identifier (optional)."
            />
        </div>

        <!-- Residential Address -->
        <div class="md:col-span-2">
            <x-ui.input
                label="Residential Address"
                name="address"
                id="address"
                :value="old('address', $member->address ?? '')"
                placeholder="e.g. Radhe Krishna Park-2, Rail Nagar, Rajkot-360001"
                icon="geolocation"
                maxlength="200"
                help="Full correspondence or residential address (optional)."
            />
        </div>

        <!-- Google Scholar Profile -->
        <div>
            <x-ui.input
                label="Google Scholar Profile"
                name="google_scholar"
                id="google_scholar"
                :value="old('google_scholar', $member->google_scholar ?? '')"
                placeholder="https://scholar.google.com/citations?user=..."
                icon="global"
                maxlength="400"
                help="Profile URL or identifier (optional)."
            />
        </div>

        <!-- ResearchGate Profile -->
        <div>
            <x-ui.input
                label="ResearchGate Profile"
                name="researchgate"
                id="researchgate"
                :value="old('researchgate', $member->researchgate ?? '')"
                placeholder="https://www.researchgate.net/profile/..."
                icon="share"
                maxlength="100"
                help="ResearchGate profile URL (optional)."
            />
        </div>

        <!-- Other Profiles / Notes -->
        <div class="md:col-span-2">
            <x-ui.input
                label="Other Profile Links / Notes"
                name="other"
                id="other"
                :value="old('other', $member->other ?? '')"
                placeholder="e.g. ORCID, UGC Vidwan URL, or Research Guide"
                icon="link"
                maxlength="400"
                help="ORCID, UGC Vidwan, Academia.edu, or additional titles (optional)."
            />
        </div>

        <!-- Active Status -->
        <div class="md:col-span-2 p-4 rounded-xl border border-border bg-muted/20 flex items-center justify-between gap-4">
            <div>
                <span class="text-xs font-semibold text-foreground uppercase tracking-wider block">
                    Public Visibility Status
                </span>
                <span class="text-xs text-muted-foreground">
                    Enable to display this scholar on the public Editorial Board page immediately.
                </span>
            </div>
            <div>
                <input type="hidden" name="is_active" value="0" />
                <x-ui.switch
                    name="is_active"
                    id="is_active"
                    value="1"
                    :checked="old('is_active', $member->is_active ?? true)"
                    label="Active"
                />
            </div>
        </div>

    </div>

    <!-- Form Action Buttons -->
    <div class="flex items-center gap-3 mt-8 pt-5 border-t border-border">
        <button type="button" id="submitBtn" onclick="submitBoardForm()" class="kt-btn kt-btn-primary inline-flex items-center gap-2">
            <i class="ki-filled ki-check"></i>
            <span>{{ $isEdit ? 'Save Changes' : 'Save Board Member' }}</span>
        </button>
        <a href="{{ $isEdit ? route('panel.board.show', $member->id) : route('panel.board') }}"
            class="kt-btn kt-btn-outline inline-flex items-center gap-2">
            Cancel
        </a>
    </div>
</form>

<script>
    function submitBoardForm() {
        const form = document.getElementById('board_member_form');
        const formData = new FormData(form);

        document.querySelectorAll('[id$="_error"]').forEach(el => {
            el.classList.add('hidden');
            el.classList.remove('text-destructive');
            el.textContent = '';
        });

        const btn = document.getElementById('submitBtn');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="inline-block animate-spin mr-2">⟳</span> Saving...';

        fetch('{{ route('panel.board.store') }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = '{{ route('panel.board') }}';
            } else if (data.errors) {
                Object.keys(data.errors).forEach(field => {
                    const errorEl = document.getElementById(field + '_error');
                    if (errorEl) {
                        errorEl.textContent = data.errors[field][0];
                        errorEl.classList.remove('hidden');
                        errorEl.classList.add('text-destructive');
                    }
                });
            } else if (data.message) {
                alert(data.message);
            }
        })
        .catch(() => {
            alert('An unexpected server error occurred. Please try again.');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }
</script>
