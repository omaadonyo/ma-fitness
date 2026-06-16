<?php

namespace App\Livewire\Components;

use Livewire\Component;

class ServiceCard extends Component
{
    public string $icon = '';

    public string $title = '';

    public string $description = '';

    public string $buttonText = '';

    public string $buttonUrl = '';

    public function render()
    {
        return view('livewire.components.service-card');
    }
}
