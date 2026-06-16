<?php

namespace App\Livewire\Admin;

use App\Models\ContentSection;
use Livewire\Component;

class ContentSections extends Component
{
    public $sections;

    public $editingId = null;

    public $title = '';

    public $slug = '';

    public $subtitle = '';

    public $content = '';

    public $image = '';

    public $button_text = '';

    public $button_url = '';

    public $page_name = 'home';

    public $sort_order = 0;

    public $is_active = true;

    public function mount(): void
    {
        $this->sections = ContentSection::orderBy('sort_order')->get();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->editingId = 'new';
    }

    public function edit(int $id): void
    {
        $section = ContentSection::findOrFail($id);
        $this->editingId = $id;
        $this->title = $section->title;
        $this->slug = $section->slug;
        $this->subtitle = $section->subtitle ?? '';
        $this->content = $section->content ?? '';
        $this->image = $section->image ?? '';
        $this->button_text = $section->button_text ?? '';
        $this->button_url = $section->button_url ?? '';
        $this->page_name = $section->page_name;
        $this->sort_order = $section->sort_order;
        $this->is_active = $section->is_active;
    }

    public function save(): void
    {
        $this->validate([
            'title' => 'required|max:255',
            'slug' => 'required|max:255|unique:content_sections,slug,'.($this->editingId === 'new' ? 'NULL' : $this->editingId),
            'page_name' => 'required|max:50',
            'sort_order' => 'integer',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'subtitle' => $this->subtitle,
            'content' => $this->content,
            'image' => $this->image,
            'button_text' => $this->button_text,
            'button_url' => $this->button_url,
            'page_name' => $this->page_name,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId === 'new') {
            ContentSection::create($data);
        } else {
            ContentSection::findOrFail($this->editingId)->update($data);
        }

        $this->sections = ContentSection::orderBy('sort_order')->get();
        $this->editingId = null;
    }

    public function delete(int $id): void
    {
        ContentSection::findOrFail($id)->delete();
        $this->sections = ContentSection::orderBy('sort_order')->get();
    }

    public function toggleActive(int $id): void
    {
        $section = ContentSection::findOrFail($id);
        $section->update(['is_active' => ! $section->is_active]);
        $this->sections = ContentSection::orderBy('sort_order')->get();
    }

    public function resetForm(): void
    {
        $this->title = '';
        $this->slug = '';
        $this->subtitle = '';
        $this->content = '';
        $this->image = '';
        $this->button_text = '';
        $this->button_url = '';
        $this->page_name = 'home';
        $this->sort_order = 0;
        $this->is_active = true;
    }

    public function cancel(): void
    {
        $this->editingId = null;
    }

    public function render()
    {
        return view('livewire.admin.content-sections')
            ->layout('layouts.app', ['title' => 'Content Sections']);
    }
}
