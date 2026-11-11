<?php

namespace App\Http\Controllers;

use App\Models\Historial;
use Illuminate\Http\Request;

class HistorialController extends Controller
{
    public function index()
    {
        // Obtenemos los historiales ordenados del más reciente al más antiguo
        $historiales = Historial::with('user')->latest()->paginate(15);
        return view('historial.index', compact('historiales'));
    }
}