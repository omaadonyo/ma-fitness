@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="MA-Fitness Gym" {{ $attributes->merge(['href' => route('dashboard')]) }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-brand-red text-white">
            <span class="font-bold text-sm">M</span>
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="MA-Fitness Gym" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-brand-red text-white">
            <span class="font-bold text-sm">M</span>
        </x-slot>
    </flux:brand>
@endif
