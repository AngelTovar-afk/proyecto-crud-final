@extends('layouts.app')

@section('title', 'Lista de Tareas')

@section('content')
<div class="flex justify-between items-center mb-6">
  <h2 class="text-3xl font-bold">Mis Tareas</h2>
  <a href="{{ route('tareas.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
    Nueva Tarea
  </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
  <table class="min-w-full">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Título</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Vencimiento</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
      @forelse($tareas as $tarea)
      <tr>
        <td class="px-6 py-4">{{ $tarea->titulo }}</td>
        <td class="px-6 py-4">
          <span class="px-2 py-1 text-xs rounded 
                        @if($tarea->estado == 'completada') bg-green-100 text-green-800
                        @elseif($tarea->estado == 'en_progreso') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800 @endif">
            {{ ucfirst(str_replace('_', ' ', $tarea->estado)) }}
          </span>
        </td>
        <td class="px-6 py-4">{{ $tarea->fecha_vencimiento?->format('d/m/Y') ?? 'Sin fecha' }}</td>
        <td class="px-6 py-4 space-x-2">
          <a href="{{ route('tareas.show', $tarea) }}" class="text-blue-600 hover:underline">Ver</a>
          <a href="{{ route('tareas.edit', $tarea) }}" class="text-yellow-600 hover:underline">Editar</a>
          <form action="{{ route('tareas.destroy', $tarea) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('¿Eliminar esta tarea?')">
              Eliminar
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No hay tareas registradas</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection