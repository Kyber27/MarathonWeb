<?php

namespace App\View\Components;

use App\Models\Rythme;
use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class UserDetails extends Component
{
    private User $user;
    /**
     * Create a new component instance.
     */
    public function __construct(User $user, Rythme $rythme)
    {
        $this->user = $user;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.user-details', ['user' => $this->user]);
    }
}
