<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $torneo->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="inline-block text-blue-600 hover:underline">
                &larr; Volver a mi panel
            </a>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Datos del torneo</h3>
                <p class="text-gray-600">Deporte: <strong>{{ $torneo->deporte }}</strong></p>
                <p class="text-gray-600">Formato: <strong>{{ $torneo->formato }}</strong></p>
                <p class="text-gray-600">Inicio: <strong>{{ \Carbon\Carbon::parse($torneo->fecha_inicio)->format('d/m/Y') }}</strong></p>
                <p class="text-gray-600">Estado: <strong>{{ $torneo->estado }}</strong></p>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Equipos inscritos ({{ $torneo->equipos->count() }})</h3>
                @forelse($torneo->equipos as $equipo)
                    <p class="py-1 border-b text-gray-700">
                        {{ $equipo->nombre }}
                        <span class="text-sm text-gray-500">- Delegado: {{ $equipo->delegado }}</span>
                    </p>
                @empty
                    <p class="text-gray-500">Todavía no hay equipos inscritos.</p>
                @endforelse
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Partidos</h3>
                @forelse($torneo->partidos as $partido)
                    <p class="py-1 border-b text-gray-700">
                        {{ $partido->local->nombre }}
                        <strong>{{ $partido->goles_local }} - {{ $partido->goles_visita }}</strong>
                        {{ $partido->visita->nombre }}
                        <span class="text-sm text-gray-500">({{ $partido->estado }})</span>
                    </p>
                @empty
                    <p class="text-gray-500">El fixture todavía no ha sido generado.</p>
                @endforelse
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <h3 class="text-lg font-bold text-gray-800 mb-2">Tabla de posiciones</h3>
                <table class="min-w-full text-sm text-left">
                    <thead>
                        <tr class="border-b font-bold text-gray-700">
                            <th class="py-2">Equipo</th>
                            <th>PJ</th>
                            <th>PG</th>
                            <th>PE</th>
                            <th>PP</th>
                            <th>GF</th>
                            <th>GC</th>
                            <th>PTS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($torneo->posiciones->sortByDesc('PTS') as $fila)
                            <tr class="border-b text-gray-700">
                                <td class="py-2">{{ $fila->equipo->nombre }}</td>
                                <td>{{ $fila->PJ }}</td>
                                <td>{{ $fila->PG }}</td>
                                <td>{{ $fila->PE }}</td>
                                <td>{{ $fila->PP }}</td>
                                <td>{{ $fila->GF }}</td>
                                <td>{{ $fila->GC }}</td>
                                <td class="font-bold">{{ $fila->PTS }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>