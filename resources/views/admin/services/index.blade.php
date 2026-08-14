@extends('layouts.app')

@section('content')
<style>
    .card-service {
        border-left: 5px solid #0d6efd;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
    }

    .card-service:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .status-badge {
        font-size: 0.9rem;
        padding: 5px 10px;
        border-radius: 20px;
    }

    .status-approved {
        background-color: #d1e7dd;
        color: #0f5132;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #664d03;
    }

    .service-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
</style>

<div class="container py-4">
    <h2 class="mb-4 text-primary">Gestion des services</h2>

    @foreach($services as $service)
        <div class="card card-service mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div>
                        <h5 class="fw-bold mb-1">{{ $service->title }}</h5>
                        <p class="mb-1 text-muted">Proposé par : <strong>{{ $service->user->name }}</strong></p>
                        <p class="mb-2">{{ $service->description }}</p>
                        <span class="status-badge {{ $service->is_approved ? 'status-approved' : 'status-pending' }}">
                            {{ $service->is_approved ? '✔ Approuvé' : '⏳ En attente' }}
                        </span>
                    </div>

                    <div class="service-actions mt-3 mt-md-0">
                        @if(!$service->is_approved)
                        <form method="POST" action="{{ url('/admin/approve/' . $service->id) }}">
                            @csrf
                            <button class="btn btn-outline-success btn-sm">
                                <i class="bi bi-check2-circle"></i> Approuver
                            </button>
                        </form>
                        @endif

                        <form method="POST" action="{{ url('/admin/services/' . $service->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash3"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
