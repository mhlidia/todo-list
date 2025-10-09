@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">📊 Resumen del Gestor de Tareas</h1>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center shadow p-3 mb-4">
                <div class="card-body">
                    <h2>{{ $totalTareas }}</h2>
                    <p>Tareas creadas</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow p-3 mb-4">
                <div class="card-body">
                    <h2>{{ $totalCategorias }}</h2>
                    <p>Categorías</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow p-3 mb-4">
                <div class="card-body">
                    <h2>{{ $totalEtiquetas }}</h2>
                    <p>Etiquetas</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
