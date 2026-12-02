@extends('layouts.app')
@section('title', 'Edit Profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0 mt-4" style="color:#1a3c6e;">Edit Profile</h4>
            <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf

            {{-- Basic Info --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Basic Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Timezone</label>
                            <select name="timezone" class="form-select">
                                @foreach([
                                    'Africa/Lagos'      => 'Lagos / Abuja (WAT, UTC+1)',
                                    'Africa/Accra'      => 'Accra / Dakar (GMT, UTC+0)',
                                    'Africa/Nairobi'    => 'Nairobi (EAT, UTC+3)',
                                    'Europe/London'     => 'London (GMT/BST)',
                                    'Europe/Paris'      => 'Paris / Berlin (CET)',
                                    'America/New_York'  => 'New York (EST/EDT)',
                                    'America/Chicago'   => 'Chicago (CST/CDT)',
                                    'America/Houston'   => 'Houston (CST/CDT)',
                                    'America/Los_Angeles'=> 'Los Angeles (PST/PDT)',
                                    'America/Toronto'   => 'Toronto (EST/EDT)',
                                    'Asia/Dubai'        => 'Dubai (GST, UTC+4)',
                                    'Asia/Riyadh'       => 'Riyadh (AST, UTC+3)',
                                    'Australia/Sydney'  => 'Sydney (AEST)',
                                ] as $tz => $label)
                                <option value="{{ $tz }}" {{ old('timezone', $user->timezone ?? 'Africa/Lagos') === $tz ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Profile Photo</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                            @if($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" class="avatar-circle mt-2">
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Teacher-specific --}}
            @if($user->isTeacher())
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Teacher Profile</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Bio</label>
                            <textarea name="bio" class="form-control" rows="3">{{ old('bio', $user->teacherProfile?->bio) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Qualifications</label>
                            <input type="text" name="qualifications" class="form-control"
                                   value="{{ old('qualifications', $user->teacherProfile?->qualifications) }}"
                                   placeholder="e.g. B.Ed Mathematics, PGDE">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Subjects</label>
                            @php
                                $teacherSubjects = $user->teacherProfile?->subjects ?? [];
                                $subjectGroups = $subjects->groupBy(fn($s) => \App\Models\Subject::LEVEL_GROUPS[$s->level_group]);
                            @endphp
                            @foreach($subjectGroups as $levelLabel => $levelSubjects)
                            <div class="mb-2">
                                <div class="fw-semibold small text-muted mb-1">{{ $levelLabel }}</div>
                                @php $streams = $levelSubjects->groupBy(fn($s) => $s->stream === 'general' ? '' : \App\Models\Subject::STREAMS[$s->stream]); @endphp
                                @foreach($streams as $streamLabel => $streamSubjects)
                                    @if($streamLabel)
                                    <div class="small text-muted fst-italic ms-2 mb-1">{{ $streamLabel }}</div>
                                    @endif
                                    <div class="d-flex flex-wrap gap-2 ms-2 mb-2">
                                        @foreach($streamSubjects as $subject)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox"
                                                name="subjects[]" value="{{ $subject->name }}"
                                                id="subj_{{ $subject->id }}"
                                                {{ in_array($subject->name, $teacherSubjects) ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="subj_{{ $subject->id }}">{{ $subject->name }}</label>
                                        </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Weekly Availability</label>
                            <div class="row g-2">
                                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                @php $slots = $user->teacherProfile?->availability[$day] ?? []; @endphp
                                <div class="col-md-6">
                                    <div class="border rounded p-2">
                                        <div class="fw-semibold small mb-1">{{ $day }}</div>
                                        <div class="d-flex gap-2 flex-wrap">
                                            @foreach(['Morning (6–12)','Afternoon (12–17)','Evening (17–21)'] as $slot)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox"
                                                    name="availability[{{ $day }}][]" value="{{ $slot }}"
                                                    id="avail_{{ $day }}_{{ $loop->index }}"
                                                    {{ in_array($slot, $slots) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="avail_{{ $day }}_{{ $loop->index }}">{{ $slot }}</label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Bank Details (for payouts)</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control"
                                   value="{{ old('bank_name', $user->teacherProfile?->bank_name) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Account Number</label>
                            <input type="text" name="account_number" class="form-control"
                                   value="{{ old('account_number', $user->teacherProfile?->account_number) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Account Name</label>
                            <input type="text" name="account_name" class="form-control"
                                   value="{{ old('account_name', $user->teacherProfile?->account_name) }}">
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Parent-specific --}}
            @if($user->isParent())
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Parent Profile</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Address</label>
                            <input type="text" name="address" class="form-control"
                                   value="{{ old('address', $user->parentProfile?->address) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Preferred Payment</label>
                            <select name="preferred_payment" class="form-select">
                                <option value="paystack" {{ ($user->parentProfile?->preferred_payment ?? 'paystack') === 'paystack' ? 'selected' : '' }}>Paystack</option>
                                <option value="stripe" {{ ($user->parentProfile?->preferred_payment) === 'stripe' ? 'selected' : '' }}>Stripe</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Children --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold d-flex justify-content-between">
                    <span>Children / Students</span>
                </div>
                <div class="card-body">
                    @forelse($user->students as $student)
                    <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
                        <div>
                            <strong>{{ $student->name }}</strong>
                            <span class="text-muted small ms-2">Grade: {{ $student->grade }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted small">No children added yet. You can add them after saving your profile.</p>
                    @endforelse
                </div>
            </div>
            @endif

            <button type="submit" class="btn btn-primary px-4" style="background:#1a3c6e;border-color:#1a3c6e;">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
