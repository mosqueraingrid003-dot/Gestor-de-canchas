<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Reserva') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('reservas.update', $reserva) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="cancha_id" class="block text-gray-700 font-bold mb-2">Cancha:</label>
                        <select name="cancha_id" id="cancha_id" class="border rounded w-full py-2 px-3 text-gray-700">
                            @foreach ($canchas as $cancha)
                                <option value="{{ $cancha->id }}" {{ $reserva->cancha_id == $cancha->id ? 'selected' : '' }}>
                                    {{ $cancha->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Additional form fields for Cliente, telefono, fecha, hora, valor, estado -->

                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Actualizar Reserva
                        </button>
                        <a href="{{ route('reservas.index') }}" class="text-blue-500 hover:text-blue-700">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>