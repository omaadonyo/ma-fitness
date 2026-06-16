<?php

namespace App\Livewire\Components;

use Livewire\Component;

class TestimonialCard extends Component
{
    public string $name = '';

    public string $role = '';

    public string $photo = '';

    public string $review = '';

    public int $rating = 5;

    public function render()
    {
        return view('livewire.components.testimonial-card');
    }
}
