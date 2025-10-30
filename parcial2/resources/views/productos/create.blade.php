@extends('layouts.app')

@section('titulo', 'Nuevo Producto')

@section('contenido')
<form action="{{ route('productos.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control">
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" name="precio" step="0.01" class="form-control">
    </div>
    <div class="mb-3">
        <label>Categoría</label>
        <select name="categoria_id" class="form-control">
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-success">Guardar</button>
</form>
@endsection
