<div>
    {{-- Hero --}}
    <section class="relative overflow-hidden min-h-[55vh] flex items-center pt-20">
        <div class="absolute inset-0">
            <img src="/images/BO2A9639.JPG" alt="" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/40"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 right-20 w-72 h-72 bg-brand-red/30 rounded-full blur-[120px]"></div>
        </div>
        <div class="relative section-padding w-full">
            <div class="container-max text-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 glass rounded-full text-sm text-white/80 mb-6">
                    <span class="w-2 h-2 rounded-full bg-green-400 anim-pulse-slow"></span>
                    <span>Your Journey</span>
                </div>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-white leading-[1.1]">How It <span class="text-gradient-blue">Works</span></h1>
                <p class="text-xl text-white/60 max-w-2xl mx-auto mt-6">Your journey to a better you in four simple steps.</p>
            </div>
        </div>
    </section>

    {{-- Steps Timeline --}}
    <section class="section-padding relative overflow-hidden">
        <div class="absolute inset-0 bg-black"></div>
        <div class="absolute top-20 left-0 w-96 h-96 bg-brand-blue/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-20 right-0 w-96 h-96 bg-brand-red/10 rounded-full blur-[100px]"></div>
        <div class="relative container-max max-w-4xl">
            <div class="relative">
                <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gradient-to-b from-brand-blue via-brand-blue-light to-brand-blue hidden md:block" aria-hidden="true"></div>

                @forelse ($steps as $index => $step)
                    <div class="relative pl-0 md:pl-20 pb-16 last:pb-0"
                         x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateX(0)'"
                         style="opacity:0; transform:translateX(-30px); transition: all 0.6s cubic-bezier(0.22, 1, 0.36, 1) {{ $index * 150 }}ms">
                        <div class="hidden md:flex absolute left-0 top-0 w-16 h-16 rounded-md items-center justify-center text-white font-black text-xl shadow-lg shadow-brand-blue/30 bg-gradient-to-br from-brand-blue to-brand-blue-dark">
                            {{ $index + 1 }}
                        </div>
                        <div class="glass-card rounded-lg p-8 shadow-card hover:shadow-card-hover transition-all duration-500 border border-white/5">
                            <div class="flex md:hidden w-12 h-12 rounded-xl bg-gradient-to-br from-brand-blue to-brand-blue-dark items-center justify-center text-white font-bold text-lg mb-4 shadow-lg shadow-brand-blue/20">
                                {{ $index + 1 }}
                            </div>
                            @if ($step['image'] ?? false)
                                <img src="{{ $step['image'] }}" alt="{{ $step['title'] }}" class="w-full h-56 object-cover rounded-md mb-6 shadow-lg" loading="lazy">
                            @endif
                            <h3 class="text-2xl font-black text-white mb-3">{{ $step['title'] }}</h3>
                            <p class="text-white/50 text-lg leading-relaxed">{{ $step['content'] ?? $step['subtitle'] ?? '' }}</p>
                        </div>
                    </div>
                @empty
                    @php
                        $defaultSteps = [
                            ['title' => 'Sign Up & Assessment', 'description' => 'Create your account and complete our AI-powered fitness assessment to establish your baseline.', 'image' => '/images/BO2A9657.JPG'],
                            ['title' => 'Get Your Personalized Plan', 'description' => 'Receive a custom workout and nutrition plan tailored to your goals, body type, and schedule.', 'image' => '/images/BO2A9737.JPG'],
                            ['title' => 'Track Your Progress', 'description' => 'Log your workouts, meals, and measurements. Our AI analyzes your data and adjusts your plan.', 'image' => '/images/BO2A9620.JPG'],
                            ['title' => 'Achieve & Evolve', 'description' => 'Hit your milestones, celebrate your wins, and set new goals as your fitness journey evolves.', 'image' => '/images/BO2A9686.JPG'],
                        ];
                    @endphp
                    @foreach ($defaultSteps as $index => $step)
                        <div class="relative pl-0 md:pl-20 pb-16 last:pb-0"
                             x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateX(0)'"
                             style="opacity:0; transform:translateX(-30px); transition: all 0.6s cubic-bezier(0.22, 1, 0.36, 1) {{ $index * 150 }}ms">
                            <div class="hidden md:flex absolute left-0 top-0 w-16 h-16 rounded-md bg-gradient-to-br from-brand-blue to-brand-blue-dark items-center justify-center text-white font-black text-xl shadow-lg shadow-brand-blue/30">
                                {{ $index + 1 }}
                            </div>
                            <div class="glass-card rounded-lg p-8 shadow-card hover:shadow-card-hover transition-all duration-500 border border-white/5">
                                <div class="flex md:hidden w-12 h-12 rounded-xl bg-gradient-to-br from-brand-blue to-brand-blue-dark items-center justify-center text-white font-bold text-lg mb-4 shadow-lg shadow-brand-blue/20">{{ $index + 1 }}</div>
                                @if ($step['image'] ?? false)
                                    <img src="{{ $step['image'] }}" alt="{{ $step['title'] }}" class="w-full h-56 object-cover rounded-md mb-6 shadow-lg" loading="lazy">
                                @endif
                                <h3 class="text-2xl font-black text-white mb-3">{{ $step['title'] }}</h3>
                                <p class="text-white/50 text-lg leading-relaxed">{{ $step['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- FAQ Section --}}
    <section class="section-padding relative overflow-hidden" id="faq">
        <div class="absolute inset-0 bg-neutral-950"></div>
        <div class="absolute top-0 left-1/4 w-80 h-80 bg-brand-blue/10 rounded-full blur-[100px]"></div>
        <div class="relative container-max">
            <livewire:components.section-heading title="Frequently Asked <span class='text-gradient-blue'>Questions</span>" subtitle="Everything you need to know" alignment="center" />
            @if (count($faqs) > 0)
                <livewire:components.faq-accordion :faqs="$faqs" />
            @else
                <livewire:components.faq-accordion :faqs="[
                    ['question' => 'How does the AI training plan work?', 'answer' => 'Our AI analyzes your fitness level, goals, available equipment, and schedule to create a personalized workout plan that adapts as you progress.'],
                    ['question' => 'Can I cancel my membership anytime?', 'answer' => 'Yes, you can cancel your membership at any time with no hidden fees. Your access continues until the end of your billing period.'],
                    ['question' => 'Do I need gym experience to start?', 'answer' => 'Not at all! Our AI plans are designed for all fitness levels, from beginners to advanced athletes. The system adjusts to your current fitness level.'],
                    ['question' => 'What equipment do I need?', 'answer' => 'Our plans include options for gym-based, home-based, or mixed workouts. You can specify your available equipment during the assessment.'],
                    ['question' => 'How are meal plans customized?', 'answer' => 'Our smart nutrition system considers your dietary preferences, restrictions, goals, and metabolic profile to create meals you\'ll actually enjoy.'],
                    ['question' => 'Is there a free trial?', 'answer' => 'Yes! We offer a 7-day free trial with full access to all features. No credit card required to get started.'],
                ]" />
            @endif
        </div>
    </section>
</div>
