<div>
    {{-- Hero --}}
    <livewire:components.hero-section :headline="$headline ?? ''" ctaText="Start Your Journey" ctaUrl="{{ route('register') }}" />

    {{-- Features Section - cool blue emphasis --}}
    <section class="section-padding relative overflow-hidden" id="features">
        <div class="absolute inset-0 gradient-features"></div>
        <div class="absolute top-20 left-1/4 w-[500px] h-[500px] bg-brand-blue/15 rounded-full blur-[150px]"></div>
        <div class="absolute bottom-10 right-1/4 w-80 h-80 bg-brand-blue/10 rounded-full blur-[100px] anim-float"></div>
        <div class="relative container-max">
            <livewire:components.section-heading title="Everything You Need" subtitle="AI-powered tools to accelerate your fitness journey" alignment="center" />
            <div class="grid md:grid-cols-3 gap-8 mt-12">
                <livewire:components.feature-card icon="" title="AI Training Plans" description="Personalized workout plans powered by artificial intelligence that adapt to your progress and goals." />
                <livewire:components.feature-card icon="" title="Smart Meal Plans" description="Nutrition plans tailored to your body type, preferences, and fitness objectives with smart tracking." />
                <livewire:components.feature-card icon="" title="Daily Weight Tracker" description="Track your weight, measurements, and body composition with intuitive charts and insights." />
            </div>
        </div>
    </section>

    {{-- Gallery Section --}}
    <section class="section-padding relative overflow-hidden" id="gallery"
             x-data="{
                lightbox: null,
                gallery: [
                    { src: '/images/BO2A9731.JPG', label: 'Modern Equipment' },
                    { src: '/images/BO2A9593.JPG', label: 'Training Zone' },
                    { src: '/images/BO2A9655.JPG', label: 'Sauna Room' },
                    { src: '/images/BO2A9542.JPG', label: 'Cardio Zone' },
                    { src: '/images/BO2A9607.JPG', label: 'Steam Room' },
                    { src: '/images/BO2A9878.JPG', label: 'Main Floor' },
                    { src: '/images/BO2A9642.JPG', label: 'Free Weights' },
                    { src: '/images/BO2A0395.JPG', label: 'Locker Room' },
                    { src: '/images/BO2A0518.JPG', label: 'Boxing Ring' },
                    { src: '/images/BO2A0111.JPG', label: 'Yoga Studio' },
                    { src: '/images/BO2A0526.JPG', label: 'Supplement Bar' },
                    { src: '/images/BO2A0022.JPG', label: 'Recovery Zone' },
                ],
                prev() { this.lightbox = this.lightbox > 0 ? this.lightbox - 1 : this.gallery.length - 1 },
                next() { this.lightbox = (this.lightbox + 1) % this.gallery.length },
                close() { this.lightbox = null },
                keydown(e) {
                    if (this.lightbox === null) return;
                    if (e.key === 'Escape') this.close();
                    if (e.key === 'ArrowLeft') this.prev();
                    if (e.key === 'ArrowRight') this.next();
                }
             }"
             @keydown.window="keydown($event)">
        <div class="absolute inset-0 gradient-gallery"></div>
        <div class="absolute top-10 right-10 w-96 h-96 bg-brand-red/15 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-10 left-10 w-[500px] h-[500px] bg-brand-red/10 rounded-full blur-[120px] anim-pulse-slow"></div>
        <div class="relative container-max">
            <livewire:components.section-heading title="Our <span class='text-gradient-blue'>Facility</span>" subtitle="Experience world-class training environments" alignment="center" />
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-2 md:gap-3 mt-12">
                <template x-for="(item, i) in gallery" :key="i">
                    <div x-intersect:enter="$el.style.opacity='1'; $el.style.transform='scale(1)'"
                         :style="`opacity:0; transform:scale(0.95); transition: all 0.6s cubic-bezier(0.22, 1, 0.36, 1) ${i * 50}ms`"
                         class="group relative overflow-hidden rounded-lg cursor-pointer"
                         :class="i === 0 ? 'aspect-[4/5] col-span-2 row-span-2' : 'aspect-square'"
                         @click="lightbox = i">
                        <img :src="item.src" :alt="item.label" class="img-cover group-hover:scale-110 transition-transform duration-700" loading="lazy">
                        <div class="absolute inset-0 overlay-gradient opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="absolute bottom-3 left-3 text-white font-medium text-sm opacity-0 group-hover:opacity-100 transition-all duration-500 translate-y-4 group-hover:translate-y-0"
                             :class="i === 0 ? 'text-base bottom-4 left-4 font-semibold' : ''"
                             x-text="item.label"></div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Lightbox overlay --}}
        <template x-teleport="body">
            <div x-show="lightbox !== null"
                 x-transition:enter="transition-all duration-300 ease-out"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-all duration-200 ease-in"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-[200] flex items-center justify-center bg-black/90 backdrop-blur-sm"
                 @click="close()">
                <button @click.stop="close()" class="absolute top-6 right-6 z-10 p-3 rounded-lg bg-white/10 hover:bg-white/20 transition-all duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <button @click.stop="prev()" class="absolute left-4 z-10 p-3 rounded-lg bg-white/10 hover:bg-white/20 transition-all duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button @click.stop="next()" class="absolute right-4 z-10 p-3 rounded-lg bg-white/10 hover:bg-white/20 transition-all duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <template x-for="(item, i) in gallery" :key="'lb-'+i">
                    <img :src="item.src" :alt="item.label"
                         x-show="lightbox === i"
                         x-transition:enter="transition-all duration-500 ease-out"
                         x-transition:enter-start="opacity-0 scale-90"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition-all duration-300 ease-in"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-90"
                         class="max-h-[85vh] max-w-[90vw] object-contain rounded-lg cursor-default"
                         @click.stop>
                </template>
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-10">
                    <template x-for="(item, i) in gallery" :key="'dot-'+i">
                        <button @click.stop="lightbox = i"
                                class="w-2 h-2 rounded-full transition-all duration-300"
                                :class="lightbox === i ? 'bg-white w-6' : 'bg-white/30 hover:bg-white/50'">
                        </button>
                    </template>
                </div>
                <div class="absolute bottom-6 right-8 text-white/50 text-sm z-10" x-text="`${lightbox + 1} / ${gallery.length}`"></div>
            </div>
        </template>
    </section>

    {{-- Transformation Section - dual-tone --}}
    <section class="section-padding relative overflow-hidden" id="transformations">
        <div class="absolute inset-0 bg-gradient-to-b from-black via-neutral-950 to-black"></div>
        <div class="absolute top-1/4 left-0 w-[600px] h-[600px] bg-brand-blue/10 rounded-full blur-[150px]"></div>
        <div class="absolute bottom-1/4 right-0 w-[500px] h-[500px] bg-brand-red/10 rounded-full blur-[150px] anim-float"></div>
        <div class="relative container-max space-y-32">
            <livewire:components.section-heading title="Your <span class='text-gradient-blue'>Transformation</span> Journey" subtitle="Three simple steps to a better you" alignment="center" />
            <livewire:components.content-block title="AI-Powered <span class='text-gradient-blue'>Assessment</span>" subtitle="Step 01" content="Begin with a comprehensive AI assessment of your fitness level, goals, and preferences. Our intelligent system creates a personalized roadmap to your dream physique." buttonText="Get Started" buttonUrl="{{ route('register') }}" />
            <livewire:components.content-block title="Smart <span class='text-gradient-red'>Training & Nutrition</span>" subtitle="Step 02" content="Follow dynamically adjusting workout and meal plans that evolve with your progress. Real-time feedback ensures you're always on the optimal path." buttonText="Learn More" buttonUrl="{{ route('services') }}" :reverse="true" />
            <livewire:components.content-block title="Track & <span class='text-gradient-blue'>Transform</span>" subtitle="Step 03" content="Monitor your transformation with detailed analytics, progress photos, and milestone celebrations. Watch your hard work pay off with measurable results." buttonText="View Pricing" buttonUrl="{{ route('pricing') }}" />
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="relative overflow-hidden py-28" id="cta">
        <div class="absolute inset-0">
            <img src="/images/BO2A9689.JPG" alt="" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 overlay-fade-mixed"></div>
        </div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-blue/20 rounded-full blur-[150px]"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-brand-red/20 rounded-full blur-[150px]"></div>
        <div class="relative container-max text-center max-w-4xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 glass rounded-full text-sm text-white/80 mb-8">
                <svg class="w-4 h-4 text-brand-red" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span>Join 500+ Active Members</span>
            </div>
            <h2 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.1] mb-6">Ready to <span class="text-gradient-blue">Transform</span> Your Life?</h2>
            <p class="text-xl text-white/60 max-w-2xl mx-auto mb-10">Join thousands of members who have achieved their fitness goals with MA-Fitness Gym. Start your journey today.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="group relative inline-flex items-center px-10 py-5 bg-gradient-to-r from-brand-red to-brand-red-dark text-white font-bold rounded-lg overflow-hidden transition-all duration-500 shadow-lg shadow-brand-red/30 hover:shadow-xl hover:shadow-brand-red/40 hover:scale-105 text-lg">
                    <span class="relative z-10 flex items-center gap-2">
                        Start Your Free Trial
                        <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                </a>
                <a href="#pricing" class="group inline-flex items-center px-10 py-5 glass text-white font-semibold rounded-lg hover:bg-white/15 transition-all duration-300 text-lg">View Plans</a>
            </div>
        </div>
    </section>

    {{-- Pricing Preview --}}
    <section class="section-padding relative overflow-hidden" id="pricing">
        <div class="absolute inset-0 gradient-pricing"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-blue/12 rounded-full blur-[150px]"></div>
        <div class="absolute bottom-0 left-1/3 w-80 h-80 bg-brand-blue/8 rounded-full blur-[100px]"></div>
        <div class="relative container-max">
            <livewire:components.section-heading title="Simple <span class='text-gradient-blue'>Pricing</span>" subtitle="Choose the plan that fits your goals" alignment="center" />
            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto items-start mt-12">
                @forelse ($pricingPlans as $plan)
                    <livewire:components.pricing-card
                        :name="$plan['name']"
                        :price="number_format($plan['price_monthly'], 0)"
                        period="/month"
                        :features="$plan['features']"
                        :badge="$plan['badge'] ?? ''"
                        :isFeatured="$plan['is_featured'] ?? false"
                        ctaText="Get Started"
                        ctaUrl="{{ route('register') }}"
                        :key="'pricing-'.$plan['id']" />
                @empty
                    <livewire:components.pricing-card name="Basic" price="0" period="/month" :features="['AI Training Plans', 'Basic Analytics', 'Community Access']" ctaText="Get Started" />
                    <livewire:components.pricing-card name="Pro" price="29" period="/month" :features="['Everything in Basic', 'Smart Meal Plans', 'Advanced Analytics', 'Priority Support']" badge="Most Popular" :isFeatured="true" ctaText="Get Started" />
                    <livewire:components.pricing-card name="Elite" price="49" period="/month" :features="['Everything in Pro', '1-on-1 Coaching', 'Custom Meal Plans', 'VIP Support', 'Exclusive Content']" ctaText="Get Started" />
                @endforelse
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="section-padding relative overflow-hidden" id="testimonials">
        <div class="absolute inset-0 gradient-testimonials"></div>
        <div class="absolute top-10 left-1/4 w-[500px] h-[500px] bg-brand-red/12 rounded-full blur-[150px]"></div>
        <div class="absolute bottom-10 right-1/4 w-[400px] h-[400px] bg-brand-blue/10 rounded-full blur-[120px] anim-float"></div>
        <div class="relative container-max">
            <livewire:components.section-heading title="What Our <span class='text-gradient-blue'>Members</span> Say" subtitle="Real results from real people" alignment="center" />
            <div class="grid md:grid-cols-3 gap-8 mt-12">
                @forelse ($testimonials as $testimonial)
                    <livewire:components.testimonial-card
                        :name="$testimonial['name']"
                        :role="$testimonial['role'] ?? ''"
                        :photo="$testimonial['photo'] ?? ''"
                        :review="$testimonial['review']"
                        :rating="$testimonial['rating'] ?? 5"
                        :key="'testimonial-'.$testimonial['id']" />
                @empty
                    <livewire:components.testimonial-card name="Sarah Johnson" role="Member since 2024" review="The AI training plans are incredible! I've seen more progress in 3 months than I did in 2 years at other gyms." :rating="5" />
                    <livewire:components.testimonial-card name="Mark Williams" role="Fitness Enthusiast" review="The meal planning feature completely changed my approach to nutrition. Finally, a system that works with my lifestyle." :rating="5" />
                    <livewire:components.testimonial-card name="Emily Chen" role="Wellness Coach" review="As a fitness professional, I'm impressed by the technology. The progress tracking and analytics are top-notch." :rating="5" />
                @endforelse
            </div>
        </div>
    </section>
</div>
