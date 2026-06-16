<div class="relative glass-card rounded-3xl p-8 shadow-card transition-all duration-500 border overflow-hidden"
     :class="isFeatured ? 'border-brand-blue/40 ring-1 ring-brand-blue/20 scale-105 shadow-glow-blue' : 'border-white/5 hover:shadow-card-hover hover:scale-[1.02]'"
     x-data="{ hovered: false }"
     @mouseenter="hovered = true" @mouseleave="hovered = false"
     x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateY(0)'"
     style="opacity:0; transform:translateY(40px); transition: all 0.7s cubic-bezier(0.22, 1, 0.36, 1)">
    @if ($isFeatured)
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-brand-blue via-brand-blue-light to-brand-blue"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-brand-blue/5 to-transparent pointer-events-none"></div>
    @endif

    @if ($badge)
        <span class="absolute -top-3 left-1/2 -translate-x-1/2 px-5 py-1.5 bg-gradient-to-r from-brand-blue to-brand-blue-dark text-white text-sm font-bold rounded-full shadow-lg shadow-brand-blue/30 z-10">
            {{ $badge }}
        </span>
    @endif

    <div class="text-center mt-2 relative z-10">
        <h3 class="text-xl font-bold text-white">{{ $name }}</h3>
        <div class="mt-6 flex items-baseline justify-center gap-1">
            <span class="text-5xl sm:text-6xl font-black tracking-tight">
                <span class="text-gradient-blue">${{ $price }}</span>
            </span>
            <span class="text-white/30 font-medium">{{ $period }}</span>
        </div>
    </div>

    <ul class="mt-8 space-y-4 relative z-10">
        @foreach ($features as $feature)
            <li class="flex items-start gap-3 group/item">
                <svg class="w-5 h-5 text-brand-blue flex-shrink-0 mt-0.5 transition-transform duration-300 group-hover/item:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span class="text-white/60 group-hover/item:text-white/80 transition-colors duration-300">{{ $feature }}</span>
            </li>
        @endforeach
    </ul>

    <a href="{{ $ctaUrl }}"
       class="relative mt-8 block w-full py-4 px-6 text-center font-bold rounded-xl transition-all duration-300 overflow-hidden group"
       :class="isFeatured ? 'bg-gradient-to-r from-brand-blue to-brand-blue-dark text-white shadow-lg shadow-brand-blue/25 hover:shadow-xl hover:shadow-brand-blue/30' : 'glass text-white hover:bg-white/10'">
        <span class="relative z-10">{{ $ctaText }}</span>
        @if ($isFeatured)
            <span class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/10 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></span>
        @endif
    </a>
</div>
