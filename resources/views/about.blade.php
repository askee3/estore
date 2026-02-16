@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<!-- Hero -->
<section class="about-hero hero-section text-white d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold mb-3">We design products people love</h1>
                <p class="lead text-light mb-4">Bold ideas, meticulous craftsmanship and a user-first approach — we build products that inspire confidence and make everyday life better.</p>
                <div class="d-flex gap-2">
                    <a href="{{ url('/shop') }}" class="btn btn-primary btn-lg rounded-pill">Shop the Collection</a>
                    <a href="{{ url('/contact') }}" class="btn btn-outline-light btn-lg rounded-pill">Contact Us</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="card shadow-lg rounded-4 overflow-hidden">
                    <img src="{{ asset('storage/images/products/hero.jpg') }}" alt="About hero" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission + Stats -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-md-6">
                <h2 class="fw-bold text-primary">Our Mission</h2>
                <p class="text-muted fs-5">Deliver thoughtfully designed, high-quality products that blend form and function. We obsess over details, test rigorously and iterate quickly — always with the customer in mind.</p>
                <ul class="list-unstyled mt-3">
                    <li class="mb-2"><strong>Quality:</strong> Rigorous QA and premium materials.</li>
                    <li class="mb-2"><strong>Design:</strong> Human-centered, timeless visuals.</li>
                    <li class="mb-2"><strong>Support:</strong> Friendly, fast customer care.</li>
                </ul>
            </div>

            <div class="col-md-6">
                <div class="row text-center">
                    <div class="col-4">
                        <h3 class="fw-bold mb-0 text-primary">10k+</h3>
                        <p class="text-muted small mb-0">Customers</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold mb-0 text-primary">500+</h3>
                        <p class="text-muted small mb-0">Products</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold mb-0 text-primary">98%</h3>
                        <p class="text-muted small mb-0">Satisfaction</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Our Core Values</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 rounded-4 shadow-sm h-100 bg-white text-center">
                    <i class="bi bi-award-fill fs-2 text-warning mb-3"></i>
                    <h5 class="fw-bold">Quality First</h5>
                    <p class="text-muted">We set high standards and never compromise on craftsmanship.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4 shadow-sm h-100 bg-white text-center">
                    <i class="bi bi-lightbulb-fill fs-2 text-info mb-3"></i>
                    <h5 class="fw-bold">Innovative Spirit</h5>
                    <p class="text-muted">Curiosity drives us — we experiment, learn and improve rapidly.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4 shadow-sm h-100 bg-white text-center">
                    <i class="bi bi-people-fill fs-2 text-success mb-3"></i>
                    <h5 class="fw-bold">Customer-Centric</h5>
                    <p class="text-muted">We listen closely and obsess over the user experience.</p>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- CTA -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h3 class="fw-bold mb-2">Want to collaborate or join our team?</h3>
        <p class="mb-3 text-light">We’re always on the lookout for talented people and great partners.</p>
        <a href="{{ url('/careers') }}" class="btn btn-light btn-lg rounded-pill">View Careers</a>
    </div>
</section>
@endsection

@section('head')
<!-- Bootstrap Icons & Google Font -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    :root{
        --brand:#0d6efd;
        --muted:#6c757d;
    }

    body, h1, h2, h3, h4, h5, h6 {
        font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }

    .hero-section {
        background: linear-gradient(120deg, rgba(13,110,253,0.08), rgba(0,0,0,0.18)), url('{{ asset('storage/images/products/hero.jpg') }}') no-repeat center center;
        background-size: cover;
        padding: 6rem 0;
        color: #fff;
    }

    .hero-section .card img {
        height: 320px;
        object-fit: cover;
    }

    h1.display-5 { color: #fff; text-shadow: 0 6px 18px rgba(9,30,66,0.35); }

    .team-photo{
        width:90px;
        height:90px;
        object-fit:cover;
        border-radius:50%;
        border:4px solid rgba(13,110,253,0.12);
    }

    .team-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(9,30,66,0.08);
        transition: all .28s ease;
    }

    .rounded-4 { border-radius: 1rem !important; }

    .btn-primary {
        background: linear-gradient(90deg, var(--brand), #0069d9);
        border: none;
        box-shadow: 0 8px 24px rgba(13,110,253,0.12);
    }

    .bg-light { background-color: #f8f9fb !important; }

    /* responsive tweaks */
    @media (max-width: 768px) {
        .hero-section { padding: 3.5rem 0; }
        .hero-section .card img { height: 220px; }
    }
</style>
@endsection
