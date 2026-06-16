<?php

namespace App\Livewire\Admin;

use App\Models\PricingPlan;
use Livewire\Component;

class PricingPlans extends Component
{
    public $plans;

    public $editingId = null;

    public $name = '';

    public $price_monthly = 0;

    public $price_yearly = 0;

    public $features = '';

    public $badge = '';

    public $is_featured = false;

    public $is_active = true;

    public function mount(): void
    {
        $this->plans = PricingPlan::all();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->editingId = 'new';
    }

    public function edit(int $id): void
    {
        $p = PricingPlan::findOrFail($id);
        $this->editingId = $id;
        $this->name = $p->name;
        $this->price_monthly = $p->price_monthly;
        $this->price_yearly = $p->price_yearly;
        $this->features = implode("\n", $p->features);
        $this->badge = $p->badge ?? '';
        $this->is_featured = $p->is_featured;
        $this->is_active = $p->is_active;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|max:255',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
        ]);

        $data = [
            'name' => $this->name,
            'price_monthly' => $this->price_monthly,
            'price_yearly' => $this->price_yearly,
            'features' => array_filter(array_map('trim', explode("\n", $this->features))),
            'badge' => $this->badge,
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId === 'new') {
            PricingPlan::create($data);
        } else {
            PricingPlan::findOrFail($this->editingId)->update($data);
        }

        $this->plans = PricingPlan::all();
        $this->editingId = null;
    }

    public function delete(int $id): void
    {
        PricingPlan::findOrFail($id)->delete();
        $this->plans = PricingPlan::all();
    }

    public function toggleActive(int $id): void
    {
        $p = PricingPlan::findOrFail($id);
        $p->update(['is_active' => ! $p->is_active]);
        $this->plans = PricingPlan::all();
    }

    public function resetForm(): void
    {
        $this->name = '';
        $this->price_monthly = 0;
        $this->price_yearly = 0;
        $this->features = '';
        $this->badge = '';
        $this->is_featured = false;
        $this->is_active = true;
    }

    public function cancel(): void
    {
        $this->editingId = null;
    }

    public function render()
    {
        return view('livewire.admin.pricing-plans')
            ->layout('layouts.app', ['title' => 'Pricing Plans']);
    }
}
