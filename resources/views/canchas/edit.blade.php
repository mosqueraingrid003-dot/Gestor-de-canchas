<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar cancha</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <x-mensajes />

                <form method="POST" action="{{ route('canchas.update', $cancha) }}">
                    @csrf
                    @method('PUT')
                    @include('canchas._form')

                    <div class="flex items-center gap-4 mt-6">
                        <x-primary-button>Actualizar</x-primary-button>
                        <a href="{{ route('canchas.index') }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>