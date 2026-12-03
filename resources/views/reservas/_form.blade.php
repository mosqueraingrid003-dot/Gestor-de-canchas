<div class="mb-4">
    <x-input-label for="cancha_id" value="Cancha" />
    <select id="cancha_id" name="cancha_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="" data-precio="">-- Seleccione una cancha --</option>
        @foreach ($canchas as $cancha)
            <option value="{{ $cancha->id }}"
                    data-precio="{{ $cancha->precio_hora }}"
                    @selected(old('cancha_id', $reserva->cancha_id) == $cancha->id)>
                {{ $cancha->nombre }} ({{ ucfirst($cancha->tipo) }}){{ $cancha->estado ? '' : ' - INACTIVA' }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <x-input-label for="cliente" value="Cliente" />
    <x-text-input id="cliente" name="cliente" type="text" class="mt-1 block w-full"
                  :value="old('cliente', $reserva->cliente)" />
</div>

<div class="mb-4">
    <x-input-label for="telefono" value="Teléfono" />
    <x-text-input id="telefono" name="telefono" type="text" class="mt-1 block w-full"
                  :value="old('telefono', $reserva->telefono)" />
</div>

<div class="mb-4">
    <x-input-label for="fecha" value="Fecha" />
    <x-text-input id="fecha" name="fecha" type="date" class="mt-1 block w-full"
                  :value="old('fecha', $reserva->fecha?->format('Y-m-d'))" />
</div>

<div class="mb-4">
    <x-input-label for="hora" value="Hora (cada reserva dura una hora)" />
    <select id="hora" name="hora" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">-- Seleccione --</option>
        @for ($h = 0; $h < 24; $h++)
            @php $horaTexto = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00'; @endphp
            <option value="{{ $horaTexto }}" @selected(old('hora', substr((string) $reserva->hora, 0, 5)) == $horaTexto)>
                {{ $horaTexto }}
            </option>
        @endfor
    </select>
</div>

{{-- El valor solo se muestra (sin name), no se envía ni se escribe --}}
<div class="mb-4">
    <x-input-label for="valor" value="Valor (automático)" />
    <input id="valor" type="text" readonly
           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100"
           value="{{ $reserva->valor ? '$ ' . number_format($reserva->valor, 0, ',', '.') : '' }}">
</div>

{{-- El estado solo se elige al editar; al crear queda "pendiente" --}}
@if ($reserva->exists)
    <div class="mb-4">
        <x-input-label for="estado" value="Estado" />
        <select id="estado" name="estado" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            @foreach (['pendiente' => 'Pendiente', 'confirmada' => 'Confirmada', 'cancelada' => 'Cancelada'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('estado', $reserva->estado) == $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
@endif

<script>
    // Muestra el precio de la cancha elegida en el campo "Valor"
    const selectCancha = document.getElementById('cancha_id');
    const campoValor = document.getElementById('valor');

    function mostrarValor() {
        const opcion = selectCancha.options[selectCancha.selectedIndex];
        const precio = opcion.dataset.precio;
        campoValor.value = precio ? '$ ' + Number(precio).toLocaleString('es-CO') : '';
    }

    selectCancha.addEventListener('change', mostrarValor);

    // Si se volvió al formulario por un error, recuperar el valor mostrado
    if (campoValor.value === '') {
        mostrarValor();
    }
</script>