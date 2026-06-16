<?php

namespace App\Livewire\Admin;

use App\Models\Faq;
use Livewire\Component;

class Faqs extends Component
{
    public $faqs;

    public $editingId = null;

    public $question = '';

    public $answer = '';

    public $sort_order = 0;

    public $is_active = true;

    public function mount(): void
    {
        $this->faqs = Faq::orderBy('sort_order')->get();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->editingId = 'new';
    }

    public function edit(int $id): void
    {
        $f = Faq::findOrFail($id);
        $this->editingId = $id;
        $this->question = $f->question;
        $this->answer = $f->answer;
        $this->sort_order = $f->sort_order;
        $this->is_active = $f->is_active;
    }

    public function save(): void
    {
        $this->validate([
            'question' => 'required|max:255',
            'answer' => 'required',
        ]);

        $data = [
            'question' => $this->question,
            'answer' => $this->answer,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId === 'new') {
            Faq::create($data);
        } else {
            Faq::findOrFail($this->editingId)->update($data);
        }

        $this->faqs = Faq::orderBy('sort_order')->get();
        $this->editingId = null;
    }

    public function delete(int $id): void
    {
        Faq::findOrFail($id)->delete();
        $this->faqs = Faq::orderBy('sort_order')->get();
    }

    public function toggleActive(int $id): void
    {
        $f = Faq::findOrFail($id);
        $f->update(['is_active' => ! $f->is_active]);
        $this->faqs = Faq::orderBy('sort_order')->get();
    }

    public function resetForm(): void
    {
        $this->question = '';
        $this->answer = '';
        $this->sort_order = 0;
        $this->is_active = true;
    }

    public function cancel(): void
    {
        $this->editingId = null;
    }

    public function render()
    {
        return view('livewire.admin.faqs')
            ->layout('layouts.app', ['title' => 'FAQs']);
    }
}
