<?php

namespace App\Livewire\Pages;

use App\Models\PricingPlan;
use Livewire\Component;

class Pricing extends Component
{
    public array $plans = [];

    public bool $isYearly = false;

    public function mount(): void
    {
        $this->plans = PricingPlan::active()->get()->toArray();
    }

    public function toggleBilling(): void
    {
        $this->isYearly = ! $this->isYearly;
    }

    public function render()
    {
        return view('livewire.pages.pricing')
            ->layout('layouts.marketing', ['title' => 'Pricing']);
    }
}
