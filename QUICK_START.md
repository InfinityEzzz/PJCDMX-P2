# AUTENTICACIÓN Y PERMISOS - PRÓXIMOS PASOS

## ✅ Qué se implementó

✓ Sistema completo de login/logout  
✓ Registro de nuevos usuarios  
✓ Roles y permisos (admin, user)  
✓ Middleware de autorización  
✓ Vistas responsivas para login y registro  
✓ Navbar con información del usuario autenticado  
✓ Rutas protegidas por autenticación  

## 🚀 Comenzar en 3 simples pasos

### 1️⃣ Ejecutar Migraciones
```bash
php artisan migrate
```

### 2️⃣ Cargar Datos de Prueba (opcional)
```bash
php artisan db:seed --class=UserSeeder
```

**Usuarios de prueba creados:**
- Email: `admin@example.com` | Contraseña: `password123` | Rol: Admin
- Email: `user@example.com` | Contraseña: `password123` | Rol: Usuario

### 3️⃣ Acceder a la Aplicación
```
http://localhost:8000/login
```

---

## 📋 Tabla Rápida de Rutas

| URL | Método | Función |
|-----|--------|---------|
| `/` | GET | Redirige a login o tasks |
| `/login` | GET | Formulario de login |
| `/login` | POST | Procesar login |
| `/register` | GET | Formulario de registro |
| `/register` | POST | Procesar registro |
| `/logout` | POST | Cerrar sesión |
| `/tasks` | GET | Lista de tareas (protegida) |
| `/tasks/create` | GET | Crear tarea (protegida) |

---

## 🔐 Verificar Rol en Blade o Controlador

### En Blade:
```blade
@if(auth()->user()->role === 'admin')
    <!-- Solo para admins -->
@endif

<p>{{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
```

### En Controlador:
```php
if (auth()->user()->role !== 'admin') {
    abort(403, 'No tienes permiso');
}
```

---

## 📂 Archivos Clave Creados

- `app/Http/Controllers/AuthController.php` - Lógica de autenticación
- `app/Http/Middleware/CheckRole.php` - Verificar roles
- `resources/views/auth/login.blade.php` - Formulario login
- `resources/views/auth/register.blade.php` - Formulario registro
- `database/migrations/...add_role_to_users_table.php` - Migración
- `database/seeders/UserSeeder.php` - Datos de prueba

---

## 💡 Ejemplo: Proteger Ruta para Solo Admins

```php
// routes/web.php
Route::middleware('auth', 'role:admin')->group(function () {
    Route::get('/admin/users', [UserController::class, 'index']);
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy']);
});
```

---

## ❓ Problemas Comunes

**Q: "Tabla 'users' no existe"**  
A: Ejecuta `php artisan migrate`

**Q: "No puedo acceder a las tareas"**  
A: Asegúrate de estar logueado. Si fuera problema de CORS, revisa `bootstrap/app.php`

**Q: "Quiero agregar más roles"**  
A: Edita el seeder o crea usuarios manualmente en `php artisan tinker`

---

## 📚 Documentación Completa

Ver: `SETUP_AUTENTICACION.md` para guía detallada con ejemplos avanzados.

---

¡Listo para usar! 🎉
