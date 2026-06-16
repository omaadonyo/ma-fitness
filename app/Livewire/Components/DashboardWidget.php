<?php

namespace App\Livewire\Components;

use Livewire\Component;

class DashboardWidget extends Component
{
    public string $title = '';

    public string $type = 'chart';

    public function render()
    {
        return view('livewire.components.dashboard-widget');
    }
}
