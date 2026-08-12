<?php

namespace App\Http\Controllers;

use App\Models\Soldier;

class ConsultasController extends Controller
{
    public function soldadosConServicios()
    {
        $soldiers = Soldier::conServicios()->get();

        return response()->json($soldiers);
    }

    public function soldadosConEntidades()
    {
        $soldiers = Soldier::conEntidades()->get();

        return response()->json($soldiers);
    }
}
