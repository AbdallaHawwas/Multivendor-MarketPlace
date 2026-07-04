<div>
    <div class="grid gap-6 sm:grid-cols-3">
        <x-stat-card label="My Listings" :value="$stats['listings_count'] ?? 0" />
        <x-stat-card label="Conversations" :value="$stats['messages_count'] ?? 0" />
        <x-stat-card label="Favorites" :value="$stats['favorites_count'] ?? 0" />
    </div>

    <div class="mt-8 flex flex-wrap gap-4">
        <a href="{{ route('app.post-ad') }}" class="inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Post a new ad</a>
        <a href="{{ route('app.my-listings') }}" class="inline-flex rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Manage listings</a>
        <a href="{{ route('app.messages') }}" class="inline-flex rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">View messages</a>
    </div>
</div>
