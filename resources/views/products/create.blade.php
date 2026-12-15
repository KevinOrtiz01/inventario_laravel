@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
    <div class="header-row">
        <h1>Nuevo producto</h1>
    </div>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="category_id">Categoría</label>
            <select id="category_id" name="category_id" required>
                <option value="">Seleccione...</option>
                @foreach($categories as $category)
                    <option value="{{ $category->category_id }}" {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="price">Precio</label>
            <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price') }}" required>
        </div>

        <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" min="0" id="stock" name="stock" value="{{ old('stock') }}" required>
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn">Guardar</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </form>
@endsection