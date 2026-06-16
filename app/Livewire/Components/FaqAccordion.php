<?php

namespace App\Livewire\Components;

use Livewire\Component;

class FaqAccordion extends Component
{
    public array $faqs = [];

    public ?int $openIndex = null;

    public function toggle(int $index): void
    {
        $this->openIndex = $this->openIndex === $index ? null : $index;
    }

    public function render()
    {
        return view('livewire.components.faq-accordion');
    }
}
