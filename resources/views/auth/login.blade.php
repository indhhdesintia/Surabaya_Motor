<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Surabaya Motor Ende</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 sm:p-8">
    <h1 class="text-2xl font-extrabold text-slate-900 text-center">SURABAYA <span class="text-orange-500">MOTOR</span></h1>
    <p class="text-xs text-slate-500 text-center mt-1 mb-6">Login Admin & Kasir Ende</p>

    @if ($errors->any())
      <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
      @csrf

      <div>
        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Username</label>
        <input type="text" name="username" value="{{ old('username') }}" required autofocus
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
      </div>

      <div>
        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Password</label>
        <input type="password" name="password" required
               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
      </div>

      <button type="submit"
              class="w-full py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm transition-colors">
        Masuk ke Dashboard
      </button>
    </form>

    <div class="mt-5 text-center">
      <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-orange-500">
        &larr; Kembali ke Halaman Profil
      </a>
    </div>
  </div>
</body>
</html>