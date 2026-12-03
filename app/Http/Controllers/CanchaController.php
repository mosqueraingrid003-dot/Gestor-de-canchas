<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use Illuminate\Http\Request;

class CanchaController extends Controller
{
    private $reglas = [
        'nombre' => 'required|string|max:100',
        'valor' => 'required|numeric|gt:0|max:999999999.99',
        'tipo' => 'required|in: futbol,basquet,tenis,voleibol',
        'estado' => 'required|in: 0,1',
    ];

    private $mensajes = [
        'nombre.required' => 'El nombre es obligatorio.',
        'nombre.string' => 'El nombre debe ser una cadena de texto.',
        'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',
        'valor.required' => 'El valor es obligatorio.',
        'valor.numeric' => 'El valor debe ser un número.',
        'valor.gt' => 'El valor debe ser mayor que cero.',
        'valor.max' => 'El valor no puede ser mayor que 999999999.99.',
        'tipo.required' => 'El tipo es obligatorio.',
        'tipo.in' => 'El tipo debe ser uno de los siguientes: futbol, basquet, tenis, voleibol.',
        'estado.required' => 'El estado es obligatorio.',
        'estado.in' => 'El estado no es válido.',
    ];

    public function index() //listar las canchas.
    {
        $canchas = Cancha::orderBy('nombre')->get();
        return view('canchas.index', compact('canchas'));
    } 

    public function store(Request $request) //guardar una nueva cancha.
    {
        $datos = $request->validate($this->reglas, $this->mensajes);
        Cancha::create($datos);
        return redirect()->route('canchas.index')
            ->with('exito', 'Cancha creada exitosamente.');
    }

    public function update(Request $request, Cancha $cancha) //actualizar una cancha existente.
    {
        $datos = $request->validate($this->reglas, $this->mensajes);
        $cancha->update($datos);
        return redirect()->route('canchas.index')
            ->with('exito', 'Cancha actualizada exitosamente.');
    }

    public function destroy(Cancha $cancha) //eliminar una cancha.
    {
        if ($cancha->delete()->exists()) {
            return redirect()->route('canchas.index')
                ->with('error', 'No se pudo eliminar la cancha porque tiene reservas asociadas.');
        }

        $cancha->delete();
        return redirect()->route('canchas.index')
            ->with('exito', 'Cancha eliminada exitosamente.');
    }
}
