<div class="{{ $alignment === 'center' ? 'text-center' : 'text-left' }} mb-12 sm:mb-16"
     x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateY(0)'"
     style="opacity:0; transform:translateY(20px); transition: all 0.6s ease">
    @if ($subtitle)
        <span class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-[0.2em] text-brand-blue/80 mb-4">
            <span class="w-8 h-[2px] bg-brand-blue/60 rounded-full"></span>
            {{ $subtitle }}
        </span>
    @endif
    <{{ $tag }} class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black text-white leading-[1.1]">
        {!! $title !!}
    </{{ $tag }}>
</div>
