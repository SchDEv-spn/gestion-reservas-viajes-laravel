<?php

namespace App\Http\Controllers;
use App\Models\Destino;

use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservas = Reserva::all();
        return view('reservas.index', compact('reservas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $destinos = Destino::all();
        return view('reservas.create', compact('destinos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        // Validar los datos del formulario de reserva
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'apellido_cliente' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
            'fecha_salida' => 'required|date',
            'fecha_regreso' => 'required|date|after_or_equal:fecha_salida',
            'cantidad_personas' => 'required|integer|min:1',
            'metodo_pago' => 'required|string|max:255',
            'estado_reserva' => 'required|string|max:255',
            'destino_id' => 'required|exists:destinos,id',
        ]);

        Reserva::create($request->all());

        return redirect('/reservas')->with('success', 'Reserva creada con exito!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reserva $reserva)
    {
        return view('reservas.show', compact('reserva'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reserva $reserva)
    {
        $destinos = Destino::all();
        return view('reservas.edit', compact('reserva', 'destinos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reserva $reserva)
    {
        // Validar los datos del formulario de edición de reserva
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'apellido_cliente' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'required|string|max:20',
            'fecha_salida' => 'required|date',
            'fecha_regreso' => 'required|date|after_or_equal:fecha_salida',
            'cantidad_personas' => 'required|integer|min:1',
            'metodo_pago' => 'required|string|max:255',
            'estado_reserva' => 'required|string|max:255',
            'destino_id' => 'required|exists:destinos,id',
        ]);

        $reserva->update($request->all());

        return redirect('/reservas')->with('success', 'Reserva actualizada con exito!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reserva $reserva)
    {
        $reserva->delete();
        return redirect('/reservas')->with('success', 'Reserva eliminada con exito!');  
    }
}
