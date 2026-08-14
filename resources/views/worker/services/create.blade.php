@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Créer un nouveau service</h2>
    <form method="POST" action="{{ route('services.store') }}">
        @csrf
        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="title" class="form-control">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Prix (MAD)</label>
            <input type="number" name="price" class="form-control">
        </div>
        <div class="mb-3">
            <label>Localisation</label>
            <input type="text" name="location" class="form-control">
        </div>
        <button class="btn btn-success">Enregistrer</button>
    </form>
</div>
@endsection
