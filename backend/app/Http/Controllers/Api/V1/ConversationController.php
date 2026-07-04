<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Conversations\StoreMessageRequest;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Listing;
use App\Repositories\Contracts\ConversationRepositoryInterface;
use App\Services\MessagingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function __construct(
        private readonly MessagingService $messaging,
        private readonly ConversationRepositoryInterface $conversations,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $conversations = $this->messaging->getUserConversations($request->user()->id);

        return response()->json(['data' => ConversationResource::collection($conversations)]);
    }

    public function store(Request $request, Listing $listing): JsonResponse
    {
        $conversation = $this->messaging->startConversation($listing, $request->user());

        return response()->json(['data' => new ConversationResource($conversation->load('listing'))], 201);
    }

    public function show(Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);

        return response()->json([
            'data' => new ConversationResource(
                $this->conversations->findById($conversation->id),
            ),
        ]);
    }

    public function sendMessage(StoreMessageRequest $request, Conversation $conversation): JsonResponse
    {
        $this->authorize('sendMessage', $conversation);

        $message = $this->messaging->sendMessage(
            $conversation,
            $request->user(),
            $request->validated('body'),
        );

        return response()->json(['data' => new MessageResource($message)], 201);
    }
}
