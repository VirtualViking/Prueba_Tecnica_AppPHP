@extends('layouts.app')

@section('titulo', 'Editar tarea')

@section('contenido')
    <h2 class="h4 mb-3">Editar tarea</h2>

    <form action="{{ route('tareas.update', $tarea->id) }}" method="POST" class="bg-white border rounded p-4">
        @method('PUT')
        @include('tareas._form')
    </form>
@endsection