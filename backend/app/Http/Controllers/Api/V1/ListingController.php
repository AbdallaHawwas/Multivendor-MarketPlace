<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Contact\ContactRevealAction;
use App\Actions\Listing\ApproveListingAction;
use App\Actions\Listing\CreateListingAction;
use App\DTOs\ListingData;
use App\DTOs\ListingSearchCriteria;
use App\Http\Controllers\Controller;
use App\Http\Requests\Listings\SearchListingRequest;
use App\Http\Requests\Listings\StoreListingRequest;
use App\Http\Resources\ListingResource;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Services\ListingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function __construct(
        private readonly ListingService $listingService,
    ) {}

    public function index(SearchListingRequest $request): JsonResponse
    {
        return $this->searchResponse($request);
    }

    public function search(SearchListingRequest $request): JsonResponse
    {
        return $this->searchResponse($request);
    }

    public function show(string $slug): JsonResponse
    {
        $listing = $this->listingService->findBySlug($slug);

        if (! $listing) {
            return response()->json(['message' => 'Listing not found.'], 404);
        }

        $this->authorize('view', $listing);
        $this->listingService->recordView($listing);

        return response()->json(['data' => new ListingResource($listing)]);
    }

    public function store(StoreListingRequest $request, CreateListingAction $action): JsonResponse
    {
        $this->authorize('create', Listing::class);

        $user = $request->user();
        $data = new ListingData(
            userId: $user->id,
            categoryId: $request->integer('category_id'),
            cityId: $request->integer('city_id'),
            title: $request->validated('title'),
            description: $request->validated('description'),
            price: (float) $request->validated('price'),
            condition: $request->validated('condition'),
            vendorId: $user->vendor?->id,
            districtId: $request->validated('district_id'),
            currency: $request->validated('currency', 'EGP'),
            isNegotiable: $request->boolean('is_negotiable'),
            contactPhone: $request->validated('contact_phone'),
            contactWhatsapp: $request->validated('contact_whatsapp'),
            latitude: $request->validated('latitude'),
            longitude: $request->validated('longitude'),
            attributes: $request->validated('attributes', []),
            images: $request->validated('images', []),
        );

        $listing = $action->execute($data);

        return response()->json(['data' => new ListingResource($listing)], 201);
    }

    public function approve(Listing $listing, ApproveListingAction $action): JsonResponse
    {
        $this->authorize('approve', Listing::class);

        $listing = $action->execute($listing);

        return response()->json(['data' => new ListingResource($listing)]);
    }

    public function revealContact(Listing $listing, ContactRevealAction $action, Request $request): JsonResponse
    {
        $this->authorize('view', $listing);

        $contact = $action->execute($request->user(), $listing, $request->ip());

        return response()->json(['data' => $contact]);
    }

    private function searchResponse(SearchListingRequest $request): JsonResponse
    {
        $categoryId = $request->validated('category_id');
        if (! $categoryId && $request->filled('category')) {
            $categoryId = Category::where('slug', $request->validated('category'))->value('id');
        }

        $cityId = $request->validated('city_id');
        if (! $cityId && $request->filled('city')) {
            $cityId = City::where('slug', $request->validated('city'))->value('id');
        }

        $criteria = new ListingSearchCriteria(
            query: $request->validated('q'),
            categoryId: $categoryId,
            cityId: $cityId,
            districtId: $request->validated('district_id'),
            minPrice: $request->validated('min_price') ?? $request->validated('price_min'),
            maxPrice: $request->validated('max_price') ?? $request->validated('price_max'),
            condition: $request->validated('condition'),
            isFeatured: $request->has('featured') || $request->has('is_featured')
                ? ($request->boolean('featured') || $request->boolean('is_featured'))
                : null,
            sort: $request->validated('sort', 'newest'),
            page: $request->integer('page', 1),
            perPage: $request->integer('per_page', 20),
        );

        $search = $this->listingService->search($criteria);
        $results = $search->results;

        return response()->json([
            'data' => ListingResource::collection($results),
            'meta' => [
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
                'per_page' => $results->perPage(),
                'total' => $results->total(),
                'related' => $search->related,
            ],
        ]);
    }
}
