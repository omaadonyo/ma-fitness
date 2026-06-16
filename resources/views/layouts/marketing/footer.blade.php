@props([
    'title' => '',
    'subtitle' => '',
])

<footer class="relative bg-black border-t border-white/5 overflow-hidden">
    {{-- Glow effect --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-blue/5 rounded-full blur-[200px]"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-brand-red/5 rounded-full blur-[200px]"></div>
    </div>

    <div class="relative z-10 section-padding">
        <div class="container-max">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16">
                <div class="lg:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-red to-brand-red-dark flex items-center justify-center shadow-lg shadow-brand-red/25 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-white font-black text-lg">M</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-lg leading-tight text-white">MA-Fitness</span>
                            <span class="text-xs leading-tight text-white/40">Gym</span>
                        </div>
                    </a>
                    <p class="text-white/40 text-sm leading-relaxed mb-6">
                        AI-powered fitness platform transforming lives through smart training, nutrition, and motivation.
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 rounded-xl glass flex items-center justify-center text-white/40 hover:text-white hover:bg-white/10 transition-all duration-300" aria-label="Facebook">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-xl glass flex items-center justify-center text-white/40 hover:text-white hover:bg-white/10 transition-all duration-300" aria-label="Instagram">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" stroke-width="2"/><circle cx="12" cy="12" r="5" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.5" fill="currentColor"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-xl glass flex items-center justify-center text-white/40 hover:text-white hover:bg-white/10 transition-all duration-300" aria-label="YouTube">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 text-sm uppercase tracking-widest">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-white/40 hover:text-white transition-all duration-300 text-sm flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-brand-blue/60"></span>Home</a></li>
                        <li><a href="{{ route('services') }}" class="text-white/40 hover:text-white transition-all duration-300 text-sm flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-brand-blue/60"></span>Services</a></li>
                        <li><a href="{{ route('classes') }}" class="text-white/40 hover:text-white transition-all duration-300 text-sm flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-brand-blue/60"></span>Classes</a></li>
                        <li><a href="{{ route('how-it-works') }}" class="text-white/40 hover:text-white transition-all duration-300 text-sm flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-brand-blue/60"></span>How It Works</a></li>
                        <li><a href="{{ route('pricing') }}" class="text-white/40 hover:text-white transition-all duration-300 text-sm flex items-center gap-2"><span class="w-1 h-1 rounded-full bg-brand-blue/60"></span>Pricing</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 text-sm uppercase tracking-widest">Programs</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('services') }}#personal-training" class="text-white/40 hover:text-white transition-all duration-300 text-sm">Personal Training</a></li>
                        <li><a href="{{ route('classes') }}" class="text-white/40 hover:text-white transition-all duration-300 text-sm">Group Classes</a></li>
                        <li><a href="{{ route('services') }}#nutrition" class="text-white/40 hover:text-white transition-all duration-300 text-sm">Nutrition Coaching</a></li>
                        <li><a href="{{ route('services') }}#online" class="text-white/40 hover:text-white transition-all duration-300 text-sm">Online Training</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 text-sm uppercase tracking-widest">Contact</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-brand-blue flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-white/40 text-sm">123 Fitness St, Gym City</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-brand-blue flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="text-white/40 text-sm">info@ma-fitness.com</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-brand-blue flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span class="text-white/40 text-sm">+1 (555) 123-4567</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-16 pt-8 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-white/30 text-sm">
                    &copy; {{ date('Y') }} MA-Fitness Gym. All rights reserved.
                </p>
                <div class="flex gap-6">
                    <a href="#" class="text-white/30 hover:text-white/60 text-sm transition-colors duration-300">Privacy Policy</a>
                    <a href="#" class="text-white/30 hover:text-white/60 text-sm transition-colors duration-300">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>
