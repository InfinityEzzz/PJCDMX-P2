# 💡 Ejemplos Prácticos de Uso

## 1. Proteger Rutas por Rol

### Ejemplo: Solo Admins pueden eliminar tareas
```php
// routes/web.php
Route::middleware('auth')->group(function () {
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit']);
    Route::put('/tasks/{task}', [TaskController::class, 'update']);
    
    // Solo admins pueden eliminar
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->middleware('role:admin');
});
```

### Ejemplo: Solo propietarios pueden editar sus tareas
```php
// app/Http/Controllers/TaskController.php
public function update(Request $request, Task $task)
{
    // Verificar que sea propietario o admin
    if ($task->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
        abort(403, 'No puedes editar esta tarea');
    }
    
    $task->update($request->validated());
    return redirect()->route('tasks.index')->with('success', 'Tarea actualizada');
}
```

---

## 2. Mostrar/Ocultar Contenido en Blade

### Ejemplo: Botón eliminar solo para admins
```blade
<table class="table">
    <tbody>
        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">Editar</a>
                
                @if(auth()->user()->role === 'admin')
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Seguro?')">
                        Eliminar
                    </button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
```

### Ejemplo: Mostrar panel admin solo para admins
```blade
@if(auth()->user()->role === 'admin')
    <div class="admin-panel card mt-4">
        <h3>Panel de Administración</h3>
        <ul>
            <li><a href="/admin/users">Gestionar Usuarios</a></li>
            <li><a href="/admin/reports">Ver Reportes</a></li>
            <li><a href="/admin/settings">Configuración</a></li>
        </ul>
    </div>
@else
    <p class="text-muted">Inicia sesión como administrador para acceder al panel</p>
@endif
```

---

## 3. Verificar Permisos en Controlador

### Ejemplo: Crear método para verificar propiedad
```php
// app/Http/Controllers/TaskController.php
class TaskController extends Controller
{
    private function authorize(Task $task)
    {
        // Admin puede hacer cualquier cosa
        if (auth()->user()->role === 'admin') {
            return true;
        }
        
        // Usuario solo puede hacer cambios en sus propias tareas
        if ($task->user_id === auth()->id()) {
            return true;
        }
        
        throw new AuthorizationException('No tienes permiso');
    }
    
    public function edit(Task $task)
    {
        $this->authorize($task);
        return view('tasks.edit', compact('task'));
    }
    
    public function update(Request $request, Task $task)
    {
        $this->authorize($task);
        
        $task->update($request->validated());
        return redirect()->back()->with('success', 'Actualizado');
    }
}
```

---

## 4. Registrar Acciones (Audit Log)

### Ejemplo: Guardar quién hizo qué
```php
// app/Http/Controllers/TaskController.php
public function store(Request $request)
{
    $task = Task::create($request->validated());
    
    // Registrar la acción
    \Log::info('Tarea creada', [
        'user_id' => auth()->id(),
        'user_name' => auth()->user()->name,
        'task_id' => $task->id,
        'ip' => $request->ip(),
        'timestamp' => now(),
    ]);
    
    return redirect()->route('tasks.index')->with('success', 'Tarea creada');
}

public function destroy(Task $task)
{
    $task_name = $task->title;
    $task->delete();
    
    // Registrar eliminación
    \Log::warning('Tarea eliminada', [
        'user_id' => auth()->id(),
        'user_name' => auth()->user()->name,
        'task_name' => $task_name,
    ]);
    
    return redirect()->back()->with('success', 'Tarea eliminada');
}
```

---

## 5. Enviar Notificación por Email

### Ejemplo: Notificar al admin cuando se registra usuario
```php
// app/Http/Controllers/AuthController.php
public function register(Request $request)
{
    // Validar...
    
    $user = User::create([...]);
    
    // Enviar notificación al admin
    \Mail::send('emails.new-user-registered', ['user' => $user], function ($message) {
        $message->to('admin@example.com')
                ->subject('Nuevo usuario registrado: ' . $user->name);
    });
    
    return redirect('/login')->with('success', 'Registrado exitosamente');
}
```

