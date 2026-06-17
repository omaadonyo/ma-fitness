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

    <div class="relative z-10 w-full section-padding py-20 lg:py-28">
        <div class="container-max">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="space-y-6 max-w-xl" x-show="visible" x-transition:enter-start="opacity-0 translate-y-12" x-transition:enter="duration-800">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 glass rounded text-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 anim-pulse-slow"></span>
                        <span class="text-white/60 text-xs tracking-wide uppercase">AI-Powered Fitness Platform</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black text-white leading-[1.08] tracking-tight">
                        {!! $headline ?: '<span class="text-gradient-blue">Transform</span><br>Your Body,<br>Transform Your Life' !!}
                    </h1>

                    <p class="text-base sm:text-lg text-white/50 leading-relaxed">
                        {{ $subheadline ?: 'AI-powered training plans, smart nutrition, and world-class facilities — your complete fitness journey starts here.' }}
                    </p>

                    <div class="flex flex-wrap gap-3 pt-2">
                        @if ($ctaText)
                            <a href="{{ $ctaUrl }}" class="btn-primary text-base group">
                                <span class="relative z-10 flex items-center gap-2">
                                    {{ $ctaText }}
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </span>
                                <span class="shine"></span>
                            </a>
                        @endif
                        <a href="#features" class="btn-secondary text-base">
                            <span class="flex items-center gap-2">
                                Explore More
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="hidden lg:block relative" x-show="visible" x-transition:enter-start="opacity-0 scale-95 translate-x-12" x-transition:enter="duration-800 delay-200"
                     x-data="{ sideCurrent: 0, sideImages: ['/images/BO2A9703.JPG','/images/BO2A9737.JPG','/images/BO2A9657.JPG','/images/BO2A9620.JPG'] }"
                     x-init="setInterval(() => { sideCurrent = (sideCurrent + 1) % sideImages.length }, 5000)">
                    <div class="relative">
                        <div class="absolute -inset-6 bg-gradient-to-br from-brand-blue/30 to-brand-red/20 rounded-lg blur-3xl"></div>
                        <div class="relative w-full aspect-[4/3] rounded overflow-hidden shadow-2xl shadow-black/60">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
