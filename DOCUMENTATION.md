#  Documentación Técnica - Task Manager Frontend

##  Arquitectura

### Diagrama de flujo
Usuario → Frontend (Laravel) → API Service → Backend API (Laravel) → DB
← (Blade Views) ← Response ← (JSON) ←



### Componentes principales

#### 1. **ApiService** (`app/Services/ApiService.php`)
Cliente HTTP para comunicación con API:

class ApiService {
    public function get($endpoint, $params = []) {}
    public function post($endpoint, $data = []) {}
    public function put($endpoint, $data = []) {}
    public function delete($endpoint) {}
}


2. Middleware de autenticación (app/Http/Middleware/CheckApiAuth.php)
Verifica token en sesión:

php
if (!session()->has('api_token')) {
    return redirect()->route('login');
}
3. Controladores
TaskManagerController: Proyectos y autenticación

TaskController: Operaciones CRUD de tareas

Gestión de autenticación
Flujo de tokens
Login exitoso → API devuelve token

Token guardado en sesión Laravel

Token enviado automáticamente en cada request

Logout → Token removido de sesión


🔄 Comunicación API
Request/Response Flow
php
1. Frontend recibe formulario
$request->all()

2. ApiService envía a API
$response = $this->api->post('/projects', $data);

3. Procesa respuesta
if ($response->successful()) {
    $data = $response->json();
    // 4. Renderiza vista
    return view('projects', ['projects' => $data['data']]);
}
Manejo de errores
php
try {
    $response = $this->api->post('/endpoint', $data);
    
    if ($response->failed()) {
        $error = $response->json()['message'] ?? 'Error desconocido';
        return back()->withErrors(['error' => $error]);
    }
} catch (Exception $e) {
    return back()->withErrors(['error' => 'Error de conexión']);
}
 Vistas y Templates
Layout común
Todas las vistas extienden de layout básico HTML5. No hay master layout para simplicidad.

Componentes reutilizables
Formularios: Estructura consistente

Listas: Estilo uniforme para proyectos/tareas

Botones: Colores semánticos (verde=acción, rojo=peligro, gris=secundario)

Estilos CSS
Inline CSS: Para simplicidad y portabilidad

Colores:

#4CAF50 (verde) - Acciones primarias

#f44336 (rojo) - Eliminar/peligro

#ff9800 (naranja) - Prioridad media

#757575 (gris) - Secundario

📊 Manejo de datos
Transformación de datos API → Vista
php
API devuelve:
{
    "success": true,
    "data": [...],
    "stats": {...}
}

Vista recibe:
$projects = $data['data'] ?? [];
Formateo
Fechas: Carbon::parse($date)->format('d/m/Y')

Prioridades: Mapeo numérico → texto (1=Baja, 2=Media, 3=Alta)

Estados: Booleano → texto (is_completed → "Completada"/"Pendiente")

Validación
Frontend (HTML5)
html
<input required>
<input type="email">
<input type="date">
Backend (Laravel Request)

En controladores (validación básica)
$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email',
]);
API (validación real)
La validación principal ocurre en la API. Frontend solo valida formatos básicos.

🔧 Configuración avanzada
Variables de entorno
Variable	Descripción	Valor por defecto
API_URL	URL de la API backend	http://localhost:8001/api
APP_URL	URL del frontend	http://localhost:8002
SESSION_LIFETIME	Duración sesión (minutos)	120
Personalización
Cambiar puerto: Modificar APP_URL y comando serve

Cambiar colores: Editar CSS inline en vistas



Autir: Carlos Diaz
