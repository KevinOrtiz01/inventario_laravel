@extends('layouts.app')

@section('title', 'Detalle de producto')

@section('content')
    <div class="header-row">
        <h1>{{ $product->name }}</h1>
    </div>

    <div class="detail-item">
        <strong>ID:</strong> {{ $product->product_id }}
    </div>

    <div class="detail-item">
        <strong>Categoría:</strong> {{ $product->category->name ?? 'Sin categoría' }}
    </div>

    <div class="detail-item">
        <strong>Precio:</strong> {{ $product->price }}
    </div>

    <div class="detail-item">
        <strong>Stock:</strong> {{ $product->stock }}
    </div>

    <div class="detail-item">
        <strong>Descripción:</strong> {{ $product->description ?? 'Sin descripción' }}
    </div>

    <div class="actions">
        <a href="{{ route('products.edit', $product) }}" class="btn">Editar</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Volver</a>
    </div>
@endsection