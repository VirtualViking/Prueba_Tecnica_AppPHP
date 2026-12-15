{{-- Campos compartidos por create y edit. En create no existe $tarea, por eso se usa ?? --}}
@csrf

<div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" id="titulo" name="titulo"
           class="form-control @error('titulo') is-invalid @enderror"
           value="{{ old('titulo', $tarea->titulo ?? '') }}">
    @error('titulo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción (opcional)</label>
    <textarea id="descripcion" name="descripcion" rows="4"
              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $tarea->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="prioridad" class="form-label">Prioridad</label>
    <select id="prioridad" name="prioridad" class="form-select @error('prioridad') is-invalid @enderror">
        @foreach (['baja', 'media', 'alta'] as $opcion)
            <option value="{{ $opcion }}" @selected(old('prioridad', $tarea->prioridad ?? 'media') === $opcion)>{{ $opcion }}</option>
        @endforeach
    </select>
    @error('prioridad')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="fecha_limite" class="form-label">Fecha límite (opcional)</label>
    <input type="date" id="fecha_limite" name="fecha_limite"
           class="form-control @error('fecha_limite') is-invalid @enderror"
           value="{{ old('fecha_limite', ($tarea->fecha_limite ?? null)?->format('Y-m-d')) }}">
    @error('fecha_limite')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Guardar</button>
<a href="{{ route('tareas.index') }}" class="btn btn-outline-secondary">Cancelar</a>