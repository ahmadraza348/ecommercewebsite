<div class="single-product-area mb-30">
    <div class="product_image">
        <!-- Product Image -->
        <img class="normal_img" src="{{ asset('storage/' . $item->front_image) }}" alt="">
        <img class="hover_img" src="{{ asset('storage/' . $item->back_image) }}" alt="">

        <!-- Product Badge -->
        {{-- <div class="product_badge">
            <span>New</span>
        </div> --}}

        <!-- Wishlist -->
        {{-- <div class="product_wishlist">
            <a href="wishlist.html"><i class="icofont-heart"></i></a>
        </div> --}}

        <!-- Compare -->
        {{-- <div class="product_compare">
            <a href="compare.html"><i class="icofont-exchange"></i></a>
        </div> --}}
    </div>

    <!-- Product Description -->
    <div class="product_description">
        <!-- Add to cart -->
        {{-- <div class="product_add_to_cart">
            <a href="#"><i class="icofont-shopping-cart"></i> Add to
                Cart</a>
        </div> --}}

        <!-- Quick View -->
        <div class="product_quick_view">
            <a href="{{ route('product-details', ['id' => $item->id]) }}"><i class="icofont-eye-alt"></i> View
                Details</a>
        </div>

        <p class="brand_name">{{ $item->category->name }}</p>
        <a href="{{ route('product-details', ['id' => $item->id]) }}">{{ $item->name }}</a>
        <h6 class="product-price">${{ $item->current_price }}</h6>

        @if (isset($listView) && $listView)
            <p class="product-short-desc">{{ $item->short_description }}</p>
        @endif

    </div>
</div>
