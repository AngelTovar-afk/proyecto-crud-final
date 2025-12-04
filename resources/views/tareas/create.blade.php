@extends('layouts.app')

@section('title', 'Nueva Tarea')

@section('content')
<div class="max-w-2xl mx-auto">
  <h2 class="text-3xl font-bold mb-6">Nueva Tarea</h2>

  <form action="{{ route('tareas.store') }}" method="POST" class="bg-white rounded-lg shadow p-6">
    @csrf

    <div class="mb-4">
      <label class="block text-gray-700 font-bold mb-2">Título</label>
      <input type="text" name="titulo" value="{{ old('titulo') }}"
        class="w-full px-3 py-2 border rounded @error('titulo') border-red-500 @enderror" required>
      @error('titulo')
      <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div class="mb-4">
      <label class="block text-gray-700 font-bold mb-2">Descripción</label>
      <textarea name="descripcion" rows="4"
        class="w-full px-3 py-2 border rounded @error('descripcion') border-red-500 @enderror" required>{{ old('descripcion') }}</textarea>
      @error('descripcion')
      <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div class="mb-4">
      <label class="block text-gray-700 font-bold mb-2">Estado</label>
      <select name="estado" class="w-full px-3 py-2 border rounded">
        <option value="pendiente">Pendiente</option>
        <option value="en_progreso">En Progreso</option>
        <option value="completada">Completada</option>
      </select>
    </div>

    <div class="mb-6">
      <label class="block text-gray-700 font-bold mb-2">Fecha de Vencimiento</label>
      <input type="date" name="fecha_vencimiento" value="{{ old('fecha_vencimiento') }}"
        class="w-full px-3 py-2 border rounded">
    </div>

    <div class="flex justify-between">
      <a href="{{ route('tareas.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
        Cancelar
      </a>
      <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Guardar Tarea
      </button>
    </div>
  </form>
</div>
@endsection