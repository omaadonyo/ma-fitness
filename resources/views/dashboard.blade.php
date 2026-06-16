<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        {{-- Welcome --}}
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Welcome back, {{ auth()->user()->name }}!</h1>
            <p class="text-zinc-500 dark:text-zinc-400 mt-1">Here's your fitness summary for today.</p>
        </div>

        {{-- Stats Cards --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-brand-blue/10 flex items-center justify-center text-brand-blue">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-0.5 rounded-full">+12%</span>
                </div>
                <div class="text-2xl font-bold text-zinc-900 dark:text-white">3</div>
                <div class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Workouts This Week</div>
            </div>

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center text-green-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-100 px-2 py-0.5 rounded-full">On Track</span>
                </div>
                <div class="text-2xl font-bold text-zinc-900 dark:text-white">85%</div>
                <div class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Meal Plan Adherence</div>
            </div>

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-brand-red/10 flex items-center justify-center text-brand-red">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-zinc-900 dark:text-white">168 lbs</div>
                <div class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Current Weight</div>
            </div>

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-zinc-900 dark:text-white">5</div>
                <div class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Days Streak</div>
            </div>
        </div>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 flex-1">
            <div class="lg:col-span-2 rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
                <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-4">Weekly Workout Progress</h3>
                <div class="aspect-[2/1] bg-gradient-to-br from-brand-blue/5 to-brand-blue/10 rounded-lg flex items-center justify-center">
                    <div class="text-center text-zinc-400">
                        <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span class="text-sm">Chart visualization will appear here</span>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
                <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-4">Today's Workout</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-neutral-50 dark:bg-zinc-800 rounded-lg">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-white text-sm">Bench Press</div>
                            <div class="text-xs text-zinc-500">4 x 10 @ 135 lbs</div>
                        </div>
                        <input type="checkbox" class="rounded border-zinc-300 text-brand-blue focus:ring-brand-blue">
                    </div>
                    <div class="flex items-center justify-between p-3 bg-neutral-50 dark:bg-zinc-800 rounded-lg">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-white text-sm">Squats</div>
                            <div class="text-xs text-zinc-500">4 x 12 @ 185 lbs</div>
                        </div>
                        <input type="checkbox" class="rounded border-zinc-300 text-brand-blue focus:ring-brand-blue">
                    </div>
                    <div class="flex items-center justify-between p-3 bg-neutral-50 dark:bg-zinc-800 rounded-lg">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-white text-sm">Deadlifts</div>
                            <div class="text-xs text-zinc-500">3 x 8 @ 225 lbs</div>
                        </div>
                        <input type="checkbox" class="rounded border-zinc-300 text-brand-blue focus:ring-brand-blue">
                    </div>
                    <div class="flex items-center justify-between p-3 bg-neutral-50 dark:bg-zinc-800 rounded-lg">
                        <div>
                            <div class="font-medium text-zinc-900 dark:text-white text-sm">Pull-ups</div>
                            <div class="text-xs text-zinc-500">3 x Failure</div>
                        </div>
                        <input type="checkbox" class="rounded border-zinc-300 text-brand-blue focus:ring-brand-blue">
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
