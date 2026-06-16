<?php

namespace App\Livewire\Components;

use Livewire\Component;

class SectionHeading extends Component
{
    public string $title;

    public string $subtitle = '';

    public string $alignment = 'center';

    public string $tag = 'h2';

    public function render()
    {
        return view('livewire.components.section-heading');
    }
}
