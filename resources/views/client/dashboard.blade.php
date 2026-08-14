@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-primary mb-3">
            <i class="bi bi-calendar-check me-2"></i>
            Mes Réservations
        </h1>
        <p class="lead text-muted">Gérez et suivez toutes vos réservations de services</p>
    </div>

    @if($bookings->isEmpty())
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-calendar-x display-1 text-muted opacity-50"></i>
            </div>
            <h4 class="text-muted mb-3">Aucune réservation trouvée</h4>
            <p class="text-muted mb-4 fs-5">Vous n'avez aucune réservation pour le moment.</p>
            <a href="{{ url('/client/services') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-search me-2"></i>
                Découvrir les services
            </a>
        </div>
    @else
        <!-- Bookings Statistics -->
        <div class="row mb-5">
            <div class="col-md-4">
                <div class="card bg-primary text-white border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check display-6 mb-2"></i>
                        <h3 class="fw-bold">{{ $bookings->count() }}</h3>
                        <p class="mb-0">Réservations totales</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history display-6 mb-2"></i>
                        <h3 class="fw-bold">{{ $bookings->where('booking_date', '>', now())->count() }}</h3>
                        <p class="mb-0">À venir</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle display-6 mb-2"></i>
                        <h3 class="fw-bold">{{ $bookings->where('booking_date', '<=', now())->count() }}</h3>
                        <p class="mb-0">Passées</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings List -->
        <div class="row g-4">
            @foreach($bookings as $booking)
                @if($booking->service)
                    <div class="col-lg-6 col-xl-4">
                        <div class="card shadow-lg border-0 h-100 booking-card">
                            <!-- Status Badge -->
                            <div class="position-absolute top-0 end-0 m-3 z-index-1">
                                @if(\Carbon\Carbon::parse($booking->booking_date)->isPast())
                                    <span class="badge bg-secondary rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Terminé
                                    </span>
                                @else
                                    <span class="badge bg-success rounded-pill">
                                        <i class="bi bi-clock-fill me-1"></i>
                                        À venir
                                    </span>
                                @endif
                            </div>

                            <!-- Card Header -->
                            <div class="card-header bg-gradient text-white border-0 pb-0">
                                <h5 class="card-title fw-bold mb-2">
                                    <i class="bi bi-tools me-2"></i>
                                    {{ $booking->service->title }}
                                </h5>
                                <p class="mb-0 opacity-75">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $booking->service->location ?? 'Localisation non spécifiée' }}
                                </p>
                            </div>

                            <div class="card-body">
                                <!-- Booking Details -->
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-calendar-event text-primary me-2"></i>
                                        <span class="fw-medium">Date de réservation</span>
                                    </div>
                                    <p class="text-muted ms-4 mb-0">
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y à H:i') }}
                                    </p>
                                </div>

                                @if($booking->message)
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="bi bi-chat-text text-primary me-2"></i>
                                            <span class="fw-medium">Message</span>
                                        </div>
                                        <p class="text-muted ms-4 mb-0 fst-italic">
                                            "{{ $booking->message }}"
                                        </p>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-person-circle text-primary me-2"></i>
                                        <span class="fw-medium">Prestataire</span>
                                    </div>
                                    <p class="text-muted ms-4 mb-0">
                                        {{ $booking->service->user->name ?? 'Non spécifié' }}
                                    </p>
                                </div>

                                <!-- Price Badge -->
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="text-muted">Prix du service</span>
                                    <span class="badge bg-primary fs-6 px-3 py-2">
                                        {{ $booking->service->price }} MAD
                                    </span>
                                </div>
                            </div>

                            <!-- Card Footer -->
                            <div class="card-footer bg-transparent border-0 pt-0">
                                <div class="d-flex gap-2">
                                    @if(\Carbon\Carbon::parse($booking->booking_date)->isFuture())
                                        <button class="btn btn-outline-primary btn-sm flex-fill">
                                            <i class="bi bi-pencil me-1"></i>
                                            Modifier
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm flex-fill">
                                            <i class="bi bi-trash me-1"></i>
                                            Annuler
                                        </button>
                                    @else
                                        <button class="btn btn-outline-success btn-sm flex-fill">
                                            <i class="bi bi-star me-1"></i>
                                            Laisser un avis
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-lg-6 col-xl-4">
                        <div class="card border-warning shadow-sm h-100">
                            <div class="card-body d-flex align-items-center justify-content-center text-center">
                                <div>
                                    <i class="bi bi-exclamation-triangle-fill text-warning display-6 mb-3"></i>
                                    <h6 class="text-warning fw-bold">Service indisponible</h6>
                                    <p class="text-muted mb-0">Ce service a été supprimé ou n'existe plus.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>

<style>
    .bg-gradient {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    }
    
    .booking-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
    }
    
    .z-index-1 {
        z-index: 1;
    }
    
    .card-header.bg-gradient {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border-radius: 0.375rem 0.375rem 0 0;
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-1px);
    }
    
    .badge {
        border-radius: 0.5rem;
    }
    
    @media (max-width: 768px) {
        .col-lg-6.col-xl-4 {
            margin-bottom: 1.5rem;
        }
    }
</style>
@endsection