<div class="mb-4">
    <x-input-label for="nombre" value="Nombre" />
    <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full"
                  :value="old('nombre', $cancha->nombre)" />
</div>

<div class="mb-4">
    <x-input-label for="tipo" value="Tipo" />
    <select id="tipo" name="tipo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">-- Seleccione --</option>
        @foreach (['futbol' => 'Fútbol', 'baloncesto' => 'Baloncesto', 'voleibol' => 'Voleibol'] as $valor => $texto)
            <option value="{{ $valor }}" @selected(old('tipo', $cancha->tipo) == $valor)>{{ $texto }}</option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <x-input-label for="precio_hora" value="Precio por hora" />
    <x-text-input id="precio_hora" name="precio_hora" type="number" step="0.01" class="mt-1 block w-full"
                  :value="old('precio_hora', $cancha->precio_hora)" />
</div>

<div class="mb-4">
    <x-input-label for="estado" value="Estado" />
    <select id="estado" name="estado" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="1" @selected((int) old('estado', $cancha->estado ?? 1) === 1)>Activa</option>
        <option value="0" @selected((int) old('estado', $cancha->estado ?? 1) === 0)>Inactiva</option>
    </select>
</div>