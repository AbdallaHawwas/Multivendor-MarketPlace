<?php

namespace App\Livewire;

use App\Repositories\Contracts\FavoriteRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Favorites')]
class Favorites extends Component
{
    public function remove(int $favoriteId, FavoriteRepositoryInterface $favorites): void
    {
        $favorite = $favorites->getForUser(Auth::id())->firstWhere('id', $favoriteId);

        if ($favorite) {
            $favorites->remove($favorite);
        }
    }

    protected function layoutData(): array
    {
        return ['header' => 'Favorites'];
    }

    public function render(FavoriteRepositoryInterface $favorites)
    {
        return view('livewire.favorites', [
            'favorites' => $favorites->getForUser(Auth::id()),
        ]);
    }
}
