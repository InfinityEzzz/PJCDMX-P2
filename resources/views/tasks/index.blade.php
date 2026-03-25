@extends('layouts.app')
   
@section('content')
    
    <h1 class="tasks-title">Tareas Pendientes</h1>

    <div class="tasks-container">

        @if($tasks->isEmpty())
            <p class="no-tasks">No hay tareas pendientes.</p>
        @else
            <table class="table table-bordered tasks-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Completada</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                        <tr class="task-row">
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->description }}</td>
                            <td>{{ $task->completed ? 'Sí' : 'No' }}</td>
                            <td>
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning btn-editar">Editar</a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline-block;" id="delete-form-{{ $task->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger btn-borrar" data-task-id="{{ $task->id }}" data-task-title="{{ $task->title }}" onclick="confirmDelete(this)">Eliminar</button>
                                    </form>
                                @else
                                    <span class="badge bg-secondary">Solo lectura</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3 btn-crear">Crear nueva tarea</a>
        @endif

    </div>

    <!-- SWEET ALERT -->
    <script>
        function confirmDelete(button) {
            const taskId = button.getAttribute('data-task-id');
            const taskTitle = button.getAttribute('data-task-title');
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: `¿Eliminar la tarea "${taskTitle}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${taskId}`).submit();
                }
            });
        }
    </script>
@endsection

