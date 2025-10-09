@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Tareas</h1>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Nueva Tarea</a>
    <br><br>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Título</th>
            <th>Categoría</th>
            <th>Etiquetas</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ $task->category->name ?? 'Sin categoría' }}</td>
            <td>
                @foreach($task->tags as $tag)
                    <span class="badge bg-info">{{ $tag->name }}</span>
                @endforeach
            </td>
            <td>{{ $task->is_done ? '✅ Completada' : '⏳ Pendiente' }}</td>
            <td>
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
