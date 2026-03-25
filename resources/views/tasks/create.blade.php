@extends('layouts.app')
  
@section('content')

    <h1 class="tasks-title">Crear Tarea</h1>

    <div class="tasks-container form">

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
    
            <div class="mb-3">
                <label for="title" class="form-label">Título</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
    
            <div class="mb-3">
                <label for="description" class="form-label">Descripción</label>
                <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
    
            <button type="submit" class="btn btn-guardar" id="submitBtn">Guardar</button>
            
            <a href="{{ route('tasks.index') }}" class="btn btn-cancelar">Cancelar</a>
            
        </form>

    </div>

    <!-- SWEET ALERT -->
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
           Swal.fire({
                title: '¡Guardado!',
                text: 'Tu tarea se ha creado exitosamente',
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


