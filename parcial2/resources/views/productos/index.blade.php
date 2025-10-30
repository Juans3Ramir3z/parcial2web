@extends('layouts.app')

@section('titulo', 'Lista de Productos')

@section('contenido')
<a href="{{ route('productos.create') }}" class="btn btn-primary mb-3">Nuevo Producto</a>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Categoría</th>
        <th>Acciones</th>
    </tr>
    @foreach ($productos as $producto)
    <tr>
        <td>{{ $producto->id }}</td>
        <td>{{ $producto->nombre }}</td>
        <td>${{ $producto->precio }}</td>
        <td>{{ $producto->categoria->nombre }}</td>
        <td>
            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-warning">Editar</a>
            <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
