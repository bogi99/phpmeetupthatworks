<x-layouts.main title="Profile" secondary-menu="menus.profile">
    <section class="mx-auto max-w-2xl px-6 py-16">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">Account</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-950">{{ $user->name }}</h1>

            <dl class="mt-6 grid gap-4">
                <div class="rounded-lg bg-slate-50 px-4 py-3">
                    <dt class="text-sm text-slate-500">Email</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $user->email }}</dd>
                </div>
            </dl>
        </div>
    </section>
</x-layouts.main>
