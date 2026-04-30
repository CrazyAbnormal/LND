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
    </head>
    <body class="min-h-screen bg-[#f4f9ef] font-sans text-slate-800">
        <div class="min-h-screen lg:flex">
            <aside class="w-full bg-[#0c1b1a] text-white lg:w-72">
                <div class="flex flex-col items-center gap-3 px-6 py-10">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15">
                        <img src="{{ asset('images/lnd-icons/smile.png') }}" alt="User" class="h-11 w-11" />
                    </div>
                    <p class="text-xl font-semibold">{{ data_get($user, 'name', 'Nadine') }}</p>
                </div>

                <nav class="pb-10">
                    <a class="flex items-center gap-4 bg-white/10 px-6 py-3 text-base font-medium">
                        <img src="{{ asset('images/lnd-icons/badge.png') }}" alt="" class="h-5 w-5" />
                        <span>My Trainings</span>
                    </a>
                    <a class="flex items-center gap-4 px-6 py-3 text-base text-white/90 hover:bg-white/10">
                        <img src="{{ asset('images/lnd-icons/add-file.png') }}" alt="" class="h-5 w-5" />
                        <span>User Information</span>
                    </a>
                    <a class="flex items-center gap-4 px-6 py-3 text-base text-white/90 hover:bg-white/10">
                        <img src="{{ asset('images/lnd-icons/configuration.png') }}" alt="" class="h-5 w-5" />
                        <span>Settings</span>
                    </a>
                    <a class="flex items-center gap-4 px-6 py-3 text-base text-white/90 hover:bg-white/10">
                        <img src="{{ asset('images/lnd-icons/log-out.png') }}" alt="" class="h-5 w-5" />
                        <span>Log out</span>
                    </a>
                </nav>
            </aside>

            <main class="flex-1 px-6 py-8 lg:px-10">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                    <details class="group w-full max-w-xs rounded-xl bg-white p-4 shadow-lg ring-1 ring-black/5">
                        <summary class="flex cursor-pointer list-none items-center gap-2 text-sm font-semibold text-slate-600">
                            <img src="{{ asset('images/lnd-icons/filter.png') }}" alt="" class="h-5 w-5" />
                            <span>Filter</span>
                            <span class="ml-auto text-xs text-slate-400 transition group-open:rotate-180">▾</span>
                        </summary>
                        <div class="mt-3 border-t border-slate-200/70 pt-3 text-sm text-slate-700">
                            <button class="block w-full rounded-md px-2 py-1 text-left hover:bg-slate-100">By year</button>
                            <button class="mt-1 block w-full rounded-md px-2 py-1 text-left hover:bg-slate-100">By month</button>
                            <button class="mt-1 block w-full rounded-md px-2 py-1 text-left hover:bg-slate-100">By category</button>
                        </div>
                    </details>

                    <button id="openTrainingModal" class="inline-flex items-center gap-2 self-start rounded-md bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow ring-1 ring-black/5 hover:bg-slate-50">
                        <span>Add Trainings</span>
                        <img src="{{ asset('images/lnd-icons/add-formation.png') }}" alt="" class="h-5 w-5" />
                    </button>
                </div>

                <p class="mt-8 text-sm text-slate-500">click each training to view detailed information</p>

                <div class="mt-6 grid gap-8 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($trainings as $training)
                        <div class="flex flex-col items-center gap-4">
                            <div class="aspect-[4/3] w-full rounded-md border border-slate-200 bg-white p-3 shadow-sm">
                                @if ($training->certificate_path)
                                    <img
                                        src="{{ asset($training->certificate_path) }}"
                                        alt="Certificate Preview"
                                        class="h-full w-full rounded-md object-contain"
                                    />
                                @else
                                    <div class="flex h-full items-center justify-center rounded-md border border-dashed border-slate-300 text-sm text-slate-400">
                                        Certificate Preview
                                    </div>
                                @endif
                            </div>
                            <p class="text-base font-medium text-slate-800">{{ $training->title }}</p>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 bg-white/70 p-6 text-sm text-slate-500">
                            No trainings yet. Click “Add Trainings” to create one.
                        </div>
                    @endforelse
                </div>
            </main>
        </div>

        <div id="trainingModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4">
            <div id="trainingModalPanel" class="w-[min(92vw,72rem)] max-w-none rounded-2xl bg-white p-0 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-slate-800">Add Training</h2>
                    <button id="closeTrainingModal" type="button" class="rounded-md px-2 py-1 text-sm text-slate-500 hover:bg-slate-100">Close</button>
                </div>

                <form method="post" action="{{ route('trainings.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4 px-6 py-6">
                    @csrf
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label class="text-sm font-medium text-slate-700">Title of Learning and Development Program</label>
                            <input name="title" type="text" class="h-11 rounded-md border border-slate-300 px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20" />
                        </div>

                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-slate-700">Learning & Dev't. Program Classification</label>
                            <select name="classification" class="h-11 rounded-md border border-slate-300 bg-white px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20">
                                <option value="" selected disabled>Select classification</option>
                                <option>Managerial</option>
                                <option>Supervisory</option>
                            <option>Technical</option>
                            <option>Mandatory</option>
                        </select>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-slate-700">Registration / In-House</label>
                            <select name="registration_type" class="h-11 rounded-md border border-slate-300 bg-white px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20">
                                <option value="" selected disabled>Select type</option>
                                <option>In-House</option>
                                <option>Registration</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700">Registration Fee</label>
                        <input name="registration_fee" type="number" min="0" step="0.01" class="h-11 rounded-md border border-slate-300 px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700">Conducted By</label>
                        <input name="conducted_by" type="text" class="h-11 rounded-md border border-slate-300 px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700">Number of Hours</label>
                        <input name="hours" type="number" min="0" step="1" class="h-11 rounded-md border border-slate-300 px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700">Start Date</label>
                        <input name="start_date" type="date" class="h-11 rounded-md border border-slate-300 px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700">End Date</label>
                        <input name="end_date" type="date" class="h-11 rounded-md border border-slate-300 px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-slate-700">With Certificate</label>
                        <select name="with_cert" class="h-11 rounded-md border border-slate-300 bg-white px-3 shadow-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20">
                            <option value="" selected disabled>Select option</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-2 md:col-span-2">
                        <label class="text-sm font-medium text-slate-700">Certificate Image</label>
                        <input name="certificate_image" type="file" accept="image/*" class="rounded-md border border-dashed border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-teal-600 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-teal-700" />
                    </div>
                </div>

                    <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:justify-end">
                        <button type="button" id="cancelTrainingModal" class="h-11 rounded-md border border-slate-300 px-5 text-sm font-medium text-slate-600 hover:bg-slate-100">Cancel</button>
                        <button type="submit" class="h-11 rounded-md bg-teal-700 px-6 text-sm font-semibold text-white shadow hover:bg-teal-800">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            const trainingModal = document.getElementById('trainingModal');
            const openTrainingModal = document.getElementById('openTrainingModal');
            const closeTrainingModal = document.getElementById('closeTrainingModal');
            const cancelTrainingModal = document.getElementById('cancelTrainingModal');

            const openModal = () => {
                trainingModal.classList.remove('hidden');
                trainingModal.classList.add('flex');
            };

            const closeModal = () => {
                trainingModal.classList.add('hidden');
                trainingModal.classList.remove('flex');
            };

            if (openTrainingModal && trainingModal) {
                openTrainingModal.addEventListener('click', openModal);
            }

            if (closeTrainingModal && trainingModal) {
                closeTrainingModal.addEventListener('click', closeModal);
            }

            if (cancelTrainingModal && trainingModal) {
                cancelTrainingModal.addEventListener('click', closeModal);
            }

            if (trainingModal) {
                trainingModal.addEventListener('click', (event) => {
                    if (event.target === trainingModal) {
                        closeModal();
                    }
                });
            }
        </script>
    </body>
</html>
