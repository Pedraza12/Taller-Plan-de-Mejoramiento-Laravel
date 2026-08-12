<?php

namespace App\Http\Controllers;
use App\Models\Egresado;

use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    public function egresadosConTitulosAcademicos()
    {
        $egresados=Egresado::conTitulos()->get();
        return response()->json($egresados);
    }

    public function egresadosinfo()
    {
        $egresados=Egresado::infoEgresados()->get();
        return response()->json($egresados);
    }
    public function trabajo()
    {
        $chamba=Egresado::trabajo()->get();
        return response()->json($chamba);
    }
}
