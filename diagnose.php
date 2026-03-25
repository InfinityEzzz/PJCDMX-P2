<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

echo "=== DIAGNÓSTICO DE USUARIOS Y PERMISOS ===\n\n";

echo "📋 USUARIOS EXISTENTES:\n";
$users = User::with('roles')->get();
foreach ($users as $user) {
    $roles = $user->roles->pluck('name')->join(', ') ?: 'SIN ROL';
    $permissions = $user->getAllPermissions()->pluck('name');
    echo "\n👤 {$user->name} ({$user->email})\n";
    echo "   Roles: {$roles}\n";
    echo "   Permisos: " . ($permissions->isEmpty() ? 'NINGUNO' : $permissions->join(', ')) . "\n";
    echo "   Activo: " . ($user->active ? 'SÍ ✅' : 'NO ❌') . "\n";
}

echo "\n\n📊 ROLES DISPONIBLES:\n";
$roles = Role::with('permissions')->get();
foreach ($roles as $role) {
    $perms = $role->permissions->pluck('name');
    echo "\n🔐 {$role->name}\n";
    echo "   Permisos: " . ($perms->isEmpty() ? 'NINGUNO' : $perms->join(', ')) . "\n";
}
