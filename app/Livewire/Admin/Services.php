<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use Livewire\Component;

class Services extends Component
{
    public $services;

    public $editingId = null;

    public $icon = '';

    public $title = '';

    public $description = '';

    public $button_text = '';

    public $button_url = '';

    public $sort_order = 0;

    public $is_active = true;

    public function mount(): void
    {
        $this->services = Service::orderBy('sort_order')->get();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->editingId = 'new';
    }

    public function edit(int $id): void
    {
        $s = Service::findOrFail($id);
        $this->editingId = $id;
        $this->icon = $s->icon ?? '';
        $this->title = $s->title;
        $this->description = $s->description;
        $this->button_text = $s->button_text ?? '';
        $this->button_url = $s->button_url ?? '';
        $this->sort_order = $s->sort_order;
        $this->is_active = $s->is_active;
    }

    public function save(): void
    {
        $this->validate([
            'title' => 'required|max:255',
            'description' => 'required',
        ]);

        $data = [
            'icon' => $this->icon,
            'title' => $this->title,
            'description' => $this->description,
            'button_text' => $this->button_text,
            'button_url' => $this->button_url,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId === 'new') {
            Service::create($data);
        } else {
            Service::findOrFail($this->editingId)->update($data);
        }

        $this->services = Service::orderBy('sort_order')->get();
        $this->editingId = null;
    }

    public function delete(int $id): void
    {
        Service::findOrFail($id)->delete();
        $this->services = Service::orderBy('sort_order')->get();
    }

    public function toggleActive(int $id): void
    {
        $s = Service::findOrFail($id);
        $s->update(['is_active' => ! $s->is_active]);
        $this->services = Service::orderBy('sort_order')->get();
    }

    public function resetForm(): void
    {
        $this->icon = '';
        $this->title = '';
        $this->description = '';
        $this->button_text = '';
        $this->button_url = '';
        $this->sort_order = 0;
        $this->is_active = true;
    }

    public function cancel(): void
    {
        $this->editingId = null;
    }

    public function render()
    {
        return view('livewire.admin.services')
            ->layout('layouts.app', ['title' => 'Services']);
    }
}
