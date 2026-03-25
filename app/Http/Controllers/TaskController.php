<?php
 
namespace App\Http\Controllers;
 
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Mostrar listado de tareas
    public function index()
    {
        $tasks = Task::all(); // Obtener todas las tareas
        return view('tasks.index', compact('tasks'));
    }
 
    // Mostrar formulario para crear (solo admins)
    public function create()
    {
        $this->authorize('create');
        return view('tasks.create');
    }
 
    // Almacenar tarea nueva (solo admins)
    public function store(Request $request)
    {
        $this->authorize('create');
        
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
 
    // Mostrar formulario para editar tarea (solo admins)
    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        return view('tasks.edit', compact('task'));
    }
 
    // Actualizar tarea (solo admins)
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        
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
 
    // Eliminar tarea (solo admins)
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index');
    }

    /**
     * Verificar si el usuario tiene permiso
     */
    private function authorize($action, $task = null)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'No tienes permiso para ' . $action . ' tareas');
        }
    }
}
