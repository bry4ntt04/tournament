<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tournament - Crear Torneo</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 50px; }
        form { display: flex; flex-direction: column; width: 300px; gap: 10px; }
        input, select, button { padding: 8px; }
        button { background-color: #007BFF; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Crear un Nuevo Torneo</h2>
    
    <form action="{{ route('torneos.store') }}" method="POST">
        @csrf <!-- Token de seguridad obligatorio en Laravel -->
        
        <label>Nombre del Torneo:</label>
        <input type="text" name="nombre" required placeholder="Ej: Copa Huánuco">
        
        <label>Deporte:</label>
        <input type="text" name="deporte" required value="Fútbol">
        
        <label>Fecha de Inicio:</label>
        <input type="date" name="fecha_inicio" required>
        
        <label>Formato:</label>
        <select name="formato">
            <option value="EliminacionDirecta">Eliminación Directa</option>
            <option value="FaseDeGrupos">Fase de Grupos</option>
            <option value="RoundRobin">Todos contra Todos</option>
        </select>
        
        <button type="submit">Guardar Torneo</button>
    </form>
</body>
</html>