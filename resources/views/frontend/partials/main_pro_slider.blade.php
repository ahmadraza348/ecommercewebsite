<div class="single-product-area">
    <div class="product_image">
        <!-- Product Image -->
        <img class="normal_img" src="{{ asset('storage/' . $item->front_image) }}" alt="">
        <img class="hover_img" src="{{ asset('storage/' . $item->back_image) }}" alt="">

        <!-- Product Badge -->
        <div class="product_badge">
            <span>{{ $badge }}</span>
        </div>

        @php
            $percentageOff = 0;
            if ($item->previous_price > 0) {
                $percentageOff = round((($item->previous_price - $item->current_price) / $item->previous_price) * 100, 0);
            }
        @endphp

        @if (isset($previous_price) && $previous_price)
            <div class="sale_off_badge">
                <span>{{ round($percentageOff, 2) }} % OFF</span>
            </div>
        @endif


        {{-- <!-- Wishlist -->
        <div class="product_wishlist">
            <a href="wishlist.html"><i class="icofont-heart"></i></a>
        </div>

        <!-- Compare -->
        <div class="product_compare">
            <a href="compare.html"><i class="icofont-exchange"></i></a>
        </div> --}}



    </div>

    <!-- Product Description -->
    <div class="product_description">
        <!-- Add to cart -->
        {{-- <div class="product_add_to_cart">
            <a href="#"><i class="icofont-shopping-cart"></i> Add to Cart</a>
        </div> --}}

        <!-- Quick View -->
        <div class="product_quick_view">
            <a href="{{ route('product-details', ['id' => $item->id]) }}"><i class="icofont-eye-alt"></i>
                View Details</a>
        </div>

        <p class="brand_name">{{ $item->category->name }}</p>
        <a href="{{ route('product-details', ['id' => $item->id]) }}">{{ $item->name }}</a>
        <h6 class="product-price">${{ $item->current_price }}
            @if (isset($previous_price) && $previous_price)
                <span>
                    ${{ $item->previous_price }}
                </span>
            @endif
        </h6>

        <div class="product_rating">
            <i class="fa fa-star" aria-hidden="true"></i>
            <i class="fa fa-star" aria-hidden="true"></i>
            <i class="fa fa-star" aria-hidden="true"></i>
            <i class="fa fa-star" aria-hidden="true"></i>
            <i class="fa fa-star" aria-hidden="true"></i>
        </div>
    </div>
</div>
