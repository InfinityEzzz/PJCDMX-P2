<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== PRUEBA DE CARGA DE CLASES ===\n\n";

try {
    // Probar modelo User
    $user = new App\Models\User();
    echo "✅ Modelo User cargado correctamente\n";

    // Probar modelo Task
    $task = new App\Models\Task();
    echo "✅ Modelo Task cargado correctamente\n";

    // Probar controladores
    $userController = new App\Http\Controllers\UserController();
    echo "✅ UserController cargado correctamente\n";

    $taskController = new App\Http\Controllers\TaskController();
    echo "✅ TaskController cargado correctamente\n";

    // Probar middleware
    $roleMiddleware = new App\Http\Middleware\RoleMiddleware();
    echo "✅ RoleMiddleware cargado correctamente\n";

    $permissionMiddleware = new App\Http\Middleware\PermissionMiddleware();
    echo "✅ PermissionMiddleware cargado correctamente\n";

    echo "\n🎉 Todas las clases se cargaron sin errores!\n";

} catch (Exception $e) {
    echo "❌ Error al cargar clases: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . " Línea: " . $e->getLine() . "\n";
}