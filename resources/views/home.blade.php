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
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        background-attachment: fixed;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        overflow-x: hidden;
    }

    /* Floating Elements Animation */
    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        33% { transform: translateY(-10px) rotate(1deg); }
        66% { transform: translateY(-5px) rotate(-1deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-100px);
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

    /* Hero Section */
    .hero-section {
        position: relative;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9)), 
                    url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80') center/cover;
        min-height: 100vh;
        display: flex;
        align-items: center;
        color: white;
        text-align: center;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8));
        z-index: 1;
    }

    .hero-section .container {
        position: relative;
        z-index: 2;
        animation: fadeInUp 1s ease-out;
    }

    .hero-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        margin-bottom: 1.5rem;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        background: linear-gradient(135deg, #ffffff, #f0f8ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-size: clamp(1.1rem, 2.5vw, 1.5rem);
        margin-bottom: 2.5rem;
        opacity: 0.95;
        font-weight: 300;
        line-height: 1.6;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-hero {
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        border: none;
        cursor: pointer;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-hero-primary {
        background: var(--warning-gradient);
        color: #333;
        box-shadow: 0 8px 32px rgba(255, 193, 7, 0.4);
    }

    .btn-hero-secondary {
        background: var(--glass-bg);
        color: white;
        backdrop-filter: blur(20px);
        border: 2px solid var(--glass-border);
        box-shadow: 0 8px 32px rgba(255, 255, 255, 0.1);
    }

    .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.2);
    }

    .btn-hero-primary:hover {
        box-shadow: 0 12px 48px rgba(255, 193, 7, 0.6);
        animation: pulse 2s infinite;
    }

    /* Floating shapes */
    .floating-shape {
        position: absolute;
        opacity: 0.1;
        animation: float 6s ease-in-out infinite;
    }

    .shape-1 {
        top: 20%;
        left: 10%;
        width: 80px;
        height: 80px;
        background: var(--accent-gradient);
        border-radius: 50%;
        animation-delay: 0s;
    }

    .shape-2 {
        top: 60%;
        right: 15%;
        width: 120px;
        height: 120px;
        background: var(--secondary-gradient);
        border-radius: 30px;
        animation-delay: 2s;
    }

    .shape-3 {
        bottom: 20%;
        left: 20%;
        width: 60px;
        height: 60px;
        background: var(--warning-gradient);
        border-radius: 10px;
        animation-delay: 4s;
    }

    /* Categories Section */
    .categories-section {
        padding: 6rem 0;
        background: linear-gradient(135deg, #f8fbff 0%, #e8f4f8 100%);
        position: relative;
    }

    .section-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        text-align: center;
        margin-bottom: 3rem;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .category-card {
        background: white;
        border-radius: 24px;
        padding: 2.5rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
        cursor: pointer;
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: var(--primary-gradient);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }

    .category-card:hover::before {
        opacity: 0.05;
    }

    .category-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 60px rgba(102, 126, 234, 0.2);
    }

    .category-card * {
        position: relative;
        z-index: 2;
    }

    .category-icon {
        font-size: 3rem;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1.5rem;
        display: block;
        transition: transform 0.3s ease;
    }

    .category-card:hover .category-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .category-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #2d3748;
    }

    .category-description {
        color: #718096;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    /* Testimonials Section */
    .testimonials-section {
        padding: 6rem 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        position: relative;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .testimonial-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 2rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .testimonial-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        z-index: 1;
    }

    .testimonial-card * {
        position: relative;
        z-index: 2;
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .testimonial-quote {
        font-size: 1.1rem;
        line-height: 1.7;
        margin-bottom: 1.5rem;
        font-style: italic;
        opacity: 0.95;
    }

    .testimonial-author {
        font-weight: 600;
        opacity: 0.8;
        font-size: 0.9rem;
    }

    /* FAQ Section */
    .faq-section {
        padding: 6rem 0;
        background: linear-gradient(135deg, #f8fbff 0%, #e8f4f8 100%);
    }

    .faq-accordion {
        max-width: 800px;
        margin: 0 auto;
        margin-top: 2rem;
    }

    .faq-item {
        background: white;
        border-radius: 16px;
        margin-bottom: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .faq-question {
        width: 100%;
        padding: 1.5rem 2rem;
        background: linear-gradient(135deg, #f8fbff, #ffffff);
        border: none;
        text-align: left;
        font-size: 1.1rem;
        font-weight: 600;
        color: #2d3748;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .faq-question:hover {
        background: linear-gradient(135deg, #e8f4f8, #f8fbff);
    }

    .faq-question::after {
        content: '+';
        position: absolute;
        right: 2rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.5rem;
        font-weight: 300;
        transition: transform 0.3s ease;
    }

    .faq-question.active::after {
        transform: translateY(-50%) rotate(45deg);
    }

    .faq-answer {
        padding: 0 2rem 1.5rem;
        color: #718096;
        line-height: 1.6;
        display: none;
    }

    .faq-answer.active {
        display: block;
        animation: fadeInUp 0.3s ease;
    }

    /* CTA Section */
    .cta-section {
        padding: 6rem 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-align: center;
        position: relative;
    }

    .cta-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        margin-bottom: 1.5rem;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .cta-subtitle {
        font-size: 1.2rem;
        margin-bottom: 2.5rem;
        opacity: 0.9;
        font-weight: 300;
    }

    .btn-cta {
        padding: 1.2rem 3rem;
        font-size: 1.2rem;
        font-weight: 700;
        background: var(--warning-gradient);
        color: #333;
        border: none;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        box-shadow: 0 10px 40px rgba(255, 193, 7, 0.4);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-cta:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 50px rgba(255, 193, 7, 0.6);
        animation: pulse 2s infinite;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-buttons {
            flex-direction: column;
            align-items: center;
        }

        .btn-hero {
            width: 100%;
            max-width: 280px;
        }

        .categories-grid {
            grid-template-columns: 1fr;
        }

        .testimonials-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Loading animation */
    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }

    .fade-in.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    
    <div class="container">
        <h1 class="hero-title">Welcome to <span style="color: #ffd700;">Bricole</span></h1>
        <p class="hero-subtitle">Connect with trusted professionals for all your home services: plumbing, electrical work, painting, and more. Your perfect home is just one click away.</p>
        @guest
        <div class="hero-buttons">
            <a href="{{ route('register') }}" class="btn-hero btn-hero-primary">Join Now</a>
            <a href="{{ route('login') }}" class="btn-hero btn-hero-secondary">Login</a>
        </div>
        @endguest
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Popular Categories</h2>
        <div class="categories-grid">
            @foreach([
                ['name' => 'Plumbing', 'icon' => 'bi-droplet-half', 'desc' => 'Expert plumbers for all your water and drainage needs'],
                ['name' => 'Electricity', 'icon' => 'bi-lightning-fill', 'desc' => 'Certified electricians for safe and reliable electrical work'],
                ['name' => 'Painting', 'icon' => 'bi-brush', 'desc' => 'Professional painters to transform your space'],
                ['name' => 'Gardening', 'icon' => 'bi-flower2', 'desc' => 'Green thumbs to beautify your outdoor space'],
                ['name' => 'Repair', 'icon' => 'bi-tools', 'desc' => 'Skilled technicians for all your repair needs']
            ] as $category)
            <div class="category-card fade-in">
                <i class="bi {{ $category['icon'] }} category-icon"></i>
                <h3 class="category-title">{{ $category['name'] }}</h3>
                <p class="category-description">{{ $category['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="container">
        <h2 class="section-title" style="color: rgb(249, 248, 248);">What Our Clients Say</h2>
        <div class="testimonials-grid">
            @foreach([
                ['message' => 'Outstanding service! Found a reliable plumber within hours. The quality of work exceeded my expectations, and the pricing was fair.', 'author' => 'Sarah M.'],
                ['message' => 'Bricole made it so easy to find an electrician. Quick response, professional service, and excellent communication throughout the process.', 'author' => 'Youssef B.'],
                ['message' => 'Finally, a platform that connects you with genuine professionals. My painting project was completed flawlessly. Highly recommended!', 'author' => 'Fatima Z.'],
            ] as $testimonial)
            <div class="testimonial-card fade-in">
                <p class="testimonial-quote">"{{ $testimonial['message'] }}"</p>
                <div class="testimonial-author">— {{ $testimonial['author'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <div class="faq-accordion">
            @foreach([
                ['question' => 'Is registration completely free?', 'answer' => 'Yes, signing up for Bricole is completely free. You only pay when you book and complete a service.'],
                ['question' => 'How do I book a service?', 'answer' => 'Simply browse our categories, select a professional, and submit a booking request. You can communicate directly with service providers.'],
                ['question' => 'Can I leave reviews after service completion?', 'answer' => 'Absolutely! We encourage reviews to help maintain quality and help other users make informed decisions.'],
                ['question' => 'Are all professionals verified?', 'answer' => 'Yes, all professionals go through our verification process to ensure quality and reliability.'],
                ['question' => 'What if I\'m not satisfied with the service?', 'answer' => 'We have a satisfaction guarantee. Contact our support team and we\'ll work to resolve any issues.']
            ] as $index => $faq)
            <div class="faq-item fade-in">
                <button class="faq-question" onclick="toggleFAQ({{ $index }})">
                    {{ $faq['question'] }}
                </button>
                <div class="faq-answer" id="faq-{{ $index }}">
                    {{ $faq['answer'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Ready to Start Your Next Project?</h2>
        <p class="cta-subtitle">Join thousands of satisfied customers who trust Bricole for their home service needs</p>
        <a href="{{ route('register') }}" class="btn-cta">Get Started Today</a>
    </div>
</section>

<script>
    // FAQ Toggle Functionality
    function toggleFAQ(index) {
        const question = document.querySelector(`#faq-${index}`).previousElementSibling;
        const answer = document.getElementById(`faq-${index}`);
        
        // Close all other FAQs
        document.querySelectorAll('.faq-answer').forEach(item => {
            if (item !== answer) {
                item.classList.remove('active');
                item.previousElementSibling.classList.remove('active');
            }
        });
        
        // Toggle current FAQ
        question.classList.toggle('active');
        answer.classList.toggle('active');
    }

    // Fade in animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in').forEach(el => {
        observer.observe(el);
    });
</script>

@endsection