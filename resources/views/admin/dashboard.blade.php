<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'LNDMS') }} - Dashboard</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @media (min-width: 1024px) {
                #admin-shell {
                    display: grid;
                    grid-template-columns: 360px minmax(0, 1fr);
                    transition: grid-template-columns 220ms ease;
                }

                #admin-sidebar {
                    transition: transform 220ms ease, opacity 220ms ease;
                    transform-origin: left center;
                }

                #admin-shell[data-sidebar="closed"] {
                    grid-template-columns: 0 minmax(0, 1fr);
                }

                #admin-shell[data-sidebar="closed"] #admin-sidebar {
                    transform: translateX(-100%);
                    opacity: 0;
                    pointer-events: none;
                }
            }
        </style>
    </head>
    <body class="min-h-screen bg-[#f7fbf1] font-sans text-slate-900">
        @php($isAdmin = data_get(auth()->user(), 'account_type') === 'admin')
        @php($activePanel = $activePanel ?? 'dashboard')
        @php($adminAccounts = $adminAccounts ?? collect())
        @php($userAccounts = $userAccounts ?? collect())
        @php($employees = $employees ?? collect())
        @php($employeeUserOptions = $employeeUserOptions ?? collect())
        @php($divisionOptions = $divisionOptions ?? collect())
        @php($salaryGradeOptions = $salaryGradeOptions ?? collect())
        @php($employmentStatusOptions = $employmentStatusOptions ?? collect())

        @if ($isAdmin)
            @php($menuItems = [
                ['label' => 'Employee List', 'route' => 'employee-list', 'panel' => 'employee-list'],
                ['label' => 'Accounts', 'route' => 'accounts', 'panel' => 'accounts'],
                ['label' => 'Trainings', 'route' => 'trainings', 'panel' => 'trainings'],
            ])
            @php($employeeHeaders = [
                ['label' => 'NO.', 'class' => 'w-16'],
                ['label' => 'ID NO.', 'class' => 'w-20'],
                ['label' => 'NAME', 'class' => 'min-w-[180px]'],
                ['label' => "OFFICE\n(DARRO/ Province)", 'class' => 'min-w-[150px]'],
                ['label' => 'DIVISION', 'class' => 'min-w-[165px]'],
                ['label' => 'PLANTILLA POSITION', 'class' => 'min-w-[160px]'],
                ['label' => 'DESIGNATION', 'class' => 'min-w-[150px]'],
                ['label' => 'SG', 'class' => 'w-16'],
                ['label' => "# OF LEARNING AND DEVELOPMENT\nPROGRAMS ATTENDED", 'class' => 'min-w-[200px]'],
                ['label' => 'EMPLOYMENT STATUS', 'class' => 'min-w-[145px]'],
            ])
            @php($accountHeaders = ['Name', 'Email', 'Password'])
            @php($minimumEmployeeRows = 14)
            @php($employeeBlankRows = max(0, $minimumEmployeeRows - $employees->count()))
            @php($accountTotalCount = $adminAccounts->count() + $userAccounts->count())

            <div id="admin-shell" data-sidebar="open" class="min-h-screen">
                <aside id="admin-sidebar" class="flex min-h-screen flex-col bg-[#eef7df] shadow-sm">
                    <div class="border-b border-slate-300/70 px-6 py-5 lg:flex lg:h-32 lg:items-center lg:py-0">
                        <div class="flex items-center gap-4">
                            <img
                                src="{{ asset('images/DARZDS BG.png') }}"
                                alt="Department of Agrarian Reform"
                                class="h-16 w-16 shrink-0 rounded-full bg-white object-cover"
                            />
                            <p class="max-w-[240px] text-[14px] font-medium leading-6 text-slate-900 sm:text-[15px]">
                                Department of Agrarian Reform Provincial Office of Zamboanga del Sur
                            </p>
                        </div>
                    </div>

                    <nav class="flex flex-col gap-5 px-8 py-10">
                        @foreach ($menuItems as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                class="{{ $activePanel === $item['panel'] ? 'bg-[#e5f0cf]' : 'hover:bg-[#edf6df]' }} flex min-h-24 items-center rounded-md px-6 text-left text-[20px] font-normal tracking-tight text-slate-950 transition"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="mt-auto border-t border-slate-300/70 px-8 py-6">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-[#e5f0cf] hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-[#1897ef]/30"
                            >
                                Log out
                            </button>
                        </form>
                    </div>
                </aside>

                <main class="min-h-screen bg-[#fcfef9]">
                    <header class="border-b border-slate-300/60 bg-[#eef7df] px-5 py-5 sm:px-8 lg:flex lg:h-32 lg:items-center lg:py-0">
                        <div class="flex w-full flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <button
                                    id="sidebar-toggle"
                                    type="button"
                                    aria-controls="admin-sidebar"
                                    aria-expanded="true"
                                    class="inline-flex h-12 w-12 items-center justify-center rounded-md border border-slate-300/70 bg-white/70 text-slate-900 transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                >
                                    <svg id="sidebar-toggle-open" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                                    </svg>
                                    <svg id="sidebar-toggle-close" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="hidden h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6" />
                                    </svg>
                                </button>

                                <a
                                    href="{{ route('dashboard') }}"
                                    class="inline-flex min-w-[170px] items-center rounded-md bg-[#e5f0cf] px-6 py-4 text-[18px] font-normal text-slate-950"
                                >
                                    Dashboard
                                </a>
                            </div>

                            <div class="text-right text-sm text-slate-600">
                                <p class="font-medium text-slate-800">{{ auth()->user()->name }}</p>
                                <p>{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                    </header>

                    <section class="min-h-[calc(100vh-89px)] bg-[#fcfef9] px-5 py-5 sm:px-8 lg:min-h-[calc(100vh-128px)]">
                        @if ($activePanel === 'dashboard')
                            <div class="h-full min-h-[720px] rounded-sm border border-[#edf3e4] bg-[#fcfef9]"></div>
                        @elseif ($activePanel === 'employee-list')
                            <div class="space-y-6">
                                @if (session('status'))
                                    <div class="rounded-sm border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <h2 class="text-2xl font-semibold text-slate-900">Employee List</h2>
                                        <span id="employee-record-count" class="rounded-full bg-[#e5f0cf] px-3 py-1 text-sm font-medium text-slate-800">
                                            {{ $employees->count() }} {{ \Illuminate\Support\Str::plural('record', $employees->count()) }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <button
                                            type="button"
                                            id="employee-select-toggle"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                            aria-label="Select rows"
                                        >
                                            <img src="{{ asset('images/lnd-icons/select.png') }}" alt="" class="h-6 w-6 object-contain" />
                                        </button>

                                        <button
                                            type="button"
                                            id="employee-delete-button"
                                            class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e] disabled:cursor-not-allowed disabled:opacity-40"
                                            aria-label="Delete employee"
                                            disabled
                                        >
                                            <img src="{{ asset('images/lnd-icons/trash_delete.png') }}" alt="" class="h-9 w-9 object-contain" />
                                        </button>
                                        <button
                                            type="button"
                                            id="employee-edit-button"
                                            class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e] disabled:cursor-not-allowed disabled:opacity-40"
                                            aria-label="Edit employee"
                                            disabled
                                        >
                                            <img src="{{ asset('images/lnd-icons/edit.png') }}" alt="" class="h-9 w-9 object-contain" />
                                        </button>
                                        <button
                                            type="button"
                                            id="employee-add-button"
                                            class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                            aria-label="Add employee"
                                        >
                                            <img src="{{ asset('images/lnd-icons/add-file.png') }}" alt="" class="h-9 w-9 object-contain" />
                                        </button>
                                    </div>
                                </div>

                                <div id="employee-selection-status" class="rounded-sm border border-[#edf3e4] bg-white/70 px-4 py-3 text-sm text-slate-600">
                                    Use the add icon to create an employee record. Select mode lets you click rows, then edit one or delete one or more. Employee records on this page are saved to the database.
                                </div>

                                <div class="overflow-x-auto rounded-sm border border-[#d9e8c5] bg-white">
                                    <table class="min-w-full border-collapse text-sm text-slate-900">
                                        <thead>
                                            <tr class="bg-[#eef7df]">
                                                @foreach ($employeeHeaders as $header)
                                                    <th class="{{ $header['class'] }} border border-slate-300 px-3 py-3 text-center font-semibold leading-4 whitespace-pre-line">
                                                        {{ $header['label'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                            <tr class="bg-[#fafcf7]">
                                                @foreach ($employeeHeaders as $header)
                                                    <th class="border border-slate-300 px-2 py-1">
                                                        <div class="ml-auto flex h-4 w-4 items-center justify-center rounded-xs border border-slate-300 bg-white text-[8px] leading-none text-slate-500">▼</div>
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody id="employee-table-body">
                                            @forelse ($employees as $employee)
                                                <tr
                                                    data-employee-row
                                                    data-id="{{ $employee->id }}"
                                                    data-user-id="{{ $employee->user_id }}"
                                                    data-name="{{ $employee->name }}"
                                                    data-id-number="{{ $employee->id_number }}"
                                                    data-division-id="{{ $employee->division_id }}"
                                                    data-plantilla-position="{{ $employee->plantilla_position }}"
                                                    data-designation="{{ $employee->designation }}"
                                                    data-salary-grade-id="{{ $employee->salary_grade_id }}"
                                                    data-lnd-attended="{{ $employee->number_of_lnd_attended }}"
                                                    data-employee-status-id="{{ $employee->employee_status_id }}"
                                                    class="bg-white"
                                                >
                                                    <td class="h-9 border border-slate-300 px-3 text-center">{{ $loop->iteration }}</td>
                                                    <td class="h-9 border border-slate-300 px-3">{{ $employee->id_number }}</td>
                                                    <td class="h-9 border border-slate-300 px-3">{{ $employee->name }}</td>
                                                    <td class="h-9 border border-slate-300 px-3">DARPO Zamboanga del Sur</td>
                                                    <td class="h-9 border border-slate-300 px-3">{{ $employee->division?->division_name }}</td>
                                                    <td class="h-9 border border-slate-300 px-3">{{ $employee->plantilla_position }}</td>
                                                    <td class="h-9 border border-slate-300 px-3">{{ $employee->designation }}</td>
                                                    <td class="h-9 border border-slate-300 px-3 text-center">{{ $employee->salaryGrade?->salary_grade }}</td>
                                                    <td class="h-9 border border-slate-300 px-3 text-center">{{ $employee->number_of_lnd_attended }}</td>
                                                    <td class="h-9 border border-slate-300 px-3">{{ $employee->employmentStatus?->employment_status }}</td>
                                                </tr>
                                            @empty
                                            @endforelse

                                            @for ($i = 0; $i < $employeeBlankRows; $i++)
                                                <tr class="bg-white">
                                                    @foreach ($employeeHeaders as $header)
                                                        <td class="h-9 border border-slate-300 px-3"></td>
                                                    @endforeach
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>

                                <form id="employee-delete-form" method="POST" action="{{ route('employee-list.destroy-selected') }}" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                    <div id="employee-delete-ids"></div>
                                </form>

                                <div id="employee-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/35 px-4 py-8">
                                    <div class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-2xl">
                                        <div class="flex items-center justify-between gap-4">
                                            <div>
                                                <h3 id="employee-modal-title" class="text-2xl font-semibold text-slate-900">Add Employee</h3>
                                                <p class="mt-1 text-sm text-slate-500">Fill in the employee details below.</p>
                                            </div>

                                            <button
                                                type="button"
                                                id="employee-modal-close"
                                                class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                                aria-label="Close employee form"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        <form id="employee-form" method="POST" action="{{ route('employee-list.store') }}" class="mt-6 space-y-5">
                                            @csrf
                                            <input type="hidden" name="_method" value="POST" />
                                            <input type="hidden" name="form_mode" value="{{ old('form_mode', 'create') }}" />
                                            <input type="hidden" name="employee_record_id" value="{{ old('employee_record_id') }}" />

                                            @if ($errors->any())
                                                <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                                    <p class="font-semibold">Please fix the employee details below.</p>
                                                    <ul class="mt-2 list-disc pl-5">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Name</span>
                                                    <input name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Linked User Account</span>
                                                    <select name="user_id" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                                        <option value="">Select an account</option>
                                                        @foreach ($employeeUserOptions as $account)
                                                            <option value="{{ $account->id }}" @selected((string) old('user_id') === (string) $account->id)>{{ $account->name }} ({{ $account->email }})</option>
                                                        @endforeach
                                                    </select>
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>ID No.</span>
                                                    <input name="id_number" type="text" value="{{ old('id_number') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Division</span>
                                                    <select name="division_id" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                                        <option value="">Select a division</option>
                                                        @foreach ($divisionOptions as $division)
                                                            <option value="{{ $division->id }}" @selected((string) old('division_id') === (string) $division->id)>{{ $division->division_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Plantilla Position</span>
                                                    <input name="plantilla_position" type="text" value="{{ old('plantilla_position') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Designation</span>
                                                    <input name="designation" type="text" value="{{ old('designation') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Salary Grade</span>
                                                    <select name="salary_grade_id" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                                        <option value="">Select salary grade</option>
                                                        @foreach ($salaryGradeOptions as $salaryGrade)
                                                            <option value="{{ $salaryGrade->id }}" @selected((string) old('salary_grade_id') === (string) $salaryGrade->id)>{{ $salaryGrade->salary_grade }}</option>
                                                        @endforeach
                                                    </select>
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span># of L&D Programs</span>
                                                    <input name="number_of_lnd_attended" type="number" min="0" value="{{ old('number_of_lnd_attended', 0) }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Employment Status</span>
                                                    <select name="employee_status_id" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                                        <option value="">Select employment status</option>
                                                        @foreach ($employmentStatusOptions as $employmentStatus)
                                                            <option value="{{ $employmentStatus->id }}" @selected((string) old('employee_status_id') === (string) $employmentStatus->id)>{{ $employmentStatus->employment_status }}</option>
                                                        @endforeach
                                                    </select>
                                                </label>
                                            </div>

                                            <div class="flex items-center justify-end gap-3">
                                                <button
                                                    type="button"
                                                    id="employee-form-cancel"
                                                    class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                                >
                                                    Cancel
                                                </button>
                                                <button
                                                    type="submit"
                                                    id="employee-form-submit"
                                                    class="inline-flex items-center rounded-md bg-[#9fcb67] px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-[#8fbd57] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                                >
                                                    Save Employee
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @elseif ($activePanel === 'accounts')
                            <div class="space-y-8">
                                @if (session('status'))
                                    <div class="rounded-sm border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <div class="rounded-sm border border-[#edf3e4] bg-white/70 p-4 text-sm text-slate-600">
                                    Laravel stores passwords as hashed values, so the password column shows the stored hash rather than the original plaintext password. When editing an account, leave the password field blank to keep the current password.
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <h2 class="text-2xl font-semibold text-slate-900">Accounts</h2>
                                        <span id="account-record-count" class="rounded-full bg-[#e5f0cf] px-3 py-1 text-sm font-medium text-slate-800">
                                            {{ $accountTotalCount }} {{ \Illuminate\Support\Str::plural('record', $accountTotalCount) }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <button
                                            type="button"
                                            id="account-select-toggle"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                            aria-label="Select account rows"
                                        >
                                            <img src="{{ asset('images/lnd-icons/select.png') }}" alt="" class="h-6 w-6 object-contain" />
                                        </button>

                                        <button
                                            type="button"
                                            id="account-delete-button"
                                            class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e] disabled:cursor-not-allowed disabled:opacity-40"
                                            aria-label="Delete account"
                                            disabled
                                        >
                                            <img src="{{ asset('images/lnd-icons/trash_delete.png') }}" alt="" class="h-9 w-9 object-contain" />
                                        </button>
                                        <button
                                            type="button"
                                            id="account-edit-button"
                                            class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e] disabled:cursor-not-allowed disabled:opacity-40"
                                            aria-label="Edit account"
                                            disabled
                                        >
                                            <img src="{{ asset('images/lnd-icons/edit.png') }}" alt="" class="h-9 w-9 object-contain" />
                                        </button>
                                        <button
                                            type="button"
                                            id="account-add-button"
                                            class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                            aria-label="Add account"
                                        >
                                            <img src="{{ asset('images/lnd-icons/add-file.png') }}" alt="" class="h-9 w-9 object-contain" />
                                        </button>
                                    </div>
                                </div>

                                <div id="account-selection-status" class="rounded-sm border border-[#edf3e4] bg-white/70 px-4 py-3 text-sm text-slate-600">
                                    Use the add icon to create an account record. Select mode lets you click rows, then edit one or delete one or more.
                                </div>

                                <section class="space-y-3">
                                    <div class="flex items-center justify-between gap-4">
                                        <h2 class="text-2xl font-semibold text-slate-900">Admin Accounts</h2>
                                        <span class="rounded-full bg-[#e5f0cf] px-3 py-1 text-sm font-medium text-slate-800">
                                            {{ $adminAccounts->count() }} records
                                        </span>
                                    </div>

                                    <div class="overflow-x-auto rounded-sm border border-[#d9e8c5] bg-white">
                                        <table class="min-w-full border-collapse text-sm text-slate-900">
                                            <thead>
                                                <tr class="bg-[#eef7df]">
                                                    @foreach ($accountHeaders as $header)
                                                        <th class="border border-slate-300 px-4 py-3 text-left font-semibold">
                                                            {{ $header }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($adminAccounts as $account)
                                                    <tr
                                                        data-account-row
                                                        data-id="{{ $account->id }}"
                                                        data-name="{{ $account->name }}"
                                                        data-email="{{ $account->email }}"
                                                        data-account-type="{{ $account->account_type }}"
                                                        class="bg-white"
                                                    >
                                                        <td class="border border-slate-300 px-4 py-3">{{ $account->name }}</td>
                                                        <td class="border border-slate-300 px-4 py-3">{{ $account->email }}</td>
                                                        <td class="border border-slate-300 px-4 py-3 font-mono text-xs break-all">{{ $account->password }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="border border-slate-300 px-4 py-6 text-center text-slate-500">
                                                            No admin accounts found.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </section>

                                <section class="space-y-3">
                                    <div class="flex items-center justify-between gap-4">
                                        <h2 class="text-2xl font-semibold text-slate-900">User Accounts</h2>
                                        <span class="rounded-full bg-[#e5f0cf] px-3 py-1 text-sm font-medium text-slate-800">
                                            {{ $userAccounts->count() }} records
                                        </span>
                                    </div>

                                    <div class="overflow-x-auto rounded-sm border border-[#d9e8c5] bg-white">
                                        <table class="min-w-full border-collapse text-sm text-slate-900">
                                            <thead>
                                                <tr class="bg-[#eef7df]">
                                                    @foreach ($accountHeaders as $header)
                                                        <th class="border border-slate-300 px-4 py-3 text-left font-semibold">
                                                            {{ $header }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($userAccounts as $account)
                                                    <tr
                                                        data-account-row
                                                        data-id="{{ $account->id }}"
                                                        data-name="{{ $account->name }}"
                                                        data-email="{{ $account->email }}"
                                                        data-account-type="{{ $account->account_type }}"
                                                        class="bg-white"
                                                    >
                                                        <td class="border border-slate-300 px-4 py-3">{{ $account->name }}</td>
                                                        <td class="border border-slate-300 px-4 py-3">{{ $account->email }}</td>
                                                        <td class="border border-slate-300 px-4 py-3 font-mono text-xs break-all">{{ $account->password }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="border border-slate-300 px-4 py-6 text-center text-slate-500">
                                                            No user accounts found.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </section>

                                <form id="account-delete-form" method="POST" action="{{ route('accounts.destroy-selected') }}" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                    <div id="account-delete-ids"></div>
                                </form>

                                <div id="account-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/35 px-4 py-8">
                                    <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-2xl">
                                        <div class="flex items-center justify-between gap-4">
                                            <div>
                                                <h3 id="account-modal-title" class="text-2xl font-semibold text-slate-900">Add Account</h3>
                                                <p class="mt-1 text-sm text-slate-500">Fill in the account details below.</p>
                                            </div>

                                            <button
                                                type="button"
                                                id="account-modal-close"
                                                class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                                aria-label="Close account form"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        <form id="account-form" method="POST" action="{{ route('accounts.store') }}" class="mt-6 space-y-5">
                                            @csrf
                                            <input type="hidden" name="_method" value="POST" />
                                            <input type="hidden" name="account_form_mode" value="{{ old('account_form_mode', 'create') }}" />
                                            <input type="hidden" name="account_record_id" value="{{ old('account_record_id') }}" />

                                            @if ($errors->any())
                                                <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                                    <p class="font-semibold">Please fix the account details below.</p>
                                                    <ul class="mt-2 list-disc pl-5">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <div class="grid gap-4 sm:grid-cols-2">
                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Name</span>
                                                    <input name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Email</span>
                                                    <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Password</span>
                                                    <input name="password" type="password" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                                                </label>

                                                <label class="space-y-2 text-sm font-medium text-slate-700">
                                                    <span>Account Type</span>
                                                    <select name="account_type" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                                        <option value="user" @selected(old('account_type', 'user') === 'user')>User</option>
                                                        <option value="admin" @selected(old('account_type') === 'admin')>Admin</option>
                                                    </select>
                                                </label>
                                            </div>

                                            <p class="text-sm text-slate-500">
                                                Leave the password blank only when editing an existing account.
                                            </p>

                                            <div class="flex items-center justify-end gap-3">
                                                <button
                                                    type="button"
                                                    id="account-form-cancel"
                                                    class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                                >
                                                    Cancel
                                                </button>
                                                <button
                                                    type="submit"
                                                    id="account-form-submit"
                                                    class="inline-flex items-center rounded-md bg-[#9fcb67] px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-[#8fbd57] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                                                >
                                                    Save Account
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @elseif ($activePanel === 'trainings')
                            <div class="rounded-sm border border-dashed border-slate-300 bg-white/60 p-6 text-sm text-slate-500">
                                Trainings panel placeholder
                            </div>
                        @endif
                    </section>
                </main>
            </div>
        @else
            <div class="mx-auto flex min-h-screen max-w-4xl items-center px-6 py-12">
                <section class="w-full rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Signed In</p>
                    <h1 class="mt-4 text-3xl font-semibold text-slate-900">Dashboard access ready.</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">
                        The admin layout is now styled separately. This account is logged in successfully and can use a dedicated user dashboard later on.
                    </p>
                </section>
            </div>
        @endif

        @if ($isAdmin)
            <script>
                (() => {
                    const shell = document.getElementById('admin-shell');
                    const toggle = document.getElementById('sidebar-toggle');
                    const openIcon = document.getElementById('sidebar-toggle-open');
                    const closeIcon = document.getElementById('sidebar-toggle-close');

                    if (!shell || !toggle || !openIcon || !closeIcon) {
                        return;
                    }

                    const syncToggle = () => {
                        const isOpen = shell.dataset.sidebar !== 'closed';
                        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        openIcon.classList.toggle('hidden', isOpen);
                        closeIcon.classList.toggle('hidden', !isOpen);
                    };

                    toggle.addEventListener('click', () => {
                        shell.dataset.sidebar = shell.dataset.sidebar === 'closed' ? 'open' : 'closed';
                        syncToggle();
                    });
                    syncToggle();

                    const employeeTableBody = document.getElementById('employee-table-body');
                    const employeeCount = document.getElementById('employee-record-count');
                    const employeeStatus = document.getElementById('employee-selection-status');
                    const employeeSelectButton = document.getElementById('employee-select-toggle');
                    const employeeDeleteButton = document.getElementById('employee-delete-button');
                    const employeeEditButton = document.getElementById('employee-edit-button');
                    const employeeAddButton = document.getElementById('employee-add-button');
                    const employeeModal = document.getElementById('employee-modal');
                    const employeeModalTitle = document.getElementById('employee-modal-title');
                    const employeeModalClose = document.getElementById('employee-modal-close');
                    const employeeFormCancel = document.getElementById('employee-form-cancel');
                    const employeeForm = document.getElementById('employee-form');
                    const employeeFormSubmit = document.getElementById('employee-form-submit');
                    const employeeDeleteForm = document.getElementById('employee-delete-form');
                    const employeeDeleteIds = document.getElementById('employee-delete-ids');

                    if (employeeTableBody && employeeCount && employeeStatus && employeeSelectButton && employeeDeleteButton && employeeEditButton && employeeAddButton && employeeModal && employeeModalTitle && employeeModalClose && employeeFormCancel && employeeForm && employeeFormSubmit && employeeDeleteForm && employeeDeleteIds) {
                        let employeeSelectionMode = false;
                        let selectedEmployeeIds = new Set();
                        const employeeRows = () => Array.from(employeeTableBody.querySelectorAll('[data-employee-row]'));
                        const employeeFormMethod = employeeForm.querySelector('input[name="_method"]');
                        const employeeBaseUrl = @json(url('/employee-list'));
                        const employeeStoreUrl = @json(route('employee-list.store'));
                        const employeeFormMode = employeeForm.elements.form_mode;
                        const employeeRecordIdField = employeeForm.elements.employee_record_id;
                        const openEmployeeModalFromErrors = @json($errors->any() && $activePanel === 'employee-list');
                        const oldEmployeeFormMode = @json(old('form_mode', 'create'));
                        const oldEmployeeRecordId = @json(old('employee_record_id'));

                        const toggleEmployeeModal = (show) => {
                            employeeModal.classList.toggle('hidden', !show);
                            employeeModal.classList.toggle('flex', show);
                        };

                        const resetEmployeeForm = () => {
                            employeeForm.reset();
                            employeeForm.action = employeeStoreUrl;
                            employeeFormMethod.value = 'POST';
                            employeeFormMode.value = 'create';
                            employeeRecordIdField.value = '';
                            employeeForm.elements.name.value = '';
                            employeeForm.elements.user_id.value = '';
                            employeeForm.elements.id_number.value = '';
                            employeeForm.elements.division_id.value = '';
                            employeeForm.elements.plantilla_position.value = '';
                            employeeForm.elements.designation.value = '';
                            employeeForm.elements.salary_grade_id.value = '';
                            employeeForm.elements.number_of_lnd_attended.value = '0';
                            employeeForm.elements.employee_status_id.value = '';
                        };

                        const openEmployeeAddModal = () => {
                            employeeModalTitle.textContent = 'Add Employee';
                            employeeFormSubmit.textContent = 'Save Employee';
                            resetEmployeeForm();
                            toggleEmployeeModal(true);
                            employeeForm.elements.name.focus();
                        };

                        const openEmployeeEditModal = (employee) => {
                            employeeModalTitle.textContent = 'Edit Employee';
                            employeeFormSubmit.textContent = 'Update Employee';
                            employeeForm.action = `${employeeBaseUrl}/${employee.id}`;
                            employeeFormMethod.value = 'PUT';
                            employeeFormMode.value = 'edit';
                            employeeRecordIdField.value = employee.id ?? '';
                            employeeForm.elements.name.value = employee.name ?? '';
                            employeeForm.elements.user_id.value = employee.userId ?? '';
                            employeeForm.elements.id_number.value = employee.id_number ?? '';
                            employeeForm.elements.division_id.value = employee.divisionId ?? '';
                            employeeForm.elements.plantilla_position.value = employee.plantilla_position ?? '';
                            employeeForm.elements.designation.value = employee.designation ?? '';
                            employeeForm.elements.salary_grade_id.value = employee.salaryGradeId ?? '';
                            employeeForm.elements.number_of_lnd_attended.value = employee.lndAttended ?? '0';
                            employeeForm.elements.employee_status_id.value = employee.employeeStatusId ?? '';
                            toggleEmployeeModal(true);
                            employeeForm.elements.name.focus();
                        };

                        const closeEmployeeModal = () => {
                            toggleEmployeeModal(false);
                            resetEmployeeForm();
                        };

                        const updateEmployeeToolbarState = () => {
                            const selectedCount = selectedEmployeeIds.size;
                            const rowCount = employeeRows().length;
                            employeeCount.textContent = `${rowCount} record${rowCount === 1 ? '' : 's'}`;
                            employeeSelectButton.classList.toggle('bg-[#e5f0cf]', employeeSelectionMode);
                            employeeDeleteButton.disabled = selectedCount === 0;
                            employeeEditButton.disabled = selectedCount !== 1;

                            if (!rowCount) {
                                employeeStatus.textContent = 'Use the add icon to create an employee record. Select mode lets you click rows, then edit one or delete one or more.';
                                return;
                            }

                            if (!employeeSelectionMode) {
                                employeeStatus.textContent = 'Click the select icon to enable row selection. Add creates a new record, edit needs one selected row, and delete can remove one or more selected rows.';
                                return;
                            }

                            employeeStatus.textContent = selectedCount
                                ? `${selectedCount} row${selectedCount === 1 ? '' : 's'} selected. Click another row to add or remove it from the selection.`
                                : 'Selection mode is active. Click a row in the table to select it.';
                        };

                        employeeSelectButton.addEventListener('click', () => {
                            employeeSelectionMode = !employeeSelectionMode;
                            if (!employeeSelectionMode) {
                                selectedEmployeeIds = new Set();
                            }

                            employeeRows().forEach((row) => {
                                const isSelected = selectedEmployeeIds.has(row.dataset.id);
                                row.classList.toggle('cursor-pointer', employeeSelectionMode);
                                row.classList.toggle('hover:bg-[#f4faea]', employeeSelectionMode);
                                row.classList.toggle('bg-[#eef7df]', isSelected);
                            });

                            updateEmployeeToolbarState();
                        });

                        employeeAddButton.addEventListener('click', openEmployeeAddModal);

                        employeeEditButton.addEventListener('click', () => {
                            const [row] = employeeRows().filter((employeeRow) => selectedEmployeeIds.has(employeeRow.dataset.id));
                            if (!row) {
                                return;
                            }

                            openEmployeeEditModal({
                                id: row.dataset.id,
                                userId: row.dataset.userId,
                                name: row.dataset.name,
                                id_number: row.dataset.idNumber,
                                divisionId: row.dataset.divisionId,
                                plantilla_position: row.dataset.plantillaPosition,
                                designation: row.dataset.designation,
                                salaryGradeId: row.dataset.salaryGradeId,
                                lndAttended: row.dataset.lndAttended,
                                employeeStatusId: row.dataset.employeeStatusId,
                            });
                        });

                        employeeDeleteButton.addEventListener('click', () => {
                            const selectedCount = selectedEmployeeIds.size;
                            if (!selectedCount) {
                                return;
                            }

                            const shouldDelete = window.confirm(`Delete ${selectedCount} employee record${selectedCount === 1 ? '' : 's'}?`);
                            if (!shouldDelete) {
                                return;
                            }

                            employeeDeleteIds.innerHTML = '';

                            Array.from(selectedEmployeeIds).forEach((id) => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'ids[]';
                                input.value = id;
                                employeeDeleteIds.appendChild(input);
                            });

                            employeeDeleteForm.submit();
                        });

                        employeeTableBody.addEventListener('click', (event) => {
                            if (!employeeSelectionMode) {
                                return;
                            }

                            const row = event.target.closest('[data-employee-row]');
                            if (!row) {
                                return;
                            }

                            const employeeId = row.dataset.id;
                            if (!employeeId) {
                                return;
                            }

                            if (selectedEmployeeIds.has(employeeId)) {
                                selectedEmployeeIds.delete(employeeId);
                            } else {
                                selectedEmployeeIds.add(employeeId);
                            }

                            const isSelected = selectedEmployeeIds.has(employeeId);
                            row.classList.toggle('bg-[#eef7df]', isSelected);
                            updateEmployeeToolbarState();
                        });

                        [employeeModalClose, employeeFormCancel].forEach((button) => {
                            button.addEventListener('click', closeEmployeeModal);
                        });

                        employeeModal.addEventListener('click', (event) => {
                            if (event.target === employeeModal) {
                                closeEmployeeModal();
                            }
                        });

                        if (openEmployeeModalFromErrors) {
                            if (oldEmployeeFormMode === 'edit' && oldEmployeeRecordId) {
                                employeeModalTitle.textContent = 'Edit Employee';
                                employeeFormSubmit.textContent = 'Update Employee';
                                employeeForm.action = `${employeeBaseUrl}/${oldEmployeeRecordId}`;
                                employeeFormMethod.value = 'PUT';
                                employeeFormMode.value = 'edit';
                                employeeRecordIdField.value = oldEmployeeRecordId;
                            } else {
                                employeeModalTitle.textContent = 'Add Employee';
                                employeeFormSubmit.textContent = 'Save Employee';
                                employeeForm.action = employeeStoreUrl;
                                employeeFormMethod.value = 'POST';
                                employeeFormMode.value = 'create';
                                employeeRecordIdField.value = '';
                            }

                            toggleEmployeeModal(true);
                        }

                        updateEmployeeToolbarState();
                    }

                    const accountCount = document.getElementById('account-record-count');
                    const accountStatus = document.getElementById('account-selection-status');
                    const accountSelectButton = document.getElementById('account-select-toggle');
                    const accountDeleteButton = document.getElementById('account-delete-button');
                    const accountEditButton = document.getElementById('account-edit-button');
                    const accountAddButton = document.getElementById('account-add-button');
                    const accountModal = document.getElementById('account-modal');
                    const accountModalTitle = document.getElementById('account-modal-title');
                    const accountModalClose = document.getElementById('account-modal-close');
                    const accountFormCancel = document.getElementById('account-form-cancel');
                    const accountForm = document.getElementById('account-form');
                    const accountFormSubmit = document.getElementById('account-form-submit');
                    const accountDeleteForm = document.getElementById('account-delete-form');
                    const accountDeleteIds = document.getElementById('account-delete-ids');

                    if (accountCount && accountStatus && accountSelectButton && accountDeleteButton && accountEditButton && accountAddButton && accountModal && accountModalTitle && accountModalClose && accountFormCancel && accountForm && accountFormSubmit && accountDeleteForm && accountDeleteIds) {
                        let accountSelectionMode = false;
                        let selectedAccountIds = new Set();
                        const accountRows = () => Array.from(document.querySelectorAll('[data-account-row]'));
                        const accountFormMethod = accountForm.querySelector('input[name="_method"]');
                        const accountBaseUrl = @json(url('/accounts'));
                        const accountStoreUrl = @json(route('accounts.store'));
                        const accountFormMode = accountForm.elements.account_form_mode;
                        const accountRecordIdField = accountForm.elements.account_record_id;
                        const openAccountModalFromErrors = @json($errors->any() && $activePanel === 'accounts');
                        const oldAccountFormMode = @json(old('account_form_mode', 'create'));
                        const oldAccountRecordId = @json(old('account_record_id'));

                        const toggleAccountModal = (show) => {
                            accountModal.classList.toggle('hidden', !show);
                            accountModal.classList.toggle('flex', show);
                        };

                        const resetAccountForm = () => {
                            accountForm.reset();
                            accountForm.action = accountStoreUrl;
                            accountFormMethod.value = 'POST';
                            accountFormMode.value = 'create';
                            accountRecordIdField.value = '';
                            accountForm.elements.name.value = '';
                            accountForm.elements.email.value = '';
                            accountForm.elements.password.value = '';
                            accountForm.elements.account_type.value = 'user';
                        };

                        const openAccountAddModal = () => {
                            accountModalTitle.textContent = 'Add Account';
                            accountFormSubmit.textContent = 'Save Account';
                            resetAccountForm();
                            toggleAccountModal(true);
                            accountForm.elements.name.focus();
                        };

                        const openAccountEditModal = (account) => {
                            accountModalTitle.textContent = 'Edit Account';
                            accountFormSubmit.textContent = 'Update Account';
                            accountForm.action = `${accountBaseUrl}/${account.id}`;
                            accountFormMethod.value = 'PUT';
                            accountFormMode.value = 'edit';
                            accountRecordIdField.value = account.id ?? '';
                            accountForm.elements.name.value = account.name ?? '';
                            accountForm.elements.email.value = account.email ?? '';
                            accountForm.elements.password.value = '';
                            accountForm.elements.account_type.value = account.accountType ?? 'user';
                            toggleAccountModal(true);
                            accountForm.elements.name.focus();
                        };

                        const closeAccountModal = () => {
                            toggleAccountModal(false);
                            resetAccountForm();
                        };

                        const updateAccountToolbarState = () => {
                            const selectedCount = selectedAccountIds.size;
                            const rowCount = accountRows().length;
                            accountCount.textContent = `${rowCount} record${rowCount === 1 ? '' : 's'}`;
                            accountSelectButton.classList.toggle('bg-[#e5f0cf]', accountSelectionMode);
                            accountDeleteButton.disabled = selectedCount === 0;
                            accountEditButton.disabled = selectedCount !== 1;

                            if (!rowCount) {
                                accountStatus.textContent = 'Use the add icon to create an account record. Select mode lets you click rows, then edit one or delete one or more.';
                                return;
                            }

                            if (!accountSelectionMode) {
                                accountStatus.textContent = 'Click the select icon to enable row selection. Add creates a new record, edit needs one selected row, and delete can remove one or more selected rows.';
                                return;
                            }

                            accountStatus.textContent = selectedCount
                                ? `${selectedCount} row${selectedCount === 1 ? '' : 's'} selected. Click another row to add or remove it from the selection.`
                                : 'Selection mode is active. Click a row in either table to select it.';
                        };

                        accountSelectButton.addEventListener('click', () => {
                            accountSelectionMode = !accountSelectionMode;
                            if (!accountSelectionMode) {
                                selectedAccountIds = new Set();
                            }

                            accountRows().forEach((row) => {
                                const isSelected = selectedAccountIds.has(row.dataset.id);
                                row.classList.toggle('cursor-pointer', accountSelectionMode);
                                row.classList.toggle('hover:bg-[#f4faea]', accountSelectionMode);
                                row.classList.toggle('bg-[#eef7df]', isSelected);
                            });

                            updateAccountToolbarState();
                        });

                        accountAddButton.addEventListener('click', openAccountAddModal);

                        accountEditButton.addEventListener('click', () => {
                            const [row] = accountRows().filter((accountRow) => selectedAccountIds.has(accountRow.dataset.id));
                            if (!row) {
                                return;
                            }

                            openAccountEditModal({
                                id: row.dataset.id,
                                name: row.dataset.name,
                                email: row.dataset.email,
                                accountType: row.dataset.accountType,
                            });
                        });

                        accountDeleteButton.addEventListener('click', () => {
                            const selectedCount = selectedAccountIds.size;
                            if (!selectedCount) {
                                return;
                            }

                            const shouldDelete = window.confirm(`Delete ${selectedCount} account record${selectedCount === 1 ? '' : 's'}?`);
                            if (!shouldDelete) {
                                return;
                            }

                            accountDeleteIds.innerHTML = '';

                            Array.from(selectedAccountIds).forEach((id) => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'ids[]';
                                input.value = id;
                                accountDeleteIds.appendChild(input);
                            });

                            accountDeleteForm.submit();
                        });

                        document.addEventListener('click', (event) => {
                            if (!accountSelectionMode) {
                                return;
                            }

                            const row = event.target.closest('[data-account-row]');
                            if (!row) {
                                return;
                            }

                            const accountId = row.dataset.id;
                            if (!accountId) {
                                return;
                            }

                            if (selectedAccountIds.has(accountId)) {
                                selectedAccountIds.delete(accountId);
                            } else {
                                selectedAccountIds.add(accountId);
                            }

                            const isSelected = selectedAccountIds.has(accountId);
                            row.classList.toggle('bg-[#eef7df]', isSelected);
                            updateAccountToolbarState();
                        });

                        [accountModalClose, accountFormCancel].forEach((button) => {
                            button.addEventListener('click', closeAccountModal);
                        });

                        accountModal.addEventListener('click', (event) => {
                            if (event.target === accountModal) {
                                closeAccountModal();
                            }
                        });

                        if (openAccountModalFromErrors) {
                            if (oldAccountFormMode === 'edit' && oldAccountRecordId) {
                                accountModalTitle.textContent = 'Edit Account';
                                accountFormSubmit.textContent = 'Update Account';
                                accountForm.action = `${accountBaseUrl}/${oldAccountRecordId}`;
                                accountFormMethod.value = 'PUT';
                                accountFormMode.value = 'edit';
                                accountRecordIdField.value = oldAccountRecordId;
                            } else {
                                accountModalTitle.textContent = 'Add Account';
                                accountFormSubmit.textContent = 'Save Account';
                                accountForm.action = accountStoreUrl;
                                accountFormMethod.value = 'POST';
                                accountFormMode.value = 'create';
                                accountRecordIdField.value = '';
                            }

                            toggleAccountModal(true);
                        }

                        updateAccountToolbarState();
                    }
                })();
            </script>
        @endif
    </body>
</html>
