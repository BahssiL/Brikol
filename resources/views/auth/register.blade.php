@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        --success-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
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
        33% { transform: translateY(-15px) rotate(2deg); }
        66% { transform: translateY(-8px) rotate(-1deg); }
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

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Register Container */
    .register-container {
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
        opacity: 0.08;
        animation: float 8s ease-in-out infinite;
    }

    .shape-1 {
        top: 10%;
        left: 8%;
        width: 120px;
        height: 120px;
        background: var(--accent-gradient);
        border-radius: 50%;
        animation-delay: 0s;
    }

    .shape-2 {
        top: 60%;
        right: 10%;
        width: 100px;
        height: 100px;
        background: var(--secondary-gradient);
        border-radius: 25px;
        animation-delay: 3s;
    }

    .shape-3 {
        bottom: 15%;
        left: 15%;
        width: 80px;
        height: 80px;
        background: var(--warning-gradient);
        border-radius: 20px;
        animation-delay: 6s;
    }

    .shape-4 {
        top: 30%;
        right: 3%;
        width: 60px;
        height: 60px;
        background: var(--success-gradient);
        border-radius: 15px;
        animation-delay: 2s;
    }

    .shape-5 {
        bottom: 40%;
        left: 5%;
        width: 40px;
        height: 40px;
        background: var(--accent-gradient);
        border-radius: 50%;
        animation-delay: 4s;
    }

    /* Register Card */
    .register-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 3rem;
        width: 100%;
        max-width: 520px;
        box-shadow: var(--shadow-light);
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.8s ease-out;
    }

    .register-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        z-index: 1;
    }

    .register-card > * {
        position: relative;
        z-index: 2;
    }

    .register-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
        transition: all 0.3s ease;
    }

    /* Header */
    .register-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .register-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 0.5rem;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        animation: slideIn 0.6s ease-out;
    }

    .register-subtitle {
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
    .register-form {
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

    .form-control, .form-select {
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

    .form-control:focus, .form-select:focus {
        border-color: rgba(255, 255, 255, 0.5);
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    /* Select Dropdown */
    .form-select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 1rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 3rem;
    }

    .form-select option {
        background: #333;
        color: white;
        padding: 0.5rem;
    }

    /* Role Selection Enhancement */
    .role-option {
        position: relative;
        padding: 1rem;
        margin-bottom: 1rem;
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        cursor: pointer;
        transition: all 0.3s ease;
        display: none; /* Initially hidden, will be shown via JS */
    }

    .role-option:hover {
        border-color: rgba(255, 255, 255, 0.4);
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
    }

    .role-option.selected {
        border-color: rgba(255, 193, 7, 0.6);
        background: rgba(255, 193, 7, 0.1);
    }

    .role-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .role-title {
        font-weight: 600;
        color: white;
        margin-bottom: 0.25rem;
    }

    .role-description {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.4;
    }

    /* Password Strength Indicator */
    .password-strength {
        margin-top: 0.5rem;
        height: 4px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 2px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: all 0.3s ease;
        border-radius: 2px;
    }

    .password-strength.weak .password-strength-bar {
        width: 33%;
        background: #ff4444;
    }

    .password-strength.medium .password-strength-bar {
        width: 66%;
        background: #ffaa00;
    }

    .password-strength.strong .password-strength-bar {
        width: 100%;
        background: #00aa00;
    }

    /* Button Styles */
    .btn-register {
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
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-register:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 193, 7, 0.6);
        animation: pulse 2s infinite;
    }

    .btn-register:active {
        transform: translateY(-1px);
    }

    /* Links */
    .register-links {
        text-align: center;
        margin-top: 1.5rem;
    }

    .register-link {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .register-link:hover {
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
        .register-card {
            padding: 2rem;
            margin: 1rem;
        }

        .register-title {
            font-size: 2rem;
        }

        .form-control, .form-select {
            padding: 0.875rem 1.25rem;
        }

        .btn-register {
            padding: 1rem 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .register-card {
            padding: 1.5rem;
        }

        .register-title {
            font-size: 1.75rem;
        }

        .floating-shape {
            display: none;
        }
    }

    /* Loading State */
    .btn-register:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .btn-register.loading {
        position: relative;
        color: transparent;
    }

    .btn-register.loading::after {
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

    /* Form Validation */
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: rgba(244, 67, 54, 0.5);
        background: rgba(244, 67, 54, 0.1);
    }

    .form-control.is-valid, .form-select.is-valid {
        border-color: rgba(76, 175, 80, 0.5);
        background: rgba(76, 175, 80, 0.1);
    }

    .invalid-feedback {
        color: #ffcdd2;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .valid-feedback {
        color: #c8e6c9;
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }
</style>

<div class="register-container">
    <!-- Floating Background Elements -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    <div class="floating-shape shape-4"></div>
    <div class="floating-shape shape-5"></div>

    <div class="register-card">
        <div class="register-header">
            <div class="brand-logo">BRICOLE</div>
            <h2 class="register-title">Créer un compte</h2>
            <p class="register-subtitle">Rejoignez notre communauté de professionnels</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Erreurs :</strong>
                <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="register-form" id="registerForm">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nom complet</label>
                <input 
                    id="name" 
                    type="text" 
                    class="form-control @error('name') is-invalid @enderror" 
                    name="name" 
                    value="{{ old('name') }}" 
                    placeholder="Jean Dupont"
                    required 
                    autofocus
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Adresse email</label>
                <input 
                    id="email" 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="exemple@mail.com"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="role" class="form-label">Je suis</label>
                <select 
                    id="role" 
                    class="form-select @error('role') is-invalid @enderror" 
                    name="role" 
                    required
                >
                    <option value="">-- Sélectionner un rôle --</option>
                    <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>
                        👤 Client - Je recherche des services
                    </option>
                    <option value="worker" {{ old('role') == 'worker' ? 'selected' : '' }}>
                        🔧 Professionnel - J'offre mes services
                    </option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Mot de passe</label>
                <input 
                    id="password" 
                    type="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    name="password" 
                    placeholder="••••••••"
                    required
                >
                <div class="password-strength" id="passwordStrength">
                    <div class="password-strength-bar"></div>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password-confirm" class="form-label">Confirmation du mot de passe</label>
                <input 
                    id="password-confirm" 
                    type="password" 
                    class="form-control" 
                    name="password_confirmation" 
                    placeholder="••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn-register" id="submitBtn">
                <i class="bi bi-person-plus-fill"></i>
                S'inscrire
            </button>
        </form>

        <div class="register-links">
            <div class="divider">
                <span>ou</span>
            </div>
            
            <small>Déjà un compte ? 
                <a href="{{ route('login') }}" class="register-link">
                    <strong>Se connecter</strong>
                </a>
            </small>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registerForm');
        const submitBtn = document.getElementById('submitBtn');
        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password-confirm');
        const passwordStrength = document.getElementById('passwordStrength');

        // Password strength checker
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = checkPasswordStrength(password);
            
            passwordStrength.className = `password-strength ${strength}`;
        });

        function checkPasswordStrength(password) {
            let score = 0;
            
            // Length
            if (password.length >= 8) score++;
            if (password.length >= 12) score++;
            
            // Character types
            if (/[a-z]/.test(password)) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;
            
            if (score < 3) return 'weak';
            if (score < 5) return 'medium';
            return 'strong';
        }

        // Password confirmation validation
        passwordConfirmInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirm = this.value;
            
            if (confirm && password !== confirm) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            } else if (confirm && password === confirm) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            } else {
                this.classList.remove('is-valid', 'is-invalid');
            }
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirm = passwordConfirmInput.value;
            
            if (password !== confirm) {
                e.preventDefault();
                passwordConfirmInput.classList.add('is-invalid');
                return;
            }
            
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });

        // Add focus effects for form inputs
        const inputs = document.querySelectorAll('.form-control, .form-select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Real-time validation
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        
        nameInput.addEventListener('input', function() {
            if (this.value.trim().length >= 2) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            } else {
                this.classList.remove('is-valid');
            }
        });

        emailInput.addEventListener('input', function() {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailPattern.test(this.value)) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            } else {
                this.classList.remove('is-valid');
            }
        });

        // Role selection enhancement
        const roleSelect = document.getElementById('role');
        roleSelect.addEventListener('change', function() {
            if (this.value) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            } else {
                this.classList.remove('is-valid');
            }
        });
    });
</script>

@endsection