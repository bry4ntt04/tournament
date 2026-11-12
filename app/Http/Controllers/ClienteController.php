<?php

namespace App\Http\Controllers;

use App\Models\Torneo;

class ClienteController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'cliente') {
            abort(403, 'Acceso denegado.');
        }

        $torneos = Torneo::all();
        return view('cliente.dashboard', compact('torneos'));
    }
}