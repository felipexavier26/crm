<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $mesAtual = Carbon::now()->month;
        $anoAtual = Carbon::now()->year;

        $contratados = Colaborador::whereMonth('created_at', $mesAtual)
            ->whereYear('created_at', $anoAtual)
            ->count();

        $demitidos = Colaborador::onlyTrashed()
            ->whereMonth('deleted_at', $mesAtual)
            ->whereYear('deleted_at', $anoAtual)
            ->count();

        $total = Colaborador::count();

        return Inertia::render('Colaboradores/Dashboard', [
            'contratados' => $contratados,
            'demitidos' => $demitidos,
            'total' => $total, 
        ]);
    }
}
