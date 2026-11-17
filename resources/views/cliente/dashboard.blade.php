<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Cliente - Torneos Disponibles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Torneos Activos</h3>
                <p class="mb-4"><a href="{{ route('cliente.inscripciones') }}" class="underline text-blue-600">Mis inscripciones</a></p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($torneos as $torneo)
                        <div class="border p-4 rounded-lg shadow-sm flex flex-col justify-between">
                            <div>
                                <h4 class="font-bold text-lg text-blue-600">{{ $torneo->nombre }}</h4>
                                <p class="text-sm text-gray-600">Deporte: <strong>{{ $torneo->deporte }}</strong></p>
                                <p class="text-sm text-gray-600">Formato: <strong>{{ $torneo->formato }}</strong></p>
                                <p class="text-sm text-gray-500 mt-1">Estado: <span class="text-green-600 font-semibold">{{ $torneo->estado }}</span></p>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('torneos.show', $torneo->id) }}" class="inline-block bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-black font-bold">Ver Detalles y Posiciones</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No hay torneos disponibles en este momento.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>