<?php

namespace App\Livewire;

use App\Actions\Listing\CreateListingAction;
use App\DTOs\ListingData;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Services\CategoryService;
use App\Services\LocationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Post Ad')]
class PostAdWizard extends Component
{
    use WithFileUploads;

    public int $step = 1;

    public ?int $categoryId = null;

    public array $attributeValues = [];

    public array $imagePaths = [];

    public $newImages = [];

    public ?int $cityId = null;

    public ?int $districtId = null;

    public string $title = '';

    public string $description = '';

    public string $price = '';

    public string $condition = 'used';

    public bool $isNegotiable = false;

    public ?string $contactPhone = null;

    public ?string $contactWhatsapp = null;

    public function mount(): void
    {
        $this->contactPhone = Auth::user()->phone;
    }

    protected function layoutData(): array
    {
        return ['header' => 'Post Ad'];
    }

    public function updatedCategoryId(CategoryRepositoryInterface $categories): void
    {
        $category = $this->categoryId ? $categories->findById($this->categoryId) : null;
        $this->attributeValues = [];

        if ($category) {
            foreach ($category->attributes as $attr) {
                $this->attributeValues[$attr->id] = '';
            }
        }
    }

    public function updatedCityId(): void
    {
        $this->districtId = null;
    }

    public function updatedNewImages(): void
    {
        $this->validate([
            'newImages.*' => 'image|max:5120',
        ]);

        foreach ($this->newImages as $image) {
            if (count($this->imagePaths) < 10) {
                $this->imagePaths[] = $image->store('listings', 'public');
            }
        }

        $this->newImages = [];
    }

    public function removeImage(int $index): void
    {
        unset($this->imagePaths[$index]);
        $this->imagePaths = array_values($this->imagePaths);
    }

    public function nextStep(): void
    {
        $this->validate($this->rulesForStep($this->step));
        $this->step = min(5, $this->step + 1);
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function submit(CreateListingAction $createListing, CategoryRepositoryInterface $categories): void
    {
        $this->validate($this->rulesForStep(5));

        $category = $categories->findById($this->categoryId);
        $attributes = [];

        foreach ($this->attributeValues as $attrId => $value) {
            if ($value !== '' && $value !== null) {
                $attributes[] = [
                    'category_attribute_id' => (int) $attrId,
                    'value' => (string) $value,
                ];
            }
        }

        $listing = $createListing->execute(new ListingData(
            userId: Auth::id(),
            categoryId: $this->categoryId,
            cityId: $this->cityId,
            title: $this->title,
            description: $this->description,
            price: (float) $this->price,
            condition: $this->condition,
            vendorId: Auth::user()->vendor?->id,
            districtId: $this->districtId,
            isNegotiable: $this->isNegotiable,
            contactPhone: $this->contactPhone,
            contactWhatsapp: $this->contactWhatsapp,
            attributes: $attributes,
            images: $this->imagePaths,
        ));

        session()->flash('success', 'Your ad has been submitted for review.');

        $this->redirect(route('app.my-listings'), navigate: true);
    }

    protected function rulesForStep(int $step): array
    {
        return match ($step) {
            1 => ['categoryId' => 'required|integer|exists:categories,id'],
            2 => ['attributeValues' => 'array'],
            3 => ['imagePaths' => 'array|min:1'],
            4 => [
                'cityId' => 'required|integer|exists:cities,id',
                'districtId' => 'nullable|integer|exists:districts,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:10000',
                'price' => 'required|numeric|min:0',
                'condition' => 'required|in:new,used',
            ],
            default => [],
        };
    }

    public function render(CategoryService $categoryService, LocationService $locations)
    {
        $selectedCategory = $this->categoryId
            ? app(CategoryRepositoryInterface::class)->findById($this->categoryId)
            : null;

        return view('livewire.post-ad-wizard', [
            'categories' => $categoryService->getTree(),
            'selectedCategory' => $selectedCategory,
            'cities' => $locations->cities(),
            'districts' => $this->cityId ? $locations->districtsForCity($this->cityId) : collect(),
            'steps' => ['Category', 'Attributes', 'Images', 'Location & details', 'Review'],
        ]);
    }
}
