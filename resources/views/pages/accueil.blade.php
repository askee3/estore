@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
<script src="{{ asset('js/custom.js') }}"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<div class="container bg-color-blue d-flex align-items-center vh-100" data-aos="fade-up">
    <div class="hero-section">
        <span class="badge">New Collection 2025</span>
        <h1 class="hero-title">
            Discover Stylish <span class="highlight">Trends</span> For Every Season
        </h1>
        <p class="hero-text">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis,
            pulvinar dapibus leo. Vestibulum ante ipsum primis in faucibus.
        </p>
        <div class="hero-buttons">
        <a href="{{ route('home') }}">
    <button class="btn-primary">Shop Now →</button>
</a>

            
        </div>
    </div>

    <!-- Right Side: Image Container -->
    <div class="col-md-6 d-flex justify-content-center position-relative">
        <!-- Main Image -->
        <img src="{{ asset('images/bg1.jpg') }}" alt="Fashion Model"
            class="img-fluid rounded shadow-lg w-100"
            style="height: 750px; object-fit: cover;">

        <!-- Top Left Product Card -->
        <div class="position-absolute d-flex align-items-center bg-light shadow-lg rounded p-2"
            style="top: 30px; left: -200px; width: 230px;">
            <img src="{{ asset('images/pp1.jpg') }}" alt="Summer Collection"
                class="rounded shadow" style="width: 100px; height: 100px; object-fit: cover;">
            <div class="ms-2">
                <span class="text-muted small">Summer Collection</span><br>
                <span class="text-primary fw-bold">$89.99</span>
            </div>
        </div>

        <!-- Bottom Right Product Card -->
        <div class="position-absolute d-flex align-items-center bg-white shadow-lg rounded p-2"
            style="bottom: 30px; right: -240px; width: 220px;">
            <img src="{{ asset('images/pp2.jpg') }}" alt="Casual Wear"
                class="rounded shadow" style="width: 100px; height: 100px; object-fit: cover;">
            <div class="ms-2">
                <span class="text-muted large">Casual Wear</span><br>
                <span class="text-primary fw-bold">$59.99</span>
            </div>
        </div>

        <!-- Discount Badge (Optional) -->
        <div class="position-absolute bg-primary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center"
            style="top: 20px; right: 20px; width: 60px; height: 60px;">
            30% <br> OFF
        </div>
    </div>

</div>

<br> <br> <br>
<div class="container my-5" data-aos="fade-up">
    <div class="row text-center justify-content-center">
        <!-- Feature Box 1 -->
        <div class="col-md-3">
            <div class="feature-box">
                <i class="fas fa-shipping-fast"></i>
                <h5>Free Shipping</h5>
                <p>Nulla sit morbi vestibulum eros duis amet, consectetur vitae lacus. Ut quis tempor felis sed nunc viverra.</p>
            </div>
        </div>

        <!-- Feature Box 2 -->
        <div class="col-md-3">
            <div class="feature-box">
                <i class="fas fa-piggy-bank"></i>
                <h5>Money Back Guarantee</h5>
                <p>Nullam gravida felis ac nunc tincidunt, sed malesuada justo pulvinar. Vestibulum nec diam vitae eros.</p>
            </div>
        </div>

        <!-- Feature Box 3 -->
        <div class="col-md-3">
            <div class="feature-box">
                <i class="fas fa-percent"></i>
                <h5>Discount Offers</h5>
                <p>Nulla ipsum nisi vel adipiscing amet, dignissim consectetur ornare. Vestibulum quis posuere elit auctor.</p>
            </div>
        </div>

        <!-- Feature Box 4 -->
        <div class="col-md-3">
            <div class="feature-box">
                <i class="fas fa-headset"></i>
                <h5>24/7 Support</h5>
                <p>Ipsum dolor amet sit consectetur adipiscing, nullam vitae euismod tempor nunc felis vestibulum ornare.</p>
            </div>
        </div>
    </div>
</div>

<br> <br> <br>
<div class="container my-5" data-aos="fade-up">
    <div id="productCarousel" class="carousel slide" data-bs-ride="false">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="row text-center" id="carouselRow">
                    <!-- Images will be inserted dynamically -->
                </div>
            </div>
        </div>

        <!-- Small, Rounded Buttons -->
        <button class="carousel-control-prev" id="prevBtn" type="button">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" id="nextBtn" type="button">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</div>

