<div>
    {{-- Hero --}}
    <section class="relative overflow-hidden min-h-[60vh] flex items-center pt-20">
        <div class="absolute inset-0">
            <img src="/images/BO2A9678.JPG" alt="" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/40"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 left-20 w-72 h-72 bg-brand-blue/30 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-20 right-20 w-80 h-80 bg-brand-red/20 rounded-full blur-[120px]"></div>
        </div>
        <div class="relative section-padding w-full">
            <div class="container-max text-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 glass rounded-full text-sm text-white/80 mb-6">
                    <span class="w-2 h-2 rounded-full bg-brand-blue anim-pulse-slow"></span>
                    <span>What We Offer</span>
                </div>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-white leading-[1.1]">Our <span class="text-gradient-blue">Services</span></h1>
                <p class="text-xl text-white/60 max-w-2xl mx-auto mt-6">Comprehensive fitness solutions designed to help you achieve your goals faster.</p>
            </div>
        </div>
    </section>

    {{-- Service Cards --}}
    <section class="section-padding relative overflow-hidden">
        <div class="absolute inset-0 bg-black"></div>
        <div class="absolute top-0 left-1/3 w-96 h-96 bg-brand-blue/10 rounded-full blur-[100px]"></div>
        <div class="relative container-max">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($services as $service)
                    <livewire:components.service-card
                        :icon="$service['icon'] ?? ''"
                        :title="$service['title']"
                        :description="$service['description']"
                        :buttonText="$service['button_text'] ?? ''"
                        :buttonUrl="$service['button_url'] ?? '#'"
                        :key="'service-'.$service['id']" />
                @empty
                    <livewire:components.service-card icon="" title="Modern Gym" description="State-of-the-art equipment and spacious workout areas designed for all fitness levels." buttonText="Learn More" buttonUrl="#" />
                    <livewire:components.service-card icon="" title="Sauna" description="Relax and recover in our premium sauna facilities. Perfect for post-workout rejuvenation." buttonText="Learn More" buttonUrl="#" />
                    <livewire:components.service-card icon="" title="Steam Rooms" description="Luxurious steam rooms to help you unwind, detoxify, and improve circulation." buttonText="Learn More" buttonUrl="#" />
                    <livewire:components.service-card icon="" title="Massage Rooms" description="Professional massage therapy to speed up recovery and reduce muscle tension." buttonText="Learn More" buttonUrl="#" />
                    <livewire:components.service-card icon="" title="AI Training" description="Cutting-edge AI-powered workout plans that adapt to your progress in real-time." buttonText="Learn More" buttonUrl="#" />
                    <livewire:components.service-card icon="" title="Nutrition Planning" description="Smart meal plans tailored to your dietary needs and fitness goals." buttonText="Learn More" buttonUrl="#" />
                @endforelse
            </div>
        </div>
    </section>

    {{-- Content Blocks from CMS --}}
    @foreach ($contentBlocks as $block)
        <section class="section-padding relative overflow-hidden {{ $loop->even ? 'bg-neutral-950' : 'bg-black' }}">
            <div class="relative container-max">
                <livewire:components.content-block
                    :title="$block['title']"
                    :subtitle="$block['subtitle'] ?? ''"
                    :content="$block['content'] ?? ''"
                    :image="$block['image'] ?? ''"
                    :buttonText="$block['button_text'] ?? ''"
                    :buttonUrl="$block['button_url'] ?? '#'"
                    :reverse="$loop->even" />
            </div>
        </section>
    @endforeach
</div>
