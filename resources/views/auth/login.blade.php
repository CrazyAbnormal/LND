<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'LNDMS') }} - Login</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen font-sans text-slate-900">
        <div class="min-h-screen bg-cover bg-right" style="background-image: url('{{ asset('images/background/temp_bg.jpg') }}');">
            <div class="min-h-screen bg-teal-900/25">
                <div class="mx-auto flex min-h-screen max-w-6xl items-center px-6 py-12">
                    <div class="w-full max-w-xl">
                        <div class="flex flex-col items-center gap-4 text-center">
                            <img
                                src="{{ asset('images/DARZDS BG.png') }}"
                                alt="Department of Agrarian Reform"
                                class="h-20 w-20 rounded-full bg-white/80 p-1 shadow-md"
                            />
                            <div>
                                <p class="text-2xl font-semibold text-slate-900">Department of Agrarian Reform</p>
                                <p class="mt-1 text-lg text-slate-800/90">Learning and Development Monitoring System</p>
                            </div>
                        </div>

                        <div class="mt-8 rounded-2xl bg-white/95 p-8 shadow-2xl ring-1 ring-black/5">
                            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
                                @csrf

                                @if (session('status'))
                                    <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                @if ($errors->has('email'))
                                    <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                        {{ $errors->first('email') }}
                                    </div>
                                @endif

                                <div class="flex flex-col gap-2">
                                    <label for="email" class="text-sm font-medium text-slate-700">Email Address</label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        autocomplete="username"
                                        required
                                        class="h-11 rounded-md border border-slate-300/80 bg-white px-3 text-slate-900 shadow-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20"
                                    />
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        autocomplete="current-password"
                                        required
                                        class="h-11 rounded-md border border-slate-300/80 bg-white px-3 text-slate-900 shadow-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20"
                                    />
                                </div>

                                <button
                                    type="submit"
                                    class="mt-4 h-11 rounded-md bg-teal-700 text-sm font-semibold text-white shadow-md transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700/30"
                                >
                                    Log in
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
