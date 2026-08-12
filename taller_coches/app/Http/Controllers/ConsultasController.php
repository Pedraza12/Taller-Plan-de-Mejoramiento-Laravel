<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Coche;

class ConsultasController extends Controller
{
    public function joinCocheRevision()
    {
        $resultado = Coche::joinRevisiones()->get();

        return response()->json($resultado);
    }

    public function obtenerClienteConCochesYRevisiones($clienteId)
    {
        $cliente = Cliente::conCochesYRevisiones()->find($clienteId);

        return response()->json($cliente);
    }
}
