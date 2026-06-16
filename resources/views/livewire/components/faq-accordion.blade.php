<div class="space-y-4 max-w-3xl mx-auto">
    @foreach ($faqs as $index => $faq)
        <div class="glass-card rounded-2xl border border-white/5 overflow-hidden transition-all duration-300 shadow-card hover:shadow-card-hover"
             x-data="{ open: @js($openIndex === $index) }">
            <button @click="open = !open; $wire.toggle({{ $index }})"
                    class="w-full flex items-center justify-between p-6 text-left focus:outline-none focus:ring-2 focus:ring-brand-blue/50 rounded-2xl transition-all duration-300"
                    :class="open ? 'bg-gradient-to-r from-brand-blue/5 to-transparent' : 'hover:bg-white/[0.02]'"
                    :aria-expanded="open"
                    aria-controls="faq-answer-{{ $index }}">
                <span class="text-lg font-bold text-white pr-4">{{ $faq['question'] }}</span>
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 transition-all duration-300"
                     :class="open ? 'bg-brand-blue text-white rotate-45' : 'bg-white/5 text-white/40'">
                    <svg class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
            </button>
            <div x-show="open"
                 x-transition:enter="transition-all duration-300 ease-out"
                 x-transition:enter-start="max-h-0 opacity-0"
                 x-transition:enter-end="max-h-96 opacity-100"
                 x-transition:leave="transition-all duration-200 ease-in"
                 x-transition:leave-start="max-h-96 opacity-100"
                 x-transition:leave-end="max-h-0 opacity-0"
                 id="faq-answer-{{ $index }}"
                 role="region">
                <div class="px-6 pb-6 text-white/50 leading-relaxed text-lg">
                    {{ $faq['answer'] }}
                </div>
            </div>
        </div>
    @endforeach
</div>
