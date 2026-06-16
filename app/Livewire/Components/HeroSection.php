<?php

namespace App\Livewire\Components;

use Livewire\Component;

class HeroSection extends Component
{
    public string $headline = '';

    public string $subheadline = '';

    public string $ctaText = '';

    public string $ctaUrl = '';

    public string $image = '';

    public function render()
    {
        return view('livewire.components.hero-section');
    }
}
