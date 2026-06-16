<div class="glass-card rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-500 border border-white/5 glass-card-hover"
     wire:key="dashboard-{{ $title }}">
    <div class="flex items-center gap-4 mb-6">
        <div class="w-14 h-14 rounded-2xl glass flex items-center justify-center text-2xl">
            @if ($icon)
                <img src="{{ $icon }}" alt="" class="w-7 h-7" loading="lazy">
            @else
                <svg class="w-7 h-7 text-brand-blue-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            @endif
        </div>
        <div>
            <h3 class="text-lg font-bold text-white">{{ $title }}</h3>
            @if($subtitle)
                <p class="text-sm text-white/40">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    <div class="text-4xl font-black tracking-tight mb-2">
        <span class="text-gradient-blue">{{ $value }}</span>
    </div>
    <div class="mt-6">{{ $slot ?? '' }}</div>
</div>
