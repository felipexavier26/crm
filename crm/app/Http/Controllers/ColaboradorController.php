<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Colaborador;
use App\Mail\NovoColaboradorMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ColaboradorController extends Controller
{

    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $query = Colaborador::query();

        if ($busca) {
            $query->where('name', 'like', "%{$busca}%");
        }

        $colaboradores = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Colaboradores/Index', [
            'colaboradores' => $colaboradores,
            'filtros' => [
                'busca' => $busca,
            ],
        ]);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|unique:colaboradores',
            'email' => 'required|email|unique:colaboradores',
        ]);

        $colaborador = Colaborador::create($validated);

        Mail::to($colaborador->email)->send(new NovoColaboradorMail($colaborador));

        return redirect()->route('colaboradores.index')->with('success', 'Colaborador cadastrado e e-mail enviado!');
    }

    public function create()
    {
        return Inertia::render('Colaboradores/Create');
    }

    public function edit($id)
    {
        $colaborador = Colaborador::findOrFail($id);

        return Inertia::render('Colaboradores/Edit', [
            'colaborador' => $colaborador,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|max:20',
            'email'    => 'required|email|max:255',
        ]);

        $colaborador = Colaborador::findOrFail($id);
        $colaborador->update($request->only('name', 'phone', 'email'));

        return redirect()->back();
    }

    public function destroy($id)
    {
        $colaborador = Colaborador::findOrFail($id);
        $colaborador->delete();

        return redirect()->back()->with('success', 'Employee successfully deleted!');
    }

    public function demitidos(Request $request)
    {
        $busca = $request->input('busca');
        $mes = $request->input('mes');

        $query = Colaborador::onlyTrashed();

        if ($busca) {
            $query->where('name', 'like', "%{$busca}%");
        }

        if ($mes) {
            $query->whereMonth('deleted_at', $mes);
        }

        $colaboradores = $query->orderBy('deleted_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Colaboradores/Demitidos', [
            'colaboradores' => $colaboradores,
            'filtros' => [
                'busca' => $busca,
                'mes' => $mes,
            ],
        ]);
    }


    public function contratados(Request $request)
    {
        $mes = $request->input('mes', Carbon::now()->month);
        $busca = $request->input('busca');
        $ano = Carbon::now()->year;

        $inicio = Carbon::create($ano, $mes, 1)->startOfMonth();
        $fim = Carbon::create($ano, $mes, 1)->endOfMonth();

        $query = Colaborador::whereBetween('created_at', [$inicio, $fim]);

        if ($busca) {
            $query->where('name', 'like', "%{$busca}%");
        }

        $colaboradores = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Colaboradores/Contratados', [
            'colaboradores' => $colaboradores,
            'filtros' => [
                'mes' => $mes,
                'busca' => $busca,
            ],
        ]);
    }
}
