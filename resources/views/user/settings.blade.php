@extends('user.dashboard')

@section('title', config('app.name', 'LNDMS').' - Settings')

@section('user-content')
    @php
        $currentUsername = data_get($user, 'username') ?: (data_get($user, 'email') ? strtok((string) data_get($user, 'email'), '@') : '');
        $currentProfilePhotoUrl = data_get($user, 'profile_photo_path')
            ? asset((string) data_get($user, 'profile_photo_path'))
            : data_get($user, 'profile_photo_url');
    @endphp

    <div class="mx-auto max-w-[72rem] space-y-6 pt-2">
        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700 shadow-sm">
                {{ session('status') }}
            </div>
        @endif

        <button id="openProfilePhotoSettingsModal" type="button" class="flex min-h-[5.8rem] w-full items-center justify-center rounded-[1.4rem] bg-white px-8 text-[1.45rem] font-medium tracking-tight text-slate-400 shadow-[0_10px_18px_rgba(15,23,42,0.12)] ring-1 ring-black/5 transition hover:-translate-y-0.5 hover:text-slate-600 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]">
            Change Profile Picture
        </button>

        <button id="openUsernameSettingsModal" type="button" class="flex min-h-[5.8rem] w-full items-center justify-center rounded-[1.4rem] bg-white px-8 text-[1.45rem] font-medium tracking-tight text-slate-400 shadow-[0_10px_18px_rgba(15,23,42,0.12)] ring-1 ring-black/5 transition hover:-translate-y-0.5 hover:text-slate-600 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]">
            Edit Username
        </button>
    </div>
@endsection

@section('user-modals')
    @php
        $currentUsername = data_get($user, 'username') ?: (data_get($user, 'email') ? strtok((string) data_get($user, 'email'), '@') : '');
        $currentProfilePhotoUrl = data_get($user, 'profile_photo_path')
            ? asset((string) data_get($user, 'profile_photo_path'))
            : data_get($user, 'profile_photo_url');
    @endphp

    <div id="profilePhotoSettingsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/55 px-4 py-8">
        <div class="w-full max-w-3xl overflow-hidden rounded-[2rem] bg-white shadow-[0_25px_60px_rgba(15,23,42,0.35)]">
            <div class="flex items-center justify-between border-b border-slate-200 px-7 py-5">
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Change Profile Picture</h2>
                    <p class="mt-1 text-sm text-slate-500">Upload a new image to replace the avatar shown in the sidebar.</p>
                </div>

                <button id="closeProfilePhotoSettingsModal" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('user.settings.profile-photo') }}" enctype="multipart/form-data" class="space-y-6 p-6 sm:p-7">
                @csrf

                <div class="flex flex-col items-center gap-5 text-center">
                    <img src="{{ $currentProfilePhotoUrl }}" alt="{{ data_get($user, 'name', 'User') }}" class="h-36 w-36 rounded-full border-4 border-[#edf4dc] object-cover shadow-md" />
                    <p class="max-w-xl text-sm leading-7 text-slate-500">
                        JPG, JPEG, and PNG images work best here.
                    </p>
                </div>

                @if ($errors->profilePhoto->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700 shadow-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->profilePhoto->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <label class="block space-y-2">
                    <span class="text-sm font-medium text-slate-700">Profile Picture</span>
                    <input name="photo" type="file" accept="image/*" class="w-full rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-full file:border-0 file:bg-[#0f8f79] file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-[#0b7563]" />
                </label>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button type="button" id="cancelProfilePhotoSettingsModal" class="h-12 rounded-full border border-slate-300 px-6 text-sm font-medium text-slate-600 transition hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="h-12 rounded-full bg-[#0f8f79] px-7 text-sm font-semibold text-white shadow-lg shadow-[#0f8f79]/20 transition hover:bg-[#0c7866]">Save Photo</button>
                </div>
            </form>
        </div>
    </div>

    <div id="usernameSettingsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/55 px-4 py-8">
        <div class="w-full max-w-3xl overflow-hidden rounded-[2rem] bg-white shadow-[0_25px_60px_rgba(15,23,42,0.35)]">
            <div class="flex items-center justify-between border-b border-slate-200 px-7 py-5">
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Edit Username</h2>
                    <p class="mt-1 text-sm text-slate-500">This changes the username shown in the user panel. You still log in with your email address.</p>
                </div>

                <button id="closeUsernameSettingsModal" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('user.settings.username') }}" class="space-y-6 p-6 sm:p-7">
                @csrf
                @method('PATCH')

                @if ($errors->username->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700 shadow-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->username->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <label class="block space-y-2">
                    <span class="text-sm font-medium text-slate-700">Username</span>
                    <input
                        name="username"
                        type="text"
                        value="{{ old('username', $currentUsername) }}"
                        class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-slate-900 shadow-sm outline-none transition focus:border-[#93be5f] focus:ring-2 focus:ring-[#dceac3]"
                    />
                </label>

                <p class="text-sm leading-7 text-slate-500">
                    Letters, numbers, dots, dashes, and underscores are allowed.
                </p>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button type="button" id="cancelUsernameSettingsModal" class="h-12 rounded-full border border-slate-300 px-6 text-sm font-medium text-slate-600 transition hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="h-12 rounded-full bg-[#0f8f79] px-7 text-sm font-semibold text-white shadow-lg shadow-[#0f8f79]/20 transition hover:bg-[#0c7866]">Save Username</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('user-scripts')
    <script>
        (() => {
            const body = document.body;
            const profilePhotoModal = document.getElementById('profilePhotoSettingsModal');
            const usernameModal = document.getElementById('usernameSettingsModal');
            const openProfilePhotoModal = document.getElementById('openProfilePhotoSettingsModal');
            const openUsernameModal = document.getElementById('openUsernameSettingsModal');
            const closeProfilePhotoModal = document.getElementById('closeProfilePhotoSettingsModal');
            const cancelProfilePhotoModal = document.getElementById('cancelProfilePhotoSettingsModal');
            const closeUsernameModal = document.getElementById('closeUsernameSettingsModal');
            const cancelUsernameModal = document.getElementById('cancelUsernameSettingsModal');

            const syncScrollLock = () => {
                const anyModalOpen =
                    (profilePhotoModal && !profilePhotoModal.classList.contains('hidden')) ||
                    (usernameModal && !usernameModal.classList.contains('hidden'));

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

            if (openProfilePhotoModal) {
                openProfilePhotoModal.addEventListener('click', () => openModal(profilePhotoModal));
            }

            if (openUsernameModal) {
                openUsernameModal.addEventListener('click', () => openModal(usernameModal));
            }

            [closeProfilePhotoModal, cancelProfilePhotoModal].forEach((button) => {
                if (!button) {
                    return;
                }

                button.addEventListener('click', () => closeModal(profilePhotoModal));
            });

            [closeUsernameModal, cancelUsernameModal].forEach((button) => {
                if (!button) {
                    return;
                }

                button.addEventListener('click', () => closeModal(usernameModal));
            });

            [profilePhotoModal, usernameModal].forEach((modal) => {
                if (!modal) {
                    return;
                }

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal(modal);
                    }
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') {
                    return;
                }

                closeModal(profilePhotoModal);
                closeModal(usernameModal);
            });

            @if ($errors->profilePhoto->any())
                openModal(profilePhotoModal);
            @endif

            @if ($errors->username->any())
                openModal(usernameModal);
            @endif
        })();
    </script>
@endsection
