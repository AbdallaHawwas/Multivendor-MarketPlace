<?php

namespace App\Livewire;

use App\Repositories\Contracts\ConversationRepositoryInterface;
use App\Services\MessagingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Messages')]
class ChatWindow extends Component
{
    public ?int $activeConversationId = null;

    public string $messageBody = '';

    public function selectConversation(int $conversationId, ConversationRepositoryInterface $conversations): void
    {
        $conversation = $conversations->findById($conversationId);
        $userId = Auth::id();

        if (! $conversation || ($conversation->buyer_id !== $userId && $conversation->seller_id !== $userId)) {
            abort(403);
        }

        $this->activeConversationId = $conversationId;
    }

    public function sendMessage(MessagingService $messaging, ConversationRepositoryInterface $conversations): void
    {
        $this->validate(['messageBody' => 'required|string|max:5000']);

        $conversation = $conversations->findById($this->activeConversationId);

        if (! $conversation) {
            return;
        }

        $userId = Auth::id();
        if ($conversation->buyer_id !== $userId && $conversation->seller_id !== $userId) {
            abort(403);
        }

        $messaging->sendMessage($conversation, Auth::user(), $this->messageBody);
        $this->messageBody = '';
        $this->dispatch('message-sent');
    }

    #[On('echo:conversation.{activeConversationId},MessageSent')]
    public function onMessageReceived(): void
    {
        // Refreshes thread when Reverb broadcasts MessageSent
    }

    protected function layoutData(): array
    {
        return ['header' => 'Messages'];
    }

    public function render(MessagingService $messaging, ConversationRepositoryInterface $conversations)
    {
        $userId = Auth::id();
        $conversationList = $messaging->getUserConversations($userId);
        $activeConversation = $this->activeConversationId
            ? $conversations->findById($this->activeConversationId)
            : null;

        if (! $activeConversation && $conversationList->isNotEmpty()) {
            $this->activeConversationId = $conversationList->first()->id;
            $activeConversation = $conversations->findById($this->activeConversationId);
        }

        return view('livewire.chat-window', [
            'conversations' => $conversationList,
            'activeConversation' => $activeConversation,
        ]);
    }
}
