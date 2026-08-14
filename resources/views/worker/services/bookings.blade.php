@extends('layouts.app')

@section('content')
<div class="min-vh-100 py-4" style="background: linear-gradient(135deg, #e0e7ff 0%, #ffffff 50%, #e0f7fa 100%);">
    <div class="container-fluid px-3 px-sm-4 px-lg-5" style="max-width: 1280px;">
        <!-- Header Section -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Réservations Reçues
            </h1>
            <div class="mx-auto rounded-pill mb-3" style="width: 96px; height: 4px; background: linear-gradient(135deg, #6366f1, #8b5cf6);"></div>
            <p class="text-muted fs-5">Gérez vos réservations avec élégance</p>
        </div>

        <!-- Bookings Grid -->
        <div class="row g-3 g-lg-4">
            @foreach($bookings as $booking)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="booking-card position-relative">
                        <!-- Animated Background Glow -->
                        <div class="glow-effect position-absolute rounded-3"></div>
                        
                        <!-- Main Card -->
                        <div class="card border-0 rounded-3 shadow-lg h-100 overflow-hidden booking-main-card">
                            <!-- Card Header with Gradient -->
                            <div class="card-header border-0 p-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #6366f1, #8b5cf6, #ec4899);">
                                <!-- Decorative Elements -->
                                <div class="position-absolute top-0 end-0 rounded-circle bg-white" style="width: 128px; height: 128px; opacity: 0.1; transform: translate(64px, -64px);"></div>
                                <div class="position-absolute bottom-0 start-0 rounded-circle bg-white" style="width: 96px; height: 96px; opacity: 0.1; transform: translate(-48px, 48px);"></div>
                                
                                <h3 class="h5 fw-bold text-white mb-2 position-relative service-title">
                                    {{ $booking->service->title }}
                                </h3>
                                <div class="d-flex align-items-center text-white position-relative" style="opacity: 0.9;">
                                    <svg class="me-2" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="fw-medium">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body p-4">
                                <!-- Client Info -->
                                <div class="d-flex align-items-center mb-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #818cf8, #a78bfa);">
                                        <svg width="20" height="20" class="text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="small text-muted fw-medium mb-0">Client</p>
                                        <p class="text-dark fw-semibold mb-0">{{ $booking->client->name }}</p>
                                    </div>
                                </div>

                                <!-- Message Section -->
                                @if($booking->message)
                                    <div class="bg-light rounded-3 p-3 mb-3" style="border-left: 4px solid #818cf8;">
                                        <div class="d-flex align-items-start">
                                            <svg class="text-primary me-2 flex-shrink-0" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-top: 2px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                            </svg>
                                            <div>
                                                <p class="small text-muted fw-medium mb-1">Message du client</p>
                                                <p class="text-dark small mb-0" style="line-height: 1.5;">{{ $booking->message }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Action Buttons -->
                                <div class="d-flex gap-2 pt-3">
                                    <button class="btn btn-success flex-fill fw-semibold rounded-3 action-btn" style="background: linear-gradient(135deg, #10b981, #059669);">
                                        <svg width="16" height="16" class="me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Accepter
                                    </button>
                                    <button class="btn btn-danger flex-fill fw-semibold rounded-3 action-btn" style="background: linear-gradient(135deg, #ef4444, #ec4899);">
                                        <svg width="16" height="16" class="me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Refuser
                                    </button>
                                </div>
                            </div>

                            <!-- Status Indicator -->
                            <div class="position-absolute top-0 end-0 m-3">
                                <div class="rounded-circle shadow-sm status-indicator" style="width: 12px; height: 12px; background-color: #34d399;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if($bookings->isEmpty())
            <div class="text-center py-5">
                <div class="position-relative">
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <div class="rounded-circle" style="width: 256px; height: 256px; background: linear-gradient(135deg, #e0e7ff, #f3e8ff); opacity: 0.5;"></div>
                    </div>
                    <div class="position-relative">
                        <svg class="mx-auto text-muted mb-4" width="96" height="96" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <h3 class="h4 fw-semibold text-secondary mb-3">Aucune réservation</h3>
                        <p class="text-muted fs-5">Les nouvelles réservations apparaîtront ici.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
/* Service title line clamp */
.service-title {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Booking card hover effects */
.booking-card {
    transition: all 0.5s ease;
}

.booking-card:hover {
    transform: translateY(-8px) scale(1.02);
}

.booking-main-card {
    transition: all 0.5s ease;
}

.booking-card:hover .booking-main-card {
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
}

/* Glow effect */
.glow-effect {
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    filter: blur(8px);
    opacity: 0.2;
    transition: all 0.5s ease;
}

.booking-card:hover .glow-effect {
    opacity: 0.4;
    transition: all 0.2s ease;
}

/* Action buttons hover effect */
.action-btn {
    transition: all 0.3s ease;
    border: none;
}

.action-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

/* Status indicator animation */
.status-indicator {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

/* Float animation for hover */
@keyframes float {
    0%, 100% { 
        transform: translateY(0px); 
    }
    50% { 
        transform: translateY(-10px); 
    }
}

.booking-card:hover .animate-float {
    animation: float 3s ease-in-out infinite;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f8f9fa;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #6366f1, #8b5cf6);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #4f46e5, #7c3aed);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .display-4 {
        font-size: 2rem;
    }
    
    .booking-card:hover {
        transform: translateY(-4px) scale(1.01);
    }
}</style>
@endsection