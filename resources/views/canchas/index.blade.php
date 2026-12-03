<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Canchas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <x-mensajes />

                <div class="mb-4">
                    <a href="{{ route('canchas.create') }}"
                       class="inline-block px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                        Nueva cancha
                    </a>
                </div>

                <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b font-semibold">
                        <th class="py-2 pr-4" style="text-align: left;">Nombre</th>
                        <th class="py-2 pr-4" style="text-align: left;">Tipo</th>
                        <th class="py-2 pr-4" style="text-align: left;">Precio por hora</th>
                        <th class="py-2 pr-4" style="text-align: left;">Estado</th>
                        <th class="py-2" style="text-align: left;">Acciones</th>
                    </tr>
                </thead>             
                    <tbody>
                        @forelse ($canchas as $cancha)
                            <tr class="border-b">
                                <td class="py-2 pr-4 text-left">{{ $cancha->nombre }}</td>
                                <td class="py-2 pr-4 text-left">{{ ucfirst($cancha->tipo) }}</td>
                                <td class="py-2 pr-4 text-left">$ {{ number_format($cancha->precio_hora, 0, ',', '.') }}</td>
                                <td class="py-2 pr-4 text-left">
                                    @if ($cancha->estado)
                                        <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-800">Activa</span>
                                    @else
                                        <span class="px-2 py-1 rounded text-xs bg-gray-200 text-gray-700">Inactiva</span>
                                    @endif
                                </td>
                                <td class="py-2 text-left">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('canchas.edit', $cancha) }}" class="text-indigo-600 hover:underline">Editar</a>
                                        <form action="{{ route('canchas.destroy', $cancha) }}" method="POST"
                                              onsubmit="return confirm('¿Seguro que desea eliminar esta cancha?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-gray-500 text-left">No hay canchas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>