<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Surabaya Motor Ende - Pusat Servis & Suku Cadang Sejak 2003</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Inter & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'sans-serif'],
          },
          colors: {
            brand: {
              dark: '#0B1120',
              navy: '#111827',
              slate: '#1E293B',
              orange: '#F97316',
              orangeHover: '#EA580C',
              red: '#EF4444'
            }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-orange-500 selection:text-white">

  <!-- ================= NAVBAR STICKY ================= -->
  <header class="sticky top-0 z-40 bg-brand-dark/95 backdrop-blur-md border-b border-slate-800 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <!-- Logo -->
        <a href="#beranda" class="flex items-center gap-3 group">
          <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center shadow-lg shadow-orange-500/30 group-hover:scale-105 transition-transform">
            <i class="fa-solid fa-gear text-white text-xl animate-[spin_10s_linear_infinite]"></i>
          </div>
          <div>
            <span class="font-display font-extrabold text-xl tracking-tight text-white block leading-none">SURABAYA <span class="text-orange-500">MOTOR</span></span>
            <span class="text-[11px] text-slate-400 font-medium tracking-wider uppercase">Sejak 2003 • Ende, NTT</span>
          </div>
        </a>

        <!-- Desktop Menu -->
        <nav class="hidden lg:flex items-center space-x-6 text-sm font-medium">
          <a href="#beranda" class="text-slate-300 hover:text-orange-400 transition-colors">Beranda</a>
          <a href="#tentang" class="text-slate-300 hover:text-orange-400 transition-colors">Tentang & Mekanik</a>
          <a href="#layanan" class="text-slate-300 hover:text-orange-400 transition-colors">Layanan & Jasa</a>
          <a href="#katalog" class="text-slate-300 hover:text-orange-400 transition-colors">Katalog & Harga</a>
          <a href="#booking" class="text-slate-300 hover:text-orange-400 transition-colors">Booking Servis</a>
          <a href="#kontak" class="text-slate-300 hover:text-orange-400 transition-colors">Kontak</a>
        </nav>

        <!-- Action Buttons -->
        <div class="flex items-center gap-3">
          <!-- Tombol Keranjang / Daftar Belanja -->
          <button onclick="toggleCartDrawer()" class="relative p-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 transition-all flex items-center gap-2" aria-label="Keranjang Tanya Stok">
            <i class="fa-solid fa-cart-shopping text-orange-400"></i>
            <span class="hidden sm:inline text-xs font-semibold">Daftar Belanja</span>
            <span id="cart-badge" class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center shadow-md">0</span>
          </button>

          <!-- Tombol Login Admin (Route Laravel Aman) -->
          <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold text-xs shadow-lg shadow-orange-500/20 transition-all flex items-center gap-2" aria-label="Login Admin">
            <i class="fa-solid fa-right-to-bracket text-sm"></i>
            <span class="hidden sm:inline">Login Admin</span>
          </a>

          <!-- Mobile Menu Toggle -->
          <button id="mobile-menu-btn" onclick="toggleMobileMenu()" class="lg:hidden p-3 rounded-xl bg-slate-800 text-slate-200 hover:text-white border border-slate-700">
            <i class="fa-solid fa-bars text-lg"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Navigation Dropdown -->
    <div id="mobile-menu" class="hidden lg:hidden bg-slate-900 border-b border-slate-800 px-4 pt-2 pb-5 space-y-2">
      <a href="#beranda" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Beranda</a>
      <a href="#tentang" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Tentang & Tim Mekanik</a>
      <a href="#layanan" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Layanan & Jasa Pasang</a>
      <a href="#katalog" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Katalog Oli, Ban & Kampas</a>
      <a href="#booking" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Booking Servis</a>
      <a href="#kontak" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl text-base font-medium text-slate-200 hover:bg-slate-800 hover:text-orange-400">Lokasi & Kontak</a>
      <a href="{{ route('login') }}" class="block px-4 py-3 rounded-xl text-base font-bold text-orange-400 bg-orange-500/10 border border-orange-500/20 hover:bg-orange-500/20 transition-colors flex items-center gap-2">
        <i class="fa-solid fa-right-to-bracket"></i> Login Admin / Kasir
      </a>
    </div>
  </header>

  <!-- ================= HERO SECTION ================= -->
  <section id="beranda" class="relative bg-brand-dark text-white overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(#1e293b_1px,transparent_1px)] [background-size:24px_24px] opacity-40"></div>
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-orange-500/20 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Hero Text -->
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
          <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-800/90 border border-slate-700 text-orange-400 text-xs sm:text-sm font-semibold">
            <span class="w-2 h-2 rounded-full bg-orange-500 animate-ping"></span>
            Melayani Masyarakat Ende Sejak 2003 • 2 Cabang Saling Terintegrasi
          </div>

          <h1 class="font-display text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
            Pusat <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-red-500">Servis Semua Jenis Motor</span> & Suku Cadang Terlengkap di Ende
          </h1>

          <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed">
            <strong>Surabaya Motor</strong> melayani berbagai jenis perbaikan dan perawatan sepeda motor harian—mulai dari ganti oli, ban dalam, kampas rem, kelistrikan, pengapian, hingga perbaikan mesin secara menyeluruh dengan pengerjaan cepat dan stok suku cadang lengkap.
          </p>

          <!-- CTA Buttons -->
          <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
            <a href="#booking" class="w-full sm:w-auto px-7 py-4 rounded-xl bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold text-base shadow-lg shadow-orange-500/30 transition-all flex items-center justify-center gap-2">
              <i class="fa-solid fa-calendar-check"></i>
              Booking Servis Sekarang
            </a>
            <a href="#katalog" class="w-full sm:w-auto px-7 py-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-base border border-slate-700 transition-all flex items-center justify-center gap-2">
              <i class="fa-solid fa-boxes-stacked text-orange-400"></i>
              Lihat Daftar Harga & Barang
            </a>
          </div>

          <!-- Quick Stats -->
          <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-800/80 max-w-lg mx-auto lg:mx-0">
            <div>
              <p class="font-display text-2xl sm:text-3xl font-extrabold text-white">2003</p>
              <p class="text-xs text-slate-400">Berdiri di Ende</p>
            </div>
            <div>
              <p class="font-display text-2xl sm:text-3xl font-extrabold text-orange-400">2 Cabang</p>
              <p class="text-xs text-slate-400">Stok Saling Dukung</p>
            </div>
            <div>
              <p class="font-display text-2xl sm:text-3xl font-extrabold text-white">5 Mekanik</p>
              <p class="text-xs text-slate-400">Cepat & Berpengalaman</p>
            </div>
          </div>
        </div>

        <!-- Hero Visual Card -->
        <div class="lg:col-span-5">
          <div class="relative rounded-3xl overflow-hidden border border-slate-700/80 bg-slate-900 shadow-2xl">
            <img 
              src="{{ asset('images/srb.jpg.png') }}" 
              onerror="this.src='https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=900&q=80'" 
              alt="Bengkel Surabaya Motor Ende" 
              class="w-full h-72 sm:h-96 object-cover opacity-90"
            >
            <div class="p-6 bg-gradient-to-t from-slate-950 via-slate-900 to-slate-900/95">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <span class="text-xs font-bold uppercase tracking-wider text-orange-400">Kecepatan & Ketersediaan Stok</span>
                  <h3 class="text-lg font-bold text-white mt-0.5">Melayani Hampir Semua Motor Harian</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-orange-500/20 border border-orange-500/40 flex items-center justify-center shrink-0">
                  <i class="fa-solid fa-wrench text-orange-400 text-xl"></i>
                </div>
              </div>
              <p class="text-xs text-slate-400 mt-2.5 leading-relaxed">
                *Catatan: Kami menangani hampir semua jenis motor harian (Bebek, Matic, Sport Harian). Untuk motor berukuran besar (Moge) atau keluaran terbaru dengan sistem khusus belum kami tangani demi menjaga keamanan teknis kendaraan Anda.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= TENTANG KAMI & PROFIL TIM MEKANIK ================= -->
  <section id="tentang" class="py-16 lg:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Cerita Sejarah -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm mb-16">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
          <span class="text-orange-600 font-bold text-xs uppercase tracking-widest bg-orange-100 px-3.5 py-1.5 rounded-full">Profil Usaha Sejak 2003</span>
          <h2 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900">Dari Bengkel Sederhana Menjadi Pusat Layanan Motor di Ende</h2>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Surabaya Motor dirintis sejak tahun <strong>2003</strong> ketika pemilik usaha merantau ke Kabupaten Ende, Nusa Tenggara Timur. Berawal dari layanan sederhana sebatas tambal ban dan permak ban dengan suku cadang terbatas, kepercayaan pelanggan serta dukungan berbagai pemasok membuat stok barang kami terus berkembang hingga penuh seperti sekarang.
          </p>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Kini, Surabaya Motor memiliki <strong>dua cabang operasional di Ende</strong> yang saling mendukung ketersediaan stok suku cadang Kami beroperasi mulai pukul <strong>08.00 – 18.00 WITA</strong> dan siap lembur apabila pengerjaan motor pelanggan belum tuntas.
          </p>
        </div>
        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
          <div class="p-5 rounded-2xl bg-slate-900 text-white">
            <i class="fa-solid fa-gauge-high text-orange-400 text-2xl mb-3"></i>
            <h4 class="font-bold text-base">Pengerjaan Cepat</h4>
            <p class="text-xs text-slate-400 mt-1">Ditangani langsung oleh tim mekanik cekatan agar Anda tidak menunggu lama.</p>
          </div>
          <div class="p-5 rounded-2xl bg-slate-900 text-white">
            <i class="fa-solid fa-boxes-stacked text-emerald-400 text-2xl mb-3"></i>
            <h4 class="font-bold text-base">Stok Terjamin</h4>
            <p class="text-xs text-slate-400 mt-1">Dukungan penuh 2 cabang di Ende memastikan suku cadang selalu siap pasang.</p>
          </div>
          <div class="p-5 rounded-2xl bg-orange-50 border border-orange-200 col-span-2">
            <div class="flex items-center gap-3">
              <i class="fa-solid fa-clock text-orange-600 text-xl"></i>
              <div>
                <h4 class="font-bold text-sm text-slate-900">Jam Operasional Fleksibel (08.00 – 18.00)</h4>
                <p class="text-xs text-slate-600">Jika servis belum selesai pada jam tutup, mekanik kami tetap menyelesaikannya hingga tuntas.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Profil 5 Mekanik Surabaya Motor -->
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-orange-600 font-bold text-xs uppercase tracking-widest bg-orange-100 px-3.5 py-1.5 rounded-full">Tim Ahli Bengkel</span>
      <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3">Kenali Tim Mekanik Surabaya Motor</h2>
      <p class="text-slate-600 mt-2 text-sm sm:text-base">Didukung 5 mekanik terlatih yang terdiri dari 3 spesialis mesin/kelistrikan menyeluruh dan 2 mekanik servis umum/harian.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
      <!-- 1. Mas Omas -->
      <div class="bg-white rounded-2xl p-5 border-2 border-orange-500 shadow-md relative flex flex-col justify-between">
        <span class="absolute -top-3 right-4 px-2.5 py-0.5 rounded-full bg-orange-500 text-white text-[10px] font-bold uppercase">Kepala Teknik</span>
        <div>
          <div class="w-14 h-14 rounded-2xl bg-slate-900 text-orange-400 flex items-center justify-center font-display font-extrabold text-xl mb-4">
            MO
          </div>
          <h3 class="font-bold text-lg text-slate-900">Mas Omas</h3>
          <p class="text-xs font-bold text-orange-600 mt-0.5">Kepala Teknik (> 4 Tahun)</p>
          <p class="text-xs text-slate-600 mt-3 leading-relaxed">
            Karyawan paling senior di bengkel. Menguasai seluruh perbaikan teknis sepeda motor secara menyeluruh dan memimpin tim mekanik.
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-slate-500">
          <i class="fa-solid fa-award text-orange-500 mr-1"></i> Full Technical Master
        </div>
      </div>

      <!-- 2. Mas Ali -->
      <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-orange-300 transition-all flex flex-col justify-between">
        <div>
          <div class="w-14 h-14 rounded-2xl bg-slate-800 text-white flex items-center justify-center font-display font-extrabold text-xl mb-4">
            MA
          </div>
          <h3 class="font-bold text-lg text-slate-900">Mas Ali</h3>
          <p class="text-xs font-bold text-blue-600 mt-0.5">Mekanik Senior</p>
          <p class="text-xs text-slate-600 mt-3 leading-relaxed">
            Menguasai seluruh bagian perbaikan sepeda motor, mulai dari bongkar pasang mesin, sistem kabel, hingga pengapian/perapian motor.
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-slate-500">
          <i class="fa-solid fa-bolt text-blue-500 mr-1"></i> Mesin, Kabel & Pengapian
        </div>
      </div>

      <!-- 3. Mas Miki -->
      <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-orange-300 transition-all flex flex-col justify-between">
        <div>
          <div class="w-14 h-14 rounded-2xl bg-slate-800 text-white flex items-center justify-center font-display font-extrabold text-xl mb-4">
            MM
          </div>
          <h3 class="font-bold text-lg text-slate-900">Mas Miki</h3>
          <p class="text-xs font-bold text-blue-600 mt-0.5">Mekanik Senior</p>
          <p class="text-xs text-slate-600 mt-3 leading-relaxed">
            Ahli dalam penanganan seluruh bagian perbaikan mesin motor, sistem kelistrikan menyeluruh, serta penyetelan pengapian.
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-slate-500">
          <i class="fa-solid fa-bolt text-blue-500 mr-1"></i> Mesin, Kelistrikan & Pengapian
        </div>
      </div>

      <!-- 4. Mas Maher -->
      <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-orange-300 transition-all flex flex-col justify-between">
        <div>
          <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-800 flex items-center justify-center font-display font-extrabold text-xl mb-4">
            MH
          </div>
          <h3 class="font-bold text-lg text-slate-900">Mas Maher</h3>
          <p class="text-xs font-bold text-emerald-600 mt-0.5">Mekanik Umum</p>
          <p class="text-xs text-slate-600 mt-3 leading-relaxed">
            Menguasai berbagai jenis servis ringan harian, penggantian oli, ban dalam, kampas rem, serta perawatan berkala.
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-slate-500">
          <i class="fa-solid fa-screwdriver-wrench text-emerald-500 mr-1"></i> Servis Harian & Ringan
        </div>
      </div>

      <!-- 5. Kak Jo -->
      <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:border-orange-300 transition-all flex flex-col justify-between">
        <div>
          <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-800 flex items-center justify-center font-display font-extrabold text-xl mb-4">
            KJ
          </div>
          <h3 class="font-bold text-lg text-slate-900">Kak Jo</h3>
          <p class="text-xs font-bold text-emerald-600 mt-0.5">Mekanik Umum</p>
          <p class="text-xs text-slate-600 mt-3 leading-relaxed">
            Spesialis penanganan servis harian/ringan yang cepat dan rapi, mulai dari ganti oli, ban, kampas rem, hingga penyetelan komponen.
          </p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-slate-500">
          <i class="fa-solid fa-screwdriver-wrench text-emerald-500 mr-1"></i> Servis Harian & Ringan
        </div>
      </div>
    </div>
  </section>

  <!-- ================= LAYANAN & TRANSPARANSI ONGKOS PASANG ================= -->
  <section id="layanan" class="py-16 lg:py-24 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="text-orange-400 font-bold text-xs uppercase tracking-widest bg-orange-500/20 px-3.5 py-1.5 rounded-full">Layanan Semua Jenis Motor Harian</span>
        <h2 class="font-display text-3xl sm:text-4xl font-extrabold mt-3">Layanan Servis & Transparansi Ongkos Pasang</h2>
        <p class="text-slate-400 mt-3 text-base">Kami melayani semua jenis layanan perbaikan motor harian dengan tarif jasa pemasangan yang jelas dan terjangkau.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Layanan 1: Ganti Oli -->
        <div class="bg-slate-800/80 rounded-2xl p-6 border border-slate-700 hover:border-orange-500 transition-all">
          <div class="w-12 h-12 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-oil-can"></i>
          </div>
          <h3 class="text-xl font-bold">Penggantian Oli Mesin</h3>
          <p class="text-slate-400 text-sm mt-2 leading-relaxed">Layanan tercepat dan paling rutin setiap hari. Tersedia Yamalube, MPX 1, Federal, Mesran, Prima XP, hingga Enduro Racing.</p>
          <div class="mt-4 pt-4 border-t border-slate-700 flex items-center justify-between text-sm">
            <span class="text-slate-300">Ongkos Pengisian Oli:</span>
            <span class="font-bold text-orange-400">+ Rp 3.000</span>
          </div>
        </div>

        <!-- Layanan 2: Ban Dalam & Tambal -->
        <div class="bg-slate-800/80 rounded-2xl p-6 border border-slate-700 hover:border-orange-500 transition-all">
          <div class="w-12 h-12 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-circle-dot"></i>
          </div>
          <h3 class="text-xl font-bold">Ganti Ban Dalam & Tambal Ban</h3>
          <p class="text-slate-400 text-sm mt-2 leading-relaxed">Penggantian ban dalam merek Aspira dan IRC maupun permak/tambal ban dengan pengerjaan cepat.</p>
          <div class="mt-4 pt-4 border-t border-slate-700 flex items-center justify-between text-sm">
            <span class="text-slate-300">Ongkos Ganti Ban Dalam:</span>
            <span class="font-bold text-orange-400">+ Rp 10.000</span>
          </div>
        </div>

        <!-- Layanan 3: Kampas Rem -->
        <div class="bg-slate-800/80 rounded-2xl p-6 border border-slate-700 hover:border-orange-500 transition-all">
          <div class="w-12 h-12 rounded-xl bg-orange-500/20 text-orange-400 flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-compact-disc"></i>
          </div>
          <h3 class="text-xl font-bold">Penggantian Kampas Rem</h3>
          <p class="text-slate-400 text-sm mt-2 leading-relaxed">Tersedia kampas depan Kinoyama (All Motor) serta kampas belakang Original & Kinoyama untuk Honda dan Yamaha.</p>
          <div class="mt-4 pt-4 border-t border-slate-700 space-y-1 text-xs">
            <div class="flex justify-between"><span class="text-slate-300">Ongkos Kampas Depan:</span><span class="font-bold text-orange-400">+ Rp 10.000</span></div>
            <div class="flex justify-between"><span class="text-slate-300">Ongkos Kampas Belakang:</span><span class="font-bold text-orange-400">+ Rp 10.000 - 15.000</span></div>
          </div>
        </div>

        <!-- Layanan 4: Servis Mesin Menyeluruh -->
        <div class="bg-slate-800/80 rounded-2xl p-6 border border-slate-700 hover:border-orange-500 transition-all">
          <div class="w-12 h-12 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-gears"></i>
          </div>
          <h3 class="text-xl font-bold">Perbaikan Mesin Menyeluruh</h3>
          <p class="text-slate-400 text-sm mt-2 leading-relaxed">Ditangani langsung oleh Mas Omas, Mas Ali, dan Mas Miki untuk perbaikan mesin, suara kasar, maupun bongkar mesin motor harian.</p>
        </div>

        <!-- Layanan 5: Sistem Kabel & Pengapian -->
        <div class="bg-slate-800/80 rounded-2xl p-6 border border-slate-700 hover:border-orange-500 transition-all">
          <div class="w-12 h-12 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-bolt"></i>
          </div>
          <h3 class="text-xl font-bold">Kelistrikan, Kabel & Pengapian</h3>
          <p class="text-slate-400 text-sm mt-2 leading-relaxed">Pengecekan sistem kabel bodi, perapian/pengapian motor mogok, aki, hingga penerangan motor harian.</p>
        </div>

        <!-- Layanan 6: Servis Ringan / Harian -->
        <div class="bg-slate-800/80 rounded-2xl p-6 border border-slate-700 hover:border-orange-500 transition-all">
          <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl mb-4">
            <i class="fa-solid fa-screwdriver-wrench"></i>
          </div>
          <h3 class="text-xl font-bold">Servis Ringan & Tune Up Harian</h3>
          <p class="text-slate-400 text-sm mt-2 leading-relaxed">Perawatan rutin berbagai jenis motor harian agar tarikan tetap enteng dan aman dikendarai setiap hari.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= KATALOG 18 BARANG RESMI PEMILIK ================= -->
  <section id="katalog" class="py-16 lg:py-24 bg-slate-100 border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div>
          <span class="text-orange-600 font-bold text-xs uppercase tracking-widest bg-orange-100 px-3.5 py-1.5 rounded-full">Daftar Harga Resmi Pemilik</span>
          <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3">Katalog Oli, Ban Dalam & Kampas Rem</h2>
          <p class="text-slate-600 mt-2 max-w-2xl">Harga yang tertera adalah harga satuan barang. Setiap item mencantumkan informasi biaya ongkos pasang apabila dipasang langsung di bengkel Surabaya Motor.</p>
        </div>

        <!-- Search Bar -->
        <div class="w-full md:w-80 relative">
          <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input 
            type="text" 
            id="search-input" 
            oninput="filterProducts()"
            placeholder="Cari yamalube, mpx, mesran, ban, kampas..." 
            class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-white border border-slate-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm shadow-sm"
          >
        </div>
      </div>

      <!-- Filter Tabs -->
      <div class="flex flex-wrap gap-2.5 mb-8" id="category-filters">
        <button onclick="setCategory('Semua')" data-cat="Semua" class="cat-btn active px-5 py-2.5 rounded-xl text-sm font-bold bg-slate-900 text-white shadow-sm transition-all">
          Semua Produk (18)
        </button>
        <button onclick="setCategory('Oli')" data-cat="Oli" class="cat-btn px-5 py-2.5 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
          <i class="fa-solid fa-oil-can mr-1.5 text-orange-500"></i>Oli Mesin (11)
        </button>
        <button onclick="setCategory('Ban Dalam')" data-cat="Ban Dalam" class="cat-btn px-5 py-2.5 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
          <i class="fa-solid fa-circle-dot mr-1.5 text-orange-500"></i>Ban Dalam (2)
        </button>
        <button onclick="setCategory('Kampas Belakang')" data-cat="Kampas Belakang" class="cat-btn px-5 py-2.5 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
          <i class="fa-solid fa-gears mr-1.5 text-orange-500"></i>Kampas Belakang (4)
        </button>
        <button onclick="setCategory('Kampas Depan')" data-cat="Kampas Depan" class="cat-btn px-5 py-2.5 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
          <i class="fa-solid fa-compact-disc mr-1.5 text-orange-500"></i>Kampas Depan (1)
        </button>
      </div>

      <!-- Product Grid -->
      <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Produk dirender via JS -->
      </div>

      <!-- Empty State -->
      <div id="empty-state" class="hidden text-center py-16 bg-white rounded-2xl border border-slate-200">
        <i class="fa-solid fa-box-open text-4xl text-slate-300 mb-3"></i>
        <h3 class="text-lg font-bold text-slate-800">Barang tidak ditemukan</h3>
        <p class="text-slate-500 text-sm mt-1">Coba kata kunci lain atau tanyakan langsung ke admin Surabaya Motor via WhatsApp.</p>
      </div>
    </div>
  </section>

  <!-- ================= FORMULIR BOOKING SERVIS ================= -->
  <section id="booking" class="py-16 lg:py-24 bg-brand-dark text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-10 shadow-2xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
          <!-- Info Sisi Kiri -->
          <div class="lg:col-span-5 flex flex-col justify-between">
            <div>
              <span class="text-orange-400 font-bold text-xs uppercase tracking-widest">Reservasi Online</span>
              <h2 class="font-display text-3xl font-extrabold mt-2">Booking Servis Motor</h2>
              <p class="text-slate-400 text-sm mt-3 leading-relaxed">
                Jadwalkan servis motor Anda di Surabaya Motor Ende. Anda juga dapat memilih mekanik yang diinginkan.
              </p>

              <div class="mt-6 space-y-3 text-xs text-slate-300">
                <div class="p-3 rounded-xl bg-slate-800/80 border border-slate-700">
                  <strong class="text-orange-400 block mb-1">Jam Buka: 08.00 – 18.00 WITA</strong>
                  Pengerjaan yang belum tuntas tetap kami selesaikan hingga selesai.
                </div>
              </div>
            </div>

            <div class="mt-8 p-4 rounded-2xl bg-slate-800/70 border border-slate-700 text-xs text-slate-300">
              <i class="fa-solid fa-circle-info text-orange-400 mr-1"></i> Melayani hampir semua jenis motor harian (kecuali moge/motor keluaran terbaru sistem khusus).
            </div>
          </div>

          <!-- Form Sisi Kanan -->
          <div class="lg:col-span-7">
            <form id="booking-form" onsubmit="handleBookingSubmit(event)" class="space-y-4">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Nama Lengkap *</label>
                  <input type="text" id="book-name" required placeholder="Contoh: Rian Hidayat" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-orange-500 text-sm">
                </div>
                <div>
                  <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Nomor WhatsApp *</label>
                  <input type="tel" id="book-wa" required placeholder="0821-xxxx-xxxx" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-orange-500 text-sm">
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Jenis / Tipe Motor *</label>
                  <input type="text" id="book-bike" required placeholder="Contoh: Honda Beat / Yamaha Mio" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-orange-500 text-sm">
                </div>
                <div>
                  <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Pilih Layanan Servis </label>
                  <select id="book-service" required class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-orange-500 text-sm">
                    <option value="Ganti Oli Mesin (+Ongkos Rp 3.000)">Ganti Oli Mesin (+Ongkos Rp 3.000)</option>
                    <option value="Ganti Ban Dalam / Tambal Ban (+Ongkos Rp 10.000)">Ganti Ban Dalam / Tambal Ban (+Ongkos Rp 10.000)</option>
                    <option value="Ganti Kampas Rem Depan / Belakang">Ganti Kampas Rem Depan / Belakang</option>
                    <option value="Servis Ringan & Perawatan Harian">Servis Ringan & Perawatan Harian</option>
                    <option value="Perbaikan Mesin / Kelistrikan / Pengapian">Perbaikan Mesin / Kelistrikan / Pengapian</option>
                  </select>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Tanggal Kedatangan *</label>
                  <input type="date" id="book-date" required class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-orange-500 text-sm">
                </div>
                <div>
                  <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Jam Kedatangan *</label>
                  <select id="book-time" required class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-orange-500 text-sm">
                    <option value="08:30 WITA">08:30 WITA (Pagi)</option>
                    <option value="10:30 WITA">10:30 WITA (Pagi)</option>
                    <option value="13:30 WITA">13:30 WITA (Siang)</option>
                    <option value="16:00 WITA">16:00 WITA (Sore)</option>
                  </select>
                </div>
              </div>

              <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Keluhan Motor / Pilihan Mekanik</label>
                <textarea id="book-notes" rows="3" placeholder="Jelaskan keluhan motor Anda atau tulis jika ingin ditangani mekanik tertentu (Mas Omas, Mas Ali, Mas Miki, Mas Maher, Kak Jo)..." class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-orange-500 text-sm"></textarea>
              </div>

              <button type="submit" class="w-full py-4 rounded-xl bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold text-base shadow-lg shadow-orange-500/25 transition-all flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-xl"></i>
                Kirim Booking Servis via WhatsApp
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FOOTER & KONTAK ================= -->
  <footer id="kontak" class="bg-slate-950 text-slate-300 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
        <div class="space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center">
              <i class="fa-solid fa-gear text-white text-lg"></i>
            </div>
            <span class="font-display font-extrabold text-xl text-white">SURABAYA <span class="text-orange-500">MOTOR</span></span>
          </div>
          <p class="text-sm text-slate-400 leading-relaxed">
            Berdiri sejak 2003 di Ende, NTT. Pusat servis motor harian & penyedia suku cadang lengkap dengan dukungan dua cabang operasional.
          </p>
        </div>

        <div>
          <h4 class="text-white font-bold text-base mb-4">Jam Operasional</h4>
          <ul class="space-y-2.5 text-sm text-slate-400">
            <li class="flex justify-between"><span>Setiap Hari Kerja:</span> <span class="text-white font-medium">08.00 - 18.00 WITA</span></li>
            <li class="text-xs text-orange-400">*Jam tutup fleksibel hingga servis selesai</li>
          </ul>
        </div>

        <div>
          <h4 class="text-white font-bold text-base mb-4">Lokasi Bengkel</h4>
          <p class="text-sm text-slate-400 leading-relaxed flex items-start gap-2.5">
            <i class="fa-solid fa-location-dot text-orange-500 mt-1"></i>
            <span>Jl. Gatot Subroto, Kel. Mautapaga, Kec. Ende Timur, Kabupaten Ende, Nusa Tenggara Timur</span>
          </p>
          <p class="text-sm text-slate-400 mt-3 flex items-center gap-2.5">
            <i class="fa-solid fa-phone text-orange-500"></i>
            <span>+62 812-4641-5343</span>
          </p>
        </div>

        <div>
          <h4 class="text-white font-bold text-base mb-4">Menu Cepat</h4>
          <ul class="space-y-2 text-sm text-slate-400">
            <li><a href="#tentang" class="hover:text-orange-400 transition-colors">Sejarah & Profil 5 Mekanik</a></li>
            <li><a href="#layanan" class="hover:text-orange-400 transition-colors">Daftar Ongkos Jasa Pasang</a></li>
            <li><a href="#katalog" class="hover:text-orange-400 transition-colors">Katalog 18 Barang Resmi</a></li>
            <li><a href="#booking" class="hover:text-orange-400 transition-colors">Booking Antrean Servis</a></li>
          </ul>
        </div>
      </div>

      <div class="mt-12 pt-8 border-t border-slate-900 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
        <p>&copy; 2026 Surabaya Motor Ende. Hak Cipta Dilindungi Undang-Undang.</p>
        <p>Sistem Informasi & Profil Digital UMKM Surabaya Motor</p>
      </div>
    </div>
  </footer>

  <!-- ================= FLOATING WHATSAPP BUTTON ================= -->
  <a 
    href="https://wa.me/6282144021927?text=Halo%20Admin%20Surabaya%20Motor%20Ende,%20saya%20ingin%20bertanya%20mengenai%20servis%20/%20stok%20barang." 
    target="_blank" 
    rel="noopener noreferrer"
    class="fixed bottom-6 right-6 z-40 bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-3.5 rounded-full shadow-2xl shadow-emerald-500/40 flex items-center gap-2.5 font-bold text-sm transition-transform hover:scale-105"
  >
    <i class="fa-brands fa-whatsapp text-2xl"></i>
    <span class="hidden sm:inline">Chat Admin WA</span>
  </a>

  <!-- ================= DRAWER KERANJANG BELANJA ================= -->
  <div id="cart-drawer" class="fixed inset-0 z-50 hidden">
    <div onclick="toggleCartDrawer()" class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity"></div>
    <div class="absolute right-0 top-0 bottom-0 w-full max-w-md bg-white shadow-2xl flex flex-col">
      <div class="p-6 bg-slate-900 text-white flex items-center justify-between">
        <div>
          <h3 class="font-display font-bold text-lg">Daftar Belanja / Tanya Stok</h3>
          <p class="text-xs text-slate-400">Pilih opsi beli barang saja atau sekalian dipasang di bengkel</p>
        </div>
        <button onclick="toggleCartDrawer()" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-slate-700 flex items-center justify-center text-slate-300">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Pilihan Pasang di Bengkel -->
      <div class="px-6 py-3 bg-orange-50 border-b border-orange-200 flex items-center justify-between">
        <label for="include-install-toggle" class="text-xs font-bold text-slate-800 cursor-pointer flex items-center gap-2">
          <input type="checkbox" id="include-install-toggle" onchange="updateCartUI()" checked class="w-4 h-4 accent-orange-500 rounded">
          Sekalian Pasang di Bengkel (+Ongkos Jasa)
        </label>
      </div>

      <div id="cart-items-container" class="flex-1 overflow-y-auto p-6 space-y-4"></div>

      <div class="p-6 border-t border-slate-200 bg-slate-50 space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-sm font-medium text-slate-600">Estimasi Total:</span>
          <span id="cart-total" class="font-display font-extrabold text-xl text-slate-900">Rp 0</span>
        </div>
        <button onclick="checkoutViaWhatsApp()" class="w-full py-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg flex items-center justify-center gap-2 transition-colors">
          <i class="fa-brands fa-whatsapp text-lg"></i>
          Kirim Pesanan ke WhatsApp
        </button>
      </div>
    </div>
  </div>

  <!-- ================= TOAST NOTIFICATION ================= -->
  <div id="toast" class="fixed bottom-24 right-6 z-50 transform translate-y-10 opacity-0 pointer-events-none transition-all duration-300 bg-slate-900 text-white px-5 py-3.5 rounded-xl shadow-xl border border-slate-700 flex items-center gap-3 text-sm font-medium">
    <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
    <span id="toast-message">Barang ditambahkan!</span>
  </div>

  <!-- ================= JAVASCRIPT KATALOG 18 BARANG ASLI ================= -->
  <script>
    const ADMIN_WA_NUMBER = "6282144021927";

    // 18 Daftar Barang Resmi dari Pemilik Surabaya Motor beserta Ongkos Pasang
    const products = [
      // OLI (Ongkos pengisian +3.000)
      { id: 1, name: "Yamalube 0,8L", category: "Oli", price: 67000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Oli Yamaha", icon: "fa-oil-can", desc: "Oli mesin original Yamaha ukuran 0,8 Liter." },
      { id: 2, name: "Yamalube 1 Liter", category: "Oli", price: 82000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Oli Yamaha", icon: "fa-oil-can", desc: "Oli mesin original Yamaha ukuran 1 Liter." },
      { id: 3, name: "Yamalube Matic", category: "Oli", price: 67000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Oli Matic", icon: "fa-oil-can", desc: "Pelumas khusus motor matic Yamaha." },
      { id: 4, name: "MPX 1 0,8L", category: "Oli", price: 82000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Oli Honda", icon: "fa-oil-can", desc: "Oli mesin resmi Honda MPX 1 ukuran 0,8 Liter." },
      { id: 5, name: "MPX 1 1 Liter", category: "Oli", price: 107000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Oli Honda", icon: "fa-oil-can", desc: "Oli mesin resmi Honda MPX 1 ukuran 1 Liter." },
      { id: 6, name: "Federal 0,8L", category: "Oli", price: 67000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Oli Harian", icon: "fa-oil-can", desc: "Pelumas Federal Oil 0,8L tangguh untuk pemakaian harian." },
      { id: 7, name: "Federal 1 Liter", category: "Oli", price: 80000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Oli Harian", icon: "fa-oil-can", desc: "Pelumas Federal Oil 1 Liter perlindungan mesin maksimal." },
      { id: 8, name: "Mesran 1L", category: "Oli", price: 65000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Pertamina", icon: "fa-oil-can", desc: "Oli Pertamina Mesran ukuran 1 Liter." },
      { id: 9, name: "Mesran 0,8L", category: "Oli", price: 55000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Pertamina", icon: "fa-oil-can", desc: "Oli Pertamina Mesran ukuran 0,8 Liter." },
      { id: 10, name: "Prima XP", category: "Oli", price: 65000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Pertamina", icon: "fa-oil-can", desc: "Pelumas Pertamina Prima XP berkualitas tinggi." },
      { id: 11, name: "Enduro Racing", category: "Oli", price: 82000, installFee: 3000, installLabel: "+Ongkos Rp 3.000", unit: "Botol", badge: "Racing", icon: "fa-oil-can", desc: "Oli Pertamina Enduro Racing untuk performa ekstra." },

      // BAN DALAM (Ongkos pengerjaan +10.000)
      { id: 12, name: "Ban Dalam Aspira", category: "Ban Dalam", price: 40000, installFee: 10000, installLabel: "+Ongkos Rp 10.000", unit: "Pcs", badge: "Ban Dalam", icon: "fa-circle-dot", desc: "Ban dalam motor merek Aspira kuat dan awet." },
      { id: 13, name: "Ban Dalam IRC", category: "Ban Dalam", price: 45000, installFee: 10000, installLabel: "+Ongkos Rp 10.000", unit: "Pcs", badge: "Top Brand", icon: "fa-circle-dot", desc: "Ban dalam motor merek IRC kualitas standar pabrikan." },

      // KAMPAS BELAKANG (Ongkos 10.000 - 15.000 tergantung motor)
      { id: 14, name: "Kampas Belakang Kinoyama (Yamaha)", category: "Kampas Belakang", price: 40000, installFee: 10000, installLabel: "+Ongkos Rp 10rb-15rb", unit: "Set", badge: "Yamaha", icon: "fa-gears", desc: "Kampas rem belakang merek Kinoyama khusus motor Yamaha." },
      { id: 15, name: "Kampas Belakang Original YAMAHA", category: "Kampas Belakang", price: 50000, installFee: 10000, installLabel: "+Ongkos Rp 10rb-15rb", unit: "Set", badge: "Original YGP", icon: "fa-gears", desc: "Kampas rem belakang asli original YAMAHA." },
      { id: 16, name: "Kampas Belakang Kinoyama (Honda)", category: "Kampas Belakang", price: 35000, installFee: 10000, installLabel: "+Ongkos Rp 10rb-15rb", unit: "Set", badge: "Honda", icon: "fa-gears", desc: "Kampas rem belakang merek Kinoyama khusus motor Honda." },
      { id: 17, name: "Kampas Belakang Original HONDA", category: "Kampas Belakang", price: 40000, installFee: 10000, installLabel: "+Ongkos Rp 10rb-15rb", unit: "Set", badge: "Original AHM", icon: "fa-gears", desc: "Kampas rem belakang asli original HONDA." },

      // KAMPAS DEPAN (Ongkos +10.000, 1 merek untuk semua motor)
      { id: 18, name: "Kampas Depan Kinoyama (Semua Motor)", category: "Kampas Depan", price: 25000, installFee: 10000, installLabel: "+Ongkos Rp 10.000", unit: "Set", badge: "All Motor", icon: "fa-compact-disc", desc: "Kampas rem cakram depan merek Kinoyama untuk semua merek motor." }
    ];

    let activeCategory = "Semua";
    let cart = [];

    function formatRupiah(number) {
      return new Intl.NumberFormat("id-ID", { style: "currency", currency: "IDR", minimumFractionDigits: 0 }).format(number);
    }

    function renderProducts(items) {
      const grid = document.getElementById("product-grid");
      const emptyState = document.getElementById("empty-state");

      if (items.length === 0) {
        grid.innerHTML = "";
        emptyState.classList.remove("hidden");
        return;
      }

      emptyState.classList.add("hidden");
      grid.innerHTML = items.map(product => `
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-orange-300 transition-all flex flex-col justify-between">
          <div>
            <div class="p-5 bg-gradient-to-br from-slate-900 to-slate-800 text-white relative">
              <div class="flex items-center justify-between mb-3">
                <span class="px-2.5 py-1 rounded-lg bg-orange-500/20 text-orange-400 text-[11px] font-bold uppercase tracking-wider">
                  ${product.badge}
                </span>
                <span class="px-2 py-0.5 rounded-lg bg-emerald-500/20 text-emerald-400 text-[11px] font-semibold">
                  Ready Stok
                </span>
              </div>
              <div class="w-11 h-11 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-orange-400 text-lg">
                <i class="fa-solid ${product.icon}"></i>
              </div>
              <p class="text-[11px] text-slate-400 mt-3 font-medium">${product.category}</p>
              <h3 class="font-bold text-base text-white mt-0.5 leading-snug">${product.name}</h3>
            </div>

            <div class="p-5 pb-2">
              <p class="text-xs text-slate-600 leading-relaxed">${product.desc}</p>
            </div>
          </div>

          <div class="p-5 pt-2">
            <div class="mb-4 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
              <span class="text-[11px] text-slate-500 block">Harga Barang / ${product.unit}</span>
              <span class="font-display font-extrabold text-xl text-slate-900">${formatRupiah(product.price)}</span>
              <span class="text-[11px] font-bold text-orange-600 block mt-0.5">
                <i class="fa-solid fa-wrench mr-1"></i>Pasang di bengkel: ${product.installLabel}
              </span>
            </div>

            <div class="grid grid-cols-2 gap-2">
              <button onclick="addToCart(${product.id})" class="py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-orange-500 text-white text-xs font-bold transition-colors flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-cart-plus"></i> + Daftar
              </button>
              <a href="https://wa.me/${ADMIN_WA_NUMBER}?text=${encodeURIComponent(`Halo Surabaya Motor Ende, saya ingin tanya stok untuk: *${product.name}* (Harga barang ${formatRupiah(product.price)}, ${product.installLabel})`)}" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 text-xs font-bold transition-colors flex items-center justify-center gap-1.5">
                <i class="fa-brands fa-whatsapp text-sm"></i> Tanya WA
              </a>
            </div>
          </div>
        </div>
      `).join("");
    }

    function setCategory(category) {
      activeCategory = category;
      document.querySelectorAll(".cat-btn").forEach(btn => {
        if (btn.dataset.cat === category) {
          btn.classList.remove("bg-white", "text-slate-700", "border", "border-slate-200");
          btn.classList.add("bg-slate-900", "text-white", "shadow-sm");
        } else {
          btn.classList.add("bg-white", "text-slate-700", "border", "border-slate-200");
          btn.classList.remove("bg-slate-900", "text-white", "shadow-sm");
        }
      });
      filterProducts();
    }

    function filterProducts() {
      const keyword = document.getElementById("search-input").value.toLowerCase().trim();
      const filtered = products.filter(p => {
        const matchCat = activeCategory === "Semua" || p.category === activeCategory;
        const matchSearch = p.name.toLowerCase().includes(keyword) || p.desc.toLowerCase().includes(keyword) || p.category.toLowerCase().includes(keyword);
        return matchCat && matchSearch;
      });
      renderProducts(filtered);
    }

    function addToCart(productId) {
      const product = products.find(p => p.id === productId);
      if (!product) return;
      const existing = cart.find(i => i.id === productId);
      if (existing) existing.qty += 1;
      else cart.push({ ...product, qty: 1 });
      updateCartUI();
      showToast(`"${product.name}" ditambahkan ke daftar!`);
    }

    function updateQty(productId, delta) {
      const idx = cart.findIndex(i => i.id === productId);
      if (idx === -1) return;
      cart[idx].qty += delta;
      if (cart[idx].qty <= 0) cart.splice(idx, 1);
      updateCartUI();
    }

    function updateCartUI() {
      const badge = document.getElementById("cart-badge");
      const container = document.getElementById("cart-items-container");
      const totalEl = document.getElementById("cart-total");
      const withInstall = document.getElementById("include-install-toggle").checked;

      const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
      const totalPrice = cart.reduce((sum, item) => {
        const unitCost = item.price + (withInstall ? item.installFee : 0);
        return sum + (unitCost * item.qty);
      }, 0);

      badge.textContent = totalQty;
      totalEl.textContent = formatRupiah(totalPrice);

      if (cart.length === 0) {
        container.innerHTML = `<div class="text-center py-12 text-slate-400"><i class="fa-solid fa-basket-shopping text-4xl mb-3 text-slate-300"></i><p class="font-semibold text-slate-600">Daftar belanja masih kosong</p></div>`;
        return;
      }

      container.innerHTML = cart.map(item => {
        const unitTotal = item.price + (withInstall ? item.installFee : 0);
        return `
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
            <div class="flex-1">
              <span class="text-[10px] font-bold uppercase text-orange-600">${item.category}</span>
              <h4 class="font-bold text-sm text-slate-900 leading-snug">${item.name}</h4>
              <p class="text-xs font-semibold text-slate-600 mt-1">
                ${formatRupiah(item.price)} ${withInstall ? `<span class="text-orange-600">(+${formatRupiah(item.installFee)} pasang)</span>` : ''}
              </p>
            </div>
            <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-lg p-1">
              <button onclick="updateQty(${item.id}, -1)" class="w-7 h-7 rounded-md hover:bg-slate-100 text-slate-700 font-bold text-sm">-</button>
              <span class="w-6 text-center text-xs font-bold">${item.qty}</span>
              <button onclick="updateQty(${item.id}, 1)" class="w-7 h-7 rounded-md hover:bg-slate-100 text-slate-700 font-bold text-sm">+</button>
            </div>
          </div>
        `;
      }).join("");
    }

    function checkoutViaWhatsApp() {
      if (cart.length === 0) { showToast("Daftar belanja masih kosong!"); return; }
      const withInstall = document.getElementById("include-install-toggle").checked;
      let message = `Halo Admin *Surabaya Motor Ende*, saya ingin memesan (${withInstall ? 'Sekalian Pasang di Bengkel' : 'Beli Barang Saja'}):\n\n`;
      let total = 0;

      cart.forEach((item, idx) => {
        const unitTotal = item.price + (withInstall ? item.installFee : 0);
        const subtotal = unitTotal * item.qty;
        total += subtotal;
        message += `${idx + 1}. *${item.name}* (${item.qty} ${item.unit})\n   Subtotal: ${formatRupiah(subtotal)}\n`;
      });

      message += `\n*Estimasi Total: ${formatRupiah(total)}*\nMohon konfirmasi ketersediaan stok. Terima kasih!`;
      window.open(`https://wa.me/${ADMIN_WA_NUMBER}?text=${encodeURIComponent(message)}`, "_blank", "noopener,noreferrer");
    }

    function handleBookingSubmit(event) {
      event.preventDefault();
      const name = document.getElementById("book-name").value.trim();
      const wa = document.getElementById("book-wa").value.trim();
      const bike = document.getElementById("book-bike").value.trim();
      const service = document.getElementById("book-service").value;
      const date = document.getElementById("book-date").value;
      const time = document.getElementById("book-time").value;
      const notes = document.getElementById("book-notes").value.trim() || "-";

      const message = 
        `Halo Admin *Surabaya Motor Ende*, saya ingin *Booking Servis Motor*:\n\n` +
        `• *Nama:* ${name}\n` +
        `• *No. WA:* ${wa}\n` +
        `• *Jenis Motor:* ${bike}\n` +
        `• *Layanan:* ${service}\n` +
        `• *Jadwal:* ${date} pukul ${time}\n` +
        `• *Keluhan/Catatan:* ${notes}\n\n` +
        `Mohon konfirmasi antrean bengkel. Terima kasih!`;

      window.open(`https://wa.me/${ADMIN_WA_NUMBER}?text=${encodeURIComponent(message)}`, "_blank", "noopener,noreferrer");
    }

    function toggleCartDrawer() { document.getElementById("cart-drawer").classList.toggle("hidden"); }
    function toggleMobileMenu() { document.getElementById("mobile-menu").classList.toggle("hidden"); }

    let toastTimeout;
    function showToast(msg) {
      const toast = document.getElementById("toast");
      document.getElementById("toast-message").textContent = msg;
      toast.classList.remove("translate-y-10", "opacity-0");
      clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => toast.classList.add("translate-y-10", "opacity-0"), 3000);
    }

    document.addEventListener("DOMContentLoaded", () => {
      renderProducts(products);
      updateCartUI();
      const dateInput = document.getElementById("book-date");
      if (dateInput) {
        const today = new Date().toISOString().split("T")[0];
        dateInput.setAttribute("min", today);
        dateInput.value = today;
      }
    });
  </script>
</body>
</html>