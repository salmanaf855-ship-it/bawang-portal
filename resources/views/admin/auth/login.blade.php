<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin — Bawang Gemuk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#fff8fa] via-[#fff0f4] to-white p-5 text-ink">

    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg">
                <img src="{{ asset('Images/logo-bawang-gemuk.png') }}"
                     alt="Logo Bawang Gemuk"
                     class="h-full w-full object-contain"
                     onerror="this.onerror=null;this.src='{{ asset('Images/placeholder.png') }}';">
            </div>
            <h1 class="text-2xl font-black tracking-tight text-ink">
                Bawang <span class="text-brand">Gemuk.</span>
            </h1>
            <p class="mt-1 text-xs font-bold uppercase tracking-[2px] text-muted">
                ADMIN PANEL
            </p>
        </div>

        <div class="rounded-3xl border border-line bg-white p-7 shadow-xl shadow-brand/5">
            <h2 class="text-xl font-extrabold text-ink">Masuk ke admin</h2>
            <p class="mt-1 text-xs text-muted">Gunakan akun admin Bawang Gemuk.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-[#f0dfc4] bg-[#fff9ed] px-4 py-3 text-xs text-[#795d35]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.5px] text-muted">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           placeholder="admin@bawanggemuk.id"
                           class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition placeholder:text-muted/50 focus:border-brand focus:ring-4 focus:ring-brand-soft">
                </div>

                <div>
                    <label for="password" class="mb-2 block text-[10px] font-extrabold uppercase tracking-[1.5px] text-muted">Password</label>
                    <input id="password" name="password" type="password" required placeholder="••••••••"
                           class="min-h-11 w-full rounded-xl border border-line bg-white px-4 text-sm outline-none transition placeholder:text-muted/50 focus:border-brand focus:ring-4 focus:ring-brand-soft">
                </div>

                <label class="flex items-center gap-2 text-xs text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-brand">
                    Ingat saya
                </label>

                <button type="submit"
                        class="mt-2 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand text-sm font-extrabold text-white transition hover:bg-brand-dark">
                    Masuk →
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-[10px] text-muted">
            ← <a href="{{ url('/') }}" class="font-bold text-brand hover:underline">Kembali ke website</a>
        </p>
    </div>

</body>
</html>
