<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Dashboard Sistem Informasi Kesiswaan" />
    <meta name="author" content="SMK Bakti Nusantara 666" />
    <title>Dashboard | Kesiswaan NF</title>
    
    <!-- Legacy CSS (Keep for backwards compatibility with legacy views) -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Vite Tailwind (Overrides legacy styles to make them modern) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- AlpineJS & FontAwesome -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        /* Hide legacy visual artifacts */
        .sb-nav-fixed .sb-topnav { z-index: 0; display: none; }
        body { font-family: 'Inter', sans-serif !important; }
        /* Clean up bootstrap overrides */
        a { text-decoration: none; }
    </style>
</head>
<body class="h-full antialiased overflow-hidden" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen w-full bg-slate-50">
        <!-- Sidebar Backdrop (Mobile) -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-slate-900/80 backdrop-blur-sm lg:hidden" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-72 flex-col bg-slate-900 transition-transform duration-300 ease-in-out lg:static lg:flex lg:translate-x-0 shadow-xl overflow-y-auto hidden-scrollbar">
            <!-- Sidebar Header -->
            <div class="flex h-20 shrink-0 items-center gap-3 bg-slate-950 px-6 drop-shadow-md">
                <img src="{{ asset('assets/images/logo.jpeg') }}" alt="Logo" class="h-10 w-auto rounded-lg shadow-sm">
                <span class="text-xl font-bold tracking-tight text-white">Kesiswaan<span class="text-indigo-500">NF</span></span>
                <button type="button" @click="sidebarOpen = false" class="ml-auto lg:hidden text-slate-400 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- User Info Mini -->
            <div class="flex items-center gap-x-4 px-6 py-5 border-b border-white/10 bg-slate-900/50">
                <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold shadow-inner">
                    {{ strtoupper(substr(auth()->user()->profileData['nama'] ?? auth()->user()->username, 0, 1)) }}
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-white">{{ auth()->user()->profileData['nama'] ?? auth()->user()->username }}</span>
                    <span class="text-xs text-slate-400 capitalize">{{ auth()->user()->level }}</span>
                </div>
            </div>

            <!-- Navigation Links Wrapper -->
            <nav class="flex-1 px-4 py-6 space-y-1">
                <div class="text-xs font-semibold leading-6 text-slate-400 px-2 uppercase tracking-wider mb-2">Menu Utama</div>
                
                <!-- Here we include the existing logic for sidebar links, but we will redesign the sidebar partials next -->
                @if(auth()->user()->level == 'admin')
                    @include('admin.partials.sidebar')
                @elseif(auth()->user()->level == 'kesiswaan')
                    @include('kesiswaan.partials.sidebar')
                @elseif(auth()->user()->level == 'kepsek')
                    @include('kepsek.partials.sidebar')
                @elseif(auth()->user()->level == 'guru')
                    @include('guru.partials.sidebar')
                @elseif(auth()->user()->level == 'wali_kelas')
                    @include('walas.partials.sidebar')
                @elseif(auth()->user()->level == 'bk')
                    @include('bk.partials.sidebar')
                @elseif(auth()->user()->level == 'siswa')
                    @include('siswa.partials.sidebar')
                @elseif(auth()->user()->level == 'ortu')
                    @include('ortu.partials.sidebar')
                @endif
            </nav>
            
            <div class="p-4 border-t border-white/10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="group flex w-full items-center gap-x-3 rounded-lg p-3 text-sm font-semibold leading-6 text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                        <i class="fas fa-sign-out-alt text-lg text-slate-400 group-hover:text-white"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="flex w-full flex-col overflow-hidden bg-slate-50">
            <!-- Topbar Header -->
            <header class="flex h-20 shrink-0 items-center gap-x-4 border-b border-slate-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <button type="button" class="-m-2.5 p-2.5 text-slate-700 lg:hidden" @click="sidebarOpen = true">
                    <span class="sr-only">Open sidebar</span>
                    <i class="fas fa-bars text-xl"></i>
                </button>

                <!-- Separator -->
                <div class="h-6 w-px bg-slate-200 lg:hidden" aria-hidden="true"></div>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <div class="relative flex flex-1 items-center">
                        <!-- Content Header Title dynamically (optional) -->
                        <h1 class="text-xl font-bold text-slate-800 hidden sm:block">Portal Akademik {{ ucfirst(auth()->user()->level) }}</h1>
                    </div>
                    
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Notification bell -->
                        <div x-data="{ openNotification: false }" class="relative">
                            <button @click="openNotification = !openNotification" @click.away="openNotification = false" type="button" class="-m-2.5 p-2.5 text-slate-400 hover:text-slate-500 transition-colors relative">
                                <span class="sr-only">View notifications</span>
                                <i class="fas fa-bell text-xl"></i>
                                @if(auth()->user()->unreadNotificationCount > 0)
                                    <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 ring-2 ring-white text-[10px] font-bold text-white">{{ auth()->user()->unreadNotificationCount }}</span>
                                @endif
                            </button>
                            <!-- Notification dropdown menu -->
                            <div x-show="openNotification" style="display: none;" class="absolute right-0 z-10 mt-2.5 w-80 origin-top-right rounded-xl bg-white py-2 shadow-lg ring-1 ring-slate-900/5 focus:outline-none" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95">
                                <div class="px-4 py-2 border-b border-slate-100">
                                    <h3 class="text-sm font-semibold text-slate-800">Notifikasi</h3>
                                </div>
                                <div class="max-h-64 overflow-y-auto py-2">
                                    <!-- Link to view all notifications dynamically resolved -->
                                    @php
                                        $notifRoute = '#';
                                        if(auth()->user()->level == 'admin') $notifRoute = route('admin.notifications.index');
                                        elseif(auth()->user()->level == 'kesiswaan') $notifRoute = route('kesiswaan.notifications.index');
                                        elseif(auth()->user()->level == 'kepsek') $notifRoute = route('kepsek.notifications.index');
                                        elseif(auth()->user()->level == 'guru') $notifRoute = route('guru.notifications.index');
                                        elseif(auth()->user()->level == 'wali_kelas') $notifRoute = route('walas.notifications.index');
                                        elseif(auth()->user()->level == 'bk') $notifRoute = route('bk.notifications.index');
                                        elseif(auth()->user()->level == 'ortu') $notifRoute = route('ortu.notifications.index');
                                        elseif(auth()->user()->level == 'siswa') $notifRoute = route('siswa.notifications.index');
                                    @endphp
                                    <a href="{{ $notifRoute }}" class="block px-4 py-3 text-sm text-slate-700 hover:bg-slate-50 border-b border-slate-50 last:border-0 transition-colors">
                                        <div class="font-medium text-indigo-600">Lihat Semua Notifikasi</div>
                                        <div class="text-xs text-slate-500 mt-1">Kelola pemberitahuan anda</div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Separator -->
                        <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-slate-200" aria-hidden="true"></div>

                        <!-- Profile dropdown -->
                        <div x-data="{ openProfile: false }" class="relative">
                            <button type="button" class="-m-1.5 flex items-center p-1.5" @click="openProfile = !openProfile" @click.away="openProfile = false">
                                <span class="sr-only">Open user menu</span>
                                <div class="h-9 w-9 rounded-full bg-slate-100 shadow-sm flex items-center justify-center border border-slate-200">
                                    <i class="fas fa-user text-slate-500"></i>
                                </div>
                                <span class="hidden lg:flex lg:items-center">
                                    <span class="ml-4 text-sm font-semibold leading-6 text-slate-900" aria-hidden="true">{{ auth()->user()->profileData['nama'] ?? auth()->user()->username }}</span>
                                    <i class="fas fa-chevron-down ml-2 text-xs text-slate-400"></i>
                                </span>
                            </button>
                            <div x-show="openProfile" style="display: none;" class="absolute right-0 z-10 mt-2.5 w-48 origin-top-right rounded-xl bg-white py-2 shadow-lg ring-1 ring-slate-900/5 focus:outline-none" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#profileModal" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"><i class="fas fa-user-circle mr-2 text-slate-400"></i> Profil Saya</a>
                                <div class="border-t border-slate-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50"><i class="fas fa-sign-out-alt mr-2"></i> Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content Area -->
            <div class="flex-1 overflow-y-auto bg-slate-50 p-4 sm:p-6 lg:p-8">
                <!-- Wrapper for legacy bootstrap views so they look nicer in tailwind -->
                <div class="legacy-wrapper mx-auto max-w-7xl">
                    @yield('content')
                </div>
                
                <footer class="mt-auto py-6 mt-8 border-t border-slate-200">
                    <p class="text-center text-sm text-slate-500">
                        &copy; {{ date('Y') }} Kesiswaan NF. Hak Cipta Dilindungi.
                    </p>
                </footer>
            </div>
        </main>
        
        <!-- Keep legacy profile modal -->
        @include('partials.profile-modal')
    </div>

    <!-- Legacy JS logic -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    
    <script>
        // Transform standard elements dynamically if they lack tailwind styling locally
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.querySelectorAll('.datatable');
            if (datatablesSimple.length > 0) {
                datatablesSimple.forEach((datatable) => {
                    new simpleDatatables.DataTable(datatable);
                });
            }
        });
    </script>
</body>
</html>
