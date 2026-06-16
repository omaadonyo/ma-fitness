<div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center"
     x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateY(0)'"
     style="opacity:0; transform:translateY(40px); transition: all 0.8s cubic-bezier(0.22, 1, 0.36, 1)">
    <div class="{{ $reverse ? 'lg:order-2' : '' }} space-y-6">
        @if ($subtitle)
            <span class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.2em] text-brand-blue/80">
                <span class="w-8 h-[2px] bg-brand-blue/60 rounded-full"></span>
                {{ $subtitle }}
            </span>
        @endif
        <h3 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-[1.1]">{!! $title !!}</h3>
        @if ($content)
            <div class="text-lg text-white/50 leading-relaxed space-y-4">
                {!! nl2br(e($content)) !!}
            </div>
        @endif
        @if ($buttonText && $buttonUrl)
            <a href="{{ $buttonUrl }}" class="btn-primary group">
                <span class="relative z-10 flex items-center gap-2">
                    {{ $buttonText }}
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </span>
                <span class="shine"></span>
            </a>
        @endif
    </div>
    <div class="{{ $reverse ? 'lg:order-1' : '' }} relative">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full rounded-3xl shadow-2xl shadow-black/30" loading="lazy">
        @else
            <div class="aspect-[4/3] rounded-3xl overflow-hidden group cursor-pointer relative">
                <div class="absolute -inset-4 bg-gradient-to-br from-brand-blue/20 to-brand-red/20 rounded-[2rem] blur-2xl opacity-50"></div>
                <img src="/images/BO2A9678.JPG" alt="MA-Fitness" class="relative img-cover rounded-2xl group-hover:scale-105 transition-transform duration-700 shadow-2xl shadow-black/30" loading="lazy">
            </div>
        @endif
    </div>
</div>
