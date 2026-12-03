<div class="mb-4">
    <label for="cancha_id" class="block text-gray-700 font-bold mb-2">Cancha:</label>
    <select name="cancha_id" id="cancha_id" class="border rounded w-full py-2 px-3 text-gray-700">
        @foreach ($canchas as $cancha)
            <option value="{{ $cancha->id }}" {{ (isset($reserva) && $reserva->cancha_id == $cancha->id) ? 'selected' : '' }}>
                {{ $cancha->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label for="Cliente" class="block text-gray-700 font-bold mb-2">Cliente:</label>
    <input type="text" name="Cliente" id="Cliente" value="{{ old('Cliente', $reserva->Cliente ?? '') }}" class="border rounded w-full py-2 px-3 text-gray-700">
</div>

<div class="mb-4">
    <label for="telefono" class="block text-gray-700 font-bold mb-2">Teléfono:</label>
    <input type="text" name="telefono" id="telefono" value="{{ old('telefono', $reserva->telefono ?? '') }}" class="border rounded w-full py-2 px-3 text-gray-700">
</div>

<div class="mb-4">
    <label for="fecha" class="block text-gray-700 font-bold mb-2">Fecha:</label>
    <input type="date" name="fecha" id="fecha" value="{{ old('fecha', $reserva->fecha ?? '') }}" class="border rounded w-full py-2 px-3 text-gray-700">
</div>

<div class="mb-4">
    <label for="hora" class="block text-gray-700 font-bold mb-2">Hora:</label>
    <input type="time" name="hora" id="hora" value="{{ old('hora', $reserva->hora ?? '') }}" class="border rounded w-full py-2 px-3 text-gray-700">
</div>

<div class="mb-4">
    <label for="valor" class="block text-gray-700 font-bold mb-2">Valor:</label>
    <input type="number" step="0.01" name="valor" id="valor" value="{{ old('valor', $reserva->valor ?? '') }}" class="border rounded w-full py-2 px-3 text-gray-700">       
</div>      

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canchaSelect = document.getElementById('cancha_id');
        const valorInput = document.getElementById('valor');

        canchaSelect.addEventListener('change', function () {
            const selectedOption = canchaSelect.options[canchaSelect.selectedIndex];
            const precio = selectedOption.dataset.precio || 0;
            valorInput.value = precio;
        });
    });
</script>