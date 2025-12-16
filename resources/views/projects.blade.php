<!DOCTYPE html>
<html>
<head>
    <title>Proyectos</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        form { margin: 10px 0; }
        input, textarea { display: block; margin: 5px 0; padding: 8px; width: 300px; }
        button { padding: 8px 12px; margin: 2px; cursor: pointer; }
        ul { list-style: none; padding: 0; }
        li { border: 1px solid #ccc; padding: 15px; margin: 10px 0; }
        .archived { opacity: 0.7; border-left: 5px solid #999; background: #f5f5f5; }
        .active { border-left: 5px solid #4CAF50; }
    </style>
</head>
<body>
    <h1>Mis Proyectos</h1>
    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Logout
    </a>
    
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Formulario crear proyecto -->
    <h3>Crear Nuevo Proyecto</h3>
    <form method="POST" action="{{ route('projects.create') }}">
        @csrf
        <input type="text" name="name" placeholder="Nombre proyecto" required>
        <textarea name="description" placeholder="Descripción"></textarea>
        <button type="submit">Crear Proyecto</button>
    </form>

    <!-- PROYECTOS ACTIVOS -->
    <h3>Proyectos Activos ({{ count($activeProjects) }})</h3>
    <ul>
        @foreach($activeProjects as $project)
            <li class="active">
                <div id="project-{{ $project['id'] }}-view">
                    <small>ID: {{ $project['id'] }}</small>
                    <h4>{{ $project['name'] }}</h4>
                    <p>{{ $project['description'] ?? '' }}</p>
                    
                    <button onclick="showEditForm({{ $project['id'] }})">Editar</button>
<a href="{{ route('tasks.index', $project['id']) }}">Ver Tareas</a>                    
                    <form method="POST" action="{{ route('projects.archive', $project['id']) }}" style="display:inline;">
                        @csrf
                        <button type="submit">Archivar</button>
                    </form>
                    
                    <form method="POST" action="{{ route('projects.delete', $project['id']) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Eliminar proyecto?')">Eliminar</button>
                    </form>
                </div>

                <div id="project-{{ $project['id'] }}-edit" style="display:none;">
                    <form method="POST" action="{{ route('projects.update', $project['id']) }}">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="{{ $project['name'] }}" required>
                        <textarea name="description">{{ $project['description'] ?? '' }}</textarea>
                        <button type="submit">Guardar Cambios</button>
                        <button type="button" onclick="hideEditForm({{ $project['id'] }})">Cancelar</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>

    <!-- PROYECTOS ARCHIVADOS -->
    <h3>Proyectos Archivados ({{ count($archivedProjects) }})</h3>
    <ul>
        @foreach($archivedProjects as $project)
            <li class="archived">
                <small>ID: {{ $project['id'] }} (ARCHIVADO)</small>
                <h4>{{ $project['name'] }}</h4>
                <p>{{ $project['description'] ?? '' }}</p>
                
                <form method="POST" action="{{ route('projects.unarchive', $project['id']) }}" style="display:inline;">
                    @csrf
                    <button type="submit">Desarchivar</button>
                </form>
                
                <form method="POST" action="{{ route('projects.delete', $project['id']) }}" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('¿Eliminar proyecto archivado?')">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>

    <script>
    function showEditForm(id) {
        document.getElementById('project-'+id+'-view').style.display = 'none';
        document.getElementById('project-'+id+'-edit').style.display = 'block';
    }
    function hideEditForm(id) {
        document.getElementById('project-'+id+'-view').style.display = 'block';
        document.getElementById('project-'+id+'-edit').style.display = 'none';
    }
    </script>
</body>
</html>