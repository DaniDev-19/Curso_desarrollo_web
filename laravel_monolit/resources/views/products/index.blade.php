@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <h2>Productos</h2>
    <p><a href="{{ route('products.create') }}">Crear producto</a></p>

    @if ($products->isEmpty())
        <p>No hay productos todavía.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->nombre }}</td>
                        <td>{{ $product->precio }}</td>
                        <td>{{ $product->categoria }}</td>
                        <td>{{ $product->status ? 'Activo' : 'Inactivo' }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product) }}">Editar</a>
                            <form method="post" action="{{ route('products.destroy', $product) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
