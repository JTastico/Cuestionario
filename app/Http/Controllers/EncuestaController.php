<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    // Mostrar el formulario
    public function index()
    {
        return view('protocolo');
    }

    // Guardar los datos
    public function store(Request $request)
    {
        // Validación básica de campos obligatorios
        $request->validate([
            'nombre_encuestado' => 'nullable|string|max:255',
            'estado' => 'required',
            'trl_nivel' => 'required',
            'crl_nivel' => 'required',
            'area_ocde' => 'required',
        ]);

        // Crear registro en la DB
        Encuesta::create($request->all());

        return back()->with('mensaje', '¡Cuestionario enviado y guardado exitosamente!');
    }
}