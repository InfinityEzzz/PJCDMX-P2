@extends('layouts.app')

@section('content')

<h1 class="tasks-title">Editar Tarea</h1>

    <div class="tasks-container form">

        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
    
            <div class="mb-3">
                <label for="title" class="form-label">Título</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $task->title) }}" required>
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
    
            <div class="mb-3">
                <label for="description" class="form-label">Descripción</label>
                <textarea name="description" id="description" class="form-control">{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
    
            <div class="form-check mb-3">
                <input type="checkbox" name="completed" id="completed" class="form-check-input" value="1" {{ $task->completed ? 'checked' : '' }}>
                <label for="completed" class="form-check-label">Completada</label>
            </div>
    
            <button type="submit" class="btn btn-actualizar">Actualizar</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-cancelar">Cancelar</a>
        </form>

    </div>
    

    <!-- SWEET ALERT -->
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: '¡Guardado!',
                text: 'Tu tarea será actualizada',
                icon: 'success',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            this.submit();
        });
    </script>

@endsection