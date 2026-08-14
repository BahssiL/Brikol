@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center fw-bold text-primary">Tableau de bord de l'ouvrier</h2>

    <div class="text-center mb-5">
        <a href="{{ route('services.create') }}" class="btn btn-success btn-lg shadow-sm">
            <i class="bi bi-plus-circle me-2"></i> Ajouter un service
        </a>
    </div>

    @if($services->isEmpty())
        <div class="alert alert-info text-center fs-5">
            Vous n'avez encore publié aucun service.
        </div>
    @endif

    <div class="row g-4">
        @foreach($services as $service)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-dark fw-bold">{{ $service->title }}</h5>
                    <p class="card-text text-muted flex-grow-1">{{ Str::limit($service->description, 100) }}</p>

                    <div class="mt-3">
                        <span class="badge bg-success fs-6">{{ number_format($service->price, 2) }} MAD</span>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('services.edit', $service->id) }}" class="btn btn-outline-primary btn-sm w-100 me-2">
                            <i class="bi bi-pencil-square me-1"></i> Modifier
                        </a>
                        <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="w-100" onsubmit="return confirm('Voulez-vous vraiment supprimer ce service ?');">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-trash me-1"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
