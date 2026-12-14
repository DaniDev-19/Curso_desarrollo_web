@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
    <h2>Editar producto</h2>

    <form method="post" action="{{ route('products.update', $product) }}">
        @csrf
        @method('PUT')

        <p>
            <label for="nombre">Nombre</label><br>
            <input id="nombre" name="nombre" value="{{ old('nombre', $product->nombre) }}" required>
        </p>

        <p>
            <label for="precio">Precio</label><br>
            <input id="precio" type="number" name="precio" min="0" step="1" value="{{ old('precio', $product->precio) }}" required>
        </p>

        <p>
            <label for="categoria">Categoría</label><br>
            <input id="categoria" name="categoria" value="{{ old('categoria', $product->categoria) }}" required>
        </p>

        <p>
            <label for="status">Estado</label><br>
            <select id="status" name="status">
                <option value="1" @selected(old('status', (string) $product->status) === '1')>Activo</option>
                <option value="0" @selected(old('status', (string) $product->status) === '0')>Inactivo</option>
            </select>
        </p>

        <button type="submit">Actualizar</button>
    </form>
@endsection
