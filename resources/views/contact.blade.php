@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<section class="contact-hero bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-md-8">
                <h1 class="fw-bold mb-2">Get in touch</h1>
                <p class="mb-0 text-white-50">Questions, partnerships or wholesale inquiries — our team is ready to help. Expect a friendly response within 24 hours.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ url('/shop') }}" class="btn btn-light rounded-pill px-4">Browse Products</a>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row gx-5 gy-4">
        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card shadow-sm rounded-4 border-0">
                <div class="card-body p-4">
                    <h5 class="mb-3 fw-semibold">Send us a message</h5>

                    @if(session('success'))
                        <div class="alert alert-success small mb-3">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('contact') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label small fw-medium">Your name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-person-fill"></i></span>
                                <input type="text" id="name" name="name" class="form-control border-start-0" value="{{ old('name') }}" required aria-label="Your name">
                            </div>
                            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-medium">Email address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" id="email" name="email" class="form-control border-start-0" value="{{ old('email') }}" required aria-label="Your email">
                            </div>
                            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label small fw-medium">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-control" value="{{ old('subject') }}" aria-label="Subject">
                            @error('subject') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label small fw-medium">Message</label>
                            <textarea id="message" name="message" rows="6" class="form-control" required aria-label="Your message">{{ old('message') }}</textarea>
                            @error('message') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Send message</button>
                            <button type="reset" class="btn btn-outline-secondary rounded-pill px-4">Reset</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Small FAQ / Support Tips -->
            <div class="mt-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border bg-white h-100">
                            <h6 class="mb-1">Order help</h6>
                            <p class="small text-muted mb-0">Shipping, tracking and returns — fast answers to common order questions.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border bg-white h-100">
                            <h6 class="mb-1">Wholesale & Partnerships</h6>
                            <p class="small text-muted mb-0">Interested in carrying our products? Tell us about your business.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Details -->
        <div class="col-lg-5">
            <div class="position-sticky" style="top: 120px;">
                <div class="card rounded-4 shadow-sm border-0 p-3 mb-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="fs-3 text-primary"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <h6 class="mb-0">Location</h6>
                            <div class="text-muted small">Hey al farah, Driouch, Morocco</div>
                        </div>
                    </div>
                </div>

                <div class="card rounded-4 shadow-sm border-0 p-3 mb-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="fs-3 text-primary"><i class="bi bi-envelope-fill"></i></div>
                        <div>
                            <h6 class="mb-0">Email</h6>
                            <div class="text-muted small">mohamedabouelghazi22.com</div>
                        </div>
                    </div>
                </div>

                <div class="card rounded-4 shadow-sm border-0 p-3 mb-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="fs-3 text-primary"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <h6 class="mb-0">Phone</h6>
                            <div class="text-muted small">+(212) 658-323-830</div>
                        </div>
                    </div>
                </div>

                <div class="card rounded-4 shadow-sm border-0 p-3 mb-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="fs-3 text-primary"><i class="bi bi-clock-fill"></i></div>
                        <div>
                            <h6 class="mb-0">Hours</h6>
                            <div class="text-muted small">Mon–Fri: 9:00 AM — 6:00 PM</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="row mt-5">
        <div class="col-12">
            <h5 class="text-center fw-semibold mb-3">Our Location</h5>
            <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13432.55908189736!2d-2.9280834!3d35.1680424!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd78651282fc557f%3A0x8c46e7c3a1a57c79!2sNador!5e0!3m2!1sen!2sma!4v1713695788367!5m2!1sen!2sma"
                    width="600"
                    height="450"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    aria-label="Company location on map"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection

@section('head')
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    :root{ --brand: #0d6efd; --muted: #6c757d; }

    .contact-hero { background: linear-gradient(90deg, rgba(13,110,253,0.08), rgba(6,182,212,0.02)); }
    .rounded-4 { border-radius: 1rem !important; }

    /* Form inputs */
    .input-group-text { border-radius: .5rem 0 0 .5rem; }
    .form-control { border-radius: 0 .5rem .5rem 0; }

    /* Cards */
    .card { transition: transform .18s ease, box-shadow .18s ease; }
    .card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(14,40,80,0.06); }

    /* Buttons */
    .btn-primary { background: linear-gradient(90deg, var(--brand), #0b5ed7); border: none; box-shadow: 0 8px 24px rgba(13,110,253,0.08); }
    .btn-outline-secondary { border-color: rgba(17,24,39,0.06); color: #111827; }

    /* Small screens tweaks */
    @media (max-width: 767px) {
        .position-sticky { position: static !important; top: auto !important; }
    }
</style>
@endsection
