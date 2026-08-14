@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-primary mb-3">
            <i class="bi bi-grid-3x3-gap-fill me-2"></i>
            Services Disponibles
        </h1>
        <p class="lead text-muted">Découvrez tous nos services disponibles et réservez en quelques clics</p>
    </div>

    {{-- Success message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error messages --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <h6 class="alert-heading fw-bold">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Erreurs de validation
            </h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li class="mt-1">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @forelse($services as $service)
        <div class="card shadow-lg mb-5 border-0 overflow-hidden">
            <!-- Service Header -->
            <div class="card-header bg-gradient bg-primary text-white py-3 border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-1">{{ $service->title }}</h4>
                        <p class="mb-0 opacity-75">
                            <i class="bi bi-geo-alt-fill me-1"></i>
                            {{ $service->location }}
                        </p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-light text-primary fs-6 px-3 py-2">
                            {{ $service->price }} MAD
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                <!-- Service Description -->
                <div class="mb-4">
                    <p class="text-muted mb-3 fs-6">{{ $service->description }}</p>
                    <div class="d-flex align-items-center text-muted">
                        <i class="bi bi-person-circle me-2"></i>
                        <span class="fw-medium">Proposé par {{ $service->user->name }}</span>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Reservation Form -->
                    <div class="col-lg-6">
                        <div class="bg-light bg-opacity-50 p-4 rounded-3 h-100">
                            <form action="{{ url('/client/book/' . $service->id) }}" method="POST">
                                @csrf
                                <h5 class="text-primary fw-bold mb-3 d-flex align-items-center">
                                    <i class="bi bi-calendar-check me-2"></i>
                                    Réserver ce service
                                </h5>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-medium">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        Date et heure de réservation
                                    </label>
                                    <input type="datetime-local" 
                                           name="booking_date" 
                                           class="form-control form-control-lg border-0 shadow-sm" 
                                           required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-medium">
                                        <i class="bi bi-chat-text me-1"></i>
                                        Message (optionnel)
                                    </label>
                                    <textarea name="message" 
                                            class="form-control border-0 shadow-sm" 
                                            rows="3" 
                                            placeholder="Ajoutez un message pour le prestataire..."></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm">
                                    <i class="bi bi-calendar-check me-2"></i>
                                    Réserver maintenant
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Review Form -->
                    <div class="col-lg-6">
                        <div class="bg-white p-4 rounded-3 border border-opacity-25 h-100">
                            <form action="{{ url('/client/review/' . $service->id) }}" method="POST">
                                @csrf
                                <h5 class="text-primary fw-bold mb-3 d-flex align-items-center">
                                    <i class="bi bi-star-fill me-2"></i>
                                    Laisser un avis
                                </h5>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-medium">
                                        <i class="bi bi-star me-1"></i>
                                        Note
                                    </label>
                                    <select name="rating" class="form-select form-select-lg border-0 shadow-sm" required>
                                        <option value="">Choisissez une note</option>
                                        <option value="1">⭐ 1 - Très décevant</option>
                                        <option value="2">⭐⭐ 2 - Décevant</option>
                                        <option value="3">⭐⭐⭐ 3 - Correct</option>
                                        <option value="4">⭐⭐⭐⭐ 4 - Très bien</option>
                                        <option value="5">⭐⭐⭐⭐⭐ 5 - Excellent</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-medium">
                                        <i class="bi bi-chat-square-text me-1"></i>
                                        Commentaire
                                    </label>
                                    <textarea name="comment" 
                                            class="form-control border-0 shadow-sm" 
                                            rows="3" 
                                            placeholder="Partagez votre expérience avec ce service..." 
                                            required></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">
                                    <i class="bi bi-send me-2"></i>
                                    Publier l'avis
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-inbox display-1 text-muted opacity-50"></i>
            </div>
            <h4 class="text-muted mb-2">Aucun service disponible</h4>
            <p class="text-muted mb-4">Il n'y a pas de services disponibles pour le moment.</p>
            <a href="{{ url('/') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>
                Retour à l'accueil
            </a>
        </div>
    @endforelse
</div>

<style>
    .bg-gradient {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    }
    
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
    }
    
    .form-control:focus,
    .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    .alert {
        border-radius: 0.75rem;
    }
    
    .badge {
        border-radius: 0.5rem;
    }
</style>
@endsection