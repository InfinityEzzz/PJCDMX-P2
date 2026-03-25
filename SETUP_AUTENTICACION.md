# Sistema de Autenticación y Permisos - Guía de Implementación

## ¿Qué se implementó?

Se ha configurado un sistema completo de autenticación y permisos en tu aplicación Laravel CRUD que incluye:

### 1. **Autenticación de Usuarios**
- Sistema de login y registro
- Validación de credenciales
- Sesiones protegidas
- Recuperación de contraseñas (estructura lista)

### 2. **Roles y Permisos**
- Campo `role` en tabla users (admin, user)
- Estado `active` para activar/desactivar usuarios
- Middleware para verificar roles
- Restricción de acceso por rol

### 3. **Vistas y Formularios**
- Página de login responsiva
- Página de registro con validación
- Navbar con información del usuario
- Botón de logout en cada página

## Paso a Paso para Implementar

### Paso 1: Ejecutar Migraciones
```bash
php artisan migrate
```

Este comando creará:
- Tabla de usuarios con campos adicionales (rol y estado)
- Tabla de sesiones
- Tabla de recuperación de contraseñas

### Paso 2: Crear Datos de Prueba (Opcional)
```bash
php artisan db:seed --class=UserSeeder
```

Esto creará:
- **Admin**: admin@example.com / password123
- **Usuario**: user@example.com / password123
- 5 usuarios adicionales generados aleatoriamente

### Paso 3: Acceder a la Aplicación
1. Abre: `http://localhost:8000/login`
2. Usa las credenciales de prueba
3. Serás redirigido a `/tasks`

## Estructura de Archivos Creados

```
app/Http/Controllers/AuthController.php       → Controlador de autenticación
app/Http/Middleware/CheckRole.php             → Middleware para verificar roles
database/migrations/...add_role_to_users...   → Migración para agregar roles
database/seeders/UserSeeder.php                → Seeder de datos de prueba
resources/views/auth/login.blade.php           → Vista de login
resources/views/auth/register.blade.php        → Vista de registro
resources/views/errors/unauthorized.blade.php → Vista de error 403
resources/views/layouts/app.blade.php          → Layout actualizado
routes/web.php                                 → Rutas actualizadas
bootstrap/app.php                              → Middleware registrado
```

## Cómo Usar los Permisos

### Proteger una Ruta por Rol
```php
// Solo para admins
Route::middleware('auth', 'role:admin')->group(function () {
    Route::resource('users', UserController::class);
});

// Solo para usuarios autenticados
Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class);
});

// Multiple roles permitidos
Route::middleware('auth', 'role:admin,moderator')->group(function () {
    Route::get('/reports', [ReportController::class, 'index']);
});
```

### Verificar Rol en Controlador
```php
public function edit(Task $task)
{
    // Verificar si es admin o propietario
    if (auth()->user()->role === 'admin' || auth()->user()->id === $task->user_id) {
        return view('tasks.edit', compact('task'));
    }
    
    return abort(403, 'No autorizado');
}
```

### Verificar en Blade
```blade
@if(auth()->check())
    <p>Usuario: {{ auth()->user()->name }}</p>
    <p>Rol: {{ auth()->user()->role }}</p>
@endif

@if(auth()->user()->role === 'admin')
    <a href="/admin/panel">Ir a Panel Admin</a>
@endif
```

## Campos Disponibles del Usuario

```php
auth()->user()->id              // ID del usuario
auth()->user()->name            // Nombre completo
auth()->user()->email           // Correo electrónico
auth()->user()->role            // Rol (admin/user)
auth()->user()->active          // Si está activo (true/false)
auth()->user()->email_verified_at // si email fue verificado
auth()->user()->created_at      // Fecha de registro
auth()->user()->updated_at      // Fecha de última actualización
```

## Sistema de Roles Disponibles

Por defecto, se incluyen dos roles:
- **admin**: Acceso total a todas las funcionalidades
- **user**: Acceso limitado (solo ver/editar sus tareas)

### Agregar Nuevos Roles

1. Actualiza el campo en la migración o crea una nueva:
```php
// En la migración, cambiar:
$table->string('role')->default('user');
// Por:
$table->enum('role', ['admin', 'user', 'moderator', 'guest'])->default('user');
```

2. Usa en las rutas:
```php
Route::middleware('role:moderator')->group(function () {
    // Solo moderadores pueden acceder
});
```

## Crear un Usuario Admin por Consola

```bash
php artisan tinker

# Luego en el prompt de Tinker:
$user = new App\Models\User;
$user->name = 'Tu Nombre';
$user->email = 'tu@email.com';
$user->password = Hash::make('tucontraseña');
$user->role = 'admin';
$user->active = true;
$user->save();
```

## Próximas Mejoras Recomendadas

1. **Recuperación de Contraseña**
   - Implementar ruta de "olvidé mi contraseña"
   - Envío de email con enlace de reset

2. **Verificación de Email**
   - Requiere confirmación de email al registrarse
   - Reenvío de email de verificación

3. **Gestión de Usuarios (Admin)**
   - Panel admin para crear/editar/eliminar usuarios
   - Ver lista de usuarios activos/inactivos

4. **Audit Trail**
   - Registrar quién hizo qué y cuándo
   - Log de accesos y cambios

5. **Roles Más Complejos**
   - Sistema de permisos granulares (usar package como Spatie)
   - Permisos específicos para cada recurso

## Solucionar Problemas Comunes

### "Tabla no existe"
```bash
php artisan migrate
```

### "Usuario no encontrado"
Verifica que ejecutaste el seeder:
```bash
php artisan db:seed --class=UserSeeder
```

### "Contraseña no coincide"
Asegúrate de usar `Hash::make()` al crear usuarios:
```php
'password' => Hash::make('contraseña'),
```

### "No puedo acceder a mistareas"
- Verifica que estés logueado
- Copia la URL completa y prueba en incógnito
- Revisa los logs en `storage/logs/laravel.log`

## Archivos Importantes para Referencia

- [Laravel Authentication Docs](https://laravel.com/docs/authentication)
- [Middleware Documentation](https://laravel.com/docs/middleware)
- [Authorization & Policies](https://laravel.com/docs/authorization)

---

¡El sistema está listo para usar! Comienza por ejecutar las migraciones y seeders.
