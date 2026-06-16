<?php

namespace App\Livewire\Pages;

use Livewire\Component;

class Classes extends Component
{
    public int $selectedDay = 0;
    public bool $showBooking = false;
    public ?array $selectedClass = null;
    public string $bookerName = '';
    public string $bookerEmail = '';
    public string $bookerPhone = '';
    public bool $booked = false;

    public array $schedule = [];

    public function mount(): void
    {
        $today = now()->dayOfWeek;
        $this->selectedDay = $today === 0 ? 0 : $today - 1;

        $this->schedule = [
            ['time' => '06:00', 'name' => 'HIIT Circuit', 'instructor' => 'Alex', 'duration' => '45 min', 'capacity' => 20, 'booked' => 12, 'color' => 'brand-red', 'description' => 'High-intensity interval training combining cardio and strength exercises for maximum calorie burn.'],
            ['time' => '07:00', 'name' => 'Yoga Flow', 'instructor' => 'Sarah', 'duration' => '60 min', 'capacity' => 25, 'booked' => 8, 'color' => 'brand-blue', 'description' => 'Fluid vinyasa sequence focusing on breath, alignment, and mindful movement for all levels.'],
            ['time' => '08:00', 'name' => 'Strength Foundations', 'instructor' => 'Mark', 'duration' => '50 min', 'capacity' => 15, 'booked' => 10, 'color' => 'brand-red', 'description' => 'Build functional strength with compound lifts, proper form coaching, and progressive overload.'],
            ['time' => '09:00', 'name' => 'Boxing', 'instructor' => 'James', 'duration' => '55 min', 'capacity' => 18, 'booked' => 14, 'color' => 'brand-red', 'description' => 'Technique-driven boxing workout combining bag work, footwork drills, and conditioning.'],
            ['time' => '10:00', 'name' => 'Pilates', 'instructor' => 'Emma', 'duration' => '50 min', 'capacity' => 20, 'booked' => 6, 'color' => 'brand-blue', 'description' => 'Core-focused mat Pilates improving posture, flexibility, and overall body control.'],
            ['time' => '12:00', 'name' => 'Lunch Express', 'instructor' => 'Alex', 'duration' => '30 min', 'capacity' => 25, 'booked' => 15, 'color' => 'brand-blue', 'description' => 'Quick but intense full-body workout designed for your lunch break. Maximum results in minimum time.'],
            ['time' => '16:00', 'name' => 'Cardio Dance', 'instructor' => 'Lisa', 'duration' => '45 min', 'capacity' => 30, 'booked' => 20, 'color' => 'brand-red', 'description' => 'High-energy dance-based cardio session that feels like a party while you burn serious calories.'],
            ['time' => '17:00', 'name' => 'Spinning', 'instructor' => 'Mike', 'duration' => '45 min', 'capacity' => 25, 'booked' => 18, 'color' => 'brand-blue', 'description' => 'Indoor cycling workout with timed sprints, climbs, and intervals set to energizing music.'],
            ['time' => '18:00', 'name' => 'Full Body Burn', 'instructor' => 'Sarah', 'duration' => '60 min', 'capacity' => 20, 'booked' => 17, 'color' => 'brand-red', 'description' => 'Comprehensive full-body workout targeting every major muscle group with compound movements.'],
            ['time' => '19:00', 'name' => 'Evening Yoga', 'instructor' => 'Emma', 'duration' => '60 min', 'capacity' => 25, 'booked' => 9, 'color' => 'brand-blue', 'description' => 'Restorative evening yoga to unwind, stretch, and prepare your body and mind for restful sleep.'],
        ];
    }

    public function selectDay(int $day): void
    {
        $this->selectedDay = $day;
        $this->showBooking = false;
        $this->selectedClass = null;
    }

    public function openBooking(int $index): void
    {
        $this->selectedClass = array_merge($this->schedule[$index], ['index' => $index]);
        $this->showBooking = true;
        $this->booked = false;
        $this->bookerName = '';
        $this->bookerEmail = '';
        $this->bookerPhone = '';
    }

    public function closeBooking(): void
    {
        $this->showBooking = false;
        $this->selectedClass = null;
    }

    public function submitBooking(): void
    {
        $this->validate([
            'bookerName' => 'required|min:2',
            'bookerEmail' => 'required|email',
        ]);
        $this->booked = true;
    }

    public function render()
    {
        return view('livewire.pages.classes')
            ->layout('layouts.marketing', ['title' => 'Classes']);
    }
}
