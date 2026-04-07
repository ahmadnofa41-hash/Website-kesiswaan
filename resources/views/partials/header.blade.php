<header class="fixed w-full top-0 z-50 transition-all duration-300" id="main-header">
    <div class="absolute inset-0 bg-white/80 backdrop-blur-md border-b border-slate-200/50 shadow-sm" id="header-bg"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center gap-3">
                <a href="/" class="flex items-center gap-3 group">
                    <img src="{{ asset('assets/images/logo.jpeg') }}" alt="Logo SMK" class="h-10 w-auto rounded-lg shadow-sm group-hover:scale-105 transition-transform duration-300">
                    <span class="font-bold text-xl tracking-tight text-slate-800 group-hover:text-indigo-600 transition-colors">Kesiswaan<span class="text-indigo-600">NF</span></span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <nav class="hidden md:flex space-x-1 items-center">
                <a href="#top" class="px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Home</a>
                <a href="#statistik" class="px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Statistik</a>
                <a href="#informasi" class="px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Informasi</a>
                <a href="#grafik" class="px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Grafik</a>
                <a href="#contact" class="px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Contact</a>
                
                <div class="ml-4 flex items-center md:ml-6">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all hover:-translate-y-0.5">
                        Login
                    </a>
                </div>
            </nav>

            <!-- Mobile menu button -->
            <div class="flex items-center md:hidden">
                <button type="button" class="inline-flex items-center justify-center rounded-md p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 transition-colors" aria-controls="mobile-menu" aria-expanded="false" id="mobile-menu-button">
                    <span class="sr-only">Open main menu</span>
                    <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" id="icon-menu">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" id="icon-close">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="md:hidden hidden bg-white border-b border-slate-200" id="mobile-menu">
        <div class="space-y-1 px-4 pb-3 pt-2">
            <a href="#top" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-indigo-50 hover:text-indigo-600">Home</a>
            <a href="#statistik" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-indigo-50 hover:text-indigo-600">Statistik</a>
            <a href="#informasi" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-indigo-50 hover:text-indigo-600">Informasi</a>
            <a href="#grafik" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-indigo-50 hover:text-indigo-600">Grafik</a>
            <a href="#contact" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-indigo-50 hover:text-indigo-600">Contact</a>
            <div class="pt-4 pb-2 border-t border-slate-200">
                <a href="{{ route('login') }}" class="block w-full text-center rounded-md bg-indigo-600 px-3 py-3 text-base font-medium text-white hover:bg-indigo-500">Login Dashboard</a>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconMenu = document.getElementById('icon-menu');
        const iconClose = document.getElementById('icon-close');

        mobileMenuButton.addEventListener('click', function() {
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
            
            if (isExpanded) {
                mobileMenu.classList.add('hidden');
                iconMenu.classList.remove('hidden');
                iconClose.classList.add('hidden');
            } else {
                mobileMenu.classList.remove('hidden');
                iconMenu.classList.add('hidden');
                iconClose.classList.remove('hidden');
            }
        });

        // Close mobile menu on link click
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenuButton.setAttribute('aria-expanded', 'false');
                iconMenu.classList.remove('hidden');
                iconClose.classList.add('hidden');
            });
        });
    });
</script>