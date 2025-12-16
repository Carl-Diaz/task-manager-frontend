<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ApiService;

class TaskManagerController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    // Login
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $response = $this->api->post('/login', [
            'email' => $request->email,
            'password' => $request->password
        ]);

        if ($response->successful()) {
            $data = $response->json();
            session(['api_token' => $data['token'] ?? $data['access_token']]);
            return redirect()->route('projects');
        }

        return back()->withErrors(['error' => 'Login failed']);
    }

    // Logout
    public function logout()
    {
        $this->api->post('/logout');
        session()->forget('api_token');
        return redirect()->route('login');
    }

    // Proyectos
    public function projects()
    {
        $response = $this->api->get('/projects');
        
        $activeProjects = [];
        $archivedProjects = [];
        
        if ($response->successful()) {
            $data = $response->json();
            $projects = $data['data'] ?? [];
            
            foreach ($projects as $project) {
                if ($project['is_archived'] ?? false) {
                    $archivedProjects[] = $project;
                } else {
                    $activeProjects[] = $project;
                }
            }
        }
        
        return view('projects', compact('activeProjects', 'archivedProjects'));
    }

    // Tareas de un proyecto
    public function showTasks($projectId)
    {
        $response = $this->api->get('/show_tasks', ['project_id' => $projectId]);
        $tasks = $response->successful() ? $response->json() : [];
        return view('tasks', compact('tasks', 'projectId'));
    }

    // Crear proyecto
    public function createProject(Request $request)
    {
        $response = $this->api->post('/projects', [
            'name' => $request->name,
            'description' => $request->description
        ]);
        
        return redirect()->route('projects');
    }

    // Actualizar proyecto
    public function updateProject(Request $request, $id)
    {
        $response = $this->api->put('/projects/' . $id, [
            'name' => $request->name,
            'description' => $request->description
        ]);
        
        return redirect()->route('projects');
    }

    // Eliminar proyecto
    public function deleteProject($id)
    {
        $response = $this->api->delete('/projects/' . $id);
        return redirect()->route('projects');
    }

    // Archivar proyecto
    public function archiveProject($id)
    {
        $response = $this->api->post('/projects/' . $id . '/archive');
        return redirect()->route('projects');
    }

    // Desarchivar proyecto
    public function unarchiveProject($id)
    {
        $response = $this->api->put('/projects/' . $id, [
            'is_archived' => false
        ]);
        return redirect()->route('projects');
    }

    // Mostrar formulario registro
public function showRegister()
{
    return view('register');
}

// Procesar registro
public function register(Request $request)
{
    $response = $this->api->post('/register', [
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->password,
        'password_confirmation' => $request->password_confirmation
    ]);

    if ($response->successful()) {
        // Intentar login automático
        $loginResponse = $this->api->post('/login', [
            'email' => $request->email,
            'password' => $request->password
        ]);

        if ($loginResponse->successful()) {
            $data = $loginResponse->json();
            session(['api_token' => $data['token'] ?? $data['access_token']]);
            return redirect()->route('projects');
        } else {
            // Si login falla, redirigir a login normal
            return redirect()->route('login')->with('success', 'Registro exitoso. Inicia sesión.');
        }
    }

    $error = $response->json()['message'] ?? 'Registro fallido';
    return back()->withErrors(['error' => $error]);
}
    
}