<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Reserva;

class ConsultasController extends Controller
{
    public function reservasPorAgencia()
    {
        $reservas = Reserva::porAgencia()->get();

        return response()->json($reservas);
    }

    public function reservasPorParticulares()
    {
        $reservas = Reserva::porParticulares()->get();

        return response()->json($reservas);
    }

    public function hotelesConCategoria()
    {
        $hoteles = Hotel::conCategoria()->get();

        return response()->json($hoteles);
    }
}
