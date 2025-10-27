<header class="header_area">
    <!-- Top Header Area -->
    <div class="top-header-area">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="welcome-note">
                        <span class="popover--text" data-toggle="popover"
                            data-content="Welcome to Bigshop ecommerce template."><i
                                class="icofont-info-square"></i></span>
                        <!-- <span class="text"> -->
                            <marquee behavior="" direction="">Welcome to Raza Ecommerce Store</marquee>
                             
                            <!-- </span> -->
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Main Menu -->
    <div class="bigshop-main-menu">
        <div class="container">
            <div class="classy-nav-container breakpoint-off">
                <nav class="classy-navbar" id="bigshopNav">

                    <!-- Nav Brand -->
                    <a href="{{ url('/') }}" class="nav-brand"><img
                            src="{{ asset('front-theme/img/core-img/logo.png') }}" alt="logo"></a>

                    <!-- Toggler -->
                    <div class="classy-navbar-toggler">
                        <span class="navbarToggler"><span></span><span></span><span></span></span>
                    </div>

                    <!-- Menu -->
                    <div class="classy-menu">
                        <!-- Close -->
                        <div class="classycloseIcon">
                            <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                        </div>

                        <!-- Nav -->
                        <div class="classynav">
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a>
                                </li>
                                <li><a href="{{ route('shop') }}">Shop</a>
                                </li>


                                <li>
                                    <!-- <a href="#">Categories</a>
                                    <ul class="dropdown"> -->
                                        @if($front_categories->isNotEmpty())
                                        @foreach ($front_categories as $categoryItem)
                                            <li>
                                                <a href="{{ route('shop', ['categorySlug' => $categoryItem->slug]) }}">
                                                    {{ $categoryItem->name }}
                                                </a>

                                                @if ($categoryItem->subcategories->isNotEmpty())
                                                    <ul class="dropdown">
                                                        @foreach ($categoryItem->subcategories as $subcategoryItem)
                                                            <li>
                                                                <a
                                                                    href="{{ route('shop', ['categorySlug' => $categoryItem->slug, 'subcategorySlug' => $subcategoryItem->slug]) }}">
                                                                    {{ $subcategoryItem->name }}
                                                                </a>

                                                                @if ($subcategoryItem->childcategory->isNotEmpty())
                                                                    <ul class="dropdown">
                                                                        @foreach ($subcategoryItem->childcategory as $childCategoryItem)
                                                                            <li>
                                                                                <a
                                                                                    href="{{ route('shop', ['categorySlug' => $categoryItem->slug, 'subcategorySlug' => $subcategoryItem->slug, 'slug' => $childCategoryItem->slug]) }}">
                                                                                    {{ $childCategoryItem->name }}
                                                                                </a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                        @endif
                                    <!-- </ul> -->
                                </li>

                              
                            </ul>
                        </div>
                    </div>

                    <!-- Hero Meta -->
                    <div class="hero_meta_area ml-auto d-flex align-items-center justify-content-end">
                        <!-- Search -->
                        <div class="search-area">
                            <div class="search-btn"><i class="icofont-search"></i></div>
                            <!-- Form -->
                            <form action="{{ url('shop') }}"method="get">
                                <div class="search-form">
                                    <input type="search"
                                        name="search"class="form-control"value="{{ Request::get('search') }}"
                                        placeholder="Search for Products">
                                    <input type="submit" class="d-none" value="Send">
                                </div>
                            </form>


                        </div>

                        @guest
                            @if (Route::has('login'))
                                <a href="{{ Route('register') }}"><i class="fa fa-user"></i>
                                    Register</a>
                            @endif
                        @else
                            <!-- Cart -->
                            <div class="cart-area">
                                <a href="{{ route('cart') }}">
                                    <div class="cart--btn"><i class="icofont-cart"></i> <span
                                            class="cart_quantity">{{ $user_cart->count() }}</span>
                                    </div>
                                </a>

                                <!-- Cart Dropdown Content -->
                                <div class="cart-dropdown-content">
                                    <ul class="cart-list">

                                        @foreach ($user_cart as $item)
                                            <li>
                                                <div class="cart-item-desc">
                                                    <a href="#" class="image">
                                                        <img src="{{ asset('storage/' . $item->pro_image) }}"
                                                            class="cart-thumb" alt="">
                                                    </a>
                                                    <div>
                                                        <a href="#">{{ $item->pro_name }}</a>
                                                        <p>{{ $item->pro_quantity }} x - <span
                                                                class="price">${{ $item->attr_updated_price + $item->unit_price }}</span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <span class="dropdown-product-remove">
                                                    <a class="icofont-bin"
                                                        href="{{ route('delete-cart-product', ['id' => $item->id]) }}"
                                                        onclick="return confirm('Are you sure to Delete Product from cart Table?')"></a>

                                                </span>
                                            </li>
                                        @endforeach

                                    </ul>
                                    <div class="cart-pricing my-4">



                                        @if (!empty(Session::get('coupon_amount')))
                                            <tbody>
                                                <ul>
                                                    <li>
                                                        <span>Sub Total</span>
                                                        <span id="totalPrice">${{ $total_price }}</span>
                                                    </li>

                                                    <li>
                                                        <span>Coupon Discount</span>
                                                        <span>${{ Session::get('coupon_amount') }}</span>
                                                    </li>
                                                    <li>
                                                        <span>Grand Total</span>
                                                        <span>${{ $total_price - Session::get('coupon_amount') }}</span>
                                                    </li>
                                                </ul>
                                            </tbody>
                                        @else
                                            @if ($total_price > 0)
                                                <ul>
                                                    <li>
                                                        <span>Grand Total</span>
                                                        <span id="totalPrice">${{ $total_price }}</span>
                                                    </li>
                                                </ul>
                                                <div class="cart-box">
                                                    <a href="{{ route('checkout') }}"
                                                        class="btn btn-primary d-block">Checkout</a>
                                                </div>
                                            @else
                                                <li>Your's Cart is Empty <br>

                                                </li>
                                                <li> <a href="{{ route('shop') }}" class="btn btn-primary d-block">shop
                                                        Now</a></li>
                                            @endif
                                        @endif



                                    </div>

                                </div>
                            </div>

                            <!-- Account -->



                            <div class="account-area">
                                <div class="user-thumbnail">
                                    @if ($user->image)
                                        <div class="avatar-preview">
                                            <img id="imagePreview" src="{{ asset('product/' . $user->image) }}">
                                        </div>
                                    @else
                                        <div class="avatar-preview">
                                            <img id="imagePreview"
                                                src="{{ asset('front-theme/img/core-img/no-profile.png') }}">
                                        </div>
                                    @endif
                                </div>
                                <ul class="user-meta-dropdown">
                                    <li class="user-title"><span>Hello,</span> {{ $user->name }}</li>
                                    <li><a href="{{ route('profile.edit') }}">My Profile</a></li>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <a href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                if (confirm('Are you sure you want to logout?')) {
                                                    this.closest('form').submit();
                                                }">
                                            <i class="icofont-logout"></i> Logout
                                        </a>
                                    </form>

                                </ul>
                            </div>
                        @endguest
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
