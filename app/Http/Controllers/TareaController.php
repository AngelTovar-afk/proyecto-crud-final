<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

class TareaController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $tareas = Tarea::latest()->get();
    return view('tareas.index', compact('tareas'));
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    return view('tareas.create');
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $validated = $request->validate([
      'titulo' => 'required|max:255',
      'descripcion' => 'required',
      'estado' => 'required|in:pendiente,en_progreso,completada',
      'fecha_vencimiento' => 'nullable|date'
    ]);

    Tarea::create($validated);

    return redirect()->route('tareas.index')
      ->with('success', 'Tarea creada exitosamente');
  }

  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    $tarea = Tarea::findOrFail($id);
    return view('tareas.show', compact('tarea'));
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
    $tarea = Tarea::findOrFail($id);
    return view('tareas.edit', compact('tarea'));
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id)
  {
    $tarea = Tarea::findOrFail($id);
    $validated = $request->validate([
      'titulo' => 'required|max:255',
      'descripcion' => 'required',
      'estado' => 'required|in:pendiente,en_progreso,completada',
      'fecha_vencimiento' => 'nullable|date'
    ]);

    $tarea->update($validated);

    return redirect()->route('tareas.index')
      ->with('success', 'Tarea actualizada exitosamente');
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    $tarea = Tarea::findOrFail($id);
    $tarea->delete();

    return redirect()->route('tareas.index')
      ->with('success', 'Tarea eliminada exitosamente');
  }
}
