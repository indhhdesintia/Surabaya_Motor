<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin / Staff - Surabaya Motor Ende</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl">
    <div class="mb-6">
      <a href="{{ route('home') }}" class="text-xs text-orange-400 hover:underline">&larr; Kembali ke Beranda</a>
      <h1 class="text-2xl font-extrabold mt-3">Login Surabaya Motor</h1>
      <p class="text-xs text-slate-400 mt-1">Masuk menggunakan akun Admin atau Staff bengkel.</p>
    </div>

    @if ($errors->any())
      <div class="mb-4 p-3 rounded-xl bg-red-500/15 border border-red-500/40 text-red-300 text-xs">
        {{ $errors->first() }}
      </div>
    @endif

    @if (session('status'))
      <div class="mb-4 p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
      @csrf

      <div>
        <label for="username" class="block text-xs font-semibold text-slate-300 mb-1.5">Username</label>
        <input
          type="text"
          id="username"
          name="username"
          value="{{ old('username') }}"
          required
          autofocus
          class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-orange-500"
        >
      </div>

      <div>
        <label for="password" class="block text-xs font-semibold text-slate-300 mb-1.5">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          required
          class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-sm text-white focus:outline-none focus:border-orange-500"
        >
      </div>

      <label class="flex items-center gap-2 text-xs text-slate-400">
        <input type="checkbox" name="remember" class="rounded accent-orange-500">
        Ingat saya
      </label>

      <button type="submit" class="w-full py-3 rounded-xl bg-orange-500 hover:bg-orange-600 font-bold text-sm text-white transition-colors">
        Masuk
      </button>
    </form>
  </div>
</body>
</html>