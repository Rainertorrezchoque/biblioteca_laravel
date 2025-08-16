<?php

namespace App\Http\Controllers;

use App\Models\Activity; // ¡Se agregó esta línea!
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Muestra una lista de todas las actividades.
     */
    public function index()
    {
        // Obtiene todas las actividades ordenadas por fecha de creación descendente
        $activities = Activity::orderBy('created_at', 'desc')->paginate(10);

        // Retorna la vista con las actividades
        return view('activities.index', compact('activities'));
    }
}
