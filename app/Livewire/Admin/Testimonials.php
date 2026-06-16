<?php

namespace App\Livewire\Admin;

use App\Models\Testimonial;
use Livewire\Component;

class Testimonials extends Component
{
    public $testimonials;

    public $editingId = null;

    public $name = '';

    public $role = '';

    public $photo = '';

    public $review = '';

    public $rating = 5;

    public $is_active = true;

    public function mount(): void
    {
        $this->testimonials = Testimonial::all();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->editingId = 'new';
    }

    public function edit(int $id): void
    {
        $t = Testimonial::findOrFail($id);
        $this->editingId = $id;
        $this->name = $t->name;
        $this->role = $t->role ?? '';
        $this->photo = $t->photo ?? '';
        $this->review = $t->review;
        $this->rating = $t->rating;
        $this->is_active = $t->is_active;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|max:255',
            'review' => 'required',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $data = [
            'name' => $this->name,
            'role' => $this->role,
            'photo' => $this->photo,
            'review' => $this->review,
            'rating' => $this->rating,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId === 'new') {
            Testimonial::create($data);
        } else {
            Testimonial::findOrFail($this->editingId)->update($data);
        }

        $this->testimonials = Testimonial::all();
        $this->editingId = null;
    }

    public function delete(int $id): void
    {
        Testimonial::findOrFail($id)->delete();
        $this->testimonials = Testimonial::all();
    }

    public function toggleActive(int $id): void
    {
        $t = Testimonial::findOrFail($id);
        $t->update(['is_active' => ! $t->is_active]);
        $this->testimonials = Testimonial::all();
    }

    public function resetForm(): void
    {
        $this->name = '';
        $this->role = '';
        $this->photo = '';
        $this->review = '';
        $this->rating = 5;
        $this->is_active = true;
    }

    public function cancel(): void
    {
        $this->editingId = null;
    }

    public function render()
    {
        return view('livewire.admin.testimonials')
            ->layout('layouts.app', ['title' => 'Testimonials']);
    }
}
