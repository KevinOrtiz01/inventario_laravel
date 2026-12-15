@extends('layouts.app')

@section('title', 'Nueva categoría')

@section('content')
    <div class="header-row">
        <h1>Nueva categoría</h1>
    </div>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn">Guardar</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </form>
@endsection