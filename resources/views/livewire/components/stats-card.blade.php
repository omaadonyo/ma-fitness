<div class="glass-card rounded-3xl p-8 text-center shadow-card hover:shadow-card-hover transition-all duration-500 hover:-translate-y-2 border border-white/5"
     x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateY(0) scale(1)'"
     style="opacity:0; transform:translateY(30px); transition: all 0.6s cubic-bezier(0.22, 1, 0.36, 1)">
    <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-5 glass">
        @if ($icon)
            <img src="{{ $icon }}" alt="" class="w-8 h-8" loading="lazy">
        @else
            <svg class="w-8 h-8 text-brand-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        @endif
    </div>
    <div class="text-4xl sm:text-5xl font-black mb-2 tracking-tight">
        <span class="text-gradient-blue">{{ $value }}</span>
    </div>
    @if ($label)
        <div class="text-white/40 font-medium">{{ $label }}</div>
    @endif
</div>
