@extends('admin.layout')

@section('title', config('app.name', 'LNDMS').' - Trainings')

@section('admin-content')
    @php
        $trainings = $trainings ?? collect();
        $trainingHeaders = [
            ['label' => 'TITLE OF LEARNING AND DEVELOPMENT PROGRAM', 'class' => 'min-w-[280px]'],
            ['label' => "LEARNING and DEV'T.\nPROGRAM\nCLASSIFICATION", 'class' => 'min-w-[120px]'],
            ['label' => 'REGISTRATION', 'class' => 'min-w-[145px]'],
            ['label' => 'REGISTRATION FEE', 'class' => 'min-w-[90px]'],
            ['label' => 'CONDUCTED BY', 'class' => 'min-w-[130px]'],
            ['label' => "EMPLOYEE NAME\n(Last Name, First Name Middle Initial)", 'class' => 'min-w-[180px]'],
            ['label' => "# OF\nHOURS", 'class' => 'min-w-[60px]'],
            ['label' => "START DATE\n(MM-DD-YYYY)", 'class' => 'min-w-[110px]'],
            ['label' => "END DATE\n(MM-DD-YYYY)", 'class' => 'min-w-[110px]'],
            ['label' => "WITH\nCERTIFICATE\n(Y/N)", 'class' => 'min-w-[80px]'],
        ];
        $minimumTrainingRows = 14;
        $trainingBlankRows = max(0, $minimumTrainingRows - $trainings->count());
    @endphp

    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-sm border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="space-y-4">
            <div class="flex items-center gap-3 text-[1.1rem] text-slate-400">
                <img src="{{ asset('images/lnd-icons/filter.png') }}" alt="" class="h-5 w-5 object-contain" />
                <span>Filter</span>
            </div>

            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <button
                        type="button"
                        id="training-select-toggle"
                        class="inline-flex items-center gap-3 rounded-md px-2 py-2 text-[1.05rem] text-slate-500 transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                        aria-label="Select training rows"
                    >
                        <img src="{{ asset('images/lnd-icons/select.png') }}" alt="" class="h-7 w-7 object-contain" />
                        <span>Select</span>
                    </button>

                    <span id="training-record-count" class="rounded-full bg-[#e5f0cf] px-3 py-1 text-sm font-medium text-slate-800">
                        {{ $trainings->count() }} {{ \Illuminate\Support\Str::plural('record', $trainings->count()) }}
                    </span>
                </div>

                <button
                    type="button"
                    id="training-edit-button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e] disabled:cursor-not-allowed disabled:opacity-40"
                    aria-label="Edit training"
                    disabled
                >
                    <img src="{{ asset('images/lnd-icons/edit.png') }}" alt="" class="h-9 w-9 object-contain" />
                </button>
            </div>
        </div>

        <!-- <div id="training-selection-status" class="rounded-sm border border-[#edf3e4] bg-white/70 px-4 py-3 text-sm text-slate-600">
            Every training submitted by employees through the user panel is listed here. Use Select to highlight rows for review or edit one selected record.
        </div> -->

        <div class="overflow-x-auto rounded-sm border border-[#d9e8c5] bg-white">
            <table class="min-w-full border-collapse text-sm text-slate-900">
                <thead>
                    <tr class="bg-[#eef7df]">
                        @foreach ($trainingHeaders as $header)
                            <th class="{{ $header['class'] }} border border-slate-300 px-3 py-3 text-center font-semibold leading-4 whitespace-pre-line">
                                {{ $header['label'] }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody id="training-table-body">
                    @forelse ($trainings as $training)
                        @php($employeeName = data_get($training, 'user.employee.name') ?: data_get($training, 'user.name'))
                        <tr
                            data-training-row
                            data-id="{{ $training->id }}"
                            data-title="{{ $training->title }}"
                            data-classification="{{ $training->classification }}"
                            data-registration-type="{{ $training->registration_type }}"
                            data-registration-fee="{{ $training->registration_fee !== null ? number_format((float) $training->registration_fee, 2, '.', '') : '' }}"
                            data-conducted-by="{{ $training->conducted_by }}"
                            data-employee-name="{{ $employeeName }}"
                            data-hours="{{ $training->hours }}"
                            data-start-date="{{ optional($training->start_date)->format('Y-m-d') }}"
                            data-end-date="{{ optional($training->end_date)->format('Y-m-d') }}"
                            data-with-cert="{{ $training->with_cert ? 'yes' : 'no' }}"
                            data-certificate-path="{{ $training->certificate_path ?? '' }}"
                            class="bg-white"
                        >
                            <td class="h-9 border border-slate-300 px-3">{{ $training->title }}</td>
                            <td class="h-9 border border-slate-300 px-3">{{ strtoupper($training->classification) }}</td>
                            <td class="h-9 border border-slate-300 px-3">{{ strtoupper($training->registration_type) }}</td>
                            <td class="h-9 border border-slate-300 px-3 text-center">{{ $training->registration_fee !== null ? number_format((float) $training->registration_fee, 2) : '' }}</td>
                            <td class="h-9 border border-slate-300 px-3">{{ $training->conducted_by }}</td>
                            <td class="h-9 border border-slate-300 px-3">{{ $employeeName }}</td>
                            <td class="h-9 border border-slate-300 px-3 text-center">{{ $training->hours }}</td>
                            <td class="h-9 border border-slate-300 px-3 text-center">{{ optional($training->start_date)->format('m-d-Y') }}</td>
                            <td class="h-9 border border-slate-300 px-3 text-center">{{ optional($training->end_date)->format('m-d-Y') }}</td>
                            <td class="h-9 border border-slate-300 px-3 text-center">{{ $training->with_cert ? 'Y' : 'N' }}</td>
                        </tr>
                    @empty
                    @endforelse

                    @for ($i = 0; $i < $trainingBlankRows; $i++)
                        <tr class="bg-white">
                            @foreach ($trainingHeaders as $header)
                                <td class="h-9 border border-slate-300 px-3"></td>
                            @endforeach
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <div id="training-edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/35 px-4 py-8">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 id="training-modal-title" class="text-2xl font-semibold text-slate-900">Edit Training</h3>
                        <p class="mt-1 text-sm text-slate-500">Update the selected training record. The employee link stays with the original account.</p>
                    </div>

                    <button
                        type="button"
                        id="training-modal-close"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                        aria-label="Close training form"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>

                <form id="training-form" method="POST" action="" enctype="multipart/form-data" class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="training_form_mode" value="{{ old('training_form_mode', 'edit') }}" />
                    <input type="hidden" name="training_record_id" value="{{ old('training_record_id') }}" />

                    @if ($errors->any())
                        <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            <p class="font-semibold">Please fix the training details below.</p>
                            <ul class="mt-2 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <label class="space-y-2 text-sm font-medium text-slate-700 lg:col-span-3">
                            <span>Employee</span>
                            <input id="training_employee_name" type="text" value="" readonly class="w-full rounded-md border border-slate-200 bg-slate-50 px-3 py-2.5 text-slate-600 outline-none" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700 lg:col-span-3">
                            <span>Title of Learning and Development Program</span>
                            <input name="title" type="text" value="{{ old('title') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Learning and Development Classification</span>
                            <select name="classification" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                <option value="">Select classification</option>
                                <option value="Managerial" @selected(old('classification') === 'Managerial')>Managerial</option>
                                <option value="Supervisory" @selected(old('classification') === 'Supervisory')>Supervisory</option>
                                <option value="Technical" @selected(old('classification') === 'Technical')>Technical</option>
                                <option value="Mandatory" @selected(old('classification') === 'Mandatory')>Mandatory</option>
                            </select>
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Registration</span>
                            <select name="registration_type" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                <option value="">Select type</option>
                                <option value="In-House" @selected(old('registration_type') === 'In-House')>In-House</option>
                                <option value="Registration" @selected(old('registration_type') === 'Registration')>Registration</option>
                            </select>
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Registration Fee</span>
                            <input name="registration_fee" type="number" min="0" step="0.01" value="{{ old('registration_fee') }}" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Conducted By</span>
                            <input name="conducted_by" type="text" value="{{ old('conducted_by') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Number of Hours</span>
                            <input name="hours" type="number" min="0" step="1" value="{{ old('hours') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Start Date</span>
                            <input name="start_date" type="date" value="{{ old('start_date') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>End Date</span>
                            <input name="end_date" type="date" value="{{ old('end_date') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>With Certificate</span>
                            <select name="with_cert" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                <option value="">Select option</option>
                                <option value="yes" @selected(old('with_cert') === 'yes')>Yes</option>
                                <option value="no" @selected(old('with_cert') === 'no')>No</option>
                            </select>
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700 lg:col-span-3">
                            <span>Replace Certificate Image</span>
                            <input name="certificate_image" type="file" accept="image/*" class="w-full rounded-md border border-dashed border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-600 file:mr-4 file:rounded-full file:border-0 file:bg-[#0f8f79] file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-[#0c7866]" />
                            <span id="training-certificate-note" class="text-xs text-slate-500">Upload a new image only if you want to replace the current certificate.</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <button
                            type="button"
                            id="training-form-cancel"
                            class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            id="training-form-submit"
                            class="inline-flex items-center rounded-md bg-[#9fcb67] px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-[#8fbd57] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                        >
                            Update Training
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
            const trainingTableBody = document.getElementById('training-table-body');
            const trainingCount = document.getElementById('training-record-count');
            const trainingStatus = document.getElementById('training-selection-status');
            const trainingSelectButton = document.getElementById('training-select-toggle');
            const trainingEditButton = document.getElementById('training-edit-button');
            const trainingModal = document.getElementById('training-edit-modal');
            const trainingModalClose = document.getElementById('training-modal-close');
            const trainingFormCancel = document.getElementById('training-form-cancel');
            const trainingForm = document.getElementById('training-form');
            const trainingFormSubmit = document.getElementById('training-form-submit');
            const trainingModalTitle = document.getElementById('training-modal-title');
            const trainingEmployeeName = document.getElementById('training_employee_name');
            const trainingCertificateNote = document.getElementById('training-certificate-note');

            if (!trainingTableBody || !trainingCount || !trainingSelectButton || !trainingEditButton || !trainingModal || !trainingModalClose || !trainingFormCancel || !trainingForm || !trainingFormSubmit || !trainingModalTitle || !trainingEmployeeName || !trainingCertificateNote) {
                return;
            }

            let trainingSelectionMode = false;
            let selectedTrainingIds = new Set();
            const trainingRows = () => Array.from(trainingTableBody.querySelectorAll('[data-training-row]'));
            const syncTrainingRowState = (row) => {
                const isSelected = selectedTrainingIds.has(row.dataset.id);
                row.dataset.selectionEnabled = trainingSelectionMode ? 'true' : 'false';
                row.dataset.selected = isSelected ? 'true' : 'false';
                row.classList.toggle('cursor-pointer', trainingSelectionMode);
            };
            const trainingBaseUrl = @json(url('/trainings'));
            const trainingFormMode = trainingForm.elements.training_form_mode;
            const trainingRecordIdField = trainingForm.elements.training_record_id;
            const openTrainingModalFromErrors = @json($errors->any());
            const oldTrainingFormMode = @json(old('training_form_mode', 'edit'));
            const oldTrainingRecordId = @json(old('training_record_id'));

            const toggleTrainingModal = (show) => {
                trainingModal.classList.toggle('hidden', !show);
                trainingModal.classList.toggle('flex', show);
            };

            const setTrainingStatusText = (text) => {
                if (trainingStatus) {
                    trainingStatus.textContent = text;
                }
            };

            const resetTrainingForm = () => {
                trainingForm.reset();
                trainingForm.action = '';
                trainingFormMode.value = 'edit';
                trainingRecordIdField.value = '';
                trainingEmployeeName.value = '';
                trainingForm.elements.title.value = '';
                trainingForm.elements.classification.value = '';
                trainingForm.elements.registration_type.value = '';
                trainingForm.elements.registration_fee.value = '';
                trainingForm.elements.conducted_by.value = '';
                trainingForm.elements.hours.value = '';
                trainingForm.elements.start_date.value = '';
                trainingForm.elements.end_date.value = '';
                trainingForm.elements.with_cert.value = '';
                trainingForm.elements.certificate_image.value = '';
                trainingCertificateNote.textContent = 'Upload a new image only if you want to replace the current certificate.';
            };

            const openTrainingEditModal = (training) => {
                trainingModalTitle.textContent = 'Edit Training';
                trainingFormSubmit.textContent = 'Update Training';
                trainingForm.action = `${trainingBaseUrl}/${training.id}`;
                trainingFormMode.value = 'edit';
                trainingRecordIdField.value = training.id ?? '';
                trainingEmployeeName.value = training.employeeName ?? '';
                trainingForm.elements.title.value = training.title ?? '';
                trainingForm.elements.classification.value = training.classification ?? '';
                trainingForm.elements.registration_type.value = training.registrationType ?? '';
                trainingForm.elements.registration_fee.value = training.registrationFee ?? '';
                trainingForm.elements.conducted_by.value = training.conductedBy ?? '';
                trainingForm.elements.hours.value = training.hours ?? '';
                trainingForm.elements.start_date.value = training.startDate ?? '';
                trainingForm.elements.end_date.value = training.endDate ?? '';
                trainingForm.elements.with_cert.value = training.withCert ?? '';
                trainingForm.elements.certificate_image.value = '';
                trainingCertificateNote.textContent = training.certificatePath
                    ? 'A certificate image is already saved. Upload a new file only if you want to replace it.'
                    : 'No certificate image is currently saved for this record.';
                toggleTrainingModal(true);
                trainingForm.elements.title.focus();
            };

            const closeTrainingModal = () => {
                toggleTrainingModal(false);
                resetTrainingForm();
            };

            const updateTrainingToolbarState = () => {
                const selectedCount = selectedTrainingIds.size;
                const rowCount = trainingRows().length;
                trainingCount.textContent = `${rowCount} record${rowCount === 1 ? '' : 's'}`;
                trainingSelectButton.classList.toggle('bg-[#e5f0cf]', trainingSelectionMode);
                trainingEditButton.disabled = selectedCount !== 1;

                if (!rowCount) {
                    setTrainingStatusText('Training records from employee submissions will appear here once users start adding them.');
                    return;
                }

                if (!trainingSelectionMode) {
                    setTrainingStatusText('Every training submitted by employees through the user panel is listed here. Use Select to highlight rows for review or edit one selected record.');
                    return;
                }

                setTrainingStatusText(selectedCount
                    ? `${selectedCount} row${selectedCount === 1 ? '' : 's'} selected. Edit works when exactly one row is selected.`
                    : 'Selection mode is active. Click a row in the table to select it.');
            };

            trainingSelectButton.addEventListener('click', () => {
                trainingSelectionMode = !trainingSelectionMode;
                if (!trainingSelectionMode) {
                    selectedTrainingIds = new Set();
                }

                trainingRows().forEach((row) => {
                    syncTrainingRowState(row);
                });

                updateTrainingToolbarState();
            });

            trainingEditButton.addEventListener('click', () => {
                const [row] = trainingRows().filter((trainingRow) => selectedTrainingIds.has(trainingRow.dataset.id));
                if (!row) {
                    return;
                }

                openTrainingEditModal({
                    id: row.dataset.id,
                    title: row.dataset.title,
                    classification: row.dataset.classification,
                    registrationType: row.dataset.registrationType,
                    registrationFee: row.dataset.registrationFee,
                    conductedBy: row.dataset.conductedBy,
                    employeeName: row.dataset.employeeName,
                    hours: row.dataset.hours,
                    startDate: row.dataset.startDate,
                    endDate: row.dataset.endDate,
                    withCert: row.dataset.withCert,
                    certificatePath: row.dataset.certificatePath,
                });
            });

            trainingTableBody.addEventListener('click', (event) => {
                if (!trainingSelectionMode) {
                    return;
                }

                const row = event.target.closest('[data-training-row]');
                if (!row) {
                    return;
                }

                const trainingId = row.dataset.id;
                if (!trainingId) {
                    return;
                }

                if (selectedTrainingIds.has(trainingId)) {
                    selectedTrainingIds.delete(trainingId);
                } else {
                    selectedTrainingIds.add(trainingId);
                }

                syncTrainingRowState(row);
                updateTrainingToolbarState();
            });

            [trainingModalClose, trainingFormCancel].forEach((button) => {
                button.addEventListener('click', closeTrainingModal);
            });

            trainingModal.addEventListener('click', (event) => {
                if (event.target === trainingModal) {
                    closeTrainingModal();
                }
            });

            if (openTrainingModalFromErrors && oldTrainingFormMode === 'edit' && oldTrainingRecordId) {
                trainingModalTitle.textContent = 'Edit Training';
                trainingFormSubmit.textContent = 'Update Training';
                trainingForm.action = `${trainingBaseUrl}/${oldTrainingRecordId}`;
                trainingFormMode.value = 'edit';
                trainingRecordIdField.value = oldTrainingRecordId;
                toggleTrainingModal(true);
            }

            trainingRows().forEach((row) => {
                syncTrainingRowState(row);
            });
            updateTrainingToolbarState();
        })();
    </script>
@endsection
