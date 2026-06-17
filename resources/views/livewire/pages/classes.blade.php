<div>
    {{-- Hero --}}
    <section class="relative overflow-hidden min-h-[50vh] flex items-center pt-20">
        <div class="absolute inset-0">
            <img src="/images/BO2A9639.JPG" alt="" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/40"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>
        <div class="absolute top-20 right-20 w-80 h-80 bg-brand-blue/30 rounded-full blur-[120px] opacity-20"></div>
        <div class="relative section-padding w-full">
            <div class="container-max text-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 glass rounded-full text-sm text-white/80 mb-6">
                    <span class="w-2 h-2 rounded-full bg-green-400 anim-pulse-slow"></span>
                    <span>Book Your Spot</span>
                </div>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-white leading-[1.1]">Gym <span class="text-gradient-blue">Classes</span></h1>
                <p class="text-xl text-white/60 max-w-2xl mx-auto mt-6">Browse our weekly schedule and book your slot instantly. No registration needed.</p>
            </div>
        </div>
    </section>

    {{-- Calendar & Schedule --}}
    <section class="section-padding relative overflow-hidden">
        <div class="absolute inset-0 bg-black"></div>
        <div class="absolute top-0 left-1/3 w-96 h-96 bg-brand-blue/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 right-1/3 w-96 h-96 bg-brand-red/10 rounded-full blur-[100px]"></div>

        <div class="relative container-max">
            {{-- Day selector --}}
            <div class="flex gap-2 mb-10 overflow-x-auto pb-2 justify-center flex-wrap">
                @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $i => $day)
                    <button wire:click="selectDay({{ $i }})"
                            class="px-5 py-3 rounded-lg font-bold text-sm transition-all duration-300 flex-shrink-0"
                            :class="$wire.selectedDay === {{ $i }} ? 'bg-gradient-to-r from-brand-blue to-brand-blue-dark text-white shadow-lg shadow-brand-blue/25' : 'glass text-white/50 hover:text-white hover:bg-white/10'">
                        <span class="block text-xs opacity-60 mb-0.5">{{ substr($day, 0, 3) }}</span>
                        <span class="block">{{ now()->startOfWeek()->addDays($i)->format('d') }}</span>
                    </button>
                @endforeach
            </div>

            {{-- Schedule grid --}}
            <div class="space-y-3 max-w-4xl mx-auto">
                @php $dayClasses = $schedule; @endphp
                @forelse ($dayClasses as $index => $class)
                    <div class="group glass-card rounded-md p-5 border border-white/5 hover:shadow-card-hover transition-all duration-500 hover:-translate-y-0.5 cursor-pointer"
                         x-intersect:enter="$el.style.opacity='1'; $el.style.transform='translateY(0)'"
                         style="opacity:0; transform:translateY(20px); transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1) {{ $index * 40 }}ms"
                         @click="$wire.openBooking({{ $index }})">
                        <div class="flex items-center gap-4 sm:gap-6">
                            <div class="hidden sm:flex flex-col items-center justify-center w-20 h-20 rounded-md bg-white/5 border border-white/5 flex-shrink-0">
                                <span class="text-2xl font-black text-white">{{ explode(':', $class['time'])[1] }}</span>
                                <span class="text-xs text-white/40 -mt-0.5">{{ explode(':', $class['time'])[0] }}:00</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="w-2 h-2 rounded-full" style="background: var(--color-{{ $class['color'] }})"></span>
                                    <h3 class="text-lg font-bold text-white truncate">{{ $class['name'] }}</h3>
                                </div>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-white/40">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ $class['instructor'] }}
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $class['time'] }} · {{ $class['duration'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <div class="text-sm font-bold {{ $class['booked'] >= $class['capacity'] ? 'text-brand-red' : 'text-green-400' }}">
                                    {{ $class['capacity'] - $class['booked'] }}/{{ $class['capacity'] }}
                                </div>
                                <div class="text-xs text-white/30">spots left</div>
                            </div>
                            <div class="hidden sm:flex">
                                <button class="px-5 py-2.5 {{ $class['booked'] >= $class['capacity'] ? 'bg-white/5 text-white/30 cursor-not-allowed' : 'btn-primary' }} text-sm !px-5 !py-2.5 whitespace-nowrap">
                                    <span class="relative z-10">{{ $class['booked'] >= $class['capacity'] ? 'Full' : 'Book' }}</span>
                                    <span class="shine"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-20">
                        <div class="w-20 h-20 rounded-md glass flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">No classes today</h3>
                        <p class="text-white/40">Check another day for available sessions.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Booking Modal --}}
    <div x-data="{ open: $wire.entangle('showBooking').live }"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4"
         x-transition:enter="transition-all duration-300 ease-out"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-all duration-200 ease-in"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="$wire.closeBooking()"></div>
        <div class="relative w-full max-w-lg"
             x-transition:enter="transition-all duration-300 ease-out"
             x-transition:enter-start="opacity-0 scale-95 translate-y-8"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition-all duration-200 ease-in"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-8">
            @if ($selectedClass)
                <div class="rounded-lg p-8" style="background: #0a0a0a; border: 1px solid rgba(255,255,255,0.08);">
                    @if ($booked)
                        {{-- Success state --}}
                        <div class="text-center py-6">
                            <div class="w-20 h-20 rounded-md bg-green-500/20 flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-2xl font-black text-white mb-2">You're Booked!</h3>
                            <p class="text-white/50 mb-2">{{ $selectedClass['name'] }} with <strong class="text-white">{{ $selectedClass['instructor'] }}</strong></p>
                            <p class="text-white/40 text-sm">{{ $selectedClass['time'] }} · {{ $selectedClass['duration'] }}</p>
                            <button @click="$wire.closeBooking()" class="mt-8 btn-primary text-sm !px-8 !py-3">
                                <span class="relative z-10">Done</span>
                                <span class="shine"></span>
                            </button>
                        </div>
                    @else
                        {{-- Booking form --}}
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-2xl font-black text-white">{{ $selectedClass['name'] }}</h3>
                                <p class="text-white/40 text-sm mt-1">
                                    {{ $selectedClass['time'] }} · {{ $selectedClass['duration'] }} · {{ $selectedClass['instructor'] }}
                                </p>
                            </div>
                            <button @click="$wire.closeBooking()" class="p-2 rounded-lg hover:bg-white/10 transition-all duration-300">
                                <svg class="w-5 h-5 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <p class="text-white/40 text-sm mb-6 leading-relaxed">{{ $selectedClass['description'] }}</p>

                        <div class="flex items-center gap-3 mb-6 p-4 rounded-md bg-white/[0.03] border border-white/5">
                            <div class="w-3 h-3 rounded-full bg-green-400 anim-pulse-slow"></div>
                            <div>
                                <span class="text-white font-semibold text-sm">{{ $selectedClass['capacity'] - $selectedClass['booked'] }} spots remaining</span>
                                <span class="text-white/30 text-xs ml-2">out of {{ $selectedClass['capacity'] }}</span>
                            </div>
                        </div>

                        <form wire:submit="submitBooking" class="space-y-4">
                            <div>
                                <label for="bookerName" class="block text-sm font-medium text-white/60 mb-1.5">Your Name *</label>
                                <input wire:model="bookerName" id="bookerName" type="text" required
                                       class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 text-white placeholder-white/30 focus:outline-none focus:border-brand-blue/50 focus:ring-1 focus:ring-brand-blue/30 transition-all duration-300"
                                       placeholder="Enter your name">
                                @error('bookerName') <span class="text-xs text-brand-red mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="bookerEmail" class="block text-sm font-medium text-white/60 mb-1.5">Email Address *</label>
                                <input wire:model="bookerEmail" id="bookerEmail" type="email" required
                                       class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 text-white placeholder-white/30 focus:outline-none focus:border-brand-blue/50 focus:ring-1 focus:ring-brand-blue/30 transition-all duration-300"
                                       placeholder="your@email.com">
                                @error('bookerEmail') <span class="text-xs text-brand-red mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="bookerPhone" class="block text-sm font-medium text-white/60 mb-1.5">Phone (optional)</label>
                                <input wire:model="bookerPhone" id="bookerPhone" type="tel"
                                       class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 text-white placeholder-white/30 focus:outline-none focus:border-brand-blue/50 focus:ring-1 focus:ring-brand-blue/30 transition-all duration-300"
                                       placeholder="+1 (555) 000-0000">
                            </div>
                            <button type="submit" class="w-full py-4 bg-gradient-to-r from-brand-blue to-brand-blue-dark text-white font-bold rounded-lg shadow-lg shadow-brand-blue/25 hover:shadow-xl hover:shadow-brand-blue/30 transition-all duration-300">
                                Confirm Booking
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
