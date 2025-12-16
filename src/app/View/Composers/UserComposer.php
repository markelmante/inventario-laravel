<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\User;

class UserComposer
{
    /**
     * Vincula los datos a la vista.
     */
    public function compose(View $view)
    {
        // Buscamos al usuario con ID 1
        $user = User::find(1);
        // Inyectamos la variable 'currentUser' a la vista
        $view->with('currentUser', $user);
    }
}