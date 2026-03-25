<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    @if(auth()->check())
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="/tasks">Gestor de Tareas</a>
                <div class="ms-auto user-info">
                    <div class="user-name">
                        {{ auth()->user()->name }}
                        <span class="user-role">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                    <form method="POST" action="/logout" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Cerrar Sesión</button>
                    </form>
                </div>
            </div>
        </nav>
    @endif
    
    <div class="container mt-4">
        @if(session('success'))
            <div id="success-alert" data-message="{{ session('success') }}"></div>
            <script>
                const alertDiv = document.getElementById('success-alert');
                const message = alertDiv.getAttribute('data-message');
                Swal.fire({
                    title: '¡Éxito!',
                    text: message,
                    icon: 'success',
                    confirmButtonText: 'Ok'
                });
                alertDiv.remove(); // Limpiar el div temporal
            </script>
        @endif
 
        @yield('content', '<p>Esta es la página de bienvenida. <a href="' . route('tasks.index') . '">Ver tareas</a></p>')
    </div>
    @vite(['resources/js/app.js'])
</body>
</html>