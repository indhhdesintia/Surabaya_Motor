<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sistem Operasional & Kasir - Surabaya Motor Ende</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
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
            }
          }
        }
      }
    }
  </script>

  <style>
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: #f1f5f9; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    @media print {
      body * { visibility: hidden; }
      #print-area, #print-area * { visibility: visible; }
      #print-area { position: fixed; left: 0; top: 0; width: 100%; background: white !important; color: black !important; padding: 20px; }
      .no-print { display: none !important; }
    }
  </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased selection:bg-orange-500 selection:text-white">

  <div class="min-h-screen flex flex-col lg:flex-row">
    
    <!-- ================= MOBILE HEADER ================= -->
    <header class="lg:hidden bg-brand-dark text-white px-4 py-3.5 flex items-center justify-between sticky top-0 z-30 border-b border-slate-800">
      <div class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center shadow-md">
          <i class="fa-solid fa-gear text-white text-base"></i>
        </div>
        <div>
          <span class="font-display font-extrabold text-base tracking-tight block leading-none">SURABAYA <span class="text-orange-500">MOTOR</span></span>
          <span class="text-[10px] text-slate-400 uppercase tracking-wider">Admin & Kasir Ende</span>
        </div>
      </div>
      <button type="button" onclick="toggleSidebar()" class="p-2.5 rounded-xl bg-slate-800 text-slate-200 hover:text-white">
        <i class="fa-solid fa-bars text-lg"></i>
      </button>
    </header>

    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-30 hidden lg:hidden"></div>

    <!-- ================= SIDEBAR NAVIGATION ================= -->
    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-72 bg-brand-dark text-slate-300 flex flex-col justify-between border-r border-slate-800 transition-transform duration-300 -translate-x-full lg:translate-x-0 shrink-0">
      <div>
        <div class="p-6 border-b border-slate-800/80 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center shadow-lg shadow-orange-500/25">
              <i class="fa-solid fa-gear text-white text-xl"></i>
            </div>
            <div>
              <span class="font-display font-extrabold text-lg text-white tracking-tight block leading-none">SURABAYA <span class="text-orange-500">MOTOR</span></span>
              <span class="text-[11px] text-slate-400 font-medium tracking-wider uppercase mt-1 block">Sistem Operasional</span>
            </div>
          </div>
          <button type="button" onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white">
            <i class="fa-solid fa-xmark text-lg"></i>
          </button>
        </div>

        <nav class="p-4 space-y-1.5">
          <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Menu Utama</p>
          
          <button type="button" onclick="switchTab('dashboard')" id="nav-dashboard" class="nav-item w-full flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-semibold bg-orange-500 text-white shadow-lg shadow-orange-500/20 transition-all">
            <i class="fa-solid fa-chart-pie w-5 text-center"></i>
            <span>Dashboard Ringkasan</span>
          </button>

          <button type="button" onclick="switchTab('inventory')" id="nav-inventory" class="nav-item w-full flex items-center justify-between px-4 py-3.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/80 hover:text-white transition-all">
            <div class="flex items-center gap-3">
              <i class="fa-solid fa-boxes-stacked w-5 text-center text-orange-400"></i>
              <span>Manajemen Inventory</span>
            </div>
            <span id="sidebar-low-stock-badge" class="hidden px-2 py-0.5 text-[11px] font-bold rounded-full bg-red-500 text-white">0</span>
          </button>

          <button type="button" onclick="switchTab('pos')" id="nav-pos" class="nav-item w-full flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/80 hover:text-white transition-all">
            <i class="fa-solid fa-cash-register w-5 text-center text-emerald-400"></i>
            <span>Kasir Toko (POS)</span>
          </button>

          <button type="button" onclick="switchTab('service')" id="nav-service" class="nav-item w-full flex items-center justify-between px-4 py-3.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-slate-800/80 hover:text-white transition-all">
            <div class="flex items-center gap-3">
              <i class="fa-solid fa-screwdriver-wrench w-5 text-center text-blue-400"></i>
              <span>Servis & Work Order</span>
            </div>
            <span id="sidebar-active-service-badge" class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-blue-500/20 text-blue-400">0</span>
          </button>
        </nav>
      </div>

      <!-- Footer Sidebar: Reset Data, Website Profil & Logout -->
      <div class="p-4 border-t border-slate-800/80 space-y-2.5">
        <div class="p-3 rounded-xl bg-slate-900 border border-slate-800 text-[11px] text-slate-400">
          <strong class="text-orange-400 block mb-0.5"><i class="fa-solid fa-code-branch mr-1"></i>2 Cabang Ende</strong>
          Notifikasi stok menipis aktif untuk koordinasi suplai antar cabang.
        </div>
        <button type="button" onclick="confirmResetDemo()" class="w-full py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs transition-colors flex items-center justify-center gap-2">
          <i class="fa-solid fa-rotate-left"></i> Sinkronkan Ulang 18 Item Awal
        </button>
        <a href="{{ route('home') }}" class="w-full py-2.5 px-3 rounded-xl bg-orange-500/10 hover:bg-orange-500/20 text-orange-400 border border-orange-500/30 font-bold text-xs transition-colors flex items-center justify-center gap-2">
          <i class="fa-solid fa-globe"></i> Lihat Website Profil
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 font-bold text-xs transition-colors flex items-center justify-center gap-2">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
          </button>
        </form>
      </div>
    </aside>

    <!-- ================= MAIN CONTENT AREA ================= -->
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8">
      
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
          <h1 id="page-title" class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900">Dashboard Ringkasan</h1>
          <p id="page-subtitle" class="text-sm text-slate-500 mt-0.5">Pantau omzet harian bengkel, transaksi kasir, dan peringatan stok menipis antar cabang.</p>
        </div>
        <div class="flex items-center gap-3 self-start sm:self-auto">
          <div class="px-4 py-2 rounded-xl bg-white border border-slate-200 shadow-sm text-xs font-semibold text-slate-600 flex items-center gap-2">
            <i class="fa-regular fa-calendar text-orange-500"></i>
            <span id="current-date-display">Memuat tanggal...</span>
          </div>
        </div>
      </div>

      <!-- =================================================================== -->
      <!-- TAB 1: DASHBOARD RINGKASAN                                          -->
      <!-- =================================================================== -->
      <section id="tab-dashboard" class="tab-content space-y-6">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
          <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Omzet Hari Ini</span>
              <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <i class="fa-solid fa-wallet text-lg"></i>
              </div>
            </div>
            <p id="kpi-revenue" class="font-display text-2xl font-extrabold text-slate-900 mt-3">Rp 0</p>
            <p class="text-xs text-emerald-600 font-medium mt-1.5"><i class="fa-solid fa-check-circle mr-1"></i>Perhitungan Otomatis Akurat</p>
          </div>

          <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Servis Dalam Antrean</span>
              <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                <i class="fa-solid fa-motorcycle text-lg"></i>
              </div>
            </div>
            <p id="kpi-active-services" class="font-display text-2xl font-extrabold text-slate-900 mt-3">0 Motor</p>
            <p class="text-xs text-slate-500 font-medium mt-1.5">Menunggu & Dikerjakan Mekanik</p>
          </div>

          <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Jenis Barang</span>
              <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center">
                <i class="fa-solid fa-boxes-stacked text-lg"></i>
              </div>
            </div>
            <p id="kpi-total-items" class="font-display text-2xl font-extrabold text-slate-900 mt-3">18 Barang</p>
            <p id="kpi-total-units" class="text-xs text-slate-500 font-medium mt-1.5">0 Total Unit Tersedia</p>
          </div>

          <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Notifikasi Stok Menipis</span>
              <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">
                <i class="fa-solid fa-bell text-lg"></i>
              </div>
            </div>
            <p id="kpi-low-stock" class="font-display text-2xl font-extrabold text-red-600 mt-3">0 Barang</p>
            <p class="text-xs text-slate-500 font-medium mt-1.5">Segera ambil dari cabang lain</p>
          </div>
        </div>

        <!-- Middle Row: Grafik & Peringatan Stok Menipis -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="font-display font-bold text-lg text-slate-900">Ringkasan Omzet 7 Hari Terakhir</h2>
                <p class="text-xs text-slate-500">Rekap transaksi penjualan oli, ban, kampas, dan jasa servis</p>
              </div>
              <span class="px-3 py-1 rounded-lg bg-orange-50 text-orange-600 text-xs font-bold">Real-time</span>
            </div>
            <div id="weekly-chart" class="grid grid-cols-7 gap-2 sm:gap-4 items-end h-52 pt-6 px-2 border-b border-slate-100"></div>
            <div class="flex items-center justify-between text-xs text-slate-400 mt-3">
              <span>*Otomatis bertambah saat transaksi Kasir atau Servis selesai</span>
              <span class="font-semibold text-slate-700">Satuan: Ribu Rupiah</span>
            </div>
          </div>

          <!-- Notifikasi Stok Menipis -->
          <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
              <div>
                <h2 class="font-display font-bold text-lg text-slate-900">Notifikasi Stok Menipis</h2>
                <p class="text-xs text-slate-500">Tanda untuk ambil stok dari cabang ke-2 sebelum habis</p>
              </div>
              <button type="button" onclick="switchTab('inventory')" class="text-xs font-bold text-orange-600 hover:underline">Kelola Stok &rarr;</button>
            </div>
            <div id="dashboard-low-stock-list" class="flex-1 space-y-3 overflow-y-auto max-h-64 pr-1"></div>
          </div>
        </div>

        <!-- Bottom Row: Transaksi Terakhir -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <div>
              <h2 class="font-display font-bold text-lg text-slate-900">Riwayat Transaksi Terbaru</h2>
              <p class="text-xs text-slate-500">Pencatatan otomatis untuk mencegah kesalahan hitung manual</p>
            </div>
            <div class="flex gap-2">
              <button type="button" onclick="switchTab('pos')" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-orange-500 text-white text-xs font-bold transition-colors">+ Transaksi Kasir</button>
              <button type="button" onclick="switchTab('service')" class="px-3.5 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition-colors">+ Servis Baru</button>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                  <th class="py-3 px-4">No. Nota</th>
                  <th class="py-3 px-4">Waktu</th>
                  <th class="py-3 px-4">Jenis Transaksi</th>
                  <th class="py-3 px-4">Pelanggan</th>
                  <th class="py-3 px-4">Total</th>
                  <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody id="dashboard-transactions-table" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- =================================================================== -->
      <!-- TAB 2: MANAJEMEN INVENTORY                                          -->
      <!-- =================================================================== -->
      <section id="tab-inventory" class="tab-content hidden space-y-6">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
          <div class="flex flex-col sm:flex-row gap-3 flex-1">
            <div class="relative flex-1 max-w-md">
              <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
              <input type="text" id="inv-search" oninput="renderInventory()" placeholder="Cari nama oli, ban dalam, kampas, atau SKU..." class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
            </div>

            <select id="inv-cat-filter" onchange="renderInventory()" class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm font-medium text-slate-700">
              <option value="Semua">Semua Kategori</option>
              <option value="Oli">Oli</option>
              <option value="Ban Dalam">Ban Dalam</option>
              <option value="Kampas Belakang">Kampas Belakang</option>
              <option value="Kampas Depan">Kampas Depan</option>
            </select>

            <select id="inv-status-filter" onchange="renderInventory()" class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm font-medium text-slate-700">
              <option value="Semua">Semua Status Stok</option>
              <option value="Aman">Stok Aman</option>
              <option value="Menipis">Stok Menipis</option>
              <option value="Habis">Stok Habis</option>
            </select>
          </div>

          <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="exportInventoryCSV()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-300 transition-colors flex items-center gap-2">
              <i class="fa-solid fa-file-csv text-emerald-600 text-base"></i> Export CSV
            </button>
            <button type="button" onclick="openItemModal()" class="px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs shadow-md shadow-orange-500/20 transition-colors flex items-center gap-2">
              <i class="fa-solid fa-plus"></i> Tambah Barang Baru
            </button>
          </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-slate-900 text-slate-300 text-[11px] font-bold uppercase tracking-wider">
                  <th class="py-3.5 px-4">SKU</th>
                  <th class="py-3.5 px-4">Nama Barang & Kategori</th>
                  <th class="py-3.5 px-4">Harga Barang</th>
                  <th class="py-3.5 px-4">Ongkos Pasang</th>
                  <th class="py-3.5 px-4 text-center">Stok Cabang Ini</th>
                  <th class="py-3.5 px-4">Status</th>
                  <th class="py-3.5 px-4 text-right">Kelola</th>
                </tr>
              </thead>
              <tbody id="inventory-table-body" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- =================================================================== -->
      <!-- TAB 3: KASIR TOKO (POS DENGAN OTOMATIS HITUNG ONGKOS PASANG)        -->
      <!-- =================================================================== -->
      <section id="tab-pos" class="tab-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-7 space-y-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-4">
              <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                  <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                  <input type="text" id="pos-search" oninput="renderPOSProducts()" placeholder="Ketik nama oli, ban dalam, kampas..." class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
                </div>
                <select id="pos-cat-filter" onchange="renderPOSProducts()" class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm font-medium text-slate-700">
                  <option value="Semua">Semua Kategori</option>
                  <option value="Oli">Oli</option>
                  <option value="Ban Dalam">Ban Dalam</option>
                  <option value="Kampas Belakang">Kampas Belakang</option>
                  <option value="Kampas Depan">Kampas Depan</option>
                </select>
              </div>
              <div id="pos-product-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[560px] overflow-y-auto pr-1"></div>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden sticky top-6">
              <div class="p-5 bg-slate-900 text-white flex items-center justify-between">
                <div>
                  <h2 class="font-display font-bold text-base">Kasir Surabaya Motor</h2>
                  <p class="text-[11px] text-slate-400">Otomatis hitung harga barang + ongkos jasa</p>
                </div>
                <button type="button" onclick="clearPOSCart()" class="text-xs text-slate-400 hover:text-red-400 font-semibold">Kosongkan</button>
              </div>

              <div class="p-5 space-y-4">
                <div>
                  <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Jenis Layanan Pelanggan</label>
                  <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 rounded-xl">
                    <button type="button" onclick="setPOSServiceMode(true)" id="btn-mode-install" class="py-2 px-3 rounded-lg text-xs font-bold bg-white text-orange-600 shadow-sm transition-all">
                      <i class="fa-solid fa-wrench mr-1"></i> Beli + Pasang Bengkel
                    </button>
                    <button type="button" onclick="setPOSServiceMode(false)" id="btn-mode-takeaway" class="py-2 px-3 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition-all">
                      <i class="fa-solid fa-bag-shopping mr-1"></i> Beli Barang Saja
                    </button>
                  </div>
                </div>

                <div id="kampas-fee-selector" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200">
                  <label class="block text-[11px] font-bold text-amber-900 mb-1">Ongkos Pasang Kampas Belakang (Tergantung Motor):</label>
                  <select id="kampas-rear-fee" onchange="renderPOSCart()" class="w-full px-3 py-1.5 rounded-lg bg-white border border-amber-300 text-xs font-bold">
                    <option value="10000">Rp 10.000 (Motor Standar)</option>
                    <option value="15000">Rp 15.000 (Motor Tertentu / Bongkar Knalpot)</option>
                  </select>
                </div>

                <div class="grid grid-cols-1 sm:flex-row sm:grid-cols-2 gap-3">
                  <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Nama Pelanggan</label>
                    <input type="text" id="pos-customer-name" placeholder="Pelanggan Umum" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">No. WhatsApp Pelanggan</label>
                    <input type="tel" id="pos-customer-wa" placeholder="0821xxxx" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
                  </div>
                </div>

                <div id="pos-cart-list" class="border-y border-slate-200 py-3 max-h-60 overflow-y-auto space-y-2.5"></div>

                <div class="space-y-2 text-sm">
                  <div class="flex justify-between text-slate-600 text-xs">
                    <span>Subtotal Barang:</span>
                    <span id="pos-subtotal-items" class="font-bold">Rp 0</span>
                  </div>
                  <div class="flex justify-between text-slate-600 text-xs">
                    <span>Total Ongkos Pasang:</span>
                    <span id="pos-subtotal-fee" class="font-bold text-orange-600">Rp 0</span>
                  </div>
                  <div class="flex justify-between items-center text-base pt-1 border-t border-slate-100">
                    <span class="font-bold text-slate-800">Total Bayar:</span>
                    <span id="pos-grand-total" class="font-display font-extrabold text-2xl text-orange-600">Rp 0</span>
                  </div>

                  <div class="pt-2">
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Uang Diterima (Rp)</label>
                    <input type="number" id="pos-cash-input" oninput="calculatePOSChange()" placeholder="Masukkan nominal pembayaran..." class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 font-bold text-slate-900 focus:outline-none focus:border-orange-500">
                  </div>

                  <div class="flex justify-between items-center p-3 rounded-xl bg-slate-100">
                    <span class="text-xs font-bold text-slate-600">Kembalian:</span>
                    <span id="pos-change" class="font-display font-extrabold text-base text-emerald-600">Rp 0</span>
                  </div>
                </div>

                <button type="button" onclick="processPOSTransaction()" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-bold text-sm shadow-lg shadow-orange-500/25 transition-all flex items-center justify-center gap-2">
                  <i class="fa-solid fa-receipt"></i> Selesaikan Transaksi & Cetak Nota
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- =================================================================== -->
      <!-- TAB 4: WORK ORDER SERVIS BENGKEL                                    -->
      <!-- =================================================================== -->
      <section id="tab-service" class="tab-content hidden space-y-6">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex flex-wrap gap-2">
            <button type="button" onclick="setServiceFilter('Semua')" data-srv="Semua" class="srv-filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white">Semua Work Order</button>
            <button type="button" onclick="setServiceFilter('Menunggu')" data-srv="Menunggu" class="srv-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">Menunggu</button>
            <button type="button" onclick="setServiceFilter('Dikerjakan')" data-srv="Dikerjakan" class="srv-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">Sedang Dikerjakan</button>
            <button type="button" onclick="setServiceFilter('Selesai')" data-srv="Selesai" class="srv-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">Selesai Servis</button>
            <button type="button" onclick="setServiceFilter('Diambil')" data-srv="Diambil" class="srv-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">Sudah Diambil</button>
          </div>
          <button type="button" onclick="openServiceModal()" class="px-5 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-xs shadow-md shadow-orange-500/20 flex items-center justify-center gap-2 shrink-0">
            <i class="fa-solid fa-plus"></i> Buat Work Order Servis Baru
          </button>
        </div>

        <div id="service-cards-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5"></div>
      </section>

    </main>
  </div>

  <!-- ===================================================================== -->
  <!-- MODAL 1: TAMBAH / EDIT BARANG INVENTORY                               -->
  <!-- ===================================================================== -->
  <div id="item-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div onclick="closeItemModal()" class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
    <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto">
      <div class="flex items-center justify-between mb-5">
        <h3 id="item-modal-title" class="font-display font-extrabold text-xl text-slate-900">Tambah Barang Baru</h3>
        <button type="button" onclick="closeItemModal()" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form id="item-form" onsubmit="saveInventoryItem(event)" class="space-y-4">
        <input type="hidden" id="item-id">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kode SKU *</label>
            <input type="text" id="item-sku" required placeholder="SM-ITM-019" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Kategori *</label>
            <select id="item-category" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
              <option value="Oli">Oli</option>
              <option value="Ban Dalam">Ban Dalam</option>
              <option value="Kampas Belakang">Kampas Belakang</option>
              <option value="Kampas Depan">Kampas Depan</option>
              <option value="Sparepart Lainnya">Sparepart Lainnya</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Barang *</label>
          <input type="text" id="item-name" required placeholder="Contoh: Yamalube 0,8L / Ban Dalam IRC" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Harga Jual Barang (Rp) *</label>
            <input type="number" id="item-price" required min="0" placeholder="67000" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Ongkos Pasang Default (Rp) *</label>
            <input type="number" id="item-install-fee" required min="0" value="3000" placeholder="3000 atau 10000" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Stok Saat Ini *</label>
            <input type="number" id="item-stock" required min="0" placeholder="20" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Batas Min. Stok *</label>
            <input type="number" id="item-min-stock" required min="1" value="5" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Satuan *</label>
            <input type="text" id="item-unit" required placeholder="Botol / Set / Pcs" value="Botol" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
        </div>

        <div class="pt-3 flex justify-end gap-2.5">
          <button type="button" onclick="closeItemModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm">Batal</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md">Simpan Barang</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- MODAL 2: WORK ORDER SERVIS BENGKEL                                    -->
  <!-- ===================================================================== -->
  <div id="service-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div onclick="closeServiceModal()" class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
    <div class="relative bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 id="service-modal-title" class="font-display font-extrabold text-xl text-slate-900">Work Order Servis Bengkel</h3>
          <p class="text-xs text-slate-500">Pilih mekanik Surabaya Motor, biaya jasa, serta barang yang digunakan</p>
        </div>
        <button type="button" onclick="closeServiceModal()" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form id="service-form" onsubmit="saveServiceOrder(event)" class="space-y-4">
        <input type="hidden" id="srv-id">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Pelanggan *</label>
            <input type="text" id="srv-customer" required placeholder="Contoh: Rian Hidayat" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">No. WhatsApp *</label>
            <input type="tel" id="srv-wa" required placeholder="082144021927" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tipe Motor *</label>
            <input type="text" id="srv-bike" required placeholder="Honda Beat / Yamaha Mio" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Plat Nomor *</label>
            <input type="text" id="srv-plate" required placeholder="EB 4521 A" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm uppercase focus:outline-none focus:border-orange-500">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Mekanik Bertugas *</label>
            <select id="srv-mechanic" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
              <option value="Mas Omas (Kepala Teknik)">Mas Omas (Kepala Teknik)</option>
              <option value="Mas Ali (Mekanik Senior)">Mas Ali (Mekanik Senior)</option>
              <option value="Mas Miki (Mekanik Senior)">Mas Miki (Mekanik Senior)</option>
              <option value="Mas Maher (Mekanik Umum)">Mas Maher (Mekanik Umum)</option>
              <option value="Kak Jo (Mekanik Umum)">Kak Jo (Mekanik Umum)</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="sm:col-span-2">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Keluhan / Jenis Pengerjaan *</label>
            <input type="text" id="srv-complaint" required placeholder="Contoh: Ganti Oli Yamalube + Ganti Ban Dalam + Servis Ringan" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Status *</label>
            <select id="srv-status" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm font-bold text-slate-800 focus:outline-none focus:border-orange-500">
              <option value="Menunggu">Menunggu</option>
              <option value="Dikerjakan">Dikerjakan</option>
              <option value="Selesai">Selesai</option>
              <option value="Diambil">Diambil (Lunas)</option>
            </select>
          </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
          <span class="text-xs font-bold uppercase text-slate-600 block">1. Biaya Jasa Pengerjaan / Ongkos Pasang</span>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" id="srv-service-desc" placeholder="Keterangan Jasa" value="Ongkos Pasang & Jasa Servis" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-sm">
            <input type="number" id="srv-service-fee" oninput="updateServiceModalTotal()" min="0" value="13000" placeholder="Biaya Jasa (Rp)" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-sm font-bold">
          </div>
          <p class="text-[11px] text-slate-500">*Referensi Ongkos: Oli Rp 3.000 | Ban Dalam Rp 10.000 | Kampas Depan Rp 10.000 | Kampas Belakang Rp 10.000 - 15.000</p>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
          <span class="text-xs font-bold uppercase text-slate-600 block">2. Oli / Ban / Kampas Terpakai (Potong Stok Otomatis)</span>
          <div class="flex flex-col sm:flex-row gap-2">
            <select id="srv-part-select" class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-sm"></select>
            <button type="button" onclick="addPartToServiceModal()" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-orange-500 text-white text-xs font-bold transition-colors shrink-0">+ Tambah Barang</button>
          </div>
          <div id="srv-parts-list" class="space-y-2"></div>
        </div>

        <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-900 text-white">
          <span class="text-sm font-semibold">Total Biaya Servis & Barang:</span>
          <span id="srv-modal-total" class="font-display font-extrabold text-xl text-orange-400">Rp 0</span>
        </div>

        <div class="pt-2 flex justify-end gap-2.5">
          <button type="button" onclick="closeServiceModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm">Batal</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm shadow-md">Simpan Work Order</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- MODAL 3: STRUK NOTA DIGITAL                                           -->
  <!-- ===================================================================== -->
  <div id="receipt-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div onclick="closeReceiptModal()" class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm no-print"></div>
    <div class="relative bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 max-h-[92vh] overflow-y-auto">
      <div id="print-area" class="font-mono text-xs text-slate-800 space-y-3">
        <div class="text-center border-b-2 border-dashed border-slate-300 pb-3">
          <h2 class="font-sans font-extrabold text-lg text-slate-900 tracking-tight">SURABAYA MOTOR</h2>
          <p class="text-[11px] text-slate-500">Pusat Servis & Suku Cadang Motor Ende</p>
          <p class="text-[10px] text-slate-400">Jl. Gatot Subroto, Ende Timur | WA: +62 812-4641-5343</p>
        </div>
        <div id="receipt-meta" class="space-y-1 text-[11px] border-b border-dashed border-slate-300 pb-2.5"></div>
        <div id="receipt-items" class="space-y-2 border-b border-dashed border-slate-300 pb-3"></div>
        <div id="receipt-totals" class="space-y-1 text-xs"></div>
        <div class="text-center pt-3 border-t border-dashed border-slate-300 text-[10px] text-slate-500">
          <p class="font-bold text-slate-700">Terima kasih atas kunjungan Anda!</p>
          <p>Melayani setiap hari pukul 08.00 – 18.00 WITA.</p>
        </div>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-200 grid grid-cols-2 gap-2.5 no-print">
        <button type="button" onclick="window.print()" class="py-3 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center justify-center gap-2">
          <i class="fa-solid fa-print"></i> Cetak / Print Nota
        </button>
        <button type="button" id="receipt-wa-btn" class="py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-2">
          <i class="fa-brands fa-whatsapp text-base"></i> Kirim Nota WA
        </button>
      </div>
      <button type="button" onclick="closeReceiptModal()" class="mt-2.5 w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs no-print">Tutup</button>
    </div>
  </div>

  <!-- MODAL KONFIRMASI RESET -->
  <div id="reset-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div onclick="closeResetModal()" class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm"></div>
    <div class="relative bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 text-center">
      <h3 class="font-display font-bold text-lg text-slate-900">Reset ke 18 Barang Awal?</h3>
      <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Data inventory akan disinkronkan ulang ke 18 daftar barang resmi pemilik Surabaya Motor.</p>
      <div class="mt-5 grid grid-cols-2 gap-2.5">
        <button type="button" onclick="closeResetModal()" class="py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">Batal</button>
        <button type="button" onclick="executeResetDemo()" class="py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs">Ya, Reset</button>
      </div>
    </div>
  </div>

  <div id="toast" class="fixed bottom-6 right-6 z-50 transform translate-y-12 opacity-0 pointer-events-none transition-all duration-300 bg-slate-900 text-white px-5 py-3.5 rounded-xl shadow-2xl border border-slate-700 flex items-center gap-3 text-xs font-semibold">
    <i id="toast-icon" class="fa-solid fa-circle-check text-emerald-400 text-base"></i>
    <span id="toast-msg">Berhasil disimpan!</span>
  </div>

  <script>
    const STORAGE_KEYS = {
      INVENTORY: 'sm_ende_inventory_v2',
      SERVICES: 'sm_ende_services_v2',
      TRANSACTIONS: 'sm_ende_transactions_v2'
    };

    const INITIAL_INVENTORY = [
      { id: 1, sku: 'SM-OLI-001', name: 'Yamalube 0,8L', category: 'Oli', price: 67000, installFee: 3000, stock: 24, minStock: 6, unit: 'Botol' },
      { id: 2, sku: 'SM-OLI-002', name: 'Yamalube 1 Liter', category: 'Oli', price: 82000, installFee: 3000, stock: 20, minStock: 5, unit: 'Botol' },
      { id: 3, sku: 'SM-OLI-003', name: 'Yamalube Matic', category: 'Oli', price: 67000, installFee: 3000, stock: 30, minStock: 8, unit: 'Botol' },
      { id: 4, sku: 'SM-OLI-004', name: 'MPX 1 0,8L', category: 'Oli', price: 82000, installFee: 3000, stock: 18, minStock: 5, unit: 'Botol' },
      { id: 5, sku: 'SM-OLI-005', name: 'MPX 1 1 Liter', category: 'Oli', price: 107000, installFee: 3000, stock: 14, minStock: 4, unit: 'Botol' },
      { id: 6, sku: 'SM-OLI-006', name: 'Federal 0,8L', category: 'Oli', price: 67000, installFee: 3000, stock: 22, minStock: 6, unit: 'Botol' },
      { id: 7, sku: 'SM-OLI-007', name: 'Federal 1 Liter', category: 'Oli', price: 80000, installFee: 3000, stock: 15, minStock: 4, unit: 'Botol' },
      { id: 8, sku: 'SM-OLI-008', name: 'Mesran 1L', category: 'Oli', price: 65000, installFee: 3000, stock: 16, minStock: 5, unit: 'Botol' },
      { id: 9, sku: 'SM-OLI-009', name: 'Mesran 0,8L', category: 'Oli', price: 55000, installFee: 3000, stock: 20, minStock: 5, unit: 'Botol' },
      { id: 10, sku: 'SM-OLI-010', name: 'Prima XP', category: 'Oli', price: 65000, installFee: 3000, stock: 4, minStock: 5, unit: 'Botol' },
      { id: 11, sku: 'SM-OLI-011', name: 'Enduro Racing', category: 'Oli', price: 82000, installFee: 3000, stock: 12, minStock: 4, unit: 'Botol' },
      { id: 12, sku: 'SM-BAN-012', name: 'Ban Dalam Aspira', category: 'Ban Dalam', price: 40000, installFee: 10000, stock: 25, minStock: 8, unit: 'Pcs' },
      { id: 13, sku: 'SM-BAN-013', name: 'Ban Dalam IRC', category: 'Ban Dalam', price: 45000, installFee: 10000, stock: 5, minStock: 8, unit: 'Pcs' },
      { id: 14, sku: 'SM-KMP-014', name: 'Kampas Belakang Kinoyama (Yamaha)', category: 'Kampas Belakang', price: 40000, installFee: 10000, stock: 12, minStock: 4, unit: 'Set' },
      { id: 15, sku: 'SM-KMP-015', name: 'Kampas Belakang Original YAMAHA', category: 'Kampas Belakang', price: 50000, installFee: 10000, stock: 3, minStock: 4, unit: 'Set' },
      { id: 16, sku: 'SM-KMP-016', name: 'Kampas Belakang Kinoyama (Honda)', category: 'Kampas Belakang', price: 35000, installFee: 10000, stock: 15, minStock: 4, unit: 'Set' },
      { id: 17, sku: 'SM-KMP-017', name: 'Kampas Belakang Original HONDA', category: 'Kampas Belakang', price: 40000, installFee: 10000, stock: 10, minStock: 4, unit: 'Set' },
      { id: 18, sku: 'SM-KMP-018', name: 'Kampas Depan Kinoyama (Semua Motor)', category: 'Kampas Depan', price: 25000, installFee: 10000, stock: 30, minStock: 10, unit: 'Set' }
    ];

    const INITIAL_SERVICES = [
      {
        id: 'WO-2026-001',
        customer: 'Andi Rahmat',
        wa: '082144021927',
        bike: 'Honda Vario 125',
        plate: 'EB 4521 A',
        mechanic: 'Mas Omas (Kepala Teknik)',
        complaint: 'Ganti Oli MPX 1 0,8L + Ganti Kampas Belakang Original Honda',
        status: 'Dikerjakan',
        serviceDesc: 'Ongkos Oli (3rb) + Ongkos Kampas Belakang (10rb)',
        serviceFee: 13000,
        parts: [
          { itemId: 4, name: 'MPX 1 0,8L', qty: 1, price: 82000 },
          { itemId: 17, name: 'Kampas Belakang Original HONDA', qty: 1, price: 40000 }
        ],
        createdAt: new Date().toISOString()
      },
      {
        id: 'WO-2026-002',
        customer: 'Dimas Pratama',
        wa: '085712345678',
        bike: 'Yamaha Mio M3',
        plate: 'EB 3319 X',
        mechanic: 'Mas Maher (Mekanik Umum)',
        complaint: 'Ganti Oli Yamalube Matic + Ban Dalam IRC',
        status: 'Menunggu',
        serviceDesc: 'Ongkos Oli (3rb) + Ongkos Ban Dalam (10rb)',
        serviceFee: 13000,
        parts: [
          { itemId: 3, name: 'Yamalube Matic', qty: 1, price: 67000 },
          { itemId: 13, name: 'Ban Dalam IRC', qty: 1, price: 45000 }
        ],
        createdAt: new Date().toISOString()
      }
    ];

    const INITIAL_TRANSACTIONS = [
      {
        id: 'TRX-2026-101',
        date: new Date().toISOString(),
        type: 'Beli + Pasang Bengkel',
        customer: 'Budi Santoso',
        wa: '',
        items: [
          { name: 'Enduro Racing (+Ongkos Pasang)', qty: 1, price: 85000, unit: 'Botol' }
        ],
        total: 85000,
        cash: 100000,
        change: 15000
      }
    ];

    let inventory = [];
    let services = [];
    let transactions = [];
    let posCart = [];
    let posWithInstall = true;
    let serviceFilter = 'Semua';
    let modalServiceParts = [];

    function formatRupiah(num) {
      return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num || 0);
    }

    function formatShortTime(isoString) {
      return new Date(isoString).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WITA';
    }

    function normalizeCustomerWa(rawWa) {
      if (!rawWa) return '';
      let digits = String(rawWa).replace(/\D/g, '');
      if (!digits) return '';
      if (digits.startsWith('0')) {
        digits = '62' + digits.slice(1);
      }
      return digits;
    }

    function isToday(isoString) {
      const d = new Date(isoString);
      const today = new Date();
      return d.getDate() === today.getDate() && d.getMonth() === today.getMonth() && d.getFullYear() === today.getFullYear();
    }

    function showToast(msg, isError = false) {
      const toast = document.getElementById('toast');
      document.getElementById('toast-msg').textContent = msg;
      document.getElementById('toast-icon').className = isError ? 'fa-solid fa-circle-exclamation text-red-400 text-base' : 'fa-solid fa-circle-check text-emerald-400 text-base';
      toast.classList.remove('translate-y-12', 'opacity-0');
      setTimeout(() => toast.classList.add('translate-y-12', 'opacity-0'), 3000);
    }

    function safeParse(key, fallback) {
      try {
        const raw = localStorage.getItem(key);
        return raw ? JSON.parse(raw) : JSON.parse(JSON.stringify(fallback));
      } catch (e) {
        return JSON.parse(JSON.stringify(fallback));
      }
    }

    function loadAllData() {
      inventory = safeParse(STORAGE_KEYS.INVENTORY, INITIAL_INVENTORY);
      services = safeParse(STORAGE_KEYS.SERVICES, INITIAL_SERVICES);
      transactions = safeParse(STORAGE_KEYS.TRANSACTIONS, INITIAL_TRANSACTIONS);
      saveData();
    }

    function saveData() {
      try {
        localStorage.setItem(STORAGE_KEYS.INVENTORY, JSON.stringify(inventory));
        localStorage.setItem(STORAGE_KEYS.SERVICES, JSON.stringify(services));
        localStorage.setItem(STORAGE_KEYS.TRANSACTIONS, JSON.stringify(transactions));
      } catch (e) {}
      updateSidebarBadges();
    }

    function confirmResetDemo() { document.getElementById('reset-modal').classList.remove('hidden'); }
    function closeResetModal() { document.getElementById('reset-modal').classList.add('hidden'); }
    function executeResetDemo() {
      inventory = JSON.parse(JSON.stringify(INITIAL_INVENTORY));
      services = JSON.parse(JSON.stringify(INITIAL_SERVICES));
      transactions = JSON.parse(JSON.stringify(INITIAL_TRANSACTIONS));
      posCart = [];
      saveData();
      closeResetModal();
      refreshAllViews();
      showToast('Data berhasil disinkronkan ke 18 item resmi!');
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('-translate-x-full');
      document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }

    function switchTab(tabName) {
      document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
      document.getElementById(`tab-${tabName}`).classList.remove('hidden');
      document.querySelectorAll('.nav-item').forEach(btn => {
        btn.classList.remove('bg-orange-500', 'text-white', 'shadow-lg', 'shadow-orange-500/20');
        btn.classList.add('text-slate-300', 'hover:bg-slate-800/80');
      });
      const activeBtn = document.getElementById(`nav-${tabName}`);
      activeBtn.classList.remove('text-slate-300', 'hover:bg-slate-800/80');
      activeBtn.classList.add('bg-orange-500', 'text-white', 'shadow-lg', 'shadow-orange-500/20');

      const titles = {
        dashboard: ['Dashboard Ringkasan', 'Pantau omzet harian bengkel, transaksi kasir, dan peringatan stok menipis antar cabang.'],
        inventory: ['Manajemen Inventory & Stok', 'Daftar 18 barang resmi Surabaya Motor beserta fitur tambah barang baru.'],
        pos: ['Kasir Toko (POS Surabaya Motor)', 'Otomatis menghitung harga barang + ongkos pasang dan memotong stok gudang.'],
        service: ['Antrean & Nota Servis Bengkel', 'Kelola Work Order servis untuk Mas Omas, Mas Ali, Mas Miki, Mas Maher, dan Kak Jo.']
      };
      document.getElementById('page-title').textContent = titles[tabName][0];
      document.getElementById('page-subtitle').textContent = titles[tabName][1];
      if (window.innerWidth < 1024 && !document.getElementById('sidebar').classList.contains('-translate-x-full')) toggleSidebar();
      refreshAllViews();
    }

    function updateSidebarBadges() {
      const lowStockCount = inventory.filter(i => i.stock <= i.minStock).length;
      const activeSrvCount = services.filter(s => s.status === 'Menunggu' || s.status === 'Dikerjakan').length;
      const lowBadge = document.getElementById('sidebar-low-stock-badge');
      if (lowStockCount > 0) { lowBadge.textContent = lowStockCount; lowBadge.classList.remove('hidden'); }
      else lowBadge.classList.add('hidden');
      document.getElementById('sidebar-active-service-badge').textContent = activeSrvCount;
    }

    function renderDashboard() {
      const todayTrx = transactions.filter(t => isToday(t.date));
      const todayRevenue = todayTrx.reduce((sum, t) => sum + t.total, 0);
      const activeServices = services.filter(s => s.status === 'Menunggu' || s.status === 'Dikerjakan').length;
      const totalUnits = inventory.reduce((sum, i) => sum + i.stock, 0);
      const lowStockItems = inventory.filter(i => i.stock <= i.minStock);

      document.getElementById('kpi-revenue').textContent = formatRupiah(todayRevenue);
      document.getElementById('kpi-active-services').textContent = `${activeServices} Motor`;
      document.getElementById('kpi-total-items').textContent = `${inventory.length} Barang`;
      document.getElementById('kpi-total-units').textContent = `${totalUnits} Total Unit Tersedia`;
      document.getElementById('kpi-low-stock').textContent = `${lowStockItems.length} Barang`;

      const lowStockContainer = document.getElementById('dashboard-low-stock-list');
      if (lowStockItems.length === 0) {
        lowStockContainer.innerHTML = `<div class="text-center py-8 text-slate-400"><i class="fa-solid fa-circle-check text-3xl text-emerald-500 mb-2"></i><p class="text-xs font-semibold text-slate-600">Semua stok aman!</p></div>`;
      } else {
        lowStockContainer.innerHTML = lowStockItems.map(item => `
          <div class="p-3 rounded-xl bg-red-50/80 border border-red-200 flex items-center justify-between gap-3">
            <div>
              <span class="text-[10px] font-bold uppercase text-red-600">${item.sku} • ${item.category}</span>
              <h4 class="font-bold text-xs text-slate-900 mt-0.5">${item.name}</h4>
              <p class="text-[11px] text-slate-500 mt-0.5">Sisa: <strong class="text-red-600">${item.stock} ${item.unit}</strong> (Min: ${item.minStock})</p>
            </div>
            <button type="button" onclick="quickAdjustStock(${item.id}, 5)" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-orange-500 text-white text-[11px] font-bold shrink-0 transition-colors">
              +5 Suplai Cabang
            </button>
          </div>
        `).join('');
      }

      const chartData = [
        { day: 'Rab', val: 850 }, { day: 'Kam', val: 1120 }, { day: 'Jum', val: 950 },
        { day: 'Sab', val: 1450 }, { day: 'Min', val: 750 }, { day: 'Sen', val: 1020 },
        { day: 'Hari Ini', val: Math.round(todayRevenue / 1000) || 100, isToday: true }
      ];
      const maxVal = Math.max(...chartData.map(d => d.val), 1500);
      document.getElementById('weekly-chart').innerHTML = chartData.map(d => {
        const heightPct = Math.max(Math.round((d.val / maxVal) * 100), 12);
        return `
          <div class="flex flex-col items-center h-full justify-end">
            <span class="text-[10px] font-bold text-slate-600 mb-1.5">${d.val}k</span>
            <div class="w-full max-w-[40px] rounded-t-xl ${d.isToday ? 'bg-gradient-to-t from-orange-600 to-orange-400' : 'bg-slate-800'}" style="height: ${heightPct}%"></div>
            <span class="text-[11px] mt-2 font-semibold ${d.isToday ? 'text-orange-600 font-bold' : 'text-slate-500'}">${d.day}</span>
          </div>
        `;
      }).join('');

      const trxTable = document.getElementById('dashboard-transactions-table');
      trxTable.innerHTML = transactions.slice(0, 6).map(trx => `
        <tr class="hover:bg-slate-50/80">
          <td class="py-3.5 px-4 font-mono font-bold text-xs text-slate-900">${trx.id}</td>
          <td class="py-3.5 px-4 text-xs text-slate-500">${formatShortTime(trx.date)}</td>
          <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-orange-100 text-orange-700">${trx.type}</span></td>
          <td class="py-3.5 px-4 font-medium text-slate-800 text-xs">${trx.customer}</td>
          <td class="py-3.5 px-4 font-bold text-slate-900 text-xs">${formatRupiah(trx.total)}</td>
          <td class="py-3.5 px-4 text-right">
            <button type="button" onclick="openTransactionReceipt('${trx.id}')" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold"><i class="fa-solid fa-receipt mr-1"></i> Nota</button>
          </td>
        </tr>
      `).join('');
    }

    function renderInventory() {
      const search = document.getElementById('inv-search').value.toLowerCase().trim();
      const catFilter = document.getElementById('inv-cat-filter').value;
      const statusFilter = document.getElementById('inv-status-filter').value;

      const filtered = inventory.filter(item => {
        const matchSearch = item.name.toLowerCase().includes(search) || item.sku.toLowerCase().includes(search);
        const matchCat = catFilter === 'Semua' || item.category === catFilter;
        let status = item.stock === 0 ? 'Habis' : (item.stock <= item.minStock ? 'Menipis' : 'Aman');
        return matchSearch && matchCat && (statusFilter === 'Semua' || status === statusFilter);
      });

      document.getElementById('inventory-table-body').innerHTML = filtered.map(item => {
        let statusBadge = `<span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 text-[11px] font-bold">Aman</span>`;
        if (item.stock === 0) statusBadge = `<span class="px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-[11px] font-bold">Habis</span>`;
        else if (item.stock <= item.minStock) statusBadge = `<span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-700 text-[11px] font-bold">Menipis</span>`;

        const feeText = item.category === 'Kampas Belakang' ? 'Rp 10.000 - 15.000' : formatRupiah(item.installFee);

        return `
          <tr class="hover:bg-slate-50">
            <td class="py-3.5 px-4 font-mono text-xs font-bold text-slate-600">${item.sku}</td>
            <td class="py-3.5 px-4"><p class="font-bold text-slate-900 text-xs sm:text-sm">${item.name}</p><span class="text-[11px] text-slate-400">${item.category}</span></td>
            <td class="py-3.5 px-4 text-xs font-bold text-slate-900">${formatRupiah(item.price)}</td>
            <td class="py-3.5 px-4 text-xs font-semibold text-orange-600">+ ${feeText}</td>
            <td class="py-3.5 px-4 text-center">
              <div class="inline-flex items-center gap-1.5 bg-slate-100 rounded-lg p-1 border border-slate-200">
                <button type="button" onclick="quickAdjustStock(${item.id}, -1)" class="w-6 h-6 rounded bg-white hover:bg-red-500 hover:text-white text-slate-700 font-bold text-xs">-</button>
                <span class="w-14 text-center font-bold text-xs text-slate-900">${item.stock} <span class="text-[10px] font-normal text-slate-500">${item.unit}</span></span>
                <button type="button" onclick="quickAdjustStock(${item.id}, 1)" class="w-6 h-6 rounded bg-white hover:bg-emerald-500 hover:text-white text-slate-700 font-bold text-xs">+</button>
              </div>
            </td>
            <td class="py-3.5 px-4">${statusBadge}</td>
            <td class="py-3.5 px-4 text-right space-x-1">
              <button type="button" onclick="openItemModal(${item.id})" class="p-2 rounded-lg bg-slate-100 hover:bg-orange-500 text-slate-600 hover:text-white" title="Edit"><i class="fa-solid fa-pen-to-square text-xs"></i></button>
              <button type="button" onclick="deleteInventoryItem(${item.id})" class="p-2 rounded-lg bg-slate-100 hover:bg-red-600 text-slate-600 hover:text-white" title="Hapus"><i class="fa-solid fa-trash text-xs"></i></button>
            </td>
          </tr>
        `;
      }).join('');
    }

    function quickAdjustStock(id, delta) {
      const item = inventory.find(i => i.id === id);
      if (!item || item.stock + delta < 0) return showToast('Stok sudah 0!', true);
      item.stock += delta;
      saveData();
      refreshAllViews();
      showToast(`Stok ${item.name} diperbarui.`);
    }

    function openItemModal(id = null) {
      const form = document.getElementById('item-form');
      form.reset();
      if (id) {
        const item = inventory.find(i => i.id === id);
        document.getElementById('item-modal-title').textContent = 'Edit Data Barang';
        document.getElementById('item-id').value = item.id;
        document.getElementById('item-sku').value = item.sku;
        document.getElementById('item-category').value = item.category;
        document.getElementById('item-name').value = item.name;
        document.getElementById('item-price').value = item.price;
        document.getElementById('item-install-fee').value = item.installFee;
        document.getElementById('item-stock').value = item.stock;
        document.getElementById('item-min-stock').value = item.minStock;
        document.getElementById('item-unit').value = item.unit;
      } else {
        document.getElementById('item-modal-title').textContent = 'Tambah Barang Baru';
        document.getElementById('item-id').value = '';
        document.getElementById('item-sku').value = `SM-ITM-${String(inventory.length + 1).padStart(3, '0')}`;
      }
      document.getElementById('item-modal').classList.remove('hidden');
    }

    function closeItemModal() { document.getElementById('item-modal').classList.add('hidden'); }

    function saveInventoryItem(e) {
      e.preventDefault();
      const idVal = document.getElementById('item-id').value;
      const itemData = {
        sku: document.getElementById('item-sku').value.trim().toUpperCase(),
        category: document.getElementById('item-category').value,
        name: document.getElementById('item-name').value.trim(),
        price: Number(document.getElementById('item-price').value),
        installFee: Number(document.getElementById('item-install-fee').value),
        stock: Number(document.getElementById('item-stock').value),
        minStock: Number(document.getElementById('item-min-stock').value),
        unit: document.getElementById('item-unit').value.trim()
      };

      if (idVal) {
        const idx = inventory.findIndex(i => i.id === Number(idVal));
        inventory[idx] = { ...inventory[idx], ...itemData };
        showToast('Barang berhasil diperbarui!');
      } else {
        const newId = inventory.length > 0 ? Math.max(...inventory.map(i => i.id)) + 1 : 1;
        inventory.push({ id: newId, ...itemData });
        showToast('Barang baru berhasil ditambahkan!');
      }
      saveData();
      closeItemModal();
      refreshAllViews();
    }

    function deleteInventoryItem(id) {
      inventory = inventory.filter(i => i.id !== id);
      saveData();
      refreshAllViews();
      showToast('Barang dihapus.');
    }

    function exportInventoryCSV() {
      const headers = ['SKU', 'Nama Barang', 'Kategori', 'Harga Barang', 'Ongkos Pasang', 'Stok', 'Satuan'];
      const rows = inventory.map(i => [i.sku, `"${i.name}"`, i.category, i.price, i.installFee, i.stock, i.unit]);
      const csv = 'data:text/csv;charset=utf-8,' + [headers.join(','), ...rows.map(r => r.join(','))].join('\n');
      const link = document.createElement('a');
      link.setAttribute('href', encodeURI(csv));
      link.setAttribute('download', `Inventory_Surabaya_Motor_${new Date().toISOString().slice(0, 10)}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }

    function setPOSServiceMode(withInstall) {
      posWithInstall = withInstall;
      document.getElementById('btn-mode-install').className = withInstall ? 'py-2 px-3 rounded-lg text-xs font-bold bg-white text-orange-600 shadow-sm' : 'py-2 px-3 rounded-lg text-xs font-semibold text-slate-600';
      document.getElementById('btn-mode-takeaway').className = !withInstall ? 'py-2 px-3 rounded-lg text-xs font-bold bg-white text-slate-900 shadow-sm' : 'py-2 px-3 rounded-lg text-xs font-semibold text-slate-600';
      renderPOSProducts();
      renderPOSCart();
    }

    function renderPOSProducts() {
      const keyword = document.getElementById('pos-search').value.toLowerCase().trim();
      const cat = document.getElementById('pos-cat-filter').value;
      const filtered = inventory.filter(i => (i.name.toLowerCase().includes(keyword) || i.sku.toLowerCase().includes(keyword)) && (cat === 'Semua' || i.category === cat));

      document.getElementById('pos-product-grid').innerHTML = filtered.map(item => {
        const outOfStock = item.stock <= 0;
        const feeInfo = posWithInstall ? `+ Ongkos ${formatRupiah(item.installFee)}` : 'Harga Barang Saja';
        return `
          <div onclick="${outOfStock ? '' : `addToPOSCart(${item.id})`}" class="p-3.5 rounded-xl border transition-all flex flex-col justify-between ${outOfStock ? 'bg-slate-100 opacity-60 cursor-not-allowed' : 'bg-white border-slate-200 hover:border-orange-500 hover:shadow-md cursor-pointer'}">
            <div>
              <div class="flex justify-between text-[10px] font-bold mb-1">
                <span class="text-slate-400 font-mono">${item.sku}</span>
                <span class="${item.stock <= item.minStock ? 'text-red-600' : 'text-emerald-600'}">Stok: ${item.stock}</span>
              </div>
              <h4 class="font-bold text-xs text-slate-900">${item.name}</h4>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
              <div>
                <span class="font-display font-extrabold text-sm text-slate-900">${formatRupiah(item.price)}</span>
                <span class="text-[10px] text-orange-600 font-semibold block">${feeInfo}</span>
              </div>
              <span class="w-7 h-7 rounded-lg bg-orange-500 text-white flex items-center justify-center text-xs"><i class="fa-solid fa-plus"></i></span>
            </div>
          </div>
        `;
      }).join('');
    }

    function addToPOSCart(itemId) {
      const item = inventory.find(i => i.id === itemId);
      if (!item || item.stock <= 0) return;
      const existing = posCart.find(c => c.id === itemId);
      if (existing) {
        if (existing.qty + 1 > item.stock) return showToast(`Stok tersisa ${item.stock}!`, true);
        existing.qty += 1;
      } else {
        posCart.push({ id: item.id, qty: 1 });
      }
      renderPOSCart();
    }

    function updatePOSCartQty(itemId, delta) {
      const idx = posCart.findIndex(c => c.id === itemId);
      if (idx === -1) return;
      const invItem = inventory.find(i => i.id === itemId);
      if (posCart[idx].qty + delta <= 0) posCart.splice(idx, 1);
      else if (posCart[idx].qty + delta > invItem.stock) return showToast('Melebihi stok!', true);
      else posCart[idx].qty += delta;
      renderPOSCart();
    }

    function clearPOSCart() {
      posCart = [];
      document.getElementById('pos-cash-input').value = '';
      renderPOSCart();
    }

    function getItemInstallFee(item) {
      if (!posWithInstall) return 0;
      if (item.category === 'Kampas Belakang') {
        return Number(document.getElementById('kampas-rear-fee').value) || 10000;
      }
      return item.installFee;
    }

    function renderPOSCart() {
      const listEl = document.getElementById('pos-cart-list');
      const hasRearKampas = posCart.some(c => {
        const it = inventory.find(i => i.id === c.id);
        return it && it.category === 'Kampas Belakang';
      });
      const selector = document.getElementById('kampas-fee-selector');
      if (posWithInstall && hasRearKampas) selector.classList.remove('hidden');
      else selector.classList.add('hidden');

      if (posCart.length === 0) {
        listEl.innerHTML = `<p class="text-center py-8 text-xs text-slate-400">Klik barang di kiri untuk memulai transaksi.</p>`;
        document.getElementById('pos-subtotal-items').textContent = 'Rp 0';
        document.getElementById('pos-subtotal-fee').textContent = 'Rp 0';
        document.getElementById('pos-grand-total').textContent = 'Rp 0';
        calculatePOSChange();
        return;
      }

      let subItems = 0;
      let subFees = 0;

      listEl.innerHTML = posCart.map(c => {
        const item = inventory.find(i => i.id === c.id);
        const fee = getItemInstallFee(item);
        subItems += item.price * c.qty;
        subFees += fee * c.qty;

        return `
          <div class="flex items-center justify-between gap-2 bg-slate-50 p-2.5 rounded-xl border border-slate-200">
            <div class="flex-1 min-w-0">
              <p class="font-bold text-xs text-slate-900 truncate">${item.name}</p>
              <p class="text-[11px] text-slate-500">
                ${formatRupiah(item.price)} x ${c.qty} ${posWithInstall ? `<span class="text-orange-600">(+${formatRupiah(fee * c.qty)} ongkos)</span>` : ''}
              </p>
            </div>
            <div class="flex items-center gap-1.5">
              <button type="button" onclick="updatePOSCartQty(${item.id}, -1)" class="w-6 h-6 rounded bg-white border text-xs font-bold">-</button>
              <span class="w-5 text-center text-xs font-bold">${c.qty}</span>
              <button type="button" onclick="updatePOSCartQty(${item.id}, 1)" class="w-6 h-6 rounded bg-white border text-xs font-bold">+</button>
            </div>
          </div>
        `;
      }).join('');

      document.getElementById('pos-subtotal-items').textContent = formatRupiah(subItems);
      document.getElementById('pos-subtotal-fee').textContent = formatRupiah(subFees);
      document.getElementById('pos-grand-total').textContent = formatRupiah(subItems + subFees);
      calculatePOSChange();
    }

    function getPOSGrandTotal() {
      return posCart.reduce((sum, c) => {
        const item = inventory.find(i => i.id === c.id);
        return sum + ((item.price + getItemInstallFee(item)) * c.qty);
      }, 0);
    }

    function calculatePOSChange() {
      const total = getPOSGrandTotal();
      const cash = Number(document.getElementById('pos-cash-input').value) || 0;
      const change = cash - total;
      const el = document.getElementById('pos-change');
      if (cash === 0) { el.textContent = 'Rp 0'; el.className = 'font-display font-extrabold text-base text-slate-500'; }
      else if (change < 0) { el.textContent = `Kurang ${formatRupiah(Math.abs(change))}`; el.className = 'font-display font-extrabold text-base text-red-600'; }
      else { el.textContent = formatRupiah(change); el.className = 'font-display font-extrabold text-base text-emerald-600'; }
    }

    function processPOSTransaction() {
      if (posCart.length === 0) return showToast('Keranjang kosong!', true);
      const total = getPOSGrandTotal();
      const cashInput = Number(document.getElementById('pos-cash-input').value);
      const cash = cashInput > 0 ? cashInput : total;
      if (cash < total) return showToast('Uang pembayaran kurang!', true);

      const customerName = document.getElementById('pos-customer-name').value.trim() || 'Pelanggan Umum';
      const customerWa = document.getElementById('pos-customer-wa').value.trim();

      const trxItems = [];
      posCart.forEach(c => {
        const invItem = inventory.find(i => i.id === c.id);
        invItem.stock = Math.max(0, invItem.stock - c.qty);
        const fee = getItemInstallFee(invItem);
        trxItems.push({
          name: posWithInstall ? `${invItem.name} (+Ongkos Pasang)` : invItem.name,
          qty: c.qty,
          price: invItem.price + fee,
          unit: invItem.unit
        });
      });

      const trxId = `TRX-${new Date().getFullYear()}-${String(transactions.length + 101)}`;
      transactions.unshift({
        id: trxId,
        date: new Date().toISOString(),
        type: posWithInstall ? 'Beli + Pasang Bengkel' : 'Penjualan Barang',
        customer: customerName,
        wa: customerWa,
        items: trxItems,
        total,
        cash,
        change: cash - total
      });

      saveData();
      clearPOSCart();
      document.getElementById('pos-customer-name').value = '';
      document.getElementById('pos-customer-wa').value = '';
      refreshAllViews();
      showToast('Transaksi sukses! Stok terpotong otomatis.');
      openTransactionReceipt(trxId);
    }

    function setServiceFilter(status) {
      serviceFilter = status;
      document.querySelectorAll('.srv-filter-btn').forEach(btn => {
        btn.className = btn.dataset.srv === status ? 'srv-filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white' : 'srv-filter-btn px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700';
      });
      renderServices();
    }

    function renderServices() {
      const grid = document.getElementById('service-cards-grid');
      const filtered = services.filter(s => serviceFilter === 'Semua' || s.status === serviceFilter);
      const statusStyles = {
        'Menunggu': 'bg-amber-100 text-amber-800',
        'Dikerjakan': 'bg-blue-100 text-blue-800',
        'Selesai': 'bg-emerald-100 text-emerald-800',
        'Diambil': 'bg-slate-200 text-slate-700'
      };

      grid.innerHTML = filtered.map(srv => {
        const partsTotal = srv.parts.reduce((sum, p) => sum + (p.price * p.qty), 0);
        const grandTotal = srv.serviceFee + partsTotal;

        return `
          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between">
            <div>
              <div class="flex justify-between pb-3 border-b border-slate-100">
                <span class="font-mono font-bold text-xs text-slate-500">${srv.id}</span>
                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold ${statusStyles[srv.status]}">${srv.status}</span>
              </div>
              <div class="mt-3">
                <div class="flex justify-between items-center">
                  <h3 class="font-display font-bold text-base text-slate-900">${srv.bike}</h3>
                  <span class="px-2 py-0.5 rounded bg-slate-900 text-white font-mono text-xs font-bold">${srv.plate}</span>
                </div>
                <p class="text-xs text-slate-600 font-medium mt-1"><i class="fa-solid fa-user text-orange-500 mr-1.5"></i>${srv.customer}</p>
                <p class="text-xs text-slate-500 mt-0.5"><i class="fa-solid fa-wrench text-slate-400 mr-1.5"></i>${srv.mechanic}</p>
              </div>
              <div class="mt-3 p-3 rounded-xl bg-slate-50 text-xs">
                <p class="text-slate-700 font-medium">${srv.complaint}</p>
              </div>
              <div class="mt-3 space-y-1 text-xs">
                <div class="flex justify-between text-slate-500"><span>Ongkos / Jasa:</span><span>${formatRupiah(srv.serviceFee)}</span></div>
                <div class="flex justify-between text-slate-500"><span>Barang (${srv.parts.length} item):</span><span>${formatRupiah(partsTotal)}</span></div>
                <div class="flex justify-between font-bold text-slate-900 pt-1.5 border-t text-sm"><span>Total:</span><span class="text-orange-600">${formatRupiah(grandTotal)}</span></div>
              </div>
            </div>

            <div class="mt-4 pt-3 border-t space-y-2">
              <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="openServiceModal('${srv.id}')" class="py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs">Edit / Tambah Part</button>
                <button type="button" onclick="openServiceReceipt('${srv.id}')" class="py-2 rounded-xl bg-slate-900 hover:bg-orange-500 text-white font-bold text-xs">Nota / WA</button>
              </div>
              ${srv.status !== 'Diambil' ? `<button type="button" onclick="completeAndPayService('${srv.id}')" class="w-full py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 font-bold text-xs">Selesai & Masuk Omzet</button>` : ''}
            </div>
          </div>
        `;
      }).join('');
    }

    function openServiceModal(srvId = null) {
      document.getElementById('service-form').reset();
      document.getElementById('srv-part-select').innerHTML = inventory.map(i => `<option value="${i.id}">${i.name} - ${formatRupiah(i.price)} (Stok: ${i.stock})</option>`).join('');

      if (srvId) {
        const srv = services.find(s => s.id === srvId);
        document.getElementById('service-modal-title').textContent = `Edit Work Order (${srv.id})`;
        document.getElementById('srv-id').value = srv.id;
        document.getElementById('srv-customer').value = srv.customer;
        document.getElementById('srv-wa').value = srv.wa;
        document.getElementById('srv-bike').value = srv.bike;
        document.getElementById('srv-plate').value = srv.plate;
        document.getElementById('srv-mechanic').value = srv.mechanic;
        document.getElementById('srv-complaint').value = srv.complaint;
        document.getElementById('srv-status').value = srv.status;
        document.getElementById('srv-service-desc').value = srv.serviceDesc;
        document.getElementById('srv-service-fee').value = srv.serviceFee;
        modalServiceParts = JSON.parse(JSON.stringify(srv.parts));
      } else {
        document.getElementById('service-modal-title').textContent = 'Buat Work Order Servis Baru';
        document.getElementById('srv-id').value = '';
        modalServiceParts = [];
      }
      renderModalServiceParts();
      document.getElementById('service-modal').classList.remove('hidden');
    }

    function closeServiceModal() { document.getElementById('service-modal').classList.add('hidden'); }

    function addPartToServiceModal() {
      const partId = Number(document.getElementById('srv-part-select').value);
      const invItem = inventory.find(i => i.id === partId);
      if (!invItem || invItem.stock <= 0) return showToast('Stok habis!', true);
      const existing = modalServiceParts.find(p => p.itemId === partId);
      if (existing) existing.qty += 1;
      else modalServiceParts.push({ itemId: invItem.id, name: invItem.name, qty: 1, price: invItem.price });
      renderModalServiceParts();
    }

    function removePartFromServiceModal(idx) {
      modalServiceParts.splice(idx, 1);
      renderModalServiceParts();
    }

    function renderModalServiceParts() {
      const container = document.getElementById('srv-parts-list');
      container.innerHTML = modalServiceParts.length === 0
        ? `<p class="text-[11px] text-slate-400 italic">Belum ada barang tambahan.</p>`
        : modalServiceParts.map((p, idx) => `
          <div class="flex justify-between bg-white px-3 py-2 rounded-xl border text-xs">
            <span><strong>${p.qty}x</strong> ${p.name} (${formatRupiah(p.price * p.qty)})</span>
            <button type="button" onclick="removePartFromServiceModal(${idx})" class="text-red-500 font-bold">Hapus</button>
          </div>
        `).join('');
      updateServiceModalTotal();
    }

    function updateServiceModalTotal() {
      const fee = Number(document.getElementById('srv-service-fee').value) || 0;
      const partsSum = modalServiceParts.reduce((sum, p) => sum + (p.price * p.qty), 0);
      document.getElementById('srv-modal-total').textContent = formatRupiah(fee + partsSum);
    }

    function saveServiceOrder(e) {
      e.preventDefault();
      const existingId = document.getElementById('srv-id').value;
      const srvData = {
        customer: document.getElementById('srv-customer').value.trim(),
        wa: document.getElementById('srv-wa').value.trim(),
        bike: document.getElementById('srv-bike').value.trim(),
        plate: document.getElementById('srv-plate').value.trim().toUpperCase(),
        mechanic: document.getElementById('srv-mechanic').value,
        complaint: document.getElementById('srv-complaint').value.trim(),
        status: document.getElementById('srv-status').value,
        serviceDesc: document.getElementById('srv-service-desc').value.trim(),
        serviceFee: Number(document.getElementById('srv-service-fee').value) || 0,
        parts: modalServiceParts
      };

      if (existingId) {
        const idx = services.findIndex(s => s.id === existingId);
        services[idx] = { ...services[idx], ...srvData };
      } else {
        srvData.parts.forEach(p => {
          const inv = inventory.find(i => i.id === p.itemId);
          if (inv) inv.stock = Math.max(0, inv.stock - p.qty);
        });
        const newId = `WO-${new Date().getFullYear()}-${String(services.length + 1).padStart(3, '0')}`;
        services.unshift({ id: newId, ...srvData, createdAt: new Date().toISOString() });
      }
      saveData();
      closeServiceModal();
      refreshAllViews();
      showToast('Work Order disimpan!');
    }

    function completeAndPayService(srvId) {
      const srv = services.find(s => s.id === srvId);
      srv.status = 'Diambil';
      const partsTotal = srv.parts.reduce((sum, p) => sum + (p.price * p.qty), 0);
      const total = srv.serviceFee + partsTotal;

      transactions.unshift({
        id: `TRX-${srv.id}`,
        date: new Date().toISOString(),
        type: 'Servis Bengkel',
        customer: `${srv.customer} (${srv.plate})`,
        wa: srv.wa,
        items: [{ name: srv.serviceDesc, qty: 1, price: srv.serviceFee, unit: 'Jasa' }, ...srv.parts.map(p => ({ name: p.name, qty: p.qty, price: p.price, unit: 'Pcs' }))],
        total, cash: total, change: 0
      });

      saveData();
      refreshAllViews();
      showToast('Servis selesai & masuk laporan omzet!');
      openServiceReceipt(srvId);
    }

    function openTransactionReceipt(trxId) {
      const trx = transactions.find(t => t.id === trxId);
      if (!trx) return;

      const dateStr = `${new Date(trx.date).toLocaleDateString('id-ID')} ${formatShortTime(trx.date)}`;

      document.getElementById('receipt-meta').innerHTML = `
        <div class="flex justify-between"><span>No. Nota:</span><span class="font-bold">${trx.id}</span></div>
        <div class="flex justify-between"><span>Tanggal:</span><span>${dateStr}</span></div>
        <div class="flex justify-between"><span>Pelanggan:</span><span>${trx.customer}</span></div>
        <div class="flex justify-between"><span>No. WA:</span><span>${trx.wa || '-'}</span></div>
      `;
      document.getElementById('receipt-items').innerHTML = trx.items.map(i => `
        <div><div class="font-bold">${i.name}</div><div class="flex justify-between"><span>${i.qty} x ${formatRupiah(i.price)}</span><span>${formatRupiah(i.qty * i.price)}</span></div></div>
      `).join('');
      document.getElementById('receipt-totals').innerHTML = `
        <div class="flex justify-between font-bold text-sm"><span>TOTAL BAYAR</span><span>${formatRupiah(trx.total)}</span></div>
        <div class="flex justify-between"><span>Tunai</span><span>${formatRupiah(trx.cash)}</span></div>
        <div class="flex justify-between"><span>Kembalian</span><span>${formatRupiah(trx.change)}</span></div>
      `;
      document.getElementById('receipt-wa-btn').onclick = () => {
        const customerWa = normalizeCustomerWa(trx.wa);
        if (!customerWa) {
          showToast('Nomor WhatsApp pelanggan belum terisi!', true);
          return;
        }

        const itemLines = trx.items.map((i, idx) =>
          `${idx + 1}. *${i.name}* (${i.qty} x ${formatRupiah(i.price)}) = *${formatRupiah(i.qty * i.price)}*`
        ).join('\n');

        const msg =
          `*BUKTI NOTA TRANSAKSI - SURABAYA MOTOR*\n` +
          `Jl. Gatot Subroto, Ende Timur\n` +
          `--------------------------------\n` +
          `No. Nota  : *${trx.id}*\n` +
          `Tanggal   : ${dateStr}\n` +
          `Pelanggan : ${trx.customer}\n` +
          `No. WA    : ${trx.wa}\n` +
          `--------------------------------\n` +
          `${itemLines}\n` +
          `--------------------------------\n` +
          `*TOTAL BAYAR : ${formatRupiah(trx.total)}*\n` +
          `Tunai       : ${formatRupiah(trx.cash)}\n` +
          `Kembalian   : ${formatRupiah(trx.change)}\n` +
          `--------------------------------\n` +
          `Terima kasih atas kunjungan Anda!`;

        window.open(`https://wa.me/${customerWa}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener,noreferrer');
      };
      document.getElementById('receipt-modal').classList.remove('hidden');
    }

    function openServiceReceipt(srvId) {
      const srv = services.find(s => s.id === srvId);
      if (!srv) return;

      const total = srv.serviceFee + srv.parts.reduce((sum, p) => sum + (p.price * p.qty), 0);
      document.getElementById('receipt-meta').innerHTML = `
        <div class="flex justify-between"><span>Work Order:</span><span class="font-bold">${srv.id}</span></div>
        <div class="flex justify-between"><span>Pelanggan:</span><span>${srv.customer} (${srv.plate})</span></div>
        <div class="flex justify-between"><span>Mekanik:</span><span>${srv.mechanic}</span></div>
        <div class="flex justify-between"><span>No. WA:</span><span>${srv.wa || '-'}</span></div>
      `;
      document.getElementById('receipt-items').innerHTML = `
        <div><div class="font-bold">${srv.serviceDesc}</div><div class="flex justify-between"><span>1 Jasa</span><span>${formatRupiah(srv.serviceFee)}</span></div></div>
        ` + srv.parts.map(p => `<div><div class="font-bold">${p.name}</div><div class="flex justify-between"><span>${p.qty}x</span><span>${formatRupiah(p.qty * p.price)}</span></div></div>`).join('');
      document.getElementById('receipt-totals').innerHTML = `
        <div class="flex justify-between font-bold text-sm"><span>TOTAL TAGIHAN</span><span>${formatRupiah(total)}</span></div>
        <div class="flex justify-between"><span>Tunai</span><span>${formatRupiah(total)}</span></div>
        <div class="flex justify-between"><span>Kembalian</span><span>${formatRupiah(0)}</span></div>
      `;
      document.getElementById('receipt-wa-btn').onclick = () => {
        const customerWa = normalizeCustomerWa(srv.wa);
        if (!customerWa) {
          showToast('Nomor WhatsApp pelanggan belum terisi!', true);
          return;
        }

        const partLines = srv.parts.map((p, idx) =>
          `${idx + 2}. *${p.name}* (${p.qty} x ${formatRupiah(p.price)}) = *${formatRupiah(p.qty * p.price)}*`
        ).join('\n');

        const msg =
          `*BUKTI NOTA SERVIS - SURABAYA MOTOR*\n` +
          `Jl. Gatot Subroto, Ende Timur\n` +
          `--------------------------------\n` +
          `Work Order : *${srv.id}*\n` +
          `Pelanggan  : ${srv.customer} (${srv.plate})\n` +
          `Motor      : ${srv.bike}\n` +
          `Mekanik    : ${srv.mechanic}\n` +
          `--------------------------------\n` +
          `1. *${srv.serviceDesc}* = *${formatRupiah(srv.serviceFee)}*` +
          (partLines ? `\n${partLines}` : '') +
          `\n--------------------------------\n` +
          `*TOTAL TAGIHAN : ${formatRupiah(total)}*\n` +
          `Terima kasih atas kunjungan Anda!`;

        window.open(`https://wa.me/${customerWa}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener,noreferrer');
      };
      document.getElementById('receipt-modal').classList.remove('hidden');
    }

    function closeReceiptModal() { document.getElementById('receipt-modal').classList.add('hidden'); }

    function refreshAllViews() {
      renderDashboard();
      renderInventory();
      renderPOSProducts();
      renderPOSCart();
      renderServices();
      updateSidebarBadges();
    }

    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('current-date-display').textContent = new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
      loadAllData();
      refreshAllViews();
    });
  </script>
</body>
</html>