<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Administración - TOURNAMENT') }}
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
                <h3 class="text-lg font-bold text-gray-800 mb-4">Crear Nuevo Torneo</h3>
                <form action="{{ route('torneos.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre del Torneo</label>
                        <input type="text" name="nombre" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deporte / Disciplina</label>
                        <select name="deporte" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2">
                            <option value="Fútbol">Fútbol</option>
                            <option value="eSports">eSports</option>
                            <option value="Tenis">Tenis</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Formato</label>
                        <select name="formato" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2">
                            <option value="Eliminación Directa">Eliminación Directa</option>
                            <option value="Liga (Todos contra todos)">Liga (Todos contra todos)</option>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-bold">Guardar Torneo</button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Torneos Registrados en la Base de Datos</h3>
                
                <div class="divide-y divide-gray-200">
                    @forelse($torneos as $torneo)
                        <div class="py-3 flex justify-between items-center">
                            <div>
                                <span class="font-bold text-lg">{{ $torneo->nombre }}</span>
                                <p class="text-sm text-gray-500">Deporte: {{ $torneo->deporte }} | Formato: {{ $torneo->formato }} | Estado: <span class="text-green-600 font-semibold">{{ $torneo->estado }}</span></p>
                            </div>
                            <a href="{{ route('torneos.show', $torneo->id) }}" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-black">Administrar / Ver</a>
                        </div>
                    @empty
                        <p class="text-gray-500">No hay torneos creados todavía. ¡Crea el primero arriba!</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>