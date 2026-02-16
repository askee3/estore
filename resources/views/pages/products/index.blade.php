@extends('layouts.app')

@section('content')
<style>
    :root{
        --accent:#4f46e5;
        --muted:#6b7280;
        --card-bg: #ffffff;
        --glass: rgba(255,255,255,0.6);
    }

    /* Page banner */
    .banner{
        background: linear-gradient(90deg, rgba(79,70,229,0.08), rgba(59,130,246,0.03));
        border-radius: 12px;
        padding: 18px;
        display:flex;
        gap:16px;
        align-items:center;
        margin-bottom:28px;
        box-shadow: 0 6px 20px rgba(16,24,40,0.06);
    }
    .banner .left{
        flex:1;
        min-width: 160px;
    }
    .banner .left img{
        width:100%;
        max-height:220px;
        object-fit:cover;
        border-radius:10px;
        box-shadow:0 8px 30px rgba(79,70,229,0.08);
    }
    .banner .meta{
        flex:2;
        padding:8px 12px;
    }
    .banner h2{ margin:0 0 6px 0; color:var(--accent); font-weight:700; }
    .banner p{ margin:0; color:var(--muted); }

    /* Controls */
    .controls{
        display:flex;
        gap:12px;
        align-items:center;
        margin-bottom:18px;
    }
    .controls .form-control, .controls .btn{
        height:44px;
    }

    /* Product grid & card */
    .product-grid{ display:grid; grid-template-columns: repeat(auto-fit, minmax(230px,1fr)); gap:20px; }
    .product-card{
        background: linear-gradient(180deg, var(--card-bg) 0%, #fbfbff 100%);
        border-radius:12px;
        overflow:hidden;
        position:relative;
        transition: transform .25s ease, box-shadow .25s ease;
        box-shadow: 0 6px 18px rgba(15,23,42,0.06);
        display:flex; flex-direction:column;
        height:100%;
    }
    .product-card:hover{ transform: translateY(-6px); box-shadow: 0 18px 40px rgba(15,23,42,0.12); }

    .product-card .img-wrap{
        position:relative;
        height:180px;
        overflow:hidden;
        background: linear-gradient(135deg, rgba(99,102,241,0.04), rgba(99,102,241,0.01));
    }
    .product-card img{
        width:100%; height:100%; object-fit:cover; display:block; transition: transform .35s ease;
    }
    .product-card:hover img{ transform: scale(1.06); }

    .badge-price{
        position:absolute; right:12px; top:12px;
        background: linear-gradient(90deg, var(--accent), #06b6d4);
        color:#fff; padding:6px 10px; border-radius:999px; font-weight:600; font-size:0.9rem;
        box-shadow:0 6px 18px rgba(79,70,229,0.15);
    }

    .card-body{
        padding:14px;
        display:flex;
        flex-direction:column;
        gap:8px;
        flex:1;
    }
    .product-title{ font-size:1.02rem; font-weight:700; color:#0f172a; margin:0; }
    .product-desc{ color:var(--muted); font-size:0.88rem; margin:0; min-height:44px; }
    .meta-row{ display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:auto; }

    .stock-badge{
        padding:6px 10px; border-radius:999px; font-weight:600; font-size:0.85rem;
    }
    .stock-in{ background:#ecfdf5; color:#065f46; }
    .stock-out{ background:#fff7ed; color:#92400e; }

    .card-actions{
        display:flex; gap:8px; margin-top:8px;
    }
    .btn-outline{
        border:1px solid rgba(15,23,42,0.08);
    }

    /* small rating */
    .stars{ color:#f59e0b; font-size:0.95rem; }

    /* footer note */
    .products-empty{ text-align:center; padding:40px 0; color:var(--muted); }

    @media (max-width:576px){
        .banner{ flex-direction:column; align-items:flex-start; }
        .banner .left img{ max-height:160px; }
    }
</style>

<div class="container py-5">
    <div class="banner">
        <div class="left">
        </div>
        <div class="meta">
            <h2>Curated Products</h2>
            <p>Discover our latest collection — crafted with quality in mind. Filter, preview and manage products quickly from this dashboard.</p>
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('products.create') }}" class="btn btn-primary">Add New Product</a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-outline">Refresh</a>
            </div>
        </div>
    </div>

    <div class="controls mb-3">
        <form class="d-flex w-100" method="GET" action="{{ route('products.index') }}">
            <input name="q" value="{{ request('q') }}" class="form-control me-2" type="search" placeholder="Search products by name or description">
            <select name="sort" class="form-select me-2" style="max-width:160px;">
                <option value="">Sort</option>
                <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="stock" {{ request('sort')=='stock' ? 'selected' : '' }}>Stock</option>
            </select>
            <button class="btn btn-outline-secondary" type="submit">Apply</button>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="products-empty">
            <h4>No products found</h4>
            <p>Try adjusting your filters or add a new product.</p>
        </div>
    @else
    <div class="product-grid">
        @foreach($products as $product)
            <div class="product-card">
                <div class="img-wrap">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <img src="{{ asset('images/default-product.jpg') }}" alt="{{ $product->name }}">
                    @endif

                    <div class="badge-price">${{ number_format($product->price,2) }}</div>
                </div>

                <div class="card-body">
                    <div>
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <p class="product-desc">{{ \Illuminate\Support\Str::limit($product->description, 110) }}</p>
                    </div>

                    <div class="meta-row">
                        <div>
                            <span class="stars" title="rating">★★★★★</span>
                            <div class="text-muted small">Reviews: {{ $product->reviews_count ?? '—' }}</div>
                        </div>

                        <div class="text-end">
                            <div class="stock-badge {{ $product->quantity > 0 ? 'stock-in' : 'stock-out' }}">
                                {{ $product->quantity > 0 ? $product->quantity . ' in stock' : 'Out of stock' }}
                            </div>
                        </div>
                    </div>

                    <div class="card-actions">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning w-100">Edit</a>

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-primary w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#quickViewModal"
                            data-name="{{ e($product->name) }}"
                            data-desc="{{ e($product->description) }}"
                            data-price="{{ number_format($product->price,2) }}"
                            data-image="{{ $product->image ? asset('storage/' . $product->image) : asset('images/default-product.jpg') }}"
                            data-qty="{{ $product->quantity }}"
                        >Quick View</button>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger w-100">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        @if(method_exists($products, 'links'))
            @if(method_exists($products, 'withQueryString'))
                {{ $products->withQueryString()->links() }}
            @else
                {{ $products->links() }}
            @endif
        @endif
    </div>
    @endif
</div>

<!-- Quick View Modal -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="quickViewLabel">Product preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
            <div class="col-md-6">
                <img id="qv-image" src="" alt="" class="img-fluid rounded" style="max-height:360px; width:100%; object-fit:cover;">
            </div>
            <div class="col-md-6">
                <h4 id="qv-name" class="mb-2"></h4>
                <p id="qv-desc" class="text-muted small"></p>
                <p class="mt-3"><strong>Price:</strong> $<span id="qv-price"></span></p>
                <p><strong>Stock:</strong> <span id="qv-qty"></span></p>
                <div class="mt-4">
                    <a href="#" id="qv-edit" class="btn btn-primary">Edit product</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
    (function(){
        const modal = document.getElementById('quickViewModal');
        if(!modal) return;
        modal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if(!btn) return;
            const name = btn.getAttribute('data-name') || '';
            const desc = btn.getAttribute('data-desc') || '';
            const price = btn.getAttribute('data-price') || '';
            const img = btn.getAttribute('data-image') || '';
            const qty = btn.getAttribute('data-qty') || '';

            modal.querySelector('#qv-name').textContent = name;
            modal.querySelector('#qv-desc').textContent = desc;
            modal.querySelector('#qv-price').textContent = price;
            modal.querySelector('#qv-image').src = img;
            modal.querySelector('#qv-qty').textContent = qty;

            // set edit link (assumes resource id present in parent row via route)
            // try to infer product id from existing sibling forms/actions by matching image src - fallback disabled.
            // For explicit edit link, Edit button on card is primary.
            modal.querySelector('#qv-edit').href = btn.closest('.product-card')?.querySelector('a.btn-warning')?.href || '#';
        });
    })();
</script>
@endsection