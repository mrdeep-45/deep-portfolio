<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Deep Rana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper px-5">
    <div class="w-full max-w-md rounded-3xl border border-rule bg-sheet p-8 shadow-lg">
        <div class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ink text-sm font-bold text-white">DR</span>
            <h1 class="font-display text-2xl font-bold text-ink">Admin Login</h1>
        </div>
        <p class="mt-2 text-sm text-muted">Sign in to manage projects, blog posts, and inquiries.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-ink">Email</label>
                <input type="email" name="email" value="{{ old('email', 'deeprana2150@gmail.com') }}" required class="field mt-1.5">
            </div>
            <div>
                <label class="block text-sm font-semibold text-ink">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="field mt-1.5">
            </div>
            <button type="submit" class="btn btn-primary w-full !rounded-xl">Sign in</button>
        </form>

        <p class="mt-6 text-center text-xs text-muted">
            <a href="{{ url('/') }}" class="underline hover:text-ink">← Back to portfolio</a>
        </p>
    </div>
</body>
</html>
