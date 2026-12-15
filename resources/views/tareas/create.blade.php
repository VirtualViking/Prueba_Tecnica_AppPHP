@extends('layouts.app')

@section('titulo', 'Nueva tarea')

@section('contenido')
    <h2 class="h4 mb-3">Nueva tarea</h2>

    <form action="{{ route('tareas.store') }}" method="POST" class="bg-white border rounded p-4">
        @include('tareas._form')
    </form>
@endsection