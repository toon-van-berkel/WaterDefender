<?php

namespace App\Livewire\Profile;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Profile')]
class ShowProfile extends Component
{
    // Placeholderdata - pas later aangepast worden met echte data
    public string $username = 'John Doe';

    public string $avatarUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/2e/John_Cena_by_Gage_Skidmore.jpg/500px-John_Cena_by_Gage_Skidmore.jpg';

    public string $email = 'john.doe@example.com';

    public array $badges = ['First Donation', 'Top Contributor', 'Community Helper'];

    // private by default
    public bool $isPublic = false;

    public function render()
    {
        return view('profile.show');
    }
}
