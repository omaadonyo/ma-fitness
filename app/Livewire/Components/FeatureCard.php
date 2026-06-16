<?php

namespace App\Livewire\Components;

use Livewire\Component;

class FeatureCard extends Component
{
    public string $icon = '';

    public string $title = '';

    public string $description = '';

    public string $color = 'brand-blue';

    public function render()
    {
        return view('livewire.components.feature-card');
    }
}
