@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier le service</h2>
    <form method="POST" action="{{ route('services.update', $service->id) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="title" class="form-control" value="{{ $service->title }}">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $service->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Prix</label>
            <input type="number" name="price" class="form-control" value="{{ $service->price }}">
        </div>
        <div class="mb-3">
            <label>Localisation</label>
            <input type="text" name="location" class="form-control" value="{{ $service->location }}">
        </div>
        <button class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
