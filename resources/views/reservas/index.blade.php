<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reservas</h2>
    </x-slot>

    @php
        $colores = [
            'pendiente' => 'bg-yellow-100 text-yellow-800',
            'confirmada' => 'bg-green-100 text-green-800',
            'cancelada' => 'bg-red-100 text-red-800',
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <x-mensajes />

                <div class="mb-4">
                    <a href="{{ route('reservas.create') }}"
                       class="inline-block px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                        Nueva reserva
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">                        <thead>
                            <tr class="border-b font-semibold">
                                <th class="py-2 pr-4">Cancha</th>
                                <th class="py-2 pr-4">Cliente</th>
                                <th class="py-2 pr-4">Teléfono</th>
                                <th class="py-2 pr-4">Fecha</th>
                                <th class="py-2 pr-4">Hora</th>
                                <th class="py-2 pr-4">Valor</th>
                                <th class="py-2 pr-4">Estado</th>
                                <th class="py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reservas as $reserva)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">{{ $reserva->cancha->nombre }}</td>
                                    <td class="py-2 pr-4">{{ $reserva->cliente }}</td>
                                    <td class="py-2 pr-4">{{ $reserva->telefono }}</td>
                                    <td class="py-2 pr-4">{{ $reserva->fecha->format('d/m/Y') }}</td>
                                    <td class="py-2 pr-4">{{ substr($reserva->hora, 0, 5) }}</td>
                                    <td class="py-2 pr-4">$ {{ number_format($reserva->valor, 0, ',', '.') }}</td>
                                    <td class="py-2 pr-4">
                                        <span class="px-2 py-1 rounded text-xs {{ $colores[$reserva->estado] }}">
                                            {{ ucfirst($reserva->estado) }}
                                        </span>
                                    </td>
                                    <td class="py-2">
                                        <a href="{{ route('reservas.edit', $reserva) }}" class="text-indigo-600 hover:underline mr-3">Editar</a>

                                        <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" class="inline"
                                              onsubmit="return confirm('¿Seguro que desea eliminar esta reserva?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-gray-500">No hay reservas registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>