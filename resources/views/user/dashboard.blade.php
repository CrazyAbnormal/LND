<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', config('app.name', 'LNDMS').' - User')</title>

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
        @php
            $activePage = $activePage ?? 'trainings';
            $displayName = data_get($user, 'name', 'User');
            $firstName = strtok($displayName, ' ') ?: $displayName;
            $displayUsername = data_get($user, 'username') ?: (data_get($user, 'email') ? strtok((string) data_get($user, 'email'), '@') : 'user');
            $profilePhotoUrl = data_get($user, 'profile_photo_path')
                ? asset((string) data_get($user, 'profile_photo_path'))
                : data_get($user, 'profile_photo_url');
            $shellWidthClass = $shellWidthClass ?? 'max-w-7xl';
        @endphp

        <div class="min-h-screen lg:flex">
            <aside class="w-full bg-[#071513] text-white lg:min-h-screen lg:w-[21rem]">
                <div class="border-b border-white/10 px-7 py-10">
                    <div class="flex flex-col items-center gap-4 text-center">
                        <div class="flex h-32 w-32 items-center justify-center rounded-full border border-white/10 bg-white/4 shadow-[0_18px_40px_rgba(0,0,0,0.24)]">
                            <img src="{{ $profilePhotoUrl }}" alt="{{ $displayName }}" class="h-24 w-24 rounded-full border-[8px] border-white object-cover" />
                        </div>

                        <div class="space-y-2">
                            <p class="text-[1.9rem] font-medium leading-none tracking-tight">{{ $displayUsername }}</p>
                            <p class="text-[0.95rem] text-white/75">{{ $displayName }}</p>
                            <p class="max-w-[14rem] text-sm text-white/60">{{ data_get($user, 'email', '') }}</p>
                        </div>
                    </div>
                </div>

                <nav class="flex flex-col gap-1 px-0 py-7">
                    <a href="{{ route('user.trainings') }}" @class([
                        'flex items-center gap-4 px-7 py-4 text-[1rem] transition',
                        'bg-white/14 font-medium text-white' => $activePage === 'trainings',
                        'text-white/90 hover:bg-white/8' => $activePage !== 'trainings',
                    ])>
                        <img src="{{ asset('images/lnd-icons/badge.png') }}" alt="" class="h-8 w-8 object-contain" />
                        <span>My Trainings</span>
                    </a>
                    <a href="{{ route('user.information') }}" @class([
                        'flex items-center gap-4 px-7 py-4 text-[1rem] transition',
                        'bg-white/14 font-medium text-white' => $activePage === 'user-information',
                        'text-white/90 hover:bg-white/8' => $activePage !== 'user-information',
                    ])>
                        <img src="{{ asset('images/lnd-icons/report.png') }}" alt="" class="h-8 w-8 object-contain" />
                        <span>User Information</span>
                    </a>
                    <a href="{{ route('user.settings') }}" @class([
                        'flex items-center gap-4 px-7 py-4 text-[1rem] transition',
                        'bg-white/14 font-medium text-white' => $activePage === 'settings',
                        'text-white/90 hover:bg-white/8' => $activePage !== 'settings',
                    ])>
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
                <div class="user-dashboard-main-shell mx-auto {{ $shellWidthClass }}">
                    @yield('user-content')
                </div>
            </main>
        </div>

        @yield('user-modals')
        @yield('user-scripts')
    </body>
</html>
