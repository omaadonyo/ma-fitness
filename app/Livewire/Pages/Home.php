<?php

namespace App\Livewire\Pages;

use App\Models\ContentSection;
use App\Models\PricingPlan;
use App\Models\Testimonial;
use Livewire\Component;

class Home extends Component
{
    public array $features = [];

    public array $transformations = [];

    public array $pricingPlans = [];

    public array $testimonials = [];

    public function mount(): void
    {
        $sections = ContentSection::active()->forPage('home')->get();

        $this->features = $sections->where('slug', 'like', 'feature-%')->values()->toArray();
        $this->transformations = $sections->where('slug', 'like', 'transformation-%')->values()->toArray();

        $this->pricingPlans = PricingPlan::active()->get()->toArray();
        $this->testimonials = Testimonial::active()->get()->toArray();
    }

    public function render()
    {
        return view('livewire.pages.home')
            ->layout('layouts.marketing', ['title' => 'Home']);
    }
}
