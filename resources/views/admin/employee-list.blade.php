@extends('admin.layout')

@section('title', config('app.name', 'LNDMS').' - Employee List')

@section('admin-content')
    @php
        $employees = $employees ?? collect();
        $divisionOptions = $divisionOptions ?? collect();
        $salaryGradeOptions = $salaryGradeOptions ?? collect();
        $employmentStatusOptions = $employmentStatusOptions ?? collect();
        $employeeHeaders = [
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
        ];
        $minimumEmployeeRows = 14;
        $employeeBlankRows = max(0, $minimumEmployeeRows - $employees->count());
    @endphp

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

        <!-- <div id="employee-selection-status" class="rounded-sm border border-[#edf3e4] bg-white/70 px-4 py-3 text-sm text-slate-600">
            Use the add icon to create an employee record. Accounts are linked later from the Accounts page. Select mode lets you click rows, then edit one or delete one or more.
        </div> -->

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
                </thead>
                <tbody id="employee-table-body">
                    @forelse ($employees as $employee)
                        <tr
                            data-employee-row
                            data-id="{{ $employee->id }}"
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
                        <p class="mt-1 text-sm text-slate-500">Fill in the employee details below. User accounts are linked later from the Accounts page.</p>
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
@endsection

@section('admin-scripts')
    <script>
        (() => {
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

            if (!employeeTableBody || !employeeCount || !employeeSelectButton || !employeeDeleteButton || !employeeEditButton || !employeeAddButton || !employeeModal || !employeeModalTitle || !employeeModalClose || !employeeFormCancel || !employeeForm || !employeeFormSubmit || !employeeDeleteForm || !employeeDeleteIds) {
                return;
            }

            let employeeSelectionMode = false;
            let selectedEmployeeIds = new Set();
            const employeeRows = () => Array.from(employeeTableBody.querySelectorAll('[data-employee-row]'));
            const syncEmployeeRowState = (row) => {
                const isSelected = selectedEmployeeIds.has(row.dataset.id);
                row.dataset.selectionEnabled = employeeSelectionMode ? 'true' : 'false';
                row.dataset.selected = isSelected ? 'true' : 'false';
                row.classList.toggle('cursor-pointer', employeeSelectionMode);
            };
            const employeeFormMethod = employeeForm.querySelector('input[name="_method"]');
            const employeeBaseUrl = @json(url('/employee-list'));
            const employeeStoreUrl = @json(route('employee-list.store'));
            const employeeFormMode = employeeForm.elements.form_mode;
            const employeeRecordIdField = employeeForm.elements.employee_record_id;
            const openEmployeeModalFromErrors = @json($errors->any());
            const oldEmployeeFormMode = @json(old('form_mode', 'create'));
            const oldEmployeeRecordId = @json(old('employee_record_id'));

            const toggleEmployeeModal = (show) => {
                employeeModal.classList.toggle('hidden', !show);
                employeeModal.classList.toggle('flex', show);
            };

            const setEmployeeStatusText = (text) => {
                if (employeeStatus) {
                    employeeStatus.textContent = text;
                }
            };

            const resetEmployeeForm = () => {
                employeeForm.reset();
                employeeForm.action = employeeStoreUrl;
                employeeFormMethod.value = 'POST';
                employeeFormMode.value = 'create';
                employeeRecordIdField.value = '';
                employeeForm.elements.name.value = '';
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
                    setEmployeeStatusText('Use the add icon to create an employee record first. Accounts can be linked later from the Accounts page.');
                    return;
                }

                if (!employeeSelectionMode) {
                    setEmployeeStatusText('Click the select icon to enable row selection. Add creates a new employee record, while account linking is handled separately on the Accounts page.');
                    return;
                }

                setEmployeeStatusText(selectedCount
                    ? `${selectedCount} row${selectedCount === 1 ? '' : 's'} selected. Click another row to add or remove it from the selection.`
                    : 'Selection mode is active. Click a row in the table to select it.');
            };

            employeeSelectButton.addEventListener('click', () => {
                employeeSelectionMode = !employeeSelectionMode;
                if (!employeeSelectionMode) {
                    selectedEmployeeIds = new Set();
                }

                employeeRows().forEach((row) => {
                    syncEmployeeRowState(row);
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

                syncEmployeeRowState(row);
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

            employeeRows().forEach((row) => {
                syncEmployeeRowState(row);
            });
            updateEmployeeToolbarState();
        })();
    </script>
@endsection
