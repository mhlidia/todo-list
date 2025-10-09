@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Tarea</h1>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="description" class="form-control">{{ $task->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Categoría</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected':'' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Etiquetas</label><br>
            @foreach($tags as $tag)
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                    {{ $task->tags->contains($tag->id) ? 'checked' : '' }}>
                {{ $tag->name }} <br>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="is_done" class="form-control">
                <option value="0" {{ !$task->is_done ? 'selected':'' }}>Pendiente</option>
                <option value="1" {{ $task->is_done ? 'selected':'' }}>Completada</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
    </form>
</div>
@endsection
