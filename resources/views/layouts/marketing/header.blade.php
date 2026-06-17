<header class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
        x-data="{ scrolled: false, mobileOpen: false }"
        x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
        :class="scrolled ? 'bg-neutral-950/90 backdrop-blur-2xl border-b border-white/5 shadow-lg shadow-black/20' : 'bg-transparent'">
    <nav class="container-max px-4 sm:px-6 lg:px-8" aria-label="Main navigation">
        <div class="flex items-center justify-between h-20">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group" aria-label="MA-Fitness Gym Home">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-brand-red to-brand-red-dark flex items-center justify-center shadow-lg shadow-brand-red/25 group-hover:scale-110 transition-transform duration-300">
                    <span class="text-white font-black text-lg">M</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-lg leading-tight text-white">MA-Fitness</span>
                    <span class="text-xs leading-tight text-white/40">Gym</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('home') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">Home</a>
                <a href="{{ route('services') }}" class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('services') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">Services</a>
                <a href="{{ route('classes') }}" class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('classes') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">Classes</a>
                <a href="{{ route('how-it-works') }}" class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('how-it-works') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">How It Works</a>
                <a href="{{ route('pricing') }}" class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 {{ request()->routeIs('pricing') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">Pricing</a>
            </div>

            <div class="hidden lg:flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary text-sm !px-6 !py-2.5">
                        <span class="relative z-10">Dashboard</span>
                        <span class="shine"></span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg font-medium text-sm text-white/60 hover:text-white transition-colors duration-300">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm !px-6 !py-2.5">
                        <span class="relative z-10">Get Started</span>
                        <span class="shine"></span>
                    </a>
                @endauth
            </div>

            <button @click="mobileOpen = !mobileOpen"
                    class="lg:hidden p-2.5 rounded-lg transition-all duration-300 hover:bg-white/10"
                    :class="mobileOpen ? 'bg-white/10' : ''"
                    aria-label="Toggle navigation menu" :aria-expanded="mobileOpen">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile overlay backdrop --}}
        <div x-show="mobileOpen"
             x-transition:enter="transition-all duration-300 ease-out"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-all duration-200 ease-in"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/60 z-40 lg:hidden">
        </div>

        {{-- Mobile slide-in menu --}}
        <div x-show="mobileOpen"
             x-transition:enter="transition-all duration-400 ease-out"
             x-transition:enter-start="opacity-0 translate-x-full"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition-all duration-300 ease-in"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-full"
             class="fixed top-0 right-0 bottom-0 w-80 z-50 lg:hidden"
             style="background: #0a0a0a; border-left: 1px solid rgba(255, 255, 255, 0.06);">
            <div class="flex flex-col h-full p-8">
                <div class="flex items-center justify-between mb-10">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-brand-red to-brand-red-dark flex items-center justify-center shadow-lg shadow-brand-red/25">
                            <span class="text-white font-black">M</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-base leading-tight text-white">MA-Fitness</span>
                            <span class="text-[10px] leading-tight text-white/40">Gym</span>
                        </div>
                    </a>
                    <button @click="mobileOpen = false" class="p-2 rounded-lg hover:bg-white/10 transition-all duration-300" aria-label="Close menu">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="space-y-1 flex-1">
                    <a href="{{ route('home') }}" class="block px-4 py-3.5 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('home') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">Home</a>
                    <a href="{{ route('services') }}" class="block px-4 py-3.5 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('services') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">Services</a>
                    <a href="{{ route('classes') }}" class="block px-4 py-3.5 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('classes') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">Classes</a>
                    <a href="{{ route('how-it-works') }}" class="block px-4 py-3.5 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('how-it-works') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">How It Works</a>
                    <a href="{{ route('pricing') }}" class="block px-4 py-3.5 rounded-lg font-medium text-sm transition-all {{ request()->routeIs('pricing') ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/5' }}">Pricing</a>
                </div>
                <hr class="border-white/5 my-4">
                <div class="space-y-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="block w-full py-3.5 px-4 rounded-lg font-medium text-sm text-center bg-gradient-to-r from-brand-red to-brand-red-dark text-white font-bold">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full py-3.5 px-4 rounded-lg font-medium text-sm text-center text-white/60 hover:text-white hover:bg-white/5 transition-all duration-300">Login</a>
                        <a href="{{ route('register') }}" class="block w-full py-3.5 px-4 rounded-lg font-medium text-sm text-center bg-gradient-to-r from-brand-red to-brand-red-dark text-white font-bold">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
