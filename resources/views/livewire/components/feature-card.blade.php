<div class="group relative glass-card rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-500 overflow-hidden glass-card-hover"
     x-data="{ hovered: false }"
     @mouseenter="hovered = true" @mouseleave="hovered = false"
     x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateY(0)'"
     style="opacity:0; transform:translateY(40px); transition: all 0.7s cubic-bezier(0.22, 1, 0.36, 1)">
    <div class="absolute inset-0 bg-gradient-to-br from-brand-blue/5 via-transparent to-brand-red/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl"></div>
    <div class="relative z-10">
        <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl mb-6 transition-all duration-500 shadow-lg"
             :class="hovered ? 'bg-gradient-to-br from-brand-red to-brand-red-dark text-white scale-110 shadow-brand-red/30' : 'glass text-brand-blue-light'">
            @if ($icon)
                <img src="{{ $icon }}" alt="" class="w-8 h-8" loading="lazy">
            @else
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            @endif
        </div>
        <h3 class="text-xl font-bold text-white mb-3 group-hover:text-brand-blue-light transition-colors duration-300">{{ $title }}</h3>
        <p class="text-white/50 leading-relaxed">{{ $description }}</p>
    </div>
</div>
