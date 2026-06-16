<?php

namespace App\Livewire\Pages;

use App\Models\ContentSection;
use App\Models\Service;
use Livewire\Component;

class Services extends Component
{
    public array $services = [];

    public array $contentBlocks = [];

    public function mount(): void
    {
        $this->services = Service::active()->sorted()->get()->toArray();
        $this->contentBlocks = ContentSection::active()->forPage('services')->get()->toArray();
    }

    public function render()
    {
        return view('livewire.pages.services')
            ->layout('layouts.marketing', ['title' => 'Services']);
    }
}
