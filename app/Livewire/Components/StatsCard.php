<?php

namespace App\Livewire\Components;

use Livewire\Component;

class StatsCard extends Component
{
    public string $label = '';

    public string $value = '';

    public string $icon = '';

    public string $trend = '';

    public string $color = 'brand-blue';

    public function render()
    {
        return view('livewire.components.stats-card');
    }
}
