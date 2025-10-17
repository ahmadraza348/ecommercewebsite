@extends('frontend.front-layouts.layout')

@section('content')
    <!-- Welcome Slides Area -->
    <section class="welcome_area">
        <div class="welcome_slides owl-carousel">
            <!-- Single Slide -->
            @foreach ($Home_slider as $item)
                {{-- @dump($item->image) --}}
                <div class="single_slide bg-img" style="background-image: url({{ Storage::url($item->image) }});">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <div class="col-7 col-md-8">
                                <div class="welcome_slide_text">
                                    <p data-animation="fadeInUp" data-delay="0">Special Offers</p>
                                    <h2 data-animation="fadeInUp" data-delay="300ms">{{ $item->title }}</h2>
                                    <h4 data-animation="fadeInUp" data-delay="600ms">{{ $item->description }}</h4>
                                    <a href="{{ $item->link }}" class="btn btn-primary" data-animation="fadeInUp"
                                        data-delay="1s">Buy
                                        Now</a>
                                </div>
                            </div>
                            <div class="col-5 col-md-4">
                                <div class="welcome_slide_image">
                                    <img src="img/bg-img/slide-1.png" alt="" data-animation="bounceInUp"
                                        data-delay="500ms">
                                    <div class="discount_badge" data-animation="bounceInDown" data-delay="1.2s">
                                        <span>Buy<br>Now</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </section>
    <!-- Welcome Slides Area -->





    <!-- Top Catagory Area -->
    <div class="top_catagory_area mt-50 clearfix">
        <div class="container">
            <div class="row">
                <!-- Single Catagory -->
                <div class="col-12 col-md-4">
                    <div class="single_catagory_area mt-50">
                        <a href="#">
                            <img src="{{ asset('front-theme/img/bg-img/c1.jpg') }}" alt="">
                        </a>
                    </div>
                </div>

                <!-- Single Catagory -->
                <div class="col-12 col-md-4">
                    <div class="single_catagory_area mt-50">
                        <a href="#">
                            <img src="{{ asset('front-theme/img/bg-img/c2.jpg') }}" alt="">
                        </a>
                    </div>
                </div>

                <!-- Single Catagory -->
                <div class="col-12 col-md-4">
                    <div class="single_catagory_area mt-50">
                        <a href="#">
                            <img src="{{ asset('front-theme/img/bg-img/c3.jpg') }}" alt="">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Top Catagory Area -->



    <!-- New Arrivals Area -->
    @if ($latest_product->isNotEmpty())
        <section class="new_arrivals_area section_padding_100 clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section_heading new_arrivals">
                            <h5>New Arrivals</h5>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="new_arrivals_slides owl-carousel">

                            @foreach ($latest_product as $item)
                                @include('frontend.partials.main_pro_slider', ['badge' => 'Latest'])
                            @endforeach


                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- New Arrivals Area -->
    @if ($featured_product->isNotEmpty())
        <!-- Featured Products Area -->
        <section class="featured_product_area">
            <div class="container">
                <div class="row">
                    <!-- Featured Offer Area -->
                    <div class="col-12 col-lg-6">
                        <div class="featured_offer_area d-flex align-items-center"
                            style="background-image: url(front-theme/img/bg-img/fea_offer.jpg);">
                            <div class="featured_offer_text">
                                <p>Summer 2018</p>
                                <h2>30% OFF</h2>
                                <h4>All kid’s items</h4>
                                <a href="#" class="btn btn-primary btn-sm mt-3">Shop Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Product Area -->
                    <div class="col-12 col-lg-6">
                        <div class="section_heading featured">
                            <h5>Featured Products</h5>
                        </div>

                        <!-- Featured Product Slides -->
                        <div class="featured_product_slides owl-carousel">
                            <!-- Single Product -->

                            @foreach ($featured_product as $item)
                                @include('frontend.partials.main_pro_slider', ['badge' => 'Featured'])
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Featured Products Area -->
    @endif



    <!-- New Arrivals Area -->
    @if ($best_product->isNotEmpty())
        <section class="new_arrivals_area section_padding_100 clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section_heading new_arrivals">
                            <h5>Best Products</h5>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="new_arrivals_slides owl-carousel">

                            @foreach ($best_product as $item)
                                @include('frontend.partials.main_pro_slider', ['badge' => 'Best'])
                            @endforeach


                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif



    <!-- Best Rated/Onsale/Top Sale Product Area -->
    @if ($featured_category->isNotEmpty())
        <section class="best_rated_onsale_top_sellares mb-5">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section_heading new_arrivals">
                            <h5>Featured Categories</h5>
                        </div>
                        <div class="tabs_area">
                            <!-- Tabs -->
                            <ul class="nav nav-tabs" role="tablist" id="product-tab">
                                @foreach ($featured_category as $category_tab)
                                    <li class="nav-item">
                                        <a href="#{{ $category_tab->slug }}"
                                            class="nav-link {{ $loop->index == 0 ? 'show active' : '' }}" data-toggle="tab"
                                            role="tab">
                                            {{ $category_tab->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="tab-content">
                                @foreach ($featured_category as $category_tab)
                                    <div role="tabpanel" style="display: none;"
                                        class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}"
                                        id="{{ $category_tab->slug }}">
                                        @foreach ($category_tab->products()->where('status', 1)->take(6)->get() as $product)
                                            <div class="col-12 col-sm-6 col-lg-4">
                                                <div class="single_top_sellers">
                                                    <div class="top_seller_image">
                                                        <img src="{{ asset('storage/' . $product->front_image) }}"
                                                            alt="Top-Sellers">
                                                    </div>
                                                    <div class="top_seller_desc">
                                                        <h5>{{ $product->name }}</h5>
                                                        <h6>${{ $product->current_price }}
                                                            <span>${{ $product->previous_price }}</span>
                                                        </h6>
                                                        <div class="top_seller_product_rating mb-15">
                                                            <i class="fa fa-star" aria-hidden="true"></i>
                                                            <i class="fa fa-star" aria-hidden="true"></i>
                                                            <i class="fa fa-star" aria-hidden="true"></i>
                                                            <i class="fa fa-star" aria-hidden="true"></i>
                                                            <i class="fa fa-star" aria-hidden="true"></i>
                                                        </div>

                                                        <!-- Info -->
                                                        <div
                                                            class="ts-seller-info mt-3 d-flex align-items-center justify-content-between">
                                                            <!-- Add to cart -->
                                                            {{-- <div class="ts_product_add_to_cart">
                                                                <a href="#" data-toggle="tooltip"
                                                                    data-placement="top" title="Add To Cart"><i
                                                                        class="icofont-shopping-cart"></i></a>
                                                            </div> --}}

                                                            {{-- <!-- Wishlist -->
                                                            <div class="ts_product_wishlist">
                                                                <a href="wishlist.html" data-toggle="tooltip"
                                                                    data-placement="top" title="Wishlist"><i
                                                                        class="icofont-heart"></i></a>
                                                            </div>

                                                            <!-- Compare -->
                                                            <div class="ts_product_compare">
                                                                <a href="compare.html" data-toggle="tooltip"
                                                                    data-placement="top" title="Compare"><i
                                                                        class="icofont-exchange"></i></a>
                                                            </div> --}}

                                                            <!-- Quick View -->
                                                            <div class="ts_product_quick_view">
                                                                <a
                                                                    href="{{ route('product-details', ['id' => $product->id]) }}"><i
                                                                        class="icofont-eye-alt"></i></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Best Rated/Onsale/Top Sale Product Area -->

    <!-- Offer Area -->
    <section class="offer_area">
        <div class="container">
            <div class="row">
                <!-- Beach Offer -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="beach_offer_area mb-4 mb-md-0">
                        <img src="{{ asset('front-theme/img/product-img/beach.png') }}" alt="beach-offer">
                        <div class="beach_offer_info">
                            <p>Upto 70% OFF</p>
                            <h3>Beach Item</h3>
                            <a href="#" class="btn btn-primary btn-sm mt-15">SHOP NOW</a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <!-- Apparels Offer -->
                    <div class="apparels_offer_area">
                        <img src="{{ asset('front-theme/img/product-img/apparels.jpg') }}" alt="Beach-Offer">
                        <div class="apparels_offer_info d-flex align-items-center">
                            <div class="apparels-offer-content">
                                <h4>Apparel &amp; <br><span>Garments</span></h4>
                                <a href="#" class="btn">Buy Now <i class="icofont-rounded-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Deals of the Week -->
                    <div class="weekly_deals_area mt-30">
                        <img src="{{ asset('front-theme/img/product-img/weekly-offer.jpg') }}" alt="weekly-deals">
                        <div class="weekly_deals_info">
                            <h4>Deals of the Week</h4>
                            <div class="deals_timer">
                                <ul data-countdown="2021/02/14 14:21:38">
                                    <!-- Please use event time this format: YYYY/MM/DD hh:mm:ss -->
                                    <li><span class="days">00</span>days</li>
                                    <li><span class="hours">00</span>hours</li>
                                    <li class="d-block blank-timer"></li>
                                    <li><span class="minutes">00</span>min</li>
                                    <li><span class="seconds">00</span>sec</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 col-lg-12">
                            <!-- Elect Offer -->
                            <div class="elect_offer_area mt-30 mt-lg-0">
                                <img src="{{ asset('front-theme/img/product-img/elect.jpg') }}" alt="Elect-Offer">
                                <div class="elect_offer_info d-flex align-items-center">
                                    <div class="elect-offer-content">
                                        <h4>Electronics</h4>
                                        <a href="#" class="btn">Buy Now <i
                                                class="icofont-rounded-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-12">
                            <!-- Backpack Offer -->
                            <div class="backpack_offer_area mt-30">
                                <img src="{{ asset('front-theme/img/product-img/backpack.jpg') }}" alt="Backpack-Offer">
                                <div class="backpack_offer_info">
                                    <h4>Backpacks</h4>
                                    <a href="#" class="btn">Buy Now <i class="icofont-rounded-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Offer Area End -->

    <!-- Popular Brands Area -->
    @if (!empty($brands))
        <section class="popular_brands_area section_padding_100">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="popular_section_heading mb-50">
                            <h5>Popular Brands</h5>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="popular_brands_slide owl-carousel">
                            @foreach ($brands as $item)
                                <div class="single_brands">
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Popular Brands Area -->

    <!-- Special Featured Area -->
    <section class="special_feature_area pt-5">
        <div class="container">
            <div class="row">
                <!-- Single Feature Area -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="single_feature_area mb-5 d-flex align-items-center">
                        <div class="feature_icon">
                            <i class="icofont-ship"></i>
                            <span><i class="icofont-check-alt"></i></span>
                        </div>
                        <div class="feature_content">
                            <h6>Free Shipping</h6>
                            <p>For orders above $100</p>
                        </div>
                    </div>
                </div>

                <!-- Single Feature Area -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="single_feature_area mb-5 d-flex align-items-center">
                        <div class="feature_icon">
                            <i class="icofont-box"></i>
                            <span><i class="icofont-check-alt"></i></span>
                        </div>
                        <div class="feature_content">
                            <h6>Happy Returns</h6>
                            <p>7 Days free Returns</p>
                        </div>
                    </div>
                </div>

                <!-- Single Feature Area -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="single_feature_area mb-5 d-flex align-items-center">
                        <div class="feature_icon">
                            <i class="icofont-money"></i>
                            <span><i class="icofont-check-alt"></i></span>
                        </div>
                        <div class="feature_content">
                            <h6>100% Money Back</h6>
                            <p>If product is damaged</p>
                        </div>
                    </div>
                </div>

                <!-- Single Feature Area -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="single_feature_area mb-5 d-flex align-items-center">
                        <div class="feature_icon">
                            <i class="icofont-live-support"></i>
                            <span><i class="icofont-check-alt"></i></span>
                        </div>
                        <div class="feature_content">
                            <h6>Dedicated Support</h6>
                            <p>We provide support 24/7</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Special Featured Area -->


    {{-- @push('scripts')
        <script>
            // JavaScript code to handle the tab switching and product visibility
            $(document).ready(function() {
                // Function to show/hide tab panes based on selected tab
                function showTab(tabId) {
                    $(".").hide();
                    $("#" + tabId).css("display", "flex").css("flex-wrap", "wrap");
                }

                // Add click event listener to each tab link
                $(".nav-link").on("click", function() {
                    const tabId = $(this).attr("href").replace("#", "");
                    showTab(tabId);
                });

                // Show the first tab initially
                showTab("{{ $featured_category->first()->slug }}");
            });
        </script>
    @endpush --}}
    @push('scripts')
        <script>
            // JavaScript code to handle the tab switching and product visibility
            $(document).ready(function() {
                // Function to show/hide tab panes based on selected tab
                function showTab(tabId) {
                    $(".tab-pane").hide();
                    $("#" + tabId).css("display", "flex").css("flex-wrap", "wrap");
                }

                // Add click event listener to each tab link
                $(".nav-link").on("click", function() {
                    const tabId = $(this).attr("href").replace("#", "");
                    showTab(tabId);
                });

                // Show the first tab initially if there are featured categories
                @if (!$featured_category->isEmpty())
                    showTab("{{ $featured_category->first()->slug }}");
                @endif
            });
        </script>
    @endpush

@endsection
