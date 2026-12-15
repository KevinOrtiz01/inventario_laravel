@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="header-row">
        <h1>Productos</h1>
        <a href="{{ route('products.create') }}" class="btn">Nuevo producto</a>
    </div>

    <div class="table-wrap">
        <table id="t-all" class="data-table display nowrap" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->product_id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? 'Sin categoría' }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-secondary btn-sm">Ver</a>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm">Editar</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection