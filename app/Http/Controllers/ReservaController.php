<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    private $mensajes = [
        'cancha_id.required' => 'Debe seleccionar una cancha.',
        'cancha_id.exists' => 'La cancha seleccionada no existe.',
        'cliente.required' => 'El nombre del cliente es obligatorio.',
        'cliente.max' => 'El cliente no puede tener más de 150 caracteres.',
        'telefono.required' => 'El teléfono es obligatorio.',
        'telefono.max' => 'El teléfono no puede tener más de 20 caracteres.',
        'fecha.required' => 'La fecha es obligatoria.',
        'fecha.date' => 'La fecha no es válida.',
        'hora.required' => 'La hora es obligatoria.',
        'hora.regex' => 'La hora debe ser exacta (por ejemplo 14:00 o 15:00).',
        'estado.required' => 'El estado es obligatorio.',
        'estado.in' => 'El estado debe ser pendiente, confirmada o cancelada.',
    ];

    // Reglas comunes (el valor NO se valida porque no lo ingresa el usuario)
    private function reglas()
    {
        return [
            'cancha_id' => 'required|exists:canchas,id',
            'cliente' => 'required|string|max:150',
            'telefono' => 'required|string|max:20',
            'fecha' => 'required|date',
            // Se usa arreglo porque la expresión regular contiene el símbolo |
            'hora' => ['required', 'regex:/^([01][0-9]|2[0-3]):00$/'],
        ];
    }

    // Revisa si ya hay una reserva pendiente o confirmada en esa cancha, fecha y hora.
    // $ignorarId sirve para no contar la reserva que se está editando.
    private function horarioOcupado($canchaId, $fecha, $hora, $ignorarId = null)
    {
        $consulta = Reserva::where('cancha_id', $canchaId)
            ->where('fecha', $fecha)
            ->where('hora', $hora)
            ->whereIn('estado', ['pendiente', 'confirmada']);

        if ($ignorarId) {
            $consulta->where('id', '!=', $ignorarId);
        }

        return $consulta->exists();
    }

    // Listar reservas
    public function index()
    {
        $reservas = Reserva::with('cancha')
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->get();

        return view('reservas.index', compact('reservas'));
    }

    // Formulario de registro
    public function create()
    {
        $canchas = Cancha::orderBy('nombre')->get();
        return view('reservas.create', ['canchas' => $canchas, 'reserva' => new Reserva()]);
    }

    // Guardar reserva nueva
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes);

        $cancha = Cancha::findOrFail($datos['cancha_id']);

        // Regla: no reservar canchas inactivas
        if (!$cancha->estado) {
            return back()->withInput()
                ->withErrors(['cancha_id' => 'No se pueden crear reservas en una cancha inactiva.']);
        }

        // Regla: no dos reservas vigentes en la misma cancha, fecha y hora
        if ($this->horarioOcupado($cancha->id, $datos['fecha'], $datos['hora'])) {
            return back()->withInput()
                ->withErrors(['hora' => 'La cancha ya tiene una reserva pendiente o confirmada en esa fecha y hora.']);
        }

        Reserva::create([
            'cancha_id' => $cancha->id,
            'cliente' => $datos['cliente'],
            'telefono' => $datos['telefono'],
            'fecha' => $datos['fecha'],
            'hora' => $datos['hora'],
            'valor' => $cancha->precio_hora, // automático
            'estado' => 'pendiente',         // estado inicial
        ]);

        return redirect()->route('reservas.index')
            ->with('exito', 'Reserva registrada correctamente.');
    }

    // Formulario de edición
    public function edit(Reserva $reserva)
    {
        $canchas = Cancha::orderBy('nombre')->get();
        return view('reservas.edit', compact('reserva', 'canchas'));
    }

    // Actualizar reserva
    public function update(Request $request, Reserva $reserva)
    {
        $reglas = $this->reglas();
        $reglas['estado'] = 'required|in:pendiente,confirmada,cancelada';

        $datos = $request->validate($reglas, $this->mensajes);

        $cancha = Cancha::findOrFail($datos['cancha_id']);
        $cambioCancha = $cancha->id != $reserva->cancha_id;

        // Regla: no cambiar una reserva a una cancha inactiva
        if ($cambioCancha && !$cancha->estado) {
            return back()->withInput()
                ->withErrors(['cancha_id' => 'No se puede cambiar la reserva a una cancha inactiva.']);
        }

        // Regla: horario ocupado (solo si la reserva queda vigente y sin contar la propia)
        if ($datos['estado'] != 'cancelada'
            && $this->horarioOcupado($cancha->id, $datos['fecha'], $datos['hora'], $reserva->id)) {
            return back()->withInput()
                ->withErrors(['hora' => 'La cancha ya tiene una reserva pendiente o confirmada en esa fecha y hora.']);
        }

        // Si cambió de cancha, el valor se actualiza con el precio de la nueva cancha
        if ($cambioCancha) {
            $datos['valor'] = $cancha->precio_hora;
        }

        $reserva->update($datos);

        return redirect()->route('reservas.index')
            ->with('exito', 'Reserva actualizada correctamente.');
    }

    // Eliminar reserva
    public function destroy(Reserva $reserva)
    {
        $reserva->delete();

        return redirect()->route('reservas.index')
            ->with('exito', 'Reserva eliminada correctamente.');
    }
}