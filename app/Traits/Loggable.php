<?php

namespace App\Traits;

use App\Models\Activity; // ¡Se agregó esta línea!
use Illuminate\Support\Facades\Auth;

trait Loggable
{
    /**
     * Registra una actividad en la base de datos.
     *
     * @param string $action
     * @param string $details
     * @return void
     */
    public function logActivity(string $action, string $details): void
    {
        // No registra la actividad si no hay un usuario autenticado
        if (!Auth::check()) {
            return;
        }

        Activity::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'details' => $details,
        ]);
    }
}