<br> <br> <br>
<div class="container my-5" data-aos="fade-up">
    <h2 style="color: blue;" class="text-center fw-bold">Best Sellers</h2>
    <p class="text-center text-muted">Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    <br> <br> <br>
    <div class="row">
        <!-- Product 1 -->
        <div class="col-md-3">
            <div class="card shadow-sm position-relative">
                <div class="position-relative">
                    <span class="badge bg-primary position-absolute top-0 start-0 m-2">New</span>
                    <img src="images/a1.jpg" class="card-img-top main-img" alt="Bag">
                    <img src="images/a2.jpg" class="hover-img" alt="Bag Hover">
                </div>
                <div class="card-body text-center">
                    <h6 class="card-title">Lorem ipsum dolor sit amet</h6>
                    <p style="font-weight: bold; color: #001f3f;">$89.99</p>
                    <div class="text-warning">⭐⭐⭐⭐⭐ (42)</div>
                    <button class="custom-button w-100 mt-2 add-to-cart" data-id="1" data-name="Product Name" data-price="75.50">🛒 Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Product 2 -->
        <div class="col-md-3">
            <div class="card shadow-sm position-relative">
                <div class="position-relative">
                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                    <img src="images/b1.jpg" class="card-img-top main-img" alt="Hoodie">
                    <img src="images/b2.jpg" class="hover-img" alt="Hoodie Hover">
                </div>
                <div class="card-body text-center">
                    <h6 class="card-title">Consectetur adipiscing elit</h6>
                    <p style="font-weight: bold; color: #001f3f;">$64.99</p>
                    <span class="text-muted" style="text-decoration: line-through !important;">$79.99</span>
                    <div class="text-warning">⭐⭐⭐⭐ (28)</div>
                    <button class="custom-button w-100 mt-2 add-to-cart" data-id="1" data-name="Product Name" data-price="75.50">🛒 Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Product 3 -->
        <div class="col-md-3">
            <div class="card shadow-sm position-relative">
                <div class="position-relative">
                    <img src="images/c1.jpg" class="card-img-top main-img" alt="Jacket">
                    <img src="images/c2.jpg" class="hover-img" alt="Jacket Hover">
                </div>
                <div class="card-body text-center">
                    <h6 class="card-title">Sed do eiusmod tempor incididunt</h6>
                    <p style="font-weight: bold; color: #001f3f;">$119.00</p>
                    <div class="text-warning">⭐⭐⭐⭐⭐ (56)</div>
                    <button class="custom-button w-100 mt-2 add-to-cart" data-id="1" data-name="Product Name" data-price="75.50">🛒 Add to Cart</button>
                </div>
            </div>
        </div>

        <!-- Product 4 -->
        <div class="col-md-3">
            <div class="card shadow-sm position-relative">
                <div class="position-relative">
                    <span class="badge bg-secondary position-absolute top-0 start-0 m-2">Sold Out</span>
                    <img src="images/d1.jpg" class="card-img-top main-img" alt="Shoes">
                    <img src="images/d2.jpg" class="hover-img" alt="Shoes Hover">
                </div>
                <div class="card-body text-center">
                    <a href="{{ route('pages.products.details', ['id' => 1]) }}">
                        <h6 class="card-title">Ut labore et dolore magna aliqua</h6>
                    </a>
                    <p style="font-weight: bold; color: #001f3f;">$75.50</p>
                    <div class="text-warning">⭐⭐⭐ (15)</div>
                    <button class="btn btn-secondary w-100 mt-2" disabled>❌ Sold Out</button>
                </div>
            </div>
        </div>
    </div>
</div>

<br>
<div class="text-center my-4">
    <a href="{{ route('home') }}">
        <button class="custom-button">
            View All Products →
        </button>
    </a>
</div>

<br> <br>

<div class="newsletter-section">
    <h2 class="newsletter-title">Join Our Newsletter</h2>
    <p class="newsletter-text">
        Subscribe to get special offers, free giveaways, and once-in-a-lifetime deals.
    </p>
    <form class="newsletter-form">
        <input type="email" class="newsletter-input" placeholder="Your email address" required>
        <button type="submit" class="newsletter-button">Subscribe</button>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true
    });

    document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const product = {
            id: this.dataset.id,
            name: this.dataset.name,
            price: this.dataset.price,
            quantity: 1
        };

        // Send the Axios request to the server
        axios.post("{{ route('cart.add') }}", product, {  headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}",  // Make sure CSRF token is properly inserted
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            // On success, show a message
            alert(response.data.message);
        })
        .catch(error => {
            // On error, log the error message
            console.error('Error:', error);
        });
    });
});

</script>

@endsection
           
