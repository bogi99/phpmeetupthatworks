<x-layouts.main title="Login">
    <section class="mx-auto max-w-md px-6 py-16">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-950">Login</h1>

            <form method="POST" action="{{ route('login') }}" class="mt-6 grid gap-5">
                @csrf

                <div class="grid gap-2">
                    <label for="email" class="text-sm font-medium text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="rounded-lg border border-slate-300 px-3 py-2 text-slate-950 outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                    @error('email')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-2">
                    <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                    <input id="password" name="password" type="password" required
                        class="rounded-lg border border-slate-300 px-3 py-2 text-slate-950 outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-600">
                    Remember me
                </label>

                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-500">
                    Login
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Need an account?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Register</a>
            </p>
        </div>
    </section>
</x-layouts.main>
