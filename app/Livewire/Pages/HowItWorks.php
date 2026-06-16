<?php

namespace App\Livewire\Pages;

use App\Models\ContentSection;
use App\Models\Faq;
use Livewire\Component;

class HowItWorks extends Component
{
    public array $steps = [];

    public array $faqs = [];

    public function mount(): void
    {
        $this->steps = ContentSection::active()->forPage('how-it-works')->get()->toArray();
        $this->faqs = Faq::active()->sorted()->get()->toArray();
    }

    public function render()
    {
        return view('livewire.pages.how-it-works')
            ->layout('layouts.marketing', ['title' => 'How It Works']);
    }
}
