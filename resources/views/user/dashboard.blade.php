<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'LNDMS') }} - User</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @media (min-width: 1024px) {
                html {
                    font-size: 91%;
                }

                .user-dashboard-main-shell {
                    transform: scale(0.94);
                    transform-origin: top left;
                    width: 106.4%;
                }
            }

            @media (min-width: 1536px) {
                html {
                    font-size: 87.5%;
                }

                .user-dashboard-main-shell {
                    transform: scale(0.9);
                    width: 111.2%;
                }
            }
        </style>
    </head>
    <body class="min-h-screen bg-[#eef7dd] font-sans text-slate-900">
        @php($trainings = $trainings ?? collect())
        @php($displayName = data_get($user, 'name', 'User'))
        @php($firstName = strtok($displayName, ' ') ?: $displayName)

        <div class="min-h-screen lg:flex">
            <aside class="w-full bg-[#071513] text-white lg:min-h-screen lg:w-[21rem]">
                <div class="border-b border-white/10 px-7 py-10">
                    <div class="flex flex-col items-center gap-4 text-center">
                        <div class="flex h-32 w-32 items-center justify-center rounded-full border border-white/10 bg-white/4 shadow-[0_18px_40px_rgba(0,0,0,0.24)]">
                            <div class="flex h-24 w-24 items-center justify-center rounded-full border-[8px] border-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-14 w-14 fill-white">
                                    <path d="M12 12c2.761 0 5-2.686 5-6s-2.239-6-5-6-5 2.686-5 6 2.239 6 5 6Zm0 2c-4.418 0-8 2.686-8 6v2h16v-2c0-3.314-3.582-6-8-6Z" />
                                </svg>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <p class="text-[2rem] font-medium leading-none tracking-tight">{{ $firstName }}</p>
                            <p class="text-[0.95rem] text-white/75">{{ $displayName }}</p>
                            <p class="max-w-[14rem] text-sm text-white/60">{{ data_get($user, 'email', '') }}</p>
                        </div>
                    </div>
                </div>

                <nav class="flex flex-col gap-1 px-0 py-7">
                    <a class="flex items-center gap-4 bg-white/14 px-7 py-4 text-[1rem] font-medium text-white">
                        <img src="{{ asset('images/lnd-icons/badge.png') }}" alt="" class="h-8 w-8 object-contain" />
                        <span>My Trainings</span>
                    </a>
                    <a class="flex items-center gap-4 px-7 py-4 text-[1rem] text-white/90 transition hover:bg-white/8">
                        <img src="{{ asset('images/lnd-icons/report.png') }}" alt="" class="h-8 w-8 object-contain" />
                        <span>User Information</span>
                    </a>
                    <a class="flex items-center gap-4 px-7 py-4 text-[1rem] text-white/90 transition hover:bg-white/8">
                        <img src="{{ asset('images/lnd-icons/configuration.png') }}" alt="" class="h-8 w-8 object-contain" />
                        <span>Settings</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-4 px-7 py-4 text-left text-[1rem] text-white/90 transition hover:bg-white/8">
                            <img src="{{ asset('images/lnd-icons/log-out.png') }}" alt="" class="h-8 w-8 object-contain" />
                            <span>Log out</span>
                        </button>
                    </form>
                </nav>
            </aside>

            <main class="flex-1 bg-[radial-gradient(circle_at_top,_#f7fceb,_#eef7dd_55%,_#edf4dc)] px-7 py-8 sm:px-9 xl:px-12">
                <div class="user-dashboard-main-shell mx-auto max-w-7xl">
                    <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                        <details open class="group w-full max-w-[17rem] overflow-hidden rounded-[1.25rem] bg-white/95 shadow-[0_16px_34px_rgba(15,23,42,0.1)] ring-1 ring-black/4">
                            <summary class="flex cursor-pointer list-none items-center gap-3 px-4 py-3 text-[1rem] font-medium tracking-tight text-slate-500">
                                <img src="{{ asset('images/lnd-icons/filter.png') }}" alt="" class="h-6 w-6 object-contain" />
                                <span>Filter</span>
                                <span class="ml-auto text-sm text-slate-300 transition group-open:rotate-180">▾</span>
                            </summary>

                            <div class="space-y-1 border-t border-slate-200/80 px-5 py-3 text-[0.95rem] text-slate-800">
                                <button class="block w-full rounded-xl px-3 py-2 text-left transition hover:bg-[#eef7dd]" type="button">By year</button>
                                <button class="block w-full rounded-xl px-3 py-2 text-left transition hover:bg-[#eef7dd]" type="button">By month</button>
                                <button class="block w-full rounded-xl px-3 py-2 text-left transition hover:bg-[#eef7dd]" type="button">By category</button>
                            </div>
                        </details>

                        <button id="openTrainingModal" type="button" class="inline-flex items-center gap-3 self-end rounded-full px-2 py-2 text-[1rem] font-medium text-slate-500 transition hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]">
                            <span>Add Trainings</span>
                            <img src="{{ asset('images/lnd-icons/add-formation.png') }}" alt="" class="h-8 w-8 object-contain" />
                        </button>
                    </div>

                    @if (session('status'))
                        <div class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700 shadow-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-8 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700 shadow-sm">
                            <p class="font-semibold">The training was not saved yet.</p>
                            <ul class="mt-2 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <p class="mt-10 text-base text-slate-400">click each training to view detailed information</p>

                    <div class="mt-8 grid gap-x-10 gap-y-12 sm:grid-cols-2 xl:grid-cols-3">
                        @forelse ($trainings as $training)
                            @php($certificateUrl = $training->certificate_path ? asset($training->certificate_path) : '')
                            @php($registrationFee = $training->registration_fee !== null ? 'PHP '.number_format((float) $training->registration_fee, 2) : 'Free / Not provided')
                            <button
                                type="button"
                                data-training-card
                                data-title="{{ $training->title }}"
                                data-classification="{{ $training->classification }}"
                                data-registration-type="{{ $training->registration_type }}"
                                data-registration-fee="{{ $registrationFee }}"
                                data-conducted-by="{{ $training->conducted_by }}"
                                data-hours="{{ $training->hours }}"
                                data-start-date="{{ optional($training->start_date)->format('F j, Y') }}"
                                data-end-date="{{ optional($training->end_date)->format('F j, Y') }}"
                                data-with-cert="{{ $training->with_cert ? 'Yes' : 'No' }}"
                                data-certificate-url="{{ $certificateUrl }}"
                                class="group flex flex-col items-center gap-4 text-center focus:outline-none"
                                aria-haspopup="dialog"
                            >
                                <span class="flex aspect-[4/3] w-full max-w-[17rem] items-center justify-center rounded-[0.8rem] bg-white p-3 shadow-[0_12px_26px_rgba(148,163,184,0.14)] ring-1 ring-[#e8eed8] transition duration-200 group-hover:-translate-y-1 group-hover:shadow-[0_18px_30px_rgba(148,163,184,0.18)] group-focus-visible:-translate-y-1 group-focus-visible:ring-2 group-focus-visible:ring-[#b8d98e]">
                                    @if ($training->certificate_path)
                                        <img
                                            src="{{ $certificateUrl }}"
                                            alt="{{ $training->title }} certificate"
                                            class="h-full w-full rounded-[0.6rem] object-contain"
                                        />
                                    @else
                                        <span class="flex h-full w-full items-center justify-center rounded-[0.6rem] border border-dashed border-slate-300 text-sm text-slate-400">
                                            No certificate uploaded
                                        </span>
                                    @endif
                                </span>

                                <span class="space-y-2">
                                    <span class="block text-[1.55rem] font-medium tracking-tight text-slate-900">{{ $training->title }}</span>
                                    <span class="block text-xs font-semibold uppercase tracking-[0.26em] text-[#889a6c] opacity-0 transition group-hover:opacity-100 group-focus-visible:opacity-100">
                                        View details
                                    </span>
                                </span>
                            </button>
                        @empty
                            <div class="rounded-[1.8rem] border border-dashed border-[#d9e6bf] bg-white/70 px-8 py-10 text-left text-slate-500 shadow-sm sm:col-span-2 xl:col-span-3">
                                <p class="text-xl font-medium text-slate-800">No trainings yet.</p>
                                <p class="mt-2 text-sm leading-7">
                                    Use the Add Trainings button to upload a certificate and save your first learning record.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </main>
        </div>

        <div id="trainingModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/55 px-4 py-8">
            <div class="w-full max-w-[88rem] overflow-hidden rounded-[2rem] bg-white shadow-[0_25px_60px_rgba(15,23,42,0.35)]">
                <div class="flex items-center justify-between border-b border-slate-200 px-7 py-5">
                    <div>
                        <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Add Training</h2>
                        <p class="mt-1 text-sm text-slate-500">Complete the training information. The uploaded certificate image will appear as the training preview on your dashboard after saving.</p>
                    </div>

                    <button id="closeTrainingModal" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('trainings.store') }}" enctype="multipart/form-data" class="p-6 sm:p-7">
                    @csrf

                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                        <label class="space-y-2 md:col-span-2 xl:col-span-3">
                                <span class="text-sm font-medium text-slate-700">Title of Learning and Development Program</span>
                                <input id="title" name="title" type="text" value="{{ old('title') }}" required class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]" />
                        </label>

                        <label class="space-y-2">
                                <span class="text-sm font-medium text-slate-700">Learning and Development Classification</span>
                                <select id="classification" name="classification" required class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]">
                                    <option value="" disabled {{ old('classification') ? '' : 'selected' }}>Select classification</option>
                                    <option value="Managerial" @selected(old('classification') === 'Managerial')>Managerial</option>
                                    <option value="Supervisory" @selected(old('classification') === 'Supervisory')>Supervisory</option>
                                    <option value="Technical" @selected(old('classification') === 'Technical')>Technical</option>
                                    <option value="Mandatory" @selected(old('classification') === 'Mandatory')>Mandatory</option>
                                </select>
                        </label>

                        <label class="space-y-2">
                                <span class="text-sm font-medium text-slate-700">Registration / In-House</span>
                                <select id="registration_type" name="registration_type" required class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]">
                                    <option value="" disabled {{ old('registration_type') ? '' : 'selected' }}>Select type</option>
                                    <option value="In-House" @selected(old('registration_type') === 'In-House')>In-House</option>
                                    <option value="Registration" @selected(old('registration_type') === 'Registration')>Registration</option>
                                </select>
                        </label>

                        <label class="space-y-2">
                                <span class="text-sm font-medium text-slate-700">Registration Fee</span>
                                <input id="registration_fee" name="registration_fee" type="number" min="0" step="0.01" value="{{ old('registration_fee') }}" class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]" />
                        </label>

                        <label class="space-y-2">
                                <span class="text-sm font-medium text-slate-700">Conducted By</span>
                                <input id="conducted_by" name="conducted_by" type="text" value="{{ old('conducted_by') }}" required class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]" />
                        </label>

                        <label class="space-y-2">
                                <span class="text-sm font-medium text-slate-700">Number of Hours</span>
                                <input id="hours" name="hours" type="number" min="0" step="1" value="{{ old('hours') }}" required class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]" />
                        </label>

                        <label class="space-y-2">
                                <span class="text-sm font-medium text-slate-700">Start Date</span>
                                <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}" required class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]" />
                        </label>

                        <label class="space-y-2">
                                <span class="text-sm font-medium text-slate-700">End Date</span>
                                <input id="end_date" name="end_date" type="date" value="{{ old('end_date') }}" required class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]" />
                        </label>

                        <label class="space-y-2">
                                <span class="text-sm font-medium text-slate-700">With Certificate</span>
                                <select id="with_cert" name="with_cert" required class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]">
                                    <option value="" disabled {{ old('with_cert') ? '' : 'selected' }}>Select option</option>
                                    <option value="yes" @selected(old('with_cert') === 'yes')>Yes</option>
                                    <option value="no" @selected(old('with_cert') === 'no')>No</option>
                                </select>
                        </label>

                        <label class="space-y-2 md:col-span-2 xl:col-span-3">
                                <span class="text-sm font-medium text-slate-700">Certificate Image</span>
                                <input id="certificate_image" name="certificate_image" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-full file:border-0 file:bg-[#0f8f79] file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-[#0b7563]" />
                                <span class="text-sm text-slate-500">The uploaded image will become the training preview card on the dashboard after you save it.</span>
                        </label>
                    </div>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <button type="button" id="cancelTrainingModal" class="h-12 rounded-full border border-slate-300 px-6 text-sm font-medium text-slate-600 transition hover:bg-slate-100">Cancel</button>
                        <button type="submit" class="h-12 rounded-full bg-[#0f8f79] px-7 text-sm font-semibold text-white shadow-lg shadow-[#0f8f79]/20 transition hover:bg-[#0c7866]">Save Training</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="trainingDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 px-4 py-8">
            <div class="w-full max-w-5xl overflow-hidden rounded-[2rem] bg-white shadow-[0_25px_60px_rgba(15,23,42,0.35)]">
                <div class="flex items-center justify-between border-b border-slate-200 px-7 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-[#7f9163]">Training Details</p>
                        <h2 id="training-detail-title" class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Training</h2>
                    </div>

                    <button id="closeTrainingDetailModal" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>

                <div class="grid gap-0 lg:grid-cols-[22rem_minmax(0,1fr)]">
                    <section class="border-b border-slate-200 bg-[#f6fbef] p-6 lg:border-r lg:border-b-0">
                        <div class="flex aspect-[4/5] items-center justify-center rounded-[1.4rem] border border-[#d7e5ba] bg-white p-4 shadow-sm">
                            <img id="training-detail-image" src="" alt="Training certificate" class="hidden h-full w-full rounded-[1rem] object-contain" />
                            <div id="training-detail-placeholder" class="max-w-[12rem] text-center text-sm leading-6 text-slate-400">
                                No certificate image was uploaded for this training.
                            </div>
                        </div>
                    </section>

                    <section class="p-6 sm:p-7">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl bg-[#f8fbf1] px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Classification</p>
                                <p id="training-detail-classification" class="mt-2 text-base font-medium text-slate-900"></p>
                            </div>
                            <div class="rounded-2xl bg-[#f8fbf1] px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Registration Type</p>
                                <p id="training-detail-registration-type" class="mt-2 text-base font-medium text-slate-900"></p>
                            </div>
                            <div class="rounded-2xl bg-[#f8fbf1] px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Registration Fee</p>
                                <p id="training-detail-registration-fee" class="mt-2 text-base font-medium text-slate-900"></p>
                            </div>
                            <div class="rounded-2xl bg-[#f8fbf1] px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Conducted By</p>
                                <p id="training-detail-conducted-by" class="mt-2 text-base font-medium text-slate-900"></p>
                            </div>
                            <div class="rounded-2xl bg-[#f8fbf1] px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Duration</p>
                                <p id="training-detail-hours" class="mt-2 text-base font-medium text-slate-900"></p>
                            </div>
                            <div class="rounded-2xl bg-[#f8fbf1] px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">With Certificate</p>
                                <p id="training-detail-with-cert" class="mt-2 text-base font-medium text-slate-900"></p>
                            </div>
                            <div class="rounded-2xl bg-[#f8fbf1] px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Start Date</p>
                                <p id="training-detail-start-date" class="mt-2 text-base font-medium text-slate-900"></p>
                            </div>
                            <div class="rounded-2xl bg-[#f8fbf1] px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">End Date</p>
                                <p id="training-detail-end-date" class="mt-2 text-base font-medium text-slate-900"></p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>

        <script>
            (() => {
                const body = document.body;
                const trainingFormModal = document.getElementById('trainingModal');
                const openTrainingModal = document.getElementById('openTrainingModal');
                const closeTrainingModal = document.getElementById('closeTrainingModal');
                const cancelTrainingModal = document.getElementById('cancelTrainingModal');
                const trainingDetailModal = document.getElementById('trainingDetailModal');
                const closeTrainingDetailModal = document.getElementById('closeTrainingDetailModal');
                const trainingDetailTitle = document.getElementById('training-detail-title');
                const trainingDetailImage = document.getElementById('training-detail-image');
                const trainingDetailPlaceholder = document.getElementById('training-detail-placeholder');
                const trainingDetailClassification = document.getElementById('training-detail-classification');
                const trainingDetailRegistrationType = document.getElementById('training-detail-registration-type');
                const trainingDetailRegistrationFee = document.getElementById('training-detail-registration-fee');
                const trainingDetailConductedBy = document.getElementById('training-detail-conducted-by');
                const trainingDetailHours = document.getElementById('training-detail-hours');
                const trainingDetailWithCert = document.getElementById('training-detail-with-cert');
                const trainingDetailStartDate = document.getElementById('training-detail-start-date');
                const trainingDetailEndDate = document.getElementById('training-detail-end-date');

                const syncScrollLock = () => {
                    const anyModalOpen =
                        (trainingFormModal && !trainingFormModal.classList.contains('hidden')) ||
                        (trainingDetailModal && !trainingDetailModal.classList.contains('hidden'));

                    body.classList.toggle('overflow-hidden', anyModalOpen);
                };

                const openModal = (modal) => {
                    if (!modal) {
                        return;
                    }

                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    syncScrollLock();
                };

                const closeModal = (modal) => {
                    if (!modal) {
                        return;
                    }

                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    syncScrollLock();
                };

                if (openTrainingModal) {
                    openTrainingModal.addEventListener('click', () => openModal(trainingFormModal));
                }

                [closeTrainingModal, cancelTrainingModal].forEach((button) => {
                    if (!button) {
                        return;
                    }

                    button.addEventListener('click', () => closeModal(trainingFormModal));
                });

                if (trainingFormModal) {
                    trainingFormModal.addEventListener('click', (event) => {
                        if (event.target === trainingFormModal) {
                            closeModal(trainingFormModal);
                        }
                    });
                }

                const openTrainingDetailModal = (card) => {
                    if (!card || !trainingDetailTitle) {
                        return;
                    }

                    trainingDetailTitle.textContent = card.dataset.title || 'Training';
                    trainingDetailClassification.textContent = card.dataset.classification || '-';
                    trainingDetailRegistrationType.textContent = card.dataset.registrationType || '-';
                    trainingDetailRegistrationFee.textContent = card.dataset.registrationFee || '-';
                    trainingDetailConductedBy.textContent = card.dataset.conductedBy || '-';
                    trainingDetailHours.textContent = card.dataset.hours ? `${card.dataset.hours} hour(s)` : '-';
                    trainingDetailWithCert.textContent = card.dataset.withCert || '-';
                    trainingDetailStartDate.textContent = card.dataset.startDate || '-';
                    trainingDetailEndDate.textContent = card.dataset.endDate || '-';

                    if (card.dataset.certificateUrl) {
                        trainingDetailImage.src = card.dataset.certificateUrl;
                        trainingDetailImage.classList.remove('hidden');
                        trainingDetailPlaceholder.classList.add('hidden');
                    } else {
                        trainingDetailImage.src = '';
                        trainingDetailImage.classList.add('hidden');
                        trainingDetailPlaceholder.classList.remove('hidden');
                    }

                    openModal(trainingDetailModal);
                };

                document.querySelectorAll('[data-training-card]').forEach((card) => {
                    card.addEventListener('click', () => openTrainingDetailModal(card));
                });

                if (closeTrainingDetailModal) {
                    closeTrainingDetailModal.addEventListener('click', () => closeModal(trainingDetailModal));
                }

                if (trainingDetailModal) {
                    trainingDetailModal.addEventListener('click', (event) => {
                        if (event.target === trainingDetailModal) {
                            closeModal(trainingDetailModal);
                        }
                    });
                }

                document.addEventListener('keydown', (event) => {
                    if (event.key !== 'Escape') {
                        return;
                    }

                    closeModal(trainingDetailModal);
                    closeModal(trainingFormModal);
                });

                @if ($errors->any())
                    openModal(trainingFormModal);
                @endif
            })();
        </script>
    </body>
</html>
