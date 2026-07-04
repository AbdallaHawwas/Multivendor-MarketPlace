<div wire:poll.10s class="flex h-[calc(100vh-12rem)] overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="w-80 shrink-0 overflow-y-auto border-r border-slate-200">
        <div class="border-b border-slate-200 px-4 py-3 font-semibold">Conversations</div>
        @forelse ($conversations as $conversation)
            <button
                type="button"
                wire:click="selectConversation({{ $conversation->id }})"
                @class([
                    'block w-full border-b border-slate-100 px-4 py-3 text-left text-sm hover:bg-slate-50',
                    'bg-indigo-50' => $activeConversation?->id === $conversation->id,
                ])
            >
                <p class="font-medium line-clamp-1">{{ $conversation->listing?->title ?? 'Listing' }}</p>
                <p class="text-xs text-slate-500">{{ $conversation->last_message_at?->diffForHumans() ?? 'No messages' }}</p>
            </button>
        @empty
            <p class="p-4 text-sm text-slate-500">No conversations yet.</p>
        @endforelse
    </div>

    <div class="flex flex-1 flex-col" @if($activeConversation) wire:poll.5s @endif>
        @if ($activeConversation)
            <div class="border-b border-slate-200 px-4 py-3">
                <h3 class="font-semibold">{{ $activeConversation->listing?->title }}</h3>
            </div>
            <div class="flex-1 space-y-3 overflow-y-auto p-4" id="messages-thread">
                @foreach ($activeConversation->messages as $message)
                    <div @class([
                        'max-w-[75%] rounded-lg px-3 py-2 text-sm',
                        'ml-auto bg-indigo-600 text-white' => $message->sender_id === auth()->id(),
                        'bg-slate-100 text-slate-900' => $message->sender_id !== auth()->id(),
                    ])>
                        <p>{{ $message->body }}</p>
                        <p class="mt-1 text-xs opacity-70">{{ $message->created_at->format('H:i') }}</p>
                    </div>
                @endforeach
            </div>
            <form wire:submit="sendMessage" class="flex gap-2 border-t border-slate-200 p-4">
                <input
                    type="text"
                    wire:model="messageBody"
                    placeholder="Type a message…"
                    class="flex-1 rounded-lg border-slate-300"
                >
                <x-button type="submit">Send</x-button>
            </form>
            {{-- Reverb: subscribe with @script when broadcasting is configured --}}
        @else
            <div class="flex flex-1 items-center justify-center text-slate-500">Select a conversation</div>
        @endif
    </div>
</div>
