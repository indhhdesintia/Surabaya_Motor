<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Master Data') - Surabaya Motor Ende</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="bg-slate-900 text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <a href="{{ route('dashboard') }}" class="font-extrabold text-lg tracking-tight">
                        SURABAYA <span class="text-orange-500">MOTOR</span>
                    </a>
                    <p class="text-xs text-slate-400">Modul Master Data • Ende</p>
                </div>

                <nav class="flex flex-wrap items-center gap-2 text-xs font-bold">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Dashboard
                    </a>
                    <a href="{{ route('master.branches.index') }}" class="px-3.5 py-2 rounded-xl {{ request()->routeIs('master.branches.*') ? 'bg-orange-500 text-white' : 'bg-slate-800 hover:bg-slate-700 text-slate-300' }}">
                        Cabang
                    </a>
                    <a href="{{ route('master.categories.index') }}" class="px-3.5 py-2 rounded-xl {{ request()->routeIs('master.categories.*') ? 'bg-orange-500 text-white' : 'bg-slate-800 hover:bg-slate-700 text-slate-300' }}">
                        Kategori
                    </a>
                    <a href="{{ route('master.spareparts.index') }}" class="px-3.5 py-2 rounded-xl {{ request()->routeIs('master.spareparts.*') ? 'bg-orange-500 text-white' : 'bg-slate-800 hover:bg-slate-700 text-slate-300' }}">
                        Sparepart &amp; Stok
                    </a>
                </nav>
            </div>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-slate-900">@yield('title')</h1>
                @hasSection('subtitle')
                    <p class="text-sm text-slate-500 mt-0.5">@yield('subtitle')</p>
                @endif
            </div>

            <x-flash-message />

            @yield('content')
        </main>
    </div>
</body>
</html>