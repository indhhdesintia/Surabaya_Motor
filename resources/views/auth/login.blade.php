<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Surabaya Motor Ende</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl p-7 shadow-2xl border border-slate-200">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-extrabold text-slate-900">SURABAYA <span class="text-orange-500">MOTOR</span></h1>
            <p class="text-xs text-slate-500 mt-1">Masuk ke panel operasional &amp; master data</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700 font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Username atau Email</label>
                <input type="text" name="login" required value="{{ old('login') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded accent-orange-500">
                Ingat perangkat ini
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm">
                Masuk
            </button>
        </form>

        <div class="mt-5 text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>