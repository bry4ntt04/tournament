<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl">Panel de Cliente</h2>
    </x-slot>

    <div class="p-6">

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        <h3 class="font-bold">Torneos disponibles</h3>

        @forelse($torneos as $torneo)
            <div class="border p-3 mt-2">
                <p class="font-bold">{{ $torneo->nombre }}</p>
                <p>Deporte: {{ $torneo->deporte }}</p>
                <p>Formato: {{ $torneo->formato }}</p>
                <p>Estado: {{ $torneo->estado }}</p>
                <a href="{{ route('torneos.show', $torneo->id) }}" class="underline text-blue-600">Ver detalle</a>
            </div>
        @empty
            <p>No hay torneos disponibles.</p>
        @endforelse

    </div>
</x-app-layout>