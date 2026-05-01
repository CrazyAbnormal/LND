@extends('user.dashboard')

@section('title', config('app.name', 'LNDMS').' - User Information')

@section('user-content')
    @php
        $displayName = data_get($user, 'name', 'User');
        $username = data_get($user, 'username') ?: (data_get($user, 'email') ? strtok((string) data_get($user, 'email'), '@') : null);
        $userInformationRows = [
            ['label' => 'Full Name', 'value' => data_get($employee, 'name') ?: $displayName],
            ['label' => 'Username', 'value' => $username],
            ['label' => 'ID Number', 'value' => data_get($employee, 'id_number')],
            ['label' => 'Division', 'value' => data_get($employee, 'division.division_name') ?: data_get($employee, 'division.short_name')],
            ['label' => 'Plantilla Position', 'value' => data_get($employee, 'plantilla_position')],
            ['label' => 'Designation', 'value' => data_get($employee, 'designation')],
            ['label' => 'Salary Grade', 'value' => data_get($employee, 'salaryGrade.salary_grade') ? 'SG '.data_get($employee, 'salaryGrade.salary_grade') : null],
            ['label' => 'Number of Learning and Development Programs Attended', 'value' => data_get($employee, 'number_of_lnd_attended')],
            ['label' => 'Employment Status', 'value' => data_get($employee, 'employmentStatus.employment_status') ?: data_get($employee, 'employmentStatus.short_name')],
        ];
    @endphp

    @if (! $employee)
        <div class="mb-8 rounded-[1.8rem] border border-dashed border-[#d9e6bf] bg-white/70 px-8 py-6 text-left text-slate-500 shadow-sm">
            <p class="text-xl font-medium text-slate-800">No employee record linked yet.</p>
            <p class="mt-2 text-sm leading-7">
                The admin panel needs to assign your account to an employee record before the full personnel information can appear here.
            </p>
        </div>
    @endif

    <section class="space-y-4 lg:space-y-5">
        @foreach ($userInformationRows as $row)
            <div class="grid gap-2 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-center lg:gap-5 xl:grid-cols-[23rem_minmax(0,1fr)]">
                <p class="text-[1rem] tracking-tight text-slate-400 lg:text-[1.45rem]">
                    {{ $row['label'] }}
                </p>

                <div class="flex min-h-[3.8rem] items-center rounded-[1rem] bg-white px-4 py-3 shadow-[0_10px_18px_rgba(15,23,42,0.12)] ring-1 ring-black/5 lg:min-h-[4.2rem] lg:px-5">
                    <p class="text-[0.95rem] text-slate-700 lg:text-[1.05rem]">
                        {{ filled($row['value']) ? $row['value'] : 'Not provided yet' }}
                    </p>
                </div>
            </div>
        @endforeach
    </section>
@endsection
