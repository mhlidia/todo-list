@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Etiquetas</h1>
    <a href="{{ route('tags.create') }}" class="btn btn-primary">Nueva Etiqueta</a>
    <br><br>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
        @foreach($tags as $tag)
        <tr>
            <td>{{ $tag->name }}</td>
            <td>
                <a href="{{ route('tags.edit', $tag) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('tags.destroy', $tag) }}" method="POST" style="display:inline-block">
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
