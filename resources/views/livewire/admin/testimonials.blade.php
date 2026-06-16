<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-brand-black">Testimonials</h1>
        <button wire:click="create" class="px-4 py-2 bg-brand-blue text-white rounded-lg hover:bg-brand-blue-dark transition-colors text-sm font-semibold">+ New Testimonial</button>
    </div>

    @if ($editingId)
        <div class="bg-white rounded-xl border border-neutral-200 p-6 mb-6 shadow-sm">
            <h2 class="text-lg font-semibold text-brand-black mb-4">{{ $editingId === 'new' ? 'Create' : 'Edit' }} Testimonial</h2>
            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Name</label>
                        <input wire:model="name" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                        @error('name') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Role</label>
                        <input wire:model="role" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-1">Review</label>
                    <textarea wire:model="review" rows="3" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none"></textarea>
                    @error('review') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Photo URL</label>
                        <input wire:model="photo" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Rating (1-5)</label>
                        <select wire:model="rating" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                        @error('rating') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_active" id="active" class="rounded border-neutral-300 text-brand-blue focus:ring-brand-blue">
                    <label for="active" class="text-sm text-neutral-700">Active</label>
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
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Name</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Rating</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Status</th>
                    <th class="text-right px-4 py-3 text-sm font-semibold text-neutral-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @foreach ($testimonials as $t)
                    <tr class="hover:bg-neutral-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-neutral-800">{{ $t->name }}</td>
                        <td class="px-4 py-3 text-sm text-neutral-600">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $t->id }})" class="text-xs font-semibold px-2 py-1 rounded-full {{ $t->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $t->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="edit({{ $t->id }})" class="text-sm text-brand-blue hover:text-brand-blue-dark mr-3">Edit</button>
                            <button wire:click="delete({{ $t->id }})" wire:confirm="Delete this testimonial?" class="text-sm text-brand-red hover:text-brand-red-dark">Delete</button>
                        </td>
                    </tr>
                @endforeach
                @if ($testimonials->isEmpty())
                    <tr><td colspan="4" class="px-4 py-8 text-center text-neutral-500 text-sm">No testimonials yet.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
