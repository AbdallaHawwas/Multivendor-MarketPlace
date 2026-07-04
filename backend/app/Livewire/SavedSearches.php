<?php

namespace App\Livewire;

use App\Repositories\Contracts\SavedSearchRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Saved Searches')]
class SavedSearches extends Component
{
    public string $name = '';

    public string $query = '';

    public ?int $categoryId = null;

    public ?int $cityId = null;

    public bool $alertEnabled = true;

    public function save(SavedSearchRepositoryInterface $savedSearches): void
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'query' => 'nullable|string|max:255',
            'categoryId' => 'nullable|integer|exists:categories,id',
            'cityId' => 'nullable|integer|exists:cities,id',
        ]);

        $savedSearches->create([
            'user_id' => Auth::id(),
            'name' => $this->name,
            'criteria' => array_filter([
                'query' => $this->query ?: null,
                'category_id' => $this->categoryId,
                'city_id' => $this->cityId,
            ]),
            'alert_enabled' => $this->alertEnabled,
        ]);

        $this->reset(['name', 'query', 'categoryId', 'cityId']);
        session()->flash('success', 'Saved search created.');
    }

    public function toggleAlert(int $id, SavedSearchRepositoryInterface $savedSearches): void
    {
        $search = $savedSearches->findById($id);

        if ($search && $search->user_id === Auth::id()) {
            $savedSearches->update($search, [
                'alert_enabled' => ! $search->alert_enabled,
            ]);
        }
    }

    public function delete(int $id, SavedSearchRepositoryInterface $savedSearches): void
    {
        $search = $savedSearches->findById($id);

        if ($search && $search->user_id === Auth::id()) {
            $savedSearches->delete($search);
        }
    }

    protected function layoutData(): array
    {
        return ['header' => 'Saved Searches'];
    }

    public function render(SavedSearchRepositoryInterface $savedSearches)
    {
        return view('livewire.saved-searches', [
            'searches' => $savedSearches->getForUser(Auth::id()),
        ]);
    }
}
