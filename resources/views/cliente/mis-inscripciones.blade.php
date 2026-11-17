<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl">Mis inscripciones</h2>
    </x-slot>

    <div class="p-6">

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p style="color: red;">{{ session('error') }}</p>
        @endif

        <p><a href="{{ route('cliente.dashboard') }}" class="underline text-blue-600">Volver al panel</a></p>

        <table class="border mt-4">
            <tr>
                <th class="border px-2">Equipo</th>
                <th class="border px-2">Delegado</th>
                <th class="border px-2">Torneo</th>
                <th class="border px-2">Estado del torneo</th>
                <th class="border px-2">Acción</th>
            </tr>
            @forelse($equipos as $equipo)
                <tr>
                    <td class="border px-2">{{ $equipo->nombre }}</td>
                    <td class="border px-2">{{ $equipo->delegado }}</td>
                    <td class="border px-2">{{ $equipo->torneo->nombre }}</td>
                    <td class="border px-2">{{ $equipo->torneo->estado }}</td>
                    <td class="border px-2">
                        <form action="{{ route('cliente.cancelar', $equipo->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="border px-2">Cancelar inscripción</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border px-2">Todavía no tienes inscripciones.</td>
                </tr>
            @endforelse
        </table>

    </div>
</x-app-layout>