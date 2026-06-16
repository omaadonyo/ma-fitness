<div class="relative overflow-hidden min-h-[90vh] flex items-center"
     x-data="{
        visible: false,
        current: 0,
        images: [
            '/images/BO2A9783.JPG',
            '/images/BO2A9703.JPG',
            '/images/BO2A9678.JPG',
        ],
        intervals: null
     }"
     x-init="
        visible = true;
        intervals = setInterval(() => {
            current = (current + 1) % images.length;
        }, 6000);
     "
     @destroy.window="clearInterval(intervals)">

    {{-- Background slider with Ken Burns --}}
    <div class="absolute inset-0">
        <template x-for="(img, i) in images" :key="i">
            <div x-show="current === i"
                 x-transition:enter="transition-all duration-[1500ms] ease-out"
                 x-transition:enter-start="opacity-0 scale-110"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition-all duration-[1500ms] ease-in"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute inset-0">
                <img :src="img" alt="" class="w-full h-full object-cover anim-ken-burns">
            </div>
        </template>
        <div class="absolute inset-0 bg-gradient-to-r from-black/95 via-black/80 to-black/60 z-[1]"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-[1]"></div>
    </div>

    {{-- Slide indicators --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex gap-3">
        <template x-for="(img, i) in images" :key="'dot-'+i">
            <button @click="current = i"
                    class="w-12 h-1.5 rounded-full transition-all duration-700 cursor-pointer"
                    :class="current === i ? 'bg-brand-blue w-16' : 'bg-white/30 hover:bg-white/50'"
                    :aria-label="'Slide ' + (i + 1)">
            </button>
        </template>
    </div>

    {{-- Glow orbs --}}
    <div class="absolute inset-0 pointer-events-none z-[1]">
        <div class="absolute top-32 left-10 w-96 h-96 bg-brand-blue/15 rounded-full blur-[150px] anim-pulse-slow"></div>
        <div class="absolute bottom-32 right-10 w-[500px] h-[500px] bg-brand-red/10 rounded-full blur-[150px] anim-float"></div>
    </div>

    <div class="relative z-10 w-full section-padding">
        <div class="container-max">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-20 items-center">
                <div class="space-y-8" x-show="visible" x-transition:enter-start="opacity-0 translate-y-12" x-transition:enter="duration-800">
                    <div class="inline-flex items-center gap-2 px-4 py-2 glass rounded-full text-sm">
                        <span class="w-2 h-2 rounded-full bg-green-400 anim-pulse-slow"></span>
                        <span class="text-white/70">AI-Powered Fitness Platform</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-5xl xl:text-6xl font-black text-white leading-[1.05] tracking-tight">
                        {!! $headline ?: 'Transform<br><span class="text-gradient-blue">Your Body</span><br>Transform Your Life' !!}
                    </h1>

                    <p class="text-lg sm:text-xl text-white/50 max-w-xl leading-relaxed">
                        {{ $subheadline ?: 'Experience the ultimate fitness journey with AI-powered training plans, smart nutrition, and world-class facilities at MA-Fitness Gym.' }}
                    </p>

                    <div class="flex flex-wrap gap-4">
                        @if ($ctaText)
                            <a href="{{ $ctaUrl }}" class="btn-primary text-lg group">
                                <span class="relative z-10 flex items-center gap-2">
                                    {{ $ctaText }}
                                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </span>
                                <span class="shine"></span>
                            </a>
                        @endif
                        <a href="#features" class="btn-secondary text-lg">
                            <span class="flex items-center gap-2">
                                Explore More
                                <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-y-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            </span>
                        </a>
                    </div>

                    <div class="flex flex-wrap gap-10 pt-4">
                        <div>
                            <div class="text-3xl font-black text-white">500+</div>
                            <div class="text-sm text-white/40">Active Members</div>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-white">12+</div>
                            <div class="text-sm text-white/40">Expert Trainers</div>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-white">4.9</div>
                            <div class="text-sm text-white/40">Avg Rating</div>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:block relative" x-show="visible" x-transition:enter-start="opacity-0 scale-90 translate-x-12" x-transition:enter="duration-800 delay-200"
                     x-data="{ sideCurrent: 0, sideImages: ['/images/BO2A9703.JPG','/images/BO2A9737.JPG','/images/BO2A9657.JPG','/images/BO2A9620.JPG'] }"
                     x-init="setInterval(() => { sideCurrent = (sideCurrent + 1) % sideImages.length }, 5000)">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-br from-brand-blue/20 to-brand-red/20 rounded-[2rem] blur-2xl"></div>
                        <div class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl shadow-black/50">
                            <template x-for="(img, i) in sideImages" :key="'side-'+i">
                                <img :src="img" alt="MA-Fitness Gym"
                                     x-show="sideCurrent === i"
                                     x-transition:enter="transition-all duration-1000 ease-out"
                                     x-transition:enter-start="opacity-0 scale-110"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition-all duration-800 ease-in"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute inset-0 w-full h-full object-cover">
                            </template>
                        </div>
                        <div class="absolute -bottom-6 -left-6 glass rounded-2xl p-6 shadow-xl max-w-[220px]">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-green-500/20 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <div class="text-white font-bold text-lg">98%</div>
                                    <div class="text-white/50 text-xs">Success Rate</div>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -top-4 -right-4 w-24 h-24 rounded-2xl bg-gradient-to-br from-brand-red to-brand-red-dark flex items-center justify-center shadow-lg shadow-brand-red/30">
                            <div class="text-center">
                                <div class="text-white font-bold text-lg">#1</div>
                                <div class="text-white/70 text-[10px] leading-tight">Fitness<br>Platform</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
