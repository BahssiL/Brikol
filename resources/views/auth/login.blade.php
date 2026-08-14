@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        --glass-bg: rgba(255, 255, 255, 0.25);
        --glass-border: rgba(255, 255, 255, 0.18);
        --shadow-light: 0 8px 32px rgba(31, 38, 135, 0.37);
        --shadow-hover: 0 15px 35px rgba(31, 38, 135, 0.5);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: var(--primary-gradient);
        background-attachment: fixed;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        33% { transform: translateY(-10px) rotate(1deg); }
        66% { transform: translateY(-5px) rotate(-1deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Login Container */
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
        position: relative;
    }

    /* Floating Background Elements */
    .floating-shape {
        position: absolute;
        opacity: 0.1;
        animation: float 6s ease-in-out infinite;
    }

    .shape-1 {
        top: 15%;
        left: 10%;
        width: 100px;
        height: 100px;
        background: var(--accent-gradient);
        border-radius: 50%;
        animation-delay: 0s;
    }

    .shape-2 {
        top: 70%;
        right: 15%;
        width: 80px;
        height: 80px;
        background: var(--secondary-gradient);
        border-radius: 20px;
        animation-delay: 2s;
    }

    .shape-3 {
        bottom: 20%;
        left: 20%;
        width: 60px;
        height: 60px;
        background: var(--warning-gradient);
        border-radius: 15px;
        animation-delay: 4s;
    }

    .shape-4 {
        top: 40%;
        right: 5%;
        width: 40px;
        height: 40px;
        background: var(--accent-gradient);
        border-radius: 50%;
        animation-delay: 1s;
    }

    /* Login Card */
    .login-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 3rem;
        width: 100%;
        max-width: 480px;
        box-shadow: var(--shadow-light);
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.8s ease-out;
    }

    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        z-index: 1;
    }

    .login-card > * {
        position: relative;
        z-index: 2;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
        transition: all 0.3s ease;
    }

    /* Header */
    .login-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .login-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 0.5rem;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        animation: slideIn 0.6s ease-out;
    }

    .login-subtitle {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.1rem;
        font-weight: 300;
        animation: slideIn 0.6s ease-out 0.2s both;
    }

    /* Brand Logo */
    .brand-logo {
        background: var(--warning-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 900;
        font-size: 1.2rem;
        display: inline-block;
        margin-bottom: 1rem;
    }

    /* Form Styles */
    .login-form {
        animation: slideIn 0.6s ease-out 0.4s both;
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .form-label {
        display: block;
        color: white;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control {
        width: 100%;
        padding: 1rem 1.5rem;
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        color: white;
        font-size: 1rem;
        transition: all 0.3s ease;
        outline: none;
    }

    .form-control:focus {
        border-color: rgba(255, 255, 255, 0.5);
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    /* Checkbox Styles */
    .form-check {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 2rem;
    }

    .form-check-input {
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 4px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .form-check-input:checked {
        background: var(--warning-gradient);
        border-color: transparent;
    }

    .form-check-label {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem;
        cursor: pointer;
        user-select: none;
    }

    /* Button Styles */
    .btn-login {
        width: 100%;
        padding: 1.2rem 2rem;
        background: var(--warning-gradient);
        border: none;
        border-radius: 12px;
        color: #333;
        font-size: 1.1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
        margin-bottom: 1.5rem;
    }

    .btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 193, 7, 0.6);
    }

    .btn-login:active {
        transform: translateY(-1px);
    }

    /* Links */
    .login-links {
        text-align: center;
        margin-top: 1.5rem;
    }

    .login-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-block;
        margin: 0 0.5rem;
    }

    .login-link:hover {
        color: white;
        transform: translateY(-2px);
    }

    .divider {
        display: flex;
        align-items: center;
        margin: 1.5rem 0;
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(255, 255, 255, 0.2);
    }

    .divider span {
        margin: 0 1rem;
    }

    /* Error/Success Messages */
    .alert {
        margin-bottom: 1.5rem;
        padding: 1rem;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        animation: fadeInUp 0.5s ease-out;
    }

    .alert-error {
        background: rgba(244, 67, 54, 0.2);
        color: #ffcdd2;
        border-color: rgba(244, 67, 54, 0.3);
    }

    .alert-success {
        background: rgba(76, 175, 80, 0.2);
        color: #c8e6c9;
        border-color: rgba(76, 175, 80, 0.3);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .login-card {
            padding: 2rem;
            margin: 1rem;
        }

        .login-title {
            font-size: 2rem;
        }

        .form-control {
            padding: 0.875rem 1.25rem;
        }

        .btn-login {
            padding: 1rem 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 1.5rem;
        }

        .login-title {
            font-size: 1.75rem;
        }

        .floating-shape {
            display: none;
        }
    }

    /* Loading State */
    .btn-login:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .btn-login.loading {
        position: relative;
        color: transparent;
    }

    .btn-login.loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        margin-top: -10px;
        margin-left: -10px;
        border: 2px solid #333;
        border-top: 2px solid transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<div class="login-container">
    <!-- Floating Background Elements -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    <div class="floating-shape shape-4"></div>

    <div class="login-card">
        <div class="login-header">
            <div class="brand-logo">BRICOLE</div>
            <h2 class="login-title">Connexion</h2>
            <p class="login-subtitle">Connectez-vous à votre compte</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Erreur :</strong> {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="login-form" id="loginForm">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Adresse email</label>
                <input 
                    id="email" 
                    type="email" 
                    class="form-control" 
                    name="email" 
                    value="{{ old('email') }}"
                    placeholder="votre@email.com"
                    required 
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Mot de passe</label>
                <input 
                    id="password" 
                    type="password" 
                    class="form-control" 
                    name="password" 
                    placeholder="••••••••"
                    required
                >
            </div>

            <div class="form-check">
                <input 
                    type="checkbox" 
                    class="form-check-input" 
                    name="remember" 
                    id="remember"
                    {{ old('remember') ? 'checked' : '' }}
                >
                <label class="form-check-label" for="remember">
                    Se souvenir de moi
                </label>
            </div>

            <button type="submit" class="btn-login" id="submitBtn">
                Connexion
            </button>
        </form>

        <div class="login-links">
            @if (Route::has('password.request'))
                <a class="login-link" href="{{ route('password.request') }}">
                    Mot de passe oublié ?
                </a>
            @endif
            
            <div class="divider">
                <span>ou</span>
            </div>
            
            @if (Route::has('register'))
                <a class="login-link" href="{{ route('register') }}">
                    Créer un compte
                </a>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        
        // Add loading state on form submission
        form.addEventListener('submit', function() {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });

        // Add focus effects for form inputs
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Add enter key support for form
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.target.matches('textarea')) {
                form.submit();
            }
        });
    });
</script>

@endsection