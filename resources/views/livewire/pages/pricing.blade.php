<div>
    {{-- Hero --}}
    <section class="relative overflow-hidden min-h-[50vh] flex items-center pt-20">
        <div class="absolute inset-0">
            <img src="/images/BO2A9755.JPG" alt="" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/40"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 right-20 w-80 h-80 bg-brand-blue/30 rounded-full blur-[120px]"></div>
        </div>
        <div class="relative section-padding w-full">
            <div class="container-max text-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 glass rounded-full text-sm text-white/80 mb-6">
                    <span class="w-2 h-2 rounded-full bg-brand-gold anim-pulse-slow"></span>
                    <span>Invest in Yourself</span>
                </div>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-white leading-[1.1]">Choose Your <span class="text-gradient-blue">Plan</span></h1>
                <p class="text-xl text-white/60 max-w-2xl mx-auto mt-6">Invest in yourself with flexible pricing that fits your lifestyle.</p>
            </div>
        </div>
    </section>

    {{-- Pricing --}}
    <section class="section-padding relative overflow-hidden">
        <div class="absolute inset-0 bg-black"></div>
        <div class="absolute top-0 left-1/3 w-96 h-96 bg-brand-blue/10 rounded-full blur-[100px]"></div>
        <div class="relative container-max">
            {{-- Toggle --}}
            <div class="flex items-center justify-center gap-4 mb-12">
                <span class="text-lg font-bold" :class="!$wire.isYearly ? 'text-white' : 'text-white/40'">Monthly</span>
                <button wire:click="toggleBilling" class="relative w-16 h-9 rounded-full transition-all duration-300 shadow-inner"
                        :class="$wire.isYearly ? 'bg-gradient-to-r from-brand-blue to-brand-blue-dark' : 'bg-white/10'"
                        role="switch" :aria-checked="$wire.isYearly" aria-label="Toggle billing period">
                    <span class="absolute top-1 left-1 w-7 h-7 rounded-full bg-white shadow-md transition-transform duration-300"
                          :class="$wire.isYearly ? 'translate-x-8' : ''"></span>
                </button>
                <span class="text-lg font-bold" :class="$wire.isYearly ? 'text-white' : 'text-white/40'">
                    Yearly
                    <span class="text-sm text-brand-blue font-bold bg-brand-blue/15 px-2 py-0.5 rounded-full ml-1">Save 20%</span>
                </span>
            </div>

            {{-- Cards --}}
            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto items-start">
                @forelse ($plans as $plan)
                    @php
                        $price = $isYearly ? $plan['price_yearly'] : $plan['price_monthly'];
                        $period = $isYearly ? '/year' : '/month';
                    @endphp
                    <livewire:components.pricing-card
                        :name="$plan['name']"
                        :price="number_format($price, 0)"
                        :period="$period"
                        :features="$plan['features']"
                        :badge="$plan['badge'] ?? ''"
                        :isFeatured="$plan['is_featured'] ?? false"
                        ctaText="Get Started"
                        ctaUrl="{{ route('register') }}"
                        :key="'pricing-'.$plan['id']" />
                @empty
                    <livewire:components.pricing-card name="Basic" price="{{ $isYearly ? '0' : '0' }}" :period="$isYearly ? '/year' : '/month'" :features="['AI Workout Plans', 'Basic Dashboard', 'Community Access', 'Email Support']" ctaText="Get Started" />
                    <livewire:components.pricing-card name="Pro" price="{{ $isYearly ? '279' : '29' }}" :period="$isYearly ? '/year' : '/month'" :features="['Everything in Basic', 'Smart Meal Plans', 'Advanced Analytics', 'Priority Support', 'Progress Tracking']" badge="Most Popular" :isFeatured="true" ctaText="Get Started" />
                    <livewire:components.pricing-card name="Elite" price="{{ $isYearly ? '479' : '49' }}" :period="$isYearly ? '/year' : '/month'" :features="['Everything in Pro', '1-on-1 Coaching Calls', 'Custom Meal Plans', 'VIP Support', 'Exclusive Content', 'Early Access Features']" ctaText="Get Started" />
                @endforelse
            </div>

            {{-- Comparison Table --}}
            <div class="mt-24" x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateY(0)'" style="opacity:0; transform:translateY(20px); transition: all 0.6s ease">
                <h3 class="text-3xl font-black text-white text-center mb-10">Compare <span class="text-gradient-blue">Plans</span></h3>
                <div class="overflow-x-auto glass rounded-lg shadow-card border border-white/5">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/5 bg-white/[0.02]">
                                <th class="py-5 px-8 text-white/70 font-bold text-sm uppercase tracking-wider">Feature</th>
                                <th class="py-5 px-8 text-center text-white/70 font-bold text-sm uppercase tracking-wider">Basic</th>
                                <th class="py-5 px-8 text-center text-brand-blue font-bold text-sm uppercase tracking-wider">Pro</th>
                                <th class="py-5 px-8 text-center text-white/70 font-bold text-sm uppercase tracking-wider">Elite</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @php
                                $comparison = [
                                    ['name' => 'AI Workout Plans', 'basic' => true, 'pro' => true, 'elite' => true],
                                    ['name' => 'Basic Dashboard', 'basic' => true, 'pro' => true, 'elite' => true],
                                    ['name' => 'Community Access', 'basic' => true, 'pro' => true, 'elite' => true],
                                    ['name' => 'Smart Meal Plans', 'basic' => false, 'pro' => true, 'elite' => true],
                                    ['name' => 'Advanced Analytics', 'basic' => false, 'pro' => true, 'elite' => true],
                                    ['name' => 'Progress Tracking', 'basic' => false, 'pro' => true, 'elite' => true],
                                    ['name' => 'Priority Support', 'basic' => false, 'pro' => true, 'elite' => true],
                                    ['name' => '1-on-1 Coaching', 'basic' => false, 'pro' => false, 'elite' => true],
                                    ['name' => 'Custom Meal Plans', 'basic' => false, 'pro' => false, 'elite' => true],
                                    ['name' => 'VIP Support', 'basic' => false, 'pro' => false, 'elite' => true],
                                    ['name' => 'Exclusive Content', 'basic' => false, 'pro' => false, 'elite' => true],
                                ];
                            @endphp
                            @foreach ($comparison as $row)
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="py-4 px-8 text-white/60 font-medium">{{ $row['name'] }}</td>
                                    @foreach (['basic', 'pro', 'elite'] as $plan)
                                        <td class="py-4 px-8 text-center">
                                            @if ($row[$plan])
                                                <svg class="w-5 h-5 text-green-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            @else
                                                <svg class="w-5 h-5 text-white/20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- Bottom CTA --}}
    <section class="relative overflow-hidden py-28">
        <div class="absolute inset-0">
            <img src="/images/BO2A9672.JPG" alt="" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/75 to-black/80"></div>
        </div>
        <div class="absolute top-0 left-0 w-96 h-96 bg-brand-blue/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-brand-red/20 rounded-full blur-[120px]"></div>
        <div class="relative container-max text-center">
            <h2 class="text-4xl sm:text-5xl font-black text-white leading-[1.1] mb-6">Start Your <span class="text-gradient-blue">Free Trial</span> Today</h2>
            <p class="text-xl text-white/60 max-w-xl mx-auto mb-10">No credit card required. Cancel anytime.</p>
            <a href="{{ route('register') }}" class="group relative inline-flex items-center px-10 py-5 bg-gradient-to-r from-brand-red to-brand-red-dark text-white font-bold rounded-xl overflow-hidden transition-all duration-500 shadow-lg shadow-brand-red/30 hover:shadow-xl hover:shadow-brand-red/40 hover:scale-105 text-lg">
                <span class="relative z-10 flex items-center gap-2">
                    Get Started Free
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
            </a>
        </div>
    </section>
</div>
