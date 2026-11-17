<?php

namespace App\Http\Controllers;

use App\Models\Torneo;

class AdminController extends Controller
{
    /* 1.Muestra el panel del administrador con todos los torneos.
    2.Retorna: la vista admin.dashboard.
    */
    public function dashboard()
    {
        $torneos = Torneo::all();
        return view('admin.dashboard', compact('torneos'));
    }
}