<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== ASIGNANDO ROL A USUARIO INVITADO ===\n\n";

$guestUser = User::where('email', 'invitado@gmail.com')->first();

if ($guestUser) {
    $guestUser->assignRole('user');
    echo "✅ Rol 'user' asignado a: {$guestUser->name}\n";
    echo "📝 Permisos otorgados:\n";
    echo "   ✓ Ver tareas\n";
    echo "   ✓ Crear tareas\n";
    echo "   ✓ Editar tareas\n";
    echo "   ✓ Completar tareas\n";
} else {
    echo "❌ Usuario invitado no encontrado\n";
}
