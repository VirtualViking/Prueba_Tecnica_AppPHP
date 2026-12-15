@extends('layouts.app')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Listado de tareas</h2>
        <a href="{{ route('tareas.create') }}" class="btn btn-primary">Nueva tarea</a>
    </div>

    <div class="table-responsive bg-white border rounded">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="min-width: 200px">Título</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Fecha límite</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tareas as $tarea)
                    <tr>
                        {{-- Las tareas completadas se muestran tachadas y en gris --}}
                        <td @class(['text-break', 'text-decoration-line-through text-secondary' => $tarea->completada])>
                            {{ $tarea->titulo }}
                        </td>
                        <td>
                            <span @class([
                                'badge',
                                'text-bg-danger' => $tarea->prioridad === 'alta',
                                'text-bg-warning' => $tarea->prioridad === 'media',
                                'text-bg-success' => $tarea->prioridad === 'baja',
                            ])>{{ $tarea->prioridad }}</span>
                        </td>
                        <td>{{ $tarea->completada ? '✓' : 'Pendiente' }}</td>
                        <td>{{ $tarea->fecha_limite?->format('d/m/Y') ?? 'Sin fecha' }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('tareas.toggle', $tarea->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        {{ $tarea->completada ? 'Desmarcar' : 'Marcar' }}
                                    </button>
                                </form>

                                <a href="{{ route('tareas.edit', $tarea->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>

                                <form action="{{ route('tareas.destroy', $tarea->id) }}" method="POST"
                                      onsubmit="return confirm('¿Seguro que quieres eliminar esta tarea?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">No hay tareas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection