@extends('layouts.app')

@section('title', 'Detalle de categoría')

@section('content')
    <div class="header-row">
        <h1>{{ $category->name }}</h1>
    </div>

    <div class="detail-item">
        <strong>ID:</strong> {{ $category->category_id }}
    </div>

    <div class="detail-item">
        <strong>Descripción:</strong> {{ $category->description ?? 'Sin descripción' }}
    </div>

    <div class="actions">
        <a href="{{ route('categories.edit', $category) }}" class="btn">Editar</a>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Volver</a>
    </div>
@endsection