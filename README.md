# 🌐 Task Manager Frontend


**Frontend web para gestión de proyectos y tareas - Laravel Blade**


## 📖 Descripción

Frontend web para el **Task Manager API**, desarrollado con Laravel Blade. Permite gestionar proyectos y tareas de manera intuitiva.

**URL:** `http://localhost:8002`

## ✨ Características

-  **Autenticación completa** (registro, login, logout)
-  **CRUD de proyectos** (crear, editar, archivar, eliminar)
-  **CRUD de tareas** (crear, editar, completar, eliminar)
-  **Interfaz minimalista** y fácil de usar
-  **Separación visual** de proyectos activos/archivados
-  **Gestión de prioridades** en tareas (Baja/Media/Alta)
-  **Formateo de fechas** legible
-  **Validación en tiempo real**
-  **Sesiones persistentes** con tokens JWT
-  **100% Blade templates** (sin frameworks JS pesados)

## 🛠️ Requisitos

- PHP 8.1+
- Composer
- Laravel 10
- Extensión PHP: cURL
- **API Backend** corriendo en puerto 8001

## 🚀 Instalación rápida

### 1. Clonar repositorio

git clone https://github.com/Carl-Diaz/task-manager-frontend.git
cd task-manager-frontend

2. Instalar dependencias
composer install

3. Configurar entorno
bash
cp .env.example .env
php artisan key:generate

4. Configurar conexión a API
Editar .env:

env
APP_URL=http://localhost:8002
API_URL=http://localhost:8001/api
5. Iniciar servidor
php artisan serve --port=8002
Visita: http://localhost:8002

⚙️ Configuración
Variables de entorno (.env)
env
APP_NAME="Task Manager"
APP_ENV=local
APP_URL=http://localhost:8002
API_URL=http://localhost:8001/api

SESSION_DRIVER=file
SESSION_LIFETIME=120
Puerto personalizado

Uso
Flujo de usuario
Registrarse → /register

Iniciar sesión → /login

Dashboard → /projects (vista principal)

Crear proyecto → Formulario en dashboard

Ver tareas → Click en "Ver Tareas" del proyecto

Gestionar tareas → Crear/editar/completar/eliminar

Archivar proyectos → Proyectos que ya no necesitas

Cerrar sesión → Botón en navbar

Características principales
Proyectos archivados: Se muestran en sección separada

Tareas completadas: Se tachan automáticamente

Prioridades: Color según importancia (rojo=alta, naranja=media, verde=baja)

Edición inline: Click en "Editar" para modificar proyectos/tareas

🗂️ Estructura del proyecto
text
task-manager-frontend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── TaskManagerController.php  # Controlador principal
│   │   │   └── TaskController.php         # Controlador de tareas
│   │   └── Middleware/
│   │       └── CheckApiAuth.php           # Middleware autenticación
│   └── Services/
│       └── ApiService.php                 # Servicio API calls
├── resources/views/
│   ├── login.blade.php                    # Página login
│   ├── register.blade.php                 # Página registro
│   ├── projects.blade.php                 # Lista proyectos
│   └── tasks/
│       ├── index.blade.php                # Lista tareas
│       └── edit.blade.php                 # Editar tarea
├── routes/
│   └── web.php                            # Rutas de la aplicación
└── .env                                   # Configuración
🔗 API Integration
Configuración API
El frontend se comunica con la API a través del ApiService:

php
// app/Services/ApiService.php
protected $baseUrl = 'http://localhost:8001/api';
Headers automáticos
Authorization: Bearer {token} (se añade automáticamente)

Content-Type: application/json

Accept: application/json

Endpoints consumidos
Frontend	API Backend
POST /login	POST /api/login
GET /projects	GET /api/projects
POST /projects	POST /api/projects
GET /projects/{id}/tasks	GET /api/projects/{id}/tasks


Problemas comunes
"API no responde"

Verifica que la API esté corriendo en puerto 8001

Revisa API_URL en .env

"Token inválido"

Limpiar sesión: php artisan session:flush

Re-login

"Error 419 Page Expired"

Añadir @csrf en formularios

Limpiar cache: php artisan cache:clear

"Vista no encontrada"

Verificar nombre de vistas en controladores

Ejecutar: php artisan view:clear

Comandos útiles

# Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear



Documentación API: README_API.md




 Frontend desarrollado con Laravel Blade

Backend API requerido: Task Manager API

autor: Carlos Diaz