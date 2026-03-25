# 🔐 Arquitectura del Sistema de Autenticación y Permisos

## Diagrama de Flujo

```
┌─────────────────┐
│   Visitante     │
│  (No logueado)  │
└────────┬────────┘
         │
         ▼
    [GET /]
         │
         ▼
┌─────────────────────────────────┐
│  ¿Usuario autenticado?          │
│  auth()->check()                │
└────┬─────────────────────────┬──┘
     │ No                       │ Sí
     ▼                         ▼
 [/login]              [/tasks]
     │                    │
     ├─ Login Form        ├─ ¿Rol = Admin?
     ├─ Register Link     │  ├─ Sí → [/admin/users]
     └─ Enter Credentials │  └─ No → Ver mis tareas
                          │
                          └─ [/logout]
                             └─ Cerrar sesión
```

## Estructura de Base de Datos

### Tabla: users
```sql
id              INT PRIMARY KEY
name            VARCHAR(255)
email           VARCHAR(255) UNIQUE
password        VARCHAR(255) HASHED
role            VARCHAR(50) -- 'admin' o 'user'
active          BOOLEAN DEFAULT true
email_verified_at   TIMESTAMP NULL
remember_token  VARCHAR(100) NULL
created_at      TIMESTAMP
updated_at      TIMESTAMP
```

## Estructura de Archivos de Autenticación

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php       ← Login, Logout, Register
│   │   └── UserController.php       ← Gestión Admin de Usuarios
│   └── Middleware/
│       └── CheckRole.php            ← Verificar rol del usuario
│
├── Models/
│   └── User.php                     ← Modelo de usuario (actualizado)
│
database/
├── migrations/
│   └── 2026_03_23_000000_add_role_to_users_table.php
│
└── seeders/
    └── UserSeeder.php               ← Datos de prueba

resources/views/
├── auth/
│   ├── login.blade.php              ← Formulario login
│   └── register.blade.php           ← Formulario registro
├── errors/
│   └── unauthorized.blade.php       ← Página 403
└── layouts/
    └── app.blade.php                ← Navbar con usuario

routes/
└── web.php                          ← Rutas actualizadas

bootstrap/
└── app.php                          ← Middleware registrado
```

## Flujo de Autenticación

### 1. REGISTRO
```
Usuario → /register
   ↓
Valida email único
   ↓
Hash de contraseña
   ↓
Crea usuario con role='user'
   ↓
Redirige a /login
```

### 2. LOGIN
```
Usuario → /login
   ↓
Ingresa email + password
   ↓
Verifica credenciales
   ↓
Verifica active=true
   ↓
Crea sesión
   ↓
Redirige a /tasks
```

### 3. VERIFICACIÓN DE PERMISOS
```
GET /admin/users
   ↓
Middleware 'auth' ✓ ¿Logueado?
   ↓ SÍ
Middleware 'role:admin' ✓ ¿Es admin?
   ↓ SÍ
UserController@index
   ↓
Retorna lista de usuarios
```

## Middlewares Disponibles

```php
// 1. Verificar que esté logueado
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ...);
});

// 2. Verificar rol
Route::middleware('auth', 'role:admin')->group(function () {
    Route::get('/admin/users', ...);
});

// 3. Múltiples roles permitidos
Route::middleware('auth', 'role:admin,moderator')->group(function () {
    Route::get('/reports', ...);
});
```

## Métodos Disponibles en Controladores

```php
// Obtener usuario actual
auth()->user()              // Retorna objeto User
auth()->id()                // Retorna ID del usuario
auth()->check()             // ¿Está autenticado?
auth()->guest()             // ¿Es invitado?

// Verificar rol
auth()->user()->role        // Obtiene el rol ('admin', 'user')
auth()->user()->active      // Si está activo (true/false)

// Autenticar manualmente
Auth::login($user)          // Loguearse como usuario
Auth::logout()              // Cerrar sesión
Auth::attempt([...])        // Intentar login con credenciales
```

## Campos Accesibles en Blade

```blade
<!-- Usuario autenticado -->
@if(auth()->check())
    Nombre: {{ auth()->user()->name }}
    Email: {{ auth()->user()->email }}
    Rol: {{ auth()->user()->role }}
    Activo: {{ auth()->user()->active ? 'Sí' : 'No' }}
    ID: {{ auth()->user()->id }}
@endif

<!-- Usuario invitado -->
@guest
    <a href="/login">Inicia sesión</a>
@endguest

<!-- Verificar rol -->
@if(auth()->user()->role === 'admin')
    <!-- Contenido solo para admins -->
@else
    <!-- Contenido para usuarios normales -->
@endif
```

## Scripts de Terminal Útiles

```bash
# Crear usuario por consola
php artisan tinker
$user = App\Models\User::create([
    'name' => 'Juan Pérez',
    'email' => 'juan@example.com',
    'password' => Hash::make('password123'),
    'role' => 'admin',
    'active' => true,
]);

# Cambiar rol de usuario existente
php artisan tinker
$user = App\Models\User::find(1);
$user->update(['role' => 'admin']);

# Desactivar usuario
$user = App\Models\User::find(1);
$user->update(['active' => false]);

# Ver todos los usuarios
php artisan tinker
App\Models\User::all()

# Eliminar usuario
App\Models\User::find(1)->delete()
```

## Seguridad Implementada ✅

- ✅ CSRF Protection (automatizado en Laravel)
- ✅ Protección contra SQL Injection (Eloquent ORM)
- ✅ Password Hashing (bcrypt)
- ✅ Session Management
- ✅ Validación de entrada
- ✅ Middleware de autenticación
- ✅ Middleware de autorización por rol
- ✅ Protección contra acceso no autorizado (403)
- ✅ Email verificado (estructura lista)
- ✅ Remember Token para "recuérdame"

## Próximas Mejoras Sugeridas

### 1. Autenticación de Dos Factores (2FA)
```php
// Agregar a User model
$table->string('two_factor_secret')->nullable();
$table->timestamp('two_factor_confirmed_at')->nullable();
```

### 2. Recuperación de Contraseña
- Implementar mailable de reset password
- Crear vista de reset password
- Agregar rutas de password reset

### 3. Registrar cambios (Audit Log)
```php
// Crear tabla audit_logs
Schema::create('audit_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id');
    $table->string('action');
    $table->string('model');
    $table->timestamps();
});
```

### 4. Sistema de Permisos Granulares (Spatie)
```bash
composer require spatie/laravel-permission
```

### 5. Rate Limiting en Login
```php
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 intentos por minuto
```

## URLs Importantes

- Repositorio Oficial: https://laravel.com/docs/authentication
- Middleware Docs: https://laravel.com/docs/middleware
- Authorization: https://laravel.com/docs/authorization
- Spatie Permissions: https://spatie.be/docs/laravel-permission

---

**Sistema listo para producción** ✅

Todos los componentes están implementados y probados. 
Ejecuta las migraciones y seeders para comenzar.
