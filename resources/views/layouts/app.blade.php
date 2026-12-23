<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }} | Fishii</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 text-base-content">
    <header class="flex h-14 items-center gap-2 bg-[linear-gradient(90deg,#0B2F3A_0%,#0E5A66_100%)] px-3 text-white shadow-sm sm:gap-3 sm:px-4">
        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-white/10 ring-1 ring-white/15">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                <path d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6Z"></path>
                <path d="M7 10.67C7 8 5.58 5.97 2.73 5.5c-1 1.5-1 5 .23 6.5-1.24 1.5-1.24 5-.23 6.5C5.58 18.03 7 16 7 13.33"></path>
                <circle cx="16.2" cy="10.8" r=".9" fill="currentColor" stroke="none"></circle>
            </svg>
        </span>
        <span class="shrink-0 text-lg font-extrabold tracking-tight">Fishii</span>
        <span class="hidden h-5 w-px bg-white/20 md:block"></span>
        <span class="hidden truncate text-[11px] font-semibold uppercase tracking-[0.22em] text-white/55 md:inline">
            Fish Stocks Management App
        </span>
    </header>
        <div class="drawer lg:drawer-open">
        <input id="my-drawer-4" type="checkbox" class="drawer-toggle inline" />
        <div class="drawer-content">
            <!-- Navbar -->
            <nav class="navbar min-h-14 w-full gap-1 border-b border-base-300 bg-base-100 px-2 sm:gap-2 sm:px-3">
            <label for="my-drawer-4" aria-label="open sidebar" class="btn btn-square btn-ghost shrink-0 drawer-button">
                <!-- Sidebar toggle icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4"><path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"></path><path d="M9 4v16"></path><path d="M14 10l2 2l-2 2"></path></svg>
            </label>
            <div class="min-w-0 truncate px-1 text-sm font-semibold tracking-tight text-base-content sm:px-3 sm:text-base">
                {{ $page_title ?? 'Dashboard' }}
            </div>
            <div class="grow"></div>
            <div class="flex shrink-0 items-center gap-1 pr-1 sm:gap-2">
                <a href="{{ route('pengadaan.viewCreate') }}"
                   class="btn btn-sm btn-primary gap-1 whitespace-nowrap" title="Buat pengadaan baru">
                    <span class="hidden sm:inline">Tambah Pengadaan</span>
                </a>
                <span class="hidden h-5 w-px bg-[#DCE5EA] sm:block"></span>
                <span class="hidden text-sm text-[#475569] md:inline">{{ session('auth_username', '-') }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline btn-error whitespace-nowrap">Log Out</button>
                </form>
            </div>
            </nav>
            <!-- Page content here -->
            <div class="p-3 sm:p-5">
                <main>
                    @yield('content')
                </main>
            </div>
        </div>

        <div class="drawer-side max-lg:top-14 max-lg:h-[calc(100dvh-3.5rem)] is-drawer-close:overflow-visible">
            <label for="my-drawer-4" aria-label="close sidebar" class="drawer-overlay"></label>
            <div class="flex min-h-full flex-col items-start bg-[#0B2F3A] is-drawer-close:w-14 is-drawer-open:w-64">
            <!-- Sidebar content here -->
            <ul class="menu w-full grow text-[#B9D3D8]">
                <!-- List item -->
                <li>
                <a href="{{ url('/dashboard') }}"
                   class="is-drawer-close:tooltip is-drawer-close:tooltip-right {{ request()->is('dashboard') ? 'menu-active' : '' }}"
                   data-tip="Dashboard">
                    <!-- Home icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                    <span class="is-drawer-close:hidden">Dashboard</span>
                </a>
                </li>

                <!-- List item: Master Data (dropdown) -->
                <li>
                <details @if (request()->is('master-data/barang*', 'master-data/satuan*', 'master-data/vendor*', 'master-data/margin*')) open @endif>
                    <summary class="is-drawer-close:tooltip is-drawer-close:tooltip-right" data-tip="Master Data">
                        <!-- Database icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M3 5v14a9 3 0 0 0 18 0V5"></path><path d="M3 12a9 3 0 0 0 18 0"></path></svg>
                        <span class="is-drawer-close:hidden">Master Data</span>
                    </summary>
                    <ul class="is-drawer-close:hidden">
                        <li>
                            <a href="{{ route('barang') }}"
                               class="{{ request()->is('master-data/barang*') ? 'menu-active' : '' }}">
                                Barang
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('satuan') }}"
                               class="{{ request()->is('master-data/satuan*') ? 'menu-active' : '' }}">
                                Satuan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('vendor') }}"
                               class="{{ request()->is('master-data/vendor*') ? 'menu-active' : '' }}">
                                Vendor
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('margin') }}"
                               class="{{ request()->is('master-data/margin*') ? 'menu-active' : '' }}">
                                Margin Penjualan
                            </a>
                        </li>
                    </ul>
                </details>
                </li>

                <!-- List item: Transaksi (dropdown) -->
                <li>
                <details @if (request()->is('transaksi*', 'stok*')) open @endif>
                    <summary class="is-drawer-close:tooltip is-drawer-close:tooltip-right" data-tip="Transaksi">
                        <!-- Cart icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4"><path d="M6 7h12l1.5 12.5a1 1 0 0 1-1 1.15L6 21"></path><path d="M9 7a3 3 0 1 1 6 0"></path><path d="M9 12h6"></path></svg>
                        <span class="is-drawer-close:hidden">Transaksi</span>
                    </summary>
                    <ul class="is-drawer-close:hidden">
                        <li>
                            <a href="{{ route('pengadaan') }}"
                               class="{{ request()->is('transaksi/pengadaan*') ? 'menu-active' : '' }}">
                                Pengadaan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('penerimaan') }}"
                               class="{{ request()->is('transaksi/penerimaan*') ? 'menu-active' : '' }}">
                                Penerimaan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('retur') }}"
                               class="{{ request()->is('transaksi/retur*') ? 'menu-active' : '' }}">
                                Retur
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('penjualan') }}"
                               class="{{ request()->is('transaksi/penjualan*') ? 'menu-active' : '' }}">
                                Penjualan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('stok') }}"
                               class="{{ request()->is('stok*') ? 'menu-active' : '' }}">
                                Stok
                            </a>
                        </li>
                    </ul>
                </details>
                </li>

                <!-- List item: Pelaporan -->
                <li>
                <a href="{{ route('laporan') }}"
                   class="is-drawer-close:tooltip is-drawer-close:tooltip-right {{ request()->is('laporan*') ? 'menu-active' : '' }}"
                   data-tip="Laporan">
                    <!-- Chart icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4"><path d="M3 3v18h18"></path><path d="M7 15l4-5l3 3l5-6"></path></svg>
                    <span class="is-drawer-close:hidden">Laporan</span>
                </a>
                </li>
            </ul>
            </div>
        </div>
        </div>
</body>
</html>
