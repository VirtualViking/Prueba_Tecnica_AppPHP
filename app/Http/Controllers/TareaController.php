<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TareaController extends Controller
{
    /**
     * Lista todas las tareas, de la más reciente a la más antigua.
     */
    public function index(): View
    {
        $tareas = Tarea::orderBy('created_at', 'desc')->get();

        return view('tareas.index', compact('tareas'));
    }

    /**
     * Muestra el formulario de creación.
     */
    public function create(): View
    {
        return view('tareas.create');
    }

    /**
     * Valida y guarda una tarea nueva.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarTarea($request);

        Tarea::create($datos);

        return redirect()->route('tareas.index')
            ->with('success', 'Tarea creada correctamente.');
    }

    /**
     * Muestra el formulario de edición con los datos cargados.
     */
    public function edit(string $id): View
    {
        $tarea = Tarea::findOrFail($id);

        return view('tareas.edit', compact('tarea'));
    }

    /**
     * Valida y actualiza una tarea existente.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $tarea = Tarea::findOrFail($id);
        $datos = $this->validarTarea($request);

        $tarea->update($datos);

        return redirect()->route('tareas.index')
            ->with('success', 'Tarea actualizada correctamente.');
    }

    /**
     * Elimina una tarea.
     */
    public function destroy(string $id): RedirectResponse
    {
        Tarea::findOrFail($id)->delete();

        return redirect()->route('tareas.index')
            ->with('success', 'Tarea eliminada.');
    }

    /**
     * Cambia el campo completada al valor opuesto.
     */
    public function toggle(string $id): RedirectResponse
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->completada = ! $tarea->completada;
        $tarea->save();

        return redirect()->route('tareas.index');
    }

    /**
     * Reglas y mensajes compartidos por store y update.
     */
    private function validarTarea(Request $request): array
    {
        return $request->validate([
            'titulo' => 'required|string|min:3|max:100',
            'descripcion' => 'nullable|string|max:500',
            'prioridad' => 'required|in:baja,media,alta',
            'fecha_limite' => 'nullable|date|after_or_equal:today',
        ], [
            'titulo' => 'El título es obligatorio y debe tener entre 3 y 100 caracteres.',
            'descripcion' => 'La descripción no puede superar los 500 caracteres.',
            'prioridad' => 'La prioridad debe ser baja, media o alta.',
            'fecha_limite' => 'La fecha límite debe ser hoy o una fecha futura.',
        ]);
    }
}
