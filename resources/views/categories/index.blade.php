@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
    <div class="header-row">
        <h1>Categorías</h1>
        <a href="{{ route('categories.create') }}" class="btn">Nueva categoría</a>
    </div>

    <div class="table-wrap">
        <table id="t-all" class="data-table display nowrap" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->category_id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description ?? 'Sin descripción' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-secondary btn-sm">Ver</a>
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm">Editar</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta categoría?')">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection