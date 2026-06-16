<?php

namespace App\Livewire\Components;

use Livewire\Component;

class PricingCard extends Component
{
    public string $name = '';

    public string $price = '';

    public string $period = '/month';

    public array $features = [];

    public string $badge = '';

    public bool $isFeatured = false;

    public string $ctaText = 'Get Started';

    public string $ctaUrl = '#';

    public function render()
    {
        return view('livewire.components.pricing-card');
    }
}
