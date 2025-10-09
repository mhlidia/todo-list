@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nueva Tarea</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Categoría</label>
            <select name="category_id" class="form-control" required>
                <option value="">Seleccione...</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Etiquetas</label><br>
            @foreach($tags as $tag)
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"> {{ $tag->name }} <br>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="is_done" class="form-control">
                <option value="0">Pendiente</option>
                <option value="1">Completada</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection
