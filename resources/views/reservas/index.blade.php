<x-app-layout>  
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reservas</h2>
    </x-slot>

    @php 
        $colores = [
            'pendiente' => 'bg-yellow-500', 
            'confirmada' => 'bg-green-500', 
            'cancelada' => 'bg-red-500'
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7x1 mx-auto sm:px-6 lg:px-8"
         <div class="bg-white shadow-sm sm:rounded-lg p-6"
        
            <x-mensajes />

            <div class="flex justify-end mb-4">
                <a href="{{ route('reservas.create') }}" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Nueva Reserva
                </a>
            </div>

            <div class="overflow-x-auto"
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b font-semibold"
                            <th class="py-2 pr-4">ID</th>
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
                        @foreach ($reservas as $reserva)
                            <tr class="border-b"
                                <td class="py-2 pr-4">{{ $reserva->id }}</td>
                                <td class="py-2 pr-4">{{ $reserva->cancha->nombre }}</td>
                                <td class="py-2 pr-4">{{ $reserva->Cliente }}</td>
                                <td class="py-2 pr-4">{{ $reserva->telefono }}</td>
                                <td class="py-2 pr-4">{{ $reserva->fecha }}</td>
                                <td class="py-2 pr-4">{{ $reserva->hora }}</td>
                                <td class="py-2 pr-4">${{ number_format($reserva->valor, 2) }}</td>
                                <td class="py-2 pr-4">
                                    <span class="{{ $colores[$reserva->estado] }} text-white px-2 py-1 rounded">
                                        {{ ucfirst($reserva->estado) }}
                                    </span>
                                </td>
                                <td class="py-2 flex space-x-2">
                                    <a href="{{ route('reservas.edit', $reserva) }}" 
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-3 rounded">
                                        Editar
                                    </a>
                                    <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta reserva?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-4 text-gray-500">No hay reservas disponibles.</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>   
            </div>
        </div>    
    </div>

</x-app-layout>