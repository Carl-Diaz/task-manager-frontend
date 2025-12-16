<!DOCTYPE html>
<html>
<head>
    <title>Tareas del Proyecto #{{ $projectId }}</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .task { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .completed { background-color: #e8f5e9; text-decoration: line-through; opacity: 0.7; }
        .pending { background-color: #fff3e0; }
        .high { border-left: 5px solid #f44336; }
        .medium { border-left: 5px solid #ff9800; }
        .low { border-left: 5px solid #4caf50; }
        .task-actions { margin-top: 10px; }
        a, button { padding: 5px 10px; margin: 2px; text-decoration: none; }
        .btn { display: inline-block; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .btn-danger { background: #f44336; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tareas del Proyecto #{{ $projectId }}</h1>
        <a href="{{ route('projects') }}">← Volver a Proyectos</a>
        
        <h3>Crear Nueva Tarea</h3>
        <form method="POST" action="{{ route('tasks.store', $projectId) }}">
            @csrf
            <input type="text" name="title" placeholder="Título" required>
            <textarea name="description" placeholder="Descripción"></textarea>
            <input type="date" name="due_date">
            <select name="priority">
    <option value="1">Baja</option>
    <option value="2" selected>Media</option>
    <option value="3">Alta</option>
</select>
            <button type="submit" class="btn">Crear Tarea</button>
        </form>

        <h3>Lista de Tareas ({{ count($tasks) }})</h3>
        @foreach($tasks as $task)
            <div class="task {{ $task['is_completed'] ? 'completed' : 'pending' }} {{ $task['priority'] ?? 'medium' }}">
                <h4>{{ $task['title'] }}</h4>
                <p>{{ $task['description'] ?? '' }}</p>
                <small>
    Prioridad: 
    @if(($task['priority'] ?? 2) == 1) Baja
    @elseif(($task['priority'] ?? 2) == 3) Alta
    @else Media
    @endif | 
    
    Fecha: 
    @if(!empty($task['due_date']))
        {{ \Carbon\Carbon::parse($task['due_date'])->format('d/m/Y') }}
    @else
        Sin fecha
    @endif | 
    
    Estado: {{ $task['is_completed'] ? 'Completada' : 'Pendiente' }}
</small>
                
                <div class="task-actions">
                    @if(!$task['is_completed'])
                        <form method="POST" action="{{ route('tasks.complete', [$projectId, $task['id']]) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn">Completar</button>
                        </form>
                    @endif
                    
                    <a href="{{ route('tasks.edit', [$projectId, $task['id']]) }}" class="btn">Editar</a>
                    
                    <form method="POST" action="{{ route('tasks.destroy', [$projectId, $task['id']]) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar tarea?')">Eliminar</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>