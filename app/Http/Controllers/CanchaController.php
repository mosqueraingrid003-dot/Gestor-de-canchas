<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use Illuminate\Http\Request;

class CanchaController extends Controller
{
    private $reglas = [
        'nombre' => 'required|string|max:100',
        'tipo' => 'required|in:futbol,baloncesto,voleibol',
        'precio_hora' => 'required|numeric|gt:0|max:9999999999.99',
        'estado' => 'required|in:0,1',
    ];

    private $mensajes = [
        'nombre.required' => 'El nombre es obligatorio.',
        'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',
        'tipo.required' => 'Debe seleccionar el tipo de cancha.',
        'tipo.in' => 'El tipo debe ser fútbol, baloncesto o voleibol.',
        'precio_hora.required' => 'El precio por hora es obligatorio.',
        'precio_hora.numeric' => 'El precio por hora debe ser un número.',
        'precio_hora.gt' => 'El precio por hora debe ser mayor que cero.',
        'precio_hora.max' => 'El precio por hora es demasiado alto.',
        'estado.required' => 'Debe seleccionar el estado.',
        'estado.in' => 'El estado no es válido.',
    ];

    // Listar canchas
    public function index()
    {
        $canchas = Cancha::orderBy('nombre')->get();
        return view('canchas.index', compact('canchas'));
    }

    // Formulario de registro
    public function create()
    {
        return view('canchas.create', ['cancha' => new Cancha()]);
    }

    // Guardar cancha nueva
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas, $this->mensajes);

        Cancha::create($datos);

        return redirect()->route('canchas.index')
            ->with('exito', 'Cancha registrada correctamente.');
    }

    // Formulario de edición
    public function edit(Cancha $cancha)
    {
        return view('canchas.edit', compact('cancha'));
    }

    // Actualizar cancha
    public function update(Request $request, Cancha $cancha)
    {
        $datos = $request->validate($this->reglas, $this->mensajes);

        $cancha->update($datos);

        return redirect()->route('canchas.index')
            ->with('exito', 'Cancha actualizada correctamente.');
    }

    // Eliminar cancha (solo si no tiene reservas)
    public function destroy(Cancha $cancha)
    {
        if ($cancha->reservas()->exists()) {
            return redirect()->route('canchas.index')
                ->with('error', 'No se puede eliminar la cancha porque tiene reservas asociadas.');
        }

        $cancha->delete();

        return redirect()->route('canchas.index')
            ->with('exito', 'Cancha eliminada correctamente.');
    }
}