---

## 6. Listar usuarios activos/inactivos

### En Controlador
```php
// app/Http/Controllers/UserController.php
public function index()
{
    $active_users = User::where('active', true)->paginate(15);
    $inactive_users = User::where('active', false)->paginate(15);
    
    return view('admin.users.index', compact('active_users', 'inactive_users'));
}
```

### En Blade
```blade
<div class="row">
    <div class="col-md-6">
        <h3>Usuarios Activos ({{ $active_users->total() }})</h3>
        <table class="table">
            @foreach($active_users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><span class="badge bg-success">{{ ucfirst($user->role) }}</span></td>
                <td><a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">Editar</a></td>
            </tr>
            @endforeach
        </table>
    </div>
    
    <div class="col-md-6">
        <h3>Usuarios Inactivos ({{ $inactive_users->total() }})</h3>
        <table class="table">
            @foreach($inactive_users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><a href="{{ route('users.toggle', $user) }}" class="btn btn-sm btn-success">Activar</a></td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
```

---

## 7. Agregar nuevos roles

### Paso 1: Crear nova migración
```bash
php artisan make:migration update_user_roles_enum --table=users
```

### Paso 2: En la migración
```php
Schema::table('users', function (Blueprint $table) {
    $table->enum('role', ['admin', 'user', 'moderator', 'guest'])
        ->change();
});
```

### Paso 3: Usar en rutas
```php
Route::middleware('auth', 'role:moderator,admin')->group(function () {
    Route::get('/moderation/queue', [ModerationController::class, 'queue']);
});
```

---

## 8. Filtrar tareas por usuario

### En Modelo
```php
// app/Models/Task.php
public function scopeForUser($query, User $user)
{
    if ($user->role === 'admin') {
        return $query; // Admin ve todas
    }
    
    return $query->where('user_id', $user->id); // Usuario solo sus tareas
}
```

### En Controlador
```php
public function index()
{
    $tasks = Task::forUser(auth()->user())->get();
    return view('tasks.index', compact('tasks'));
}
```

---

## 9. Dashboard con estadísticas para Admin

```php
// app/Http/Controllers/DashboardController.php
public function index()
{
    $this->authorize('viewDashboard'); // Policy
    
    $stats = [
        'total_users' => User::count(),
        'active_users' => User::where('active', true)->count(),
        'admins' => User::where('role', 'admin')->count(),
        'total_tasks' => Task::count(),
        'completed_tasks' => Task::where('completed', true)->count(),
        'recent_users' => User::latest()->limit(5)->get(),
    ];
    
    return view('admin.dashboard', $stats);
}
```

---

## 10. Protección contra acceso no autorizado

### Opción 1: En Controlador
```php
public function __construct()
{
    $this->middleware(function ($request, $next) {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'No autorizado');
        }
        return $next($request);
    });
}
```

### Opción 2: En Ruta
```php
Route::get('/admin', function () {
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }
    return view('admin.panel');
})->middleware('auth');
```

### Opción 3: Policy (Recomendado)
```php
// app/Policies/AdminPolicy.php
public function access(User $user)
{
    return $user->role === 'admin';
}

// En controlador
public function __construct()
{
    $this->authorize('access', auth()->user());
}
```

---

## Comandos Útiles

```bash
# Crear controlador con métodos CRUD
php artisan make:controller AdminController -r

# Crear modelo con migración
php artisan make:model Admin -m

# Crear middleware
php artisan make:middleware CheckAdminRole

# Generar usuarios de prueba
php artisan db:seed --class=UserSeeder

# Ver todas las rutas
php artisan route:list

# Entrar a consola interactiva
php artisan tinker
```

---

¡Listo para implementar cualquier caso de uso! 🚀
