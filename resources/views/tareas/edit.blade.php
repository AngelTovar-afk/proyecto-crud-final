@extends('layouts.app')

@section('title', 'Editar Tarea')

@section('content')
<div class="max-w-2xl mx-auto">
  <h2 class="text-3xl font-bold mb-6">Editar Tarea</h2>

  <form action="{{ route('tareas.update', $tarea) }}" method="POST" class="bg-white rounded-lg shadow p-6">
    @csrf
    @method('PUT')

    <div class="mb-4">
      <label class="block text-gray-700 font-bold mb-2">Título</label>
      <input type="text" name="titulo" value="{{ old('titulo', $tarea->titulo) }}"
        class="w-full px-3 py-2 border rounded @error('titulo') border-red-500 @enderror" required>
      @error('titulo')
      <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div class="mb-4">
      <label class="block text-gray-700 font-bold mb-2">Descripción</label>
      <textarea name="descripcion" rows="4"
        class="w-full px-3 py-2 border rounded @error('descripcion') border-red-500 @enderror" required>{{ old('descripcion', $tarea->descripcion) }}</textarea>
      @error('descripcion')
      <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div class="mb-4">
      <label class="block text-gray-700 font-bold mb-2">Estado</label>
      <select name="estado" class="w-full px-3 py-2 border rounded">
        <option value="pendiente" {{ old('estado', $tarea->estado) == 'pendiente' ? 'selected' : '' }}>
          Pendiente
        </option>
        <option value="en_progreso" {{ old('estado', $tarea->estado) == 'en_progreso' ? 'selected' : '' }}>
          En Progreso
        </option>
        <option value="completada" {{ old('estado', $tarea->estado) == 'completada' ? 'selected' : '' }}>
          Completada
        </option>
      </select>
    </div>

    <div class="mb-6">
      <label class="block text-gray-700 font-bold mb-2">Fecha de Vencimiento</label>
      <input type="date" name="fecha_vencimiento"
        value="{{ old('fecha_vencimiento', $tarea->fecha_vencimiento?->format('Y-m-d')) }}"
        class="w-full px-3 py-2 border rounded">
    </div>

    <div class="flex justify-between">
      <a href="{{ route('tareas.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
        Cancelar
      </a>
      <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Actualizar Tarea
      </button>
    </div>
  </form>
</div>
@endsection