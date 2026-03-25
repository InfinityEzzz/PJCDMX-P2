<?php
 
namespace App\Http\Controllers;
 
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:ver tareas')->only(['index']);
    }
    // Mostrar listado de tareas
    public function index()
    {
        $tasks = Task::all(); // Obtener todas las tareas
        return view('tasks.index', compact('tasks'));
    }
 
    // Mostrar formulario para crear (requiere permiso)
    public function create()
    {
        if (!Auth::user()->can('crear tareas')) {
            abort(403, 'No tienes el permiso requerido para crear tareas');
        }
        return view('tasks.create');
    }
 
    // Almacenar tarea nueva (requiere permiso)
    public function store(Request $request)
    {
        if (!Auth::user()->can('crear tareas')) {
            abort(403, 'No tienes el permiso requerido para crear tareas');
        }
        
        // Validar datos
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
        ]);
 
        // Crear tarea
        Task::create($request->all());
 
        // Redirigir a listado con mensaje
        return redirect()->route('tasks.index');
    }
 
    // Mostrar formulario para editar tarea (requiere permiso)
    public function edit(Task $task)
    {
        if (!Auth::user()->can('editar tareas')) {
            abort(403, 'No tienes el permiso requerido para editar tareas');
        }
        return view('tasks.edit', compact('task'));
    }
 
    // Actualizar tarea (requiere permiso)
    public function update(Request $request, Task $task)
    {
        if (!Auth::user()->can('editar tareas')) {
            abort(403, 'No tienes el permiso requerido para editar tareas');
        }
        
        // Validar datos
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'completed' => 'boolean',
        ]);
 
        // Actualizar
        $task->update($request->all());
 
        return redirect()->route('tasks.index')->with('success', 'Tarea actualizada exitosamente');
    }
 
    // Eliminar tarea (requiere permiso)
    public function destroy(Task $task)
    {
        if (!Auth::user()->can('eliminar tareas')) {
            abort(403, 'No tienes el permiso requerido para eliminar tareas');
        }
        $task->delete();
        return redirect()->route('tasks.index');
    }
}
