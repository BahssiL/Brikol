@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Hero Section -->
    <div class="hero-section bg-gradient-primary text-white py-5 mb-5">
        <div class="container">
            <div class="row align-items-center min-vh-50">
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="bi bi-info-circle-fill me-3"></i>
                        À propos de <span class="text-warning">Bricole</span>
                    </h1>
                    <p class="lead mb-4">
                        Votre partenaire de confiance pour tous vos besoins d'artisanat au Maroc
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image-container">
                        <img src="{{ asset('images/brkl.png') }}" alt="Artisan Bricole" class="img-fluid rounded-3 shadow-lg animate-float">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <div class="container py-5">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 order-lg-2">
                <div class="image-wrapper position-relative">
                    <img src="{{ asset('images/brkl.png') }}" alt="Artisan professionnel" class="img-fluid rounded-3 shadow-lg">
                    <div class="overlay-badge position-absolute top-0 start-0 m-3">
                        <span class="badge bg-success fs-6 p-2">
                            <i class="bi bi-shield-check me-1"></i>
                            Certifié
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="content-wrapper pe-lg-4">
                    <h2 class="display-5 fw-bold text-primary mb-4">
                        Qui sommes-nous ?
                    </h2>
                    <p class="lead mb-4">
                        <strong class="text-primary">Bricole</strong> est une plateforme marocaine innovante qui révolutionne 
                        la façon dont vous trouvez et réservez des services d'artisanat.
                    </p>
                    <p class="mb-4">
                        Notre mission est de connecter des particuliers à la recherche de services manuels 
                        avec des artisans qualifiés dans leur région. Nous facilitons l'accès à des prestations 
                        fiables, rapides et sécurisées dans des domaines comme la plomberie, l'électricité, 
                        la réparation, et bien plus encore.
                    </p>
                    <div class="stats-row row g-3">
                        <div class="col-4 text-center">
                            <div class="stat-item">
                                <h3 class="text-primary fw-bold">500+</h3>
                                <small class="text-muted">Artisans</small>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="stat-item">
                                <h3 class="text-primary fw-bold">1000+</h3>
                                <small class="text-muted">Clients satisfaits</small>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="stat-item">
                                <h3 class="text-primary fw-bold">24/7</h3>
                                <small class="text-muted">Support</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="features-section py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary mb-3">Pourquoi choisir Bricole ?</h2>
                <p class="lead text-muted">Découvrez les avantages qui font de nous votre meilleur partenaire</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 text-center p-4 rounded-3 shadow-sm bg-light hover-lift">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-person-check-fill display-3 text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Artisans vérifiés</h4>
                        <p class="text-muted">
                            Chaque artisan est soigneusement sélectionné et vérifié pour garantir 
                            qualité, professionnalisme et confiance absolue.
                        </p>
                        <div class="feature-highlight">
                            <small class="text-primary fw-bold">
                                <i class="bi bi-check-circle me-1"></i>
                                Vérification d'identité
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 text-center p-4 rounded-3 shadow-sm bg-light hover-lift">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-lightning-fill display-3 text-warning"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Réservation rapide</h4>
                        <p class="text-muted">
                            Réservez un service en quelques clics depuis chez vous. 
                            Interface intuitive et processus simplifié.
                        </p>
                        <div class="feature-highlight">
                            <small class="text-warning fw-bold">
                                <i class="bi bi-stopwatch me-1"></i>
                                Réponse en 5 min
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 text-center p-4 rounded-3 shadow-sm bg-light hover-lift">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-star-fill display-3 text-success"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Avis clients</h4>
                        <p class="text-muted">
                            Des retours d'expérience authentiques et détaillés pour vous aider 
                            à faire le meilleur choix.
                        </p>
                        <div class="feature-highlight">
                            <small class="text-success fw-bold">
                                <i class="bi bi-star me-1"></i>
                                Note moyenne 4.8/5
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values Section -->
        <div class="values-section py-5 mt-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold text-primary mb-4">Nos valeurs</h2>
                    <div class="values-list">
                        <div class="value-item d-flex align-items-start mb-4">
                            <div class="value-icon me-3">
                                <i class="bi bi-shield-check text-primary fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Confiance</h5>
                                <p class="text-muted mb-0">Transparence totale dans nos processus et garantie de satisfaction.</p>
                            </div>
                        </div>
                        <div class="value-item d-flex align-items-start mb-4">
                            <div class="value-icon me-3">
                                <i class="bi bi-gem text-primary fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Qualité</h5>
                                <p class="text-muted mb-0">Standards élevés pour tous nos artisans partenaires.</p>
                            </div>
                        </div>
                        <div class="value-item d-flex align-items-start">
                            <div class="value-icon me-3">
                                <i class="bi bi-people-fill text-primary fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Communauté</h5>
                                <p class="text-muted mb-0">Soutien à l'artisanat local et création d'opportunités.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="values-visual text-center">
                        <div class="circle-container">
                            <div class="circle-item circle-1">
                                <i class="bi bi-heart-fill text-danger"></i>
                            </div>
                            <div class="circle-item circle-2">
                                <i class="bi bi-award-fill text-warning"></i>
                            </div>
                            <div class="circle-item circle-3">
                                <i class="bi bi-handshake-fill text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="cta-section text-center py-5 mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold text-primary mb-3">Prêt à commencer ?</h2>
                    <p class="lead text-muted mb-4">
                        Rejoignez des milliers de clients satisfaits qui font confiance à Bricole 
                        pour leurs besoins d'artisanat.
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <a href="{{ url('/') }}" class="btn btn-primary btn-lg px-4 py-2 rounded-pill">
                            <i class="bi bi-house-door-fill me-2"></i>
                            Retour à l'accueil
                        </a>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    }
    
    .min-vh-50 {
        min-height: 50vh;
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .feature-card {
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .feature-card:hover {
        border-color: #007bff;
        background-color: #f8f9fa !important;
    }
    
    .feature-icon {
        transition: all 0.3s ease;
    }
    
    .feature-card:hover .feature-icon {
        transform: scale(1.1);
    }
    
    .stat-item h3 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }
    
    .value-item {
        transition: all 0.3s ease;
        padding: 1rem;
        border-radius: 0.5rem;
    }
    
    .value-item:hover {
        background-color: #f8f9fa;
        transform: translateX(10px);
    }
    
    .circle-container {
        position: relative;
        width: 200px;
        height: 200px;
        margin: 0 auto;
    }
    
    .circle-item {
        position: absolute;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        animation: pulse 2s infinite;
    }
    
    .circle-1 { top: 0; left: 50%; transform: translateX(-50%); }
    .circle-2 { bottom: 0; left: 0; }
    .circle-3 { bottom: 0; right: 0; }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .btn-lg {
        padding: 0.75rem 2rem;
        font-size: 1.1rem;
        font-weight: 500;
    }
    
    .rounded-pill {
        border-radius: 50rem !important;
    }
    
    .overlay-badge {
        z-index: 2;
    }
    
    .image-wrapper {
        overflow: hidden;
    }
    
    .image-wrapper img {
        transition: transform 0.3s ease;
    }
    
    .image-wrapper:hover img {
        transform: scale(1.05);
    }
    
    .text-warning {
        color: #ffc107 !important;
    }
    
    .feature-highlight {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e9ecef;
    }
    
    @media (max-width: 768px) {
        .display-4 {
            font-size: 2rem;
        }
        
        .display-5 {
            font-size: 1.5rem;
        }
        
        .stats-row {
            margin-top: 2rem;
        }
        
        .circle-container {
            width: 150px;
            height: 150px;
        }
        
        .circle-item {
            width: 45px;
            height: 45px;
            font-size: 1.2rem;
        }
    }
</style>
@endsection