<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login Admin | {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        <main class="mx-auto flex min-h-screen max-w-md items-center px-6">
            <section class="w-full rounded-2xl bg-white p-8 shadow">
                <h1 class="text-2xl font-semibold">Login Admin</h1>
                <p class="mt-2 text-sm text-slate-600">Firnas Tech School</p>

                @if (session('status'))
                    <p class="mt-4 text-sm text-emerald-700">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium">Kata sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"
                        >
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-slate-900 px-4 py-2 font-medium text-white hover:bg-slate-700"
                    >
                        Masuk
                    </button>
                </form>
            </section>
        </main>
    </body>
</html>
