<div>
    <!-- Do what you can, with what you have, where you are. - Theodore Roosevelt -->
</div>
@props(['supporter', 'country'])

@php
    $accountStatus = $supporter->trashed() ? 'Deactivated' : ($supporter->is_guest ? 'Guest' : 'Active');
    $role = $supporter->roles->name;
@endphp

<section class="supporter-details" aria-labelledby="supporter-details-title">
    <h2 class="supporter-details__title" id="supporter-details-title">Supporter details</h2>

    <dl class="supporter-details__list">
        <div class="supporter-details__item">
            <dt class="supporter-details__label">Name</dt>
            <dd class="supporter-details__value">{{ $supporter->name }}</dd>
        </div>

        <div class="supporter-details__item">
            <dt class="supporter-details__label">Email address</dt>
            <dd class="supporter-details__value">{{ $supporter->email }}</dd>
        </div>

        <div class="supporter-details__item">
            <dt class="supporter-details__label">Country</dt>
            <dd class="supporter-details__value">{{ $country ?? 'Not provided' }}</dd>
        </div>

        <div class="supporter-details__item">
            <dt class="supporter-details__label">Account status</dt>
            <dd class="supporter-details__value">
                <span class="badge badge--{{ strtolower($accountStatus) }}">{{ $accountStatus }}</span>
            </dd>
        </div>

        <div class="supporter-details__item">
            <dt class="supporter-details__label">Role</dt>
            <dd class="supporter-details__value">
                <span class="badge badge--{{ strtolower($role) }}">{{ $role }}</span>
            </dd>
        </div>

        <div class="supporter-details__item">
            <dt class="supporter-details__label">Supporter since</dt>
            <dd class="supporter-details__value">
                <time
                    datetime="{{ $supporter->created_at->toDateString() }}"
                    >{{ $supporter->created_at->format('j F Y') }}</time
                >
            </dd>
        </div>

        @if ($supporter->donor_type)
            <div class="supporter-details__item">
                <dt class="supporter-details__label">Donor type</dt>
                <dd class="supporter-details__value">
                    {{
                        str($supporter->donor_type)
                            ->replace('_', ' ')
                            ->title()
                    }}
                </dd>
            </div>
        @endif

        @if ($supporter->company_name)
            <div class="supporter-details__item">
                <dt class="supporter-details__label">Company</dt>
                <dd class="supporter-details__value">{{ $supporter->company_name }}</dd>
            </div>
        @endif
    </dl>
</section>
