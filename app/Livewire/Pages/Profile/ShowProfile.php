<?php

namespace App\Livewire\Pages\Profile;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Profile')]
class ShowProfile extends Component
{
    // Placeholderdata - pas later aangepast worden met echte data
    public string $username = 'John Doe';

    public string $avatarUrl = '';

    public string $email = 'john.doe@example.com';

    /** @var list<string> */
    public array $badges = ['First Donation', 'Top Contributor', 'Community Helper'];

    // private by default
    public bool $isPublic = false;

    // runs once when the page loads
    public function mount(): void
    {
        $this->avatarUrl = asset('images/profile-placeholder.png');
    }

    public function render(): View
    {
        return view('pages.profile.show');
    }
}
