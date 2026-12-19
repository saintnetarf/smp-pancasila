<x-layouts.app title="Login Admin" :footer-links="[]">
    <section class="section-pad bg-surface-alt">
        <div class="container-page">
            <div class="mx-auto max-w-md rounded-lg border border-line/70 bg-white p-8 shadow-sm">
                <p class="eyebrow">Portal Admin</p>
                <h1 class="mt-3 font-serif text-3xl font-bold text-navy-dark">Masuk</h1>
                <p class="mt-2 text-sm text-muted">Gunakan akun admin atau editor untuk mengelola konten.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-semibold text-navy-dark">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-2 w-full rounded-md border border-line bg-surface px-4 py-2.5 text-sm focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/10">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-navy-dark">Kata sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2 w-full rounded-md border border-line bg-surface px-4 py-2.5 text-sm focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/10">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-muted">
                        <input type="checkbox" name="remember" class="rounded border-line text-navy focus:ring-navy/20">
                        Ingat saya
                    </label>
                    <button type="submit" class="btn-primary w-full justify-center">Masuk</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
