<div class="glass-card rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-500 hover:-translate-y-1 border border-white/5 glass-card-hover"
     x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateY(0)'"
     style="opacity:0; transform:translateY(40px); transition: all 0.7s cubic-bezier(0.22, 1, 0.36, 1)">
    <div class="flex items-center gap-1 mb-6">
        @for ($i = 1; $i <= 5; $i++)
            <svg class="w-5 h-5 {{ $i <= $rating ? 'text-yellow-400' : 'text-white/10' }}" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
        @endfor
    </div>
    <p class="text-white/60 leading-relaxed mb-6 italic text-lg">"{{ $review }}"</p>
    <div class="flex items-center gap-4">
        @if ($photo)
            <img src="{{ $photo }}" alt="{{ $name }}" class="w-14 h-14 rounded-full object-cover ring-2 ring-brand-blue/20" loading="lazy">
        @else
            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-brand-blue to-brand-blue-dark flex items-center justify-center text-white font-bold text-lg ring-2 ring-brand-blue/20">
                {{ substr($name, 0, 1) }}
            </div>
        @endif
        <div>
            <div class="font-bold text-white">{{ $name }}</div>
            @if ($role)
                <div class="text-sm text-white/40">{{ $role }}</div>
            @endif
        </div>
    </div>
</div>
