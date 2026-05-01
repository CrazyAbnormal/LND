<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', config('app.name', 'LNDMS').' - Admin')</title>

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

            [data-employee-row][data-selection-enabled="true"]:not([data-selected="true"]):hover td,
            [data-training-row][data-selection-enabled="true"]:not([data-selected="true"]):hover td,
            [data-account-row][data-selection-enabled="true"]:not([data-selected="true"]):hover td {
                background-color: #f4faea;
            }

            [data-employee-row][data-selected="true"] td,
            [data-training-row][data-selected="true"] td,
            [data-account-row][data-selected="true"] td {
                background-color: #e5f0cf;
            }
        </style>
        @yield('admin-styles')
    </head>
    <body class="min-h-screen bg-[#f7fbf1] font-sans text-slate-900">
        @php
            $activePage = $activePage ?? 'dashboard';
            $menuItems = [
                ['label' => 'Employee List', 'route' => 'employee-list', 'page' => 'employee-list'],
                ['label' => 'Accounts', 'route' => 'accounts', 'page' => 'accounts'],
                ['label' => 'Trainings', 'route' => 'trainings', 'page' => 'trainings'],
            ];
        @endphp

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
                            class="{{ $activePage === $item['page'] ? 'bg-[#e5f0cf]' : 'hover:bg-[#edf6df]' }} flex min-h-24 items-center rounded-md px-6 text-left text-[20px] font-normal tracking-tight text-slate-950 transition"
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
                                class="{{ $activePage === 'dashboard' ? 'bg-[#e5f0cf]' : 'bg-white/70 hover:bg-white' }} inline-flex min-w-[170px] items-center rounded-md px-6 py-4 text-[18px] font-normal text-slate-950 transition"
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
                    @yield('admin-content')
                </section>
            </main>
        </div>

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
            })();
        </script>
        @yield('admin-scripts')
    </body>
</html>
