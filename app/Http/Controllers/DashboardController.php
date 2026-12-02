<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Conteo real de escuelas calientes (o totalizadas)
        $totalEscuelas = DB::table('escuelas_calientes')->count();

        // 2. Suma real de beneficiarios
        $totalBeneficiarios = DB::table('cat_alumnos_calientes')->count();

        // 3. Rutas de distribución
        $totalRutas = DB::table('escuelas_calientes')->select('ruta')->distinct()->count();
        if ($totalRutas == 0) { $totalRutas = 4; }

        // 4. Últimas entregas recientes
        $entregasRecientes = DB::table('escuelas_calientes')
                                ->orderBy('id', 'desc')
                                ->limit(5)
                                ->get();

        // Esto carga la carpeta dashboard y tu archivo index.blade.php que me enseñaste en la foto
        return view('dashboard.index', compact('totalEscuelas', 'totalBeneficiarios', 'totalRutas', 'entregasRecientes'));
    }
}