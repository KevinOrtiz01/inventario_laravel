@extends('layouts.app')

@section('title', 'Editar categoría')

@section('content')
    <div class="header-row">
        <h1>Editar categoría</h1>
    </div>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn">Actualizar</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </form>
@endsection