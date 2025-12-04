@extends('layouts.app')

@section('title', 'Detalles de la Tarea')

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold">Detalles de la Tarea</h2>
    <a href="{{ route('tareas.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
      Volver a la Lista
    </a>
  </div>

  <div class="bg-white rounded-lg shadow p-6">
    <!-- Título -->
    <div class="mb-6">
      <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Título</h3>
      <p class="text-xl font-bold text-gray-800">{{ $tarea->titulo }}</p>
    </div>

    <!-- Descripción -->
    <div class="mb-6">
      <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Descripción</h3>
      <p class="text-gray-700 whitespace-pre-line">{{ $tarea->descripcion }}</p>
    </div>

    <!-- Estado -->
    <div class="mb-6">
      <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Estado</h3>
      <span class="px-3 py-1 rounded text-sm font-medium
                @if($tarea->estado == 'completada') bg-green-100 text-green-800
                @elseif($tarea->estado == 'en_progreso') bg-yellow-100 text-yellow-800
                @else bg-gray-100 text-gray-800 @endif">
        {{ ucfirst(str_replace('_', ' ', $tarea->estado)) }}
      </span>
    </div>

    <!-- Fecha de Vencimiento -->
    <div class="mb-6">
      <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Fecha de Vencimiento</h3>
      <p class="text-gray-700">
        @if($tarea->fecha_vencimiento)
        {{ $tarea->fecha_vencimiento->format('d/m/Y') }}

        <!-- Indicador de si está vencida -->
        @if($tarea->fecha_vencimiento->isPast() && $tarea->estado != 'completada')
        <span class="ml-2 px-2 py-1 bg-red-100 text-red-800 text-xs rounded">
          ⚠️ Vencida
        </span>
        @elseif($tarea->fecha_vencimiento->isToday())
        <span class="ml-2 px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded">
          📅 Vence Hoy
        </span>
        @endif
        @else
        <span class="text-gray-400 italic">Sin fecha establecida</span>
        @endif
      </p>
    </div>

    <!-- Fechas de creación y actualización -->
    <div class="border-t pt-4 mt-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
        <div>
          <span class="font-semibold">Creada:</span>
          {{ $tarea->created_at->format('d/m/Y H:i') }}
        </div>
        <div>
          <span class="font-semibold">Última actualización:</span>
          {{ $tarea->updated_at->format('d/m/Y H:i') }}
        </div>
      </div>
    </div>

    <!-- Botones de acción -->
    <div class="flex gap-3 mt-8">
      <a href="{{ route('tareas.edit', $tarea) }}"
        class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white text-center px-4 py-2 rounded font-medium">
        ✏️ Editar Tarea
      </a>

      <form action="{{ route('tareas.destroy', $tarea) }}" method="POST" class="flex-1">
        @csrf
        @method('DELETE')
        <button type="submit"
          onclick="return confirm('¿Estás seguro de que deseas eliminar esta tarea? Esta acción no se puede deshacer.')"
          class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded font-medium">
          🗑️ Eliminar Tarea
        </button>
      </form>
    </div>
  </div>
</div>
@endsection