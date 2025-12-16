<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ApiService;

class TaskController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    // Mostrar tareas de un proyecto
    public function index($projectId)
{
    $response = $this->api->get('/projects/' . $projectId . '/tasks');
    
    $tasks = [];
    if ($response->successful()) {
        $data = $response->json();
        $tasks = $data['data'] ?? []; // Toma de 'data'
    }
    
    return view('tasks.index', compact('tasks', 'projectId'));
}

    // Mostrar formulario crear tarea
    public function create($projectId)
    {
        return view('tasks.create', compact('projectId'));
    }

    // Guardar nueva tarea
    public function store(Request $request, $projectId)
{
    $response = $this->api->post('/projects/' . $projectId . '/tasks', [
        'title' => $request->title,
        'description' => $request->description,
        'due_date' => $request->due_date,
        'priority' => $request->priority ?? 2  // Default 2 (media)
    ]);
    
    return redirect()->route('tasks.index', $projectId);
}
    // Mostrar formulario editar tarea
    public function edit($projectId, $taskId)
{
    // Obtener todas las tareas del proyecto
    $response = $this->api->get('/projects/' . $projectId . '/tasks');
    
    $task = null;
    if ($response->successful()) {
        $data = $response->json();
        $tasks = $data['data'] ?? [];
        
        // Buscar la tarea específica
        foreach ($tasks as $t) {
            if ($t['id'] == $taskId) {
                $task = $t;
                break;
            }
        }
    }
    
    // DEBUG
    if (!$task) {
        dd('Tarea no encontrada', 'Project ID:', $projectId, 'Task ID:', $taskId, 'Todas las tareas:', $tasks);
    }
    
    return view('tasks.edit', compact('task', 'projectId'));
}

    // Actualizar tarea
    // En TaskController.php

// Completar tarea - CORRECTO
public function complete($projectId, $taskId)
{
    $response = $this->api->post('/projects/' . $projectId . '/tasks/' . $taskId . '/complete');
    return redirect()->route('tasks.index', $projectId);
}

// Actualizar tarea - CORRECTO
public function update(Request $request, $projectId, $taskId)
{
    $priorityMap = [
        'low' => 1,
        'medium' => 2, 
        'high' => 3
    ];
    
    $priority = $request->priority;
    if (is_string($priority) && isset($priorityMap[$priority])) {
        $priority = $priorityMap[$priority];
    }
    
    $response = $this->api->put('/projects/' . $projectId . '/tasks/' . $taskId, [
        'title' => $request->title,
        'description' => $request->description,
        'due_date' => $request->due_date,
        'priority' => $priority
    ]);
    
    return redirect()->route('tasks.index', $projectId);
}

// Eliminar tarea - CORRECTO
public function destroy($projectId, $taskId)
{
    $response = $this->api->delete('/projects/' . $projectId . '/tasks/' . $taskId);
    return redirect()->route('tasks.index', $projectId);
}
}