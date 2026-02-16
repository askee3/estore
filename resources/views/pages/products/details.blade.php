@extends('layouts.app')

@section('title', $product->meta_title ?? $product->name)
@section('meta_description')
    <meta name="description" content="{{ $product->meta_description ?? Str::limit(strip_tags($product->description), 150) }}">
    <link rel="canonical" href="{{ url()->current() }}">
@endsection

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-transparent p-0 mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            @if(!empty($product->category->name))
                <li class="breadcrumb-item"><a href="{{ route('pages.products.index', ['category' => $product->category->id]) }}">{{ $product->category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-lg-6">
            <div class="card product-main shadow-sm border-0 rounded-4 overflow-hidden position-relative">
                <figure class="m-0">
                    <img id="product-image" src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}" loading="lazy">
                </figure>

                @if(isset($product->discount_percent) && $product->discount_percent > 0)
                    <div class="ribbon bg-danger text-white position-absolute" aria-hidden="true">-{{ $product->discount_percent }}%</div>
                @endif
            </div>

            <!-- small gallery placeholder (keeps layout consistent) -->
            @if(!empty($product->gallery) && is_array($product->gallery))
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    @foreach(array_slice($product->gallery, 0, 4) as $g)
                        <button class="btn p-0 border-0 bg-transparent thumb-btn" type="button" aria-label="View image" data-src="{{ asset('storage/' . $g) }}">
                            <img src="{{ asset('storage/' . $g) }}" alt="" class="rounded" style="height:60px; width:80px; object-fit:cover;">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="col-lg-6">
            <h1 class="fw-bold text-dark mb-2">{{ $product->name }}</h1>

            @if(isset($product->rating))
                <div class="d-flex align-items-center mb-3">
                    <div class="star-rating me-2" aria-hidden="true">
                        @for($i=1;$i<=5;$i++)
                            @if($i <= floor($product->rating))
                                <i class="bi bi-star-fill text-warning"></i>
                            @elseif($i - $product->rating < 1)
                                <i class="bi bi-star-half text-warning"></i>
                            @else
                                <i class="bi bi-star text-warning"></i>
                            @endif
                        @endfor
                    </div>
                    <small class="text-muted">({{ number_format($product->rating,1) }})</small>
                </div>
            @endif

            <!-- Price + stock -->
            <div class="d-flex align-items-center mb-3 gap-3">
                <div class="price mb-0">
                    <div class="current h4 mb-0">${{ number_format($product->price, 2) }}</div>
                    @if(isset($product->old_price) && $product->old_price > $product->price)
                        <div class="old text-muted ms-2">${{ number_format($product->old_price, 2) }}</div>
                        <div class="savings ms-2">Save {{ round((($product->old_price - $product->price)/$product->old_price)*100) }}%</div>
                    @elseif(isset($product->discount_percent) && $product->discount_percent > 0)
                        <div class="savings ms-2">Save {{ $product->discount_percent }}%</div>
                    @endif
                </div>

                @if(isset($product->stock))
                    <div aria-live="polite">
                        @if($product->stock > 10)
                            <span class="badge bg-success stock-badge"><i class="bi bi-check-lg"></i> In stock: {{ $product->stock }}</span>
                        @elseif($product->stock > 0)
                            <span class="badge bg-warning text-dark stock-badge"><i class="bi bi-exclamation-triangle"></i> Low stock: {{ $product->stock }}</span>
                        @else
                            <span class="badge bg-danger stock-badge"><i class="bi bi-x-lg"></i> Out of stock</span>
                        @endif
                    </div>
                @endif

                @if(!empty($product->sku))
                    <span class="badge sku-badge">SKU: {{ $product->sku }}</span>
                @endif
            </div>

            <p class="text-muted fs-5 mb-4">{{ $product->description }}</p>

            <!-- Action row: quantity + add to cart -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="input-group quantity-group w-auto" role="group" aria-label="Quantity selector">
                    <button class="btn btn-outline-secondary btn-quantity" type="button" id="dec-qty" aria-label="Decrease quantity">-</button>
                    <input type="number" id="quantity" class="form-control text-center" value="1" min="1" max="{{ max(1, $product->stock ?? 1) }}" style="width:96px;" aria-label="Quantity">
                    <button class="btn btn-outline-secondary btn-quantity" type="button" id="inc-qty" aria-label="Increase quantity">+</button>
                </div>

                <form id="add-to-cart-form" action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="quantity" id="form-quantity" value="1">
                    <button class="btn btn-primary btn-lg rounded-pill shadow-lg" id="add-to-cart" @if(isset($product->stock) && $product->stock == 0) disabled aria-disabled="true" @endif>
                        <i class="bi bi-cart-plus me-2" aria-hidden="true"></i> Add to Cart
                    </button>
                </form>

                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg rounded-pill shadow-sm">
                    <i class="bi bi-arrow-left me-2"></i> Back
                </a>
            </div>

            <!-- Additional Product Details as chips -->
            <div class="mb-4">
                <div class="d-flex flex-wrap gap-2">
                    @if(!empty($product->category->name))
                        <span class="chip">Category: {{ $product->category->name }}</span>
                    @endif
                    @if(!empty($product->weight))
                        <span class="chip">Weight: {{ $product->weight }} {{ $product->weight_unit ?? 'kg' }}</span>
                    @endif
                    @if(!empty($product->dimensions))
                        <span class="chip">Dimensions: {{ $product->dimensions }}</span>
                    @endif
                    @if(!empty($product->tags) && count($product->tags))
                        <span class="chip">Tags: {{ collect($product->tags)->pluck('name')->implode(', ') }}</span>
                    @endif
                    @if(!empty($product->created_at))
                        <span class="chip muted">Added: {{ $product->created_at->format('M d, Y') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related products -->
    <section class="mt-5">
        <h2 class="fw-bold text-center mb-4">Related Products</h2>
        <div class="row g-4">
            @foreach ($relatedProducts as $relatedProduct)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden product-card position-relative">
                    <div class="card-img-top overflow-hidden position-relative">
                        <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img product-image" alt="{{ $relatedProduct->name }}" loading="lazy">
                        <div class="overlay d-flex flex-column justify-content-between p-3">
                            <div>
                                @if(isset($relatedProduct->rating))
                                    <div class="star-rating small mb-1" aria-hidden="true">
                                        @for($i=1;$i<=5;$i++)
                                            @if($i <= floor($relatedProduct->rating))
                                                <i class="bi bi-star-fill text-warning"></i>
                                            @elseif($i - $relatedProduct->rating < 1)
                                                <i class="bi bi-star-half text-warning"></i>
                                            @else
                                                <i class="bi bi-star text-warning"></i>
                                            @endif
                                        @endfor
                                    </div>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-white text-dark">${{ number_format($relatedProduct->price, 2) }}</span>
                                @if(isset($relatedProduct->stock))
                                    @if($relatedProduct->stock > 5)
                                        <span class="badge bg-success">In stock</span>
                                    @elseif($relatedProduct->stock > 0)
                                        <span class="badge bg-warning text-dark">Low</span>
                                    @else
                                        <span class="badge bg-danger">Out</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                        @if(isset($relatedProduct->discount_percent) && $relatedProduct->discount_percent > 0)
                            <div class="ribbon small bg-danger position-absolute">-{{ $relatedProduct->discount_percent }}%</div>
                        @endif
                    </div>

                    <div class="card-body text-center">
                        <h5 class="card-title text-dark fw-semibold mb-1">{{ $relatedProduct->name }}</h5>
                        <p class="card-text text-muted small mb-2">{{ $relatedProduct->category->name ?? '' }}</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('pages.products.details', $relatedProduct->id) }}" class="btn btn-outline-dark btn-sm rounded-pill">
                                View
                            </a>
                            <form action="{{ route('cart.add', $relatedProduct->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-primary btn-sm rounded-pill" @if(isset($relatedProduct->stock) && $relatedProduct->stock==0) disabled @endif>
                                    Quick Add
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</div>

<!-- Toast (feedback) -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <div id="cart-toast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" style="display:none;">
        <div class="d-flex">
            <div class="toast-body">
                Added to cart
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@endsection

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    :root{
        --primary: #1f6f3b;
        --muted: #6b7280;
        --card-radius: 12px;
    }

    .container.py-5 { padding-top:3.5rem; padding-bottom:3.5rem; }

    .card.product-main {
        border: none;
        border-radius: var(--card-radius);
        overflow: hidden;
        background: linear-gradient(180deg, rgba(247,251,248,0.9), #fff);
        box-shadow: 0 10px 30px rgba(20,30,20,0.06);
    }
    #product-image { width:100%; height:520px; object-fit:cover; transition: transform .45s ease; }
    .card.product-main:hover #product-image { transform: scale(1.02); }

    .price .current { font-size:1.6rem; font-weight:800; color: var(--primary); }
    .price .old { font-size:.95rem; color: var(--muted); text-decoration: line-through; opacity: .9; }
    .price .savings { background:#e9f8ef; color:#0b4e28; padding:4px 8px; border-radius:999px; font-weight:700; font-size:.85rem; }

    .stock-badge { font-weight:700; padding:6px 10px; border-radius:12px; display:inline-flex; gap:.5rem; align-items:center; }
    .sku-badge { background: rgba(255,255,255,0.7); border:1px solid rgba(0,0,0,0.04); color:var(--muted); padding:6px 10px; border-radius:12px; }

    .chip { background:#fbfdf9; border-radius:999px; padding:8px 12px; color:#374151; font-size:.9rem; border:1px solid rgba(0,0,0,0.03); }

    .btn-primary { background: linear-gradient(180deg, var(--primary), #15562a); border-color: rgba(0,0,0,0.06); box-shadow: 0 8px 20px rgba(31,111,59,0.12); }
    .btn-outline-secondary { border-radius: 999px; padding:10px 14px; }

    .quantity-group .form-control { width:96px; border-radius:8px; padding:8px 6px; font-weight:600; text-align:center; }
    .btn-quantity { width:40px; border-radius:8px; }

    .product-card { border-radius:12px; transition: transform .28s ease, box-shadow .28s ease; overflow:hidden; }
    .product-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(10,20,10,0.08); }
    .product-card .product-image { width:100%; height:200px; object-fit:cover; transition: transform .4s ease; }
    .product-card:hover .product-image { transform: scale(1.06); }

    .product-card .overlay { position:absolute; inset:0; display:flex; flex-direction:column; justify-content:space-between; padding:12px; pointer-events:none; background: linear-gradient(180deg, rgba(0,0,0,0) 45%, rgba(0,0,0,0.46) 100%); opacity:0; transition: opacity .2s ease; }
    .product-card:hover .overlay { opacity:1; pointer-events:auto; }

    .muted { color:var(--muted); }

    @media (max-width: 768px) {
        #product-image { height:360px; }
        .product-card .product-image { height:160px; }
        .price .current { font-size:1.25rem; }
    }
</style>

<!-- Structured data for improved SEO -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "{{ $product->name }}",
  "image": "{{ asset('storage/' . $product->image) }}",
  "description": "{{ Str::limit(strip_tags($product->description), 250) }}",
  "sku": "{{ $product->sku ?? '' }}",
  "offers": {
    "@type": "Offer",
    "priceCurrency": "USD",
    "price": "{{ number_format($product->price, 2) }}",
    "availability": "{{ isset($product->stock) && $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}",
    "url": "{{ url()->current() }}"
  }
}
</script>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dec = document.getElementById('dec-qty');
    const inc = document.getElementById('inc-qty');
    const qty = document.getElementById('quantity');
    const formQty = document.getElementById('form-quantity');
    const addBtn = document.getElementById('add-to-cart');
    const addForm = document.getElementById('add-to-cart-form');
    const max = parseInt(qty.getAttribute('max')) || 9999;
    const thumbBtns = document.querySelectorAll('.thumb-btn');
    const productImage = document.getElementById('product-image');
    const toastEl = document.getElementById('cart-toast');

    // Quantity controls
    dec?.addEventListener('click', () => {
        qty.value = Math.max(1, parseInt(qty.value || 1) - 1);
        formQty.value = qty.value;
    });
    inc?.addEventListener('click', () => {
        qty.value = Math.min(max, parseInt(qty.value || 1) + 1);
        formQty.value = qty.value;
    });
    qty?.addEventListener('change', () => {
        let v = parseInt(qty.value || 1);
        if (isNaN(v) || v < 1) v = 1;
        if (v > max) v = max;
        qty.value = v;
        formQty.value = v;
    });

    // Thumbnail quick-swap
    thumbBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const src = btn.getAttribute('data-src');
            if (src) {
                productImage.src = src;
            }
        });
    });

    // Add to cart with fetch + fallback to normal POST
    addForm?.addEventListener('submit', function (e) {
        if (!window.fetch) return; // allow normal submission if Fetch not available
        e.preventDefault();
        if (addBtn.disabled) return;
        addBtn.disabled = true;
        const originalHtml = addBtn.innerHTML;
        addBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Adding...';

        const quantity = parseInt(qty.value || 1);
        const fd = new FormData();
        fd.append('quantity', quantity);
        fd.append('_token', '{{ csrf_token() }}');

        fetch(this.action, {
          method: 'POST',
          body: fd,
          headers: {
            'Accept': 'application/json'
          }
        }).then(async r => {
            if (r.ok) {
                // show toast
                if (toastEl) {
                    toastEl.style.display = 'block';
                    // Simple hide after 2.5s
                    setTimeout(()=> toastEl.style.display = 'none', 2500);
                } else {
                    alert('Added to cart');
                }
            } else {
                const text = await r.text().catch(()=>null);
                console.error('Add to cart error', text);
                alert('Failed to add to cart' + (text ? ': ' + text : ''));
            }
        }).catch((err) => {
            console.error('Network error', err);
            alert('Network error while adding to cart');
        }).finally(() => {
            addBtn.disabled = false;
            addBtn.innerHTML = originalHtml;
        });
    });
});
</script>
@endsection
