<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-brand-black">Pricing Plans</h1>
        <button wire:click="create" class="px-4 py-2 bg-brand-blue text-white rounded-lg hover:bg-brand-blue-dark transition-colors text-sm font-semibold">+ New Plan</button>
    </div>

    @if ($editingId)
        <div class="bg-white rounded-xl border border-neutral-200 p-6 mb-6 shadow-sm">
            <h2 class="text-lg font-semibold text-brand-black mb-4">{{ $editingId === 'new' ? 'Create' : 'Edit' }} Pricing Plan</h2>
            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Plan Name</label>
                        <input wire:model="name" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                        @error('name') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Badge</label>
                        <input wire:model="badge" placeholder="e.g. Most Popular" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Monthly Price</label>
                        <input type="number" step="0.01" wire:model="price_monthly" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                        @error('price_monthly') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Yearly Price</label>
                        <input type="number" step="0.01" wire:model="price_yearly" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none">
                        @error('price_yearly') <span class="text-brand-red text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-1">Features (one per line)</label>
                    <textarea wire:model="features" rows="5" class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-blue/50 focus:border-brand-blue outline-none" placeholder="AI Training Plans&#10;Smart Meal Plans&#10;Advanced Analytics"></textarea>
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="is_featured" class="rounded border-neutral-300 text-brand-blue focus:ring-brand-blue">
                        <span class="text-sm text-neutral-700">Featured (highlighted)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="rounded border-neutral-300 text-brand-blue focus:ring-brand-blue">
                        <span class="text-sm text-neutral-700">Active</span>
                    </label>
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
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Plan</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Monthly</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Yearly</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Featured</th>
                    <th class="text-left px-4 py-3 text-sm font-semibold text-neutral-700">Status</th>
                    <th class="text-right px-4 py-3 text-sm font-semibold text-neutral-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @foreach ($plans as $plan)
                    <tr class="hover:bg-neutral-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-neutral-800 font-medium">{{ $plan->name }}</td>
                        <td class="px-4 py-3 text-sm text-neutral-600">${{ number_format($plan->price_monthly, 0) }}</td>
                        <td class="px-4 py-3 text-sm text-neutral-600">${{ number_format($plan->price_yearly, 0) }}</td>
                        <td class="px-4 py-3">
                            @if ($plan->is_featured)
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-brand-blue/10 text-brand-blue">Featured</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $plan->id }})" class="text-xs font-semibold px-2 py-1 rounded-full {{ $plan->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $plan->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="edit({{ $plan->id }})" class="text-sm text-brand-blue hover:text-brand-blue-dark mr-3">Edit</button>
                            <button wire:click="delete({{ $plan->id }})" wire:confirm="Delete this plan?" class="text-sm text-brand-red hover:text-brand-red-dark">Delete</button>
                        </td>
                    </tr>
                @endforeach
                @if ($plans->isEmpty())
                    <tr><td colspan="6" class="px-4 py-8 text-center text-neutral-500 text-sm">No plans yet.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
