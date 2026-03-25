# Panel Admin de Usuarios

## Instalación de Rutas

Para habilitar la gestión de usuarios en el panel admin, agrega lo siguiente a `routes/web.php`:

```php
// Rutas de administración (solo para admins)
Route::middleware('auth', 'role:admin')->group(function () {
    // Gestión de usuarios
    Route::resource('admin/users', UserController::class);
    Route::post('admin/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    Route::post('admin/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');
});
```

## Rutas Disponibles

| Método | Ruta | Función |
|--------|------|---------|
| GET | `/admin/users` | Listar todos los usuarios |
| GET | `/admin/users/create` | Formulario crear usuario |
| POST | `/admin/users` | Guardar nuevo usuario |
| GET | `/admin/users/{id}/edit` | Formulario editar usuario |
| PUT | `/admin/users/{id}` | Actualizar usuario |
| POST | `/admin/users/{id}/toggle` | Activar/Desactivar usuario |
| POST | `/admin/users/{id}/reset-password` | Cambiar contraseña |
| DELETE | `/admin/users/{id}` | Eliminar usuario |

## Uso desde Blade

```blade
<!-- Crear usuario -->
<a href="{{ route('users.create') }}" class="btn btn-primary">Crear Usuario</a>

<!-- Editar usuario -->
<a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Editar</a>

<!-- Cambiar contraseña -->
<form method="POST" action="{{ route('users.resetPassword', $user->id) }}">
    @csrf
    <input type="password" name="password" placeholder="Nueva contraseña">
    <input type="password" name="password_confirmation" placeholder="Confirmar">
    <button type="submit">Cambiar Contraseña</button>
</form>

<!-- Activar/Desactivar -->
<form method="POST" action="{{ route('users.toggle', $user->id) }}" style="display:inline;">
    @csrf
    <button class="btn {{ $user->active ? 'btn-danger' : 'btn-success' }}">
        {{ $user->active ? 'Desactivar' : 'Activar' }}
    </button>
</form>

<!-- Eliminar -->
<form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline;" onsubmit="return confirm('¿Seguro?')">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">Eliminar</button>
</form>
```

## Ejemplo Completo de Integración

Archivo: `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Rutas públicas
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/tasks');
    }
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas (requieren autenticación)
Route::middleware('auth')->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::resource('tasks', TaskController::class);
});

// Rutas de administración (solo para admins)
Route::middleware('auth', 'role:admin')->group(function () {
    Route::resource('admin/users', UserController::class);
    Route::post('admin/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    Route::post('admin/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');
});
```

## Seguridad Implementada

- ✅ Solo administradores pueden acceder
- ✅ No se puede auto-eliminar
- ✅ No se puede desactivar a la propia cuenta
- ✅ Validación de email único
- ✅ Las contraseñas se hashean correctamente
- ✅ CSRF protection en todos los formularios

## Próximas Mejoras

1. Crear vistas Blade para el panel admin
2. Agregar búsqueda y filtros de usuarios
3. Exportar lista de usuarios a CSV/PDF
4. Historial de auditoría
5. Notificaciones por email al activar/desactivar usuarios
