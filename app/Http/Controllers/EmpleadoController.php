<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;
use App\Models\Cargo;
use App\Models\Nivel;
use App\Http\Requests\EmpleadoRequest;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Empleado::with(['cargo','nivel'])
        ->orderBy('IDempleado','desc')
        ->get();

        return Inertia::render('Empleados/Index',[
            'empleados' => $empleados,
        ]);
    } 

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Empleados/Create',[
            'cargos' => Cargo::all(),
            'niveles' => Nivel::all(),
        ]);
    }
    public function store(EmpleadoRequest $request)
    {
        $datos = $request->validated();

        if ($request->hasFile('foto')){
            $datos['foto'] = $request->file('foto')
            ->store('empleados','public');

            abort_if($datos['foto'] === false, 500);
        }

        Empleado::create($datos);

        return redirect()->route('empleados.index');
    }

    public function show(Empleado $empleado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
        return Inertia::render('Empleados/Edit', [
            'empleado' => $empleado,
            'cargos' => Cargo::all(),
            'niveles' => Nivel::all(), 
        ]);
    }

    public function update(Request $request, Empleado $empleado)
    {   
        $datos = $request->validated();
        $fotoAnterior = $empleado->foto;

        if ($request->hasFile('foto')){
            $datos['foto'] = $request->file('foto')
            -store('empleados','public');

            abort_if($datos['foto'] === false, 500);
        } else {
            unset($datos['foto']);
        }

        $empleado->update($datos);

        if ($request->hasFile('foto') && $fotoAnterior){
            Storage::disk('public')->delete($fotoAnterior);
        }

        return redirect()->route('empleados.index');
    }
    public function destroy(Empleado $empleado)
    {
        $empleado->delete();

        return redirect()->route('empleados.index');
    }
}
