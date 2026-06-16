<?php

namespace App\Livewire\Components;

use Livewire\Component;

class ContentBlock extends Component
{
    public string $title = '';

    public string $subtitle = '';

    public string $content = '';

    public string $image = '';

    public string $buttonText = '';

    public string $buttonUrl = '';

    public bool $reverse = false;

    public function render()
    {
        return view('livewire.components.content-block');
    }
}
