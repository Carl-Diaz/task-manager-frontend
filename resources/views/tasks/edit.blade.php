<!DOCTYPE html>
<html>
<head>
    <title>Editar Tarea</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        form { max-width: 500px; }
        input, textarea, select { display: block; margin: 10px 0; padding: 8px; width: 100%; }
        button { padding: 10px 15px; margin: 5px; }
    </style>
</head>
<body>
    <h1>Editar Tarea</h1>
    <a href="{{ route('tasks.index', $projectId) }}">← Volver</a>
    
    <form method="POST" action="{{ route('tasks.update', [$projectId, $task['id']]) }}">
        @csrf @method('PUT')
        <input type="text" name="title" value="{{ $task['title'] }}" required>
        <textarea name="description">{{ $task['description'] ?? '' }}</textarea>
        <input type="date" name="due_date" value="{{ $task['due_date'] ?? '' }}">
        <select name="priority">
    <option value="1" {{ ($task['priority'] ?? 2) == 1 ? 'selected' : '' }}>Baja</option>
    <option value="2" {{ ($task['priority'] ?? 2) == 2 ? 'selected' : '' }}>Media</option>
    <option value="3" {{ ($task['priority'] ?? 2) == 3 ? 'selected' : '' }}>Alta</option>
</select>
        <button type="submit">Guardar Cambios</button>
        <a href="{{ route('tasks.index', $projectId) }}">Cancelar</a>
    </form>
</body>
</html>