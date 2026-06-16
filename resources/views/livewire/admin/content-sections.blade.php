<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-brand-black">Content Sections</h1>
        <button wire:click="create" class="px-4 py-2 bg-brand-blue text-white rounded-lg hover:bg-brand-blue-dark transition-colors text-sm font-semibold">+ New Section</button>
    </div>

    @if ($editingId)
        <div class="bg-white rounded-xl border border-neutral-200 p-6 mb-6 shadow-sm">
            <h2 class="text-lg font-semibold text-brand-black mb-4">{{ $editingId === 'new' ? 'Create' : 'Edit' }} Content Section</h2>
            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Title</label>
                        <input wire:model="title" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                        @error('title') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Slug</label>
                        <input wire:model="slug" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                        @error('slug') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Subtitle</label>
                        <input wire:model="subtitle" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Page Name</label>
                        <select wire:model="page_name" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                            <option value="home">Home</option>
                            <option value="services">Services</option>
                            <option value="how-it-works">How It Works</option>
                            <option value="pricing">Pricing</option>
                        </select>
                        @error('page_name') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-1">Content</label>
                    <textarea wire:model="content" rows="4" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Image URL</label>
                        <input wire:model="image" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Button Text</label>
                        <input wire:model="button_text" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Button URL</label>
                        <input wire:model="button_url" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Sort Order</label>
                        <input type="number" wire:model="sort_order" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                    </div>
                    <div class="flex items-end pb-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="rounded border-neutral-300 text-brand-blue focus:ring-brand-blue">
                            <span class="text-sm text-neutral-700">Active</span>
                        </label>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="px-6 py-2 bg-brand-blue text-white rounded-lg hover:bg-brand-blue-dark transition-colors text-sm font-semibold">Save</button>
                    <button type="button" wire:click="cancel" class="px-6 py-2 bg-neutral-100 text-neutral-700 rounded-lg hover:bg-neutral-200 transition-colors text-sm">Cancel</button>
                </div>
            </form>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-neutral-200 overflow-hidden shadow-sm">
        <table class="w-full">
            <thead class="bg-neutral-50 border-b border-neutral-200">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Title</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Page</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Order</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Status</th>
                    <th class="text-right px-4 py-3 text-sm font-semibold text-neutral-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @foreach ($sections as $section)
                    <tr class="hover:bg-neutral-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-neutral-800">{{ $section->title }}</td>
                        <td class="px-4 py-3 text-sm text-neutral-600 capitalize">{{ $section->page_name }}</td>
                        <td class="px-4 py-3 text-sm text-neutral-600">{{ $section->sort_order }}</td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $section->id }})" class="text-xs font-semibold px-2 py-1 rounded-full {{ $section->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $section->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="edit({{ $section->id }})" class="text-sm text-brand-blue hover:text-brand-blue-dark mr-3">Edit</button>
                            <button wire:click="delete({{ $section->id }})" wire:confirm="Delete this section?" class="text-sm text-brand-red hover:text-brand-red-dark">Delete</button>
                        </td>
                    </tr>
                @endforeach
                @if ($sections->isEmpty())
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-neutral-500 text-sm">No sections yet. Click "New Section" to create one.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
