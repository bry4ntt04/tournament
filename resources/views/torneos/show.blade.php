<x-app-layout>
<x-slot name="header">
<h2 class="font-bold text-xl">{{ $torneo->nombre }}</h2>
</x-slot>

<div class="p-6">

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if(session('error'))
<p style="color: red;">{{ session('error') }}</p>
@endif

@if($errors->any())
<div style="color: red;">
@foreach($errors->all() as $error)
<p>{{ $error }}</p>
@endforeach
</div>
@endif

<p><a href="{{ route(auth()->user()->role . '.dashboard') }}" class="underline text-blue-600">Volver al panel</a></p>

    <h3 class="font-bold mt-4">Datos del torneo</h3>
    <p>Deporte: {{ $torneo->deporte }}</p>
    <p>Formato: {{ $torneo->formato }}</p>
    <p>Fecha de inicio: {{ $torneo->fecha_inicio }}</p>
    <p>Estado: {{ $torneo->estado }}</p>

    <h3 class="font-bold mt-4">Equipos inscritos</h3>
@forelse($torneo->equipos as $equipo)
    <p>- {{ $equipo->nombre }} (Delegado: {{ $equipo->delegado }})</p>
@empty
    <p>Todavía no hay equipos inscritos.</p>
@endforelse

@if(auth()->user()->role == 'cliente')
    <h3 class="font-bold mt-4">Inscribir mi equipo</h3>
    <form action="{{ route('cliente.inscribir', $torneo->id) }}" method="POST">
@csrf
<p>
    <label>Nombre del equipo:</label><br>
    <input type="text" name="nombre" value="{{ old('nombre') }}" class="border">
</p>
<p>
    <label>Nombre del delegado:</label><br>
    <input type="text" name="delegado" value="{{ old('delegado') }}" class="border">
</p>
    <button type="submit" class="border px-2">Inscribir equipo</button>
    </form>
@endif

@if(auth()->user()->role == 'admin')
    <h3 class="font-bold mt-4">Agregar equipo (administrador)</h3>
    <form action="{{ route('equipos.store', $torneo->id) }}" method="POST">
@csrf
<p>
    <label>Nombre del equipo:</label><br>
    <input type="text" name="nombre" class="border">
</p>
<p>
    <label>Nombre del delegado:</label><br>
    <input type="text" name="delegado" class="border">
</p>
    <button type="submit" class="border px-2">Agregar equipo</button>
    </form>

    <h3 class="font-bold mt-4">Fixture</h3>
    <form action="{{ route('partidos.generar', $torneo->id) }}" method="POST">
@csrf
    <button type="submit" class="border px-2">Generar fixture</button>
    </form>
@endif

    <h3 class="font-bold mt-4">Partidos</h3>
@forelse($torneo->partidos as $partido)
    <div class="mt-2">
    <p>{{ $partido->local->nombre }} {{ $partido->goles_local }} - {{ $partido->goles_visita }} {{ $partido->visita->nombre }} ({{ $partido->estado }})</p>
    @if(auth()->user()->role == 'admin')
    <form action="{{ route('partidos.resultado', $partido->id) }}" method="POST">
    @csrf
        <input type="number" name="goles_local" min="0" placeholder="Local" class="border w-20">
        <input type="number" name="goles_visita" min="0" placeholder="Visita" class="border w-20">
        <button type="submit" class="border px-2">Guardar resultado</button>
        </form>
@endif
    </div>
@empty
    <p>El fixture todavía no ha sido generado.</p>
        @endforelse

    <h3 class="font-bold mt-4">Tabla de posiciones</h3>
    <table class="border">
        <tr>
            <th class="border px-2">Equipo</th>
            <th class="border px-2">PJ</th>
            <th class="border px-2">PG</th>
            <th class="border px-2">PE</th>
            <th class="border px-2">PP</th>
            <th class="border px-2">GF</th>
            <th class="border px-2">GC</th>
            <th class="border px-2">PTS</th>
    </tr>
    @foreach($torneo->posiciones->sortByDesc('PTS') as $fila)
    <tr>
<td class="border px-2">{{ $fila->equipo->nombre }}</td>
    <td class="border px-2">{{ $fila->PJ }}</td>
        <td class="border px-2">{{ $fila->PG }}</td>
            <td class="border px-2">{{ $fila->PE }}</td>
                <td class="border px-2">{{ $fila->PP }}</td>
                <td class="border px-2">{{ $fila->GF }}</td>
                <td class="border px-2">{{ $fila->GC }}</td>
                <td class="border px-2">{{ $fila->PTS }}</td>
    </tr>
    @endforeach
    </table>

    </div>
</x-app-layout>