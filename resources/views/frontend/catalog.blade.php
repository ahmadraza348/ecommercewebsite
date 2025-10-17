@extends('frontend.front-layouts.layout')
@section('title', 'Shop')

@section('content')
    <section class="shop_grid_area section_padding_100">
        <div class="container">
            <div class="row">
                <div class="col-12 col-sm-5 col-md-4 col-lg-3">
                    <div class="shop_sidebar_area">

                        <!-- Single Widget -->
                        <div class="widget catagory mb-30">
                            <h6 class="widget-title">Product Categories</h6>

                            <ul>
                                <div class="row">
                                    <div class="tree-container">
                                        <ul id="tree1" class="tree">
                                            @foreach ($front_categories as $category_item)
                                                <li class="category_li">
                                                    &#9737; <a
                                                        href="{{ route('shop', ['categorySlug' => $category_item->slug]) }}">{{ $category_item->name }}</a>
                                                    <ul>
                                                        @if ($category_item->subcategories->isNotEmpty())
                                                            @foreach ($category_item->subcategories as $subcategoryItem)
                                                                <li>
                                                                    &#9866; <a
                                                                        href="{{ route('shop', ['categorySlug' => $category_item->slug, 'subcategorySlug' => $subcategoryItem->slug]) }}">
                                                                        {{ $subcategoryItem->name }}
                                                                    </a>
                                                                    <ul>
                                                                        @if ($subcategoryItem->childcategory->isNotEmpty())
                                                                            @foreach ($subcategoryItem->childcategory as $childCategoryItem)
                                                                                <li>
                                                                                    &#9866;&#9866; <a
                                                                                        href="{{ route('shop', ['categorySlug' => $category_item->slug, 'subcategorySlug' => $subcategoryItem->slug, 'slug' => $childCategoryItem->slug]) }}">{{ $childCategoryItem->name }}
                                                                                    </a>
                                                                                </li>
                                                                            @endforeach
                                                                        @endif
                                                                    </ul>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                            </ul>
                            {{-- </div> --}}



                        </div>


                        <form
                            action="{{ route('shop', ['categorySlug' => $category_slug_data, 'subcategorySlug' => $subcategory_slug_data, 'slug' => $childcategory_slug_data]) }}"
                            method="GET" id="filter-form">

                            <div class="widget price mb-30">
                                <h6 class="widget-title">Filter by Price</h6>
                                <div class="widget-desc">

                                    <div class="sidebar__item">
                                        <p><b>Price</b></p>
                                        <div class="price-range-wrap">
                                            <div class="price-range ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content"
                                                data-min="{{ $min_price }}" data-max="{{ $max_price }}">
                                                <div class="ui-slider-range ui-corner-all ui-widget-header"></div>
                                                <span tabindex="0"
                                                    class="ui-slider-handle ui-corner-all ui-state-default"></span>
                                                <span tabindex="0"
                                                    class="ui-slider-handle ui-corner-all ui-state-default"></span>
                                            </div>

                                            <div class="range-slider">
                                                <div class="price-input">

                                                    <div class="d-flex">
                                                        <input type="text"class="form-control my-2 mx-2" name="minamount"
                                                            id="minamount">
                                                        <input type="text"class="form-control my-2 mx-2" name="maxamount"
                                                            id="maxamount">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Single Widget -->
                            <div class="widget color mb-30">
                                <h6 class="widget-title">Filter by Color</h6>
                                <div class="widget-desc">
                                    @php
                                        $selectedcolor = request()->input('color');
                                        $selectedcolors = [];
                                        
                                    @endphp

                                    @foreach ($color as $attribute)
                                        @foreach ($attribute->attribute_options as $item)
                                            @if (!in_array($item->name, $selectedcolors))
                                                <div class="custom-control custom-radio d-flex align-items-center mb-2">
                                                    <input type="radio"
                                                        class="custom-control-input"value="{{ strtolower(str_replace(' ', '-', $item->name)) }}"
                                                        id="{{ $item->id }}"name="color"
                                                        @if (strtolower(str_replace(' ', '-', $item->name)) == $selectedcolor) checked @endif>
                                                    <label
                                                        class="custom-control-label {{ strtolower(str_replace(' ', '-', $item->name)) }}"
                                                        for="{{ $item->id }}">{{ $item->name }}
                                                        {{-- @dump($item) --}}
                                                        @if (!empty($item->product))
                                                            <span
                                                                class="text-muted">({{ App\Models\Pro_attributes_options::where('name', $item->name)->count() }})</span>
                                                        @endif
                                                    </label>
                                                </div>
                                                @php
                                                    $selectedcolors[] = $item->name;
                                                @endphp
                                            @endif
                                        @endforeach
                                    @endforeach


                                </div>
                            </div>

                            <!-- Single Widget -->
                            <div class="widget size mb-30">
                                <h6 class="widget-title">Filter by Size</h6>
                                <div class="widget-desc">
                                    @php
                                        $selectedSize = request()->input('size');
                                        $selectedSizes = [];
                                    @endphp

                                    @foreach ($size as $attribute)
                                        @foreach ($attribute->attribute_options as $item)
                                            @if (!in_array($item->name, $selectedSizes))
                                                <div class="custom-control custom-radio d-flex align-items-center mb-2">
                                                    <input type="radio"
                                                        class="custom-control-input"value="{{ strtolower(str_replace(' ', '-', $item->name)) }}"
                                                        id="{{ $item->id }}"name="size"
                                                        @if (strtolower(str_replace(' ', '-', $item->name)) == $selectedSize) checked @endif>
                                                    <label class="custom-control-label"
                                                        for="{{ $item->id }}">{{ $item->name }}

                                                        @if (!empty($item->product))
                                                            <span
                                                                class="text-muted">({{ App\Models\Pro_attributes_options::where('name', $item->name)->count() }})</span>
                                                        @endif
                                                    </label>
                                                </div>
                                                @php
                                                    $selectedSizes[] = $item->name;
                                                @endphp
                                            @endif
                                        @endforeach
                                    @endforeach

                                </div>
                            </div>

                            <!-- Brand Widget -->
                            <div class="widget brands mb-30">
                                <h6 class="widget-title">Filter by brands</h6>
                                <div class="widget-desc">
                                    <!-- Single Checkbox -->

                                    @foreach ($brand as $brand_item)
                                        @if ($brand_item->name)
                                            <div class="custom-control custom-radio d-flex align-items-center mb-2">
                                                <input type="radio"
                                                    class="custom-control-input"value="{{ strtolower(str_replace(' ', '-', $brand_item->name)) }}"
                                                    id="{{ $brand_item->slug }}"name="brand"
                                                    @if (strtolower(str_replace(' ', '-', $brand_item->name)) == request()->input('brand')) checked @endif>
                                                <label class="custom-control-label"
                                                    for="{{ $brand_item->slug }}">{{ $brand_item->name }}

                                                    @if (!empty($brand_item->products))
                                                        <span class="text-muted">({{ $brand_item->products->count() }})
                                                        </span>
                                                    @endif

                                                </label>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>


                            <div class="my-4"> <input type="submit" value="Filter" class="btn  btn-sm btn-primary">
                                <button type="submit" name="clear" value="1" class="btn btn-sm  btn-danger">Clear
                                    Filters</button>
                            </div>


                            <!-- Single Widget -->
                            <div class="widget rating mb-30">
                                <h6 class="widget-title">Average Rating</h6>
                                <div class="widget-desc">
                                    <ul>
                                        <li><i class="fa fa-star" aria-hidden="true"></i> <i class="fa fa-star"
                                                aria-hidden="true"></i> <i class="fa fa-star" aria-hidden="true"></i> <i
                                                class="fa fa-star" aria-hidden="true"></i>
                                            <i class="fa fa-star" aria-hidden="true"></i> <span
                                                class="text-muted">({{ $five_review }})</span>
                                        </li>

                                        <li><i class="fa fa-star" aria-hidden="true"></i> <i class="fa fa-star"
                                                aria-hidden="true"></i> <i class="fa fa-star" aria-hidden="true"></i> <i
                                                class="fa fa-star" aria-hidden="true"></i>
                                            <i class="fa fa-star-o" aria-hidden="true"></i> <span
                                                class="text-muted">({{ $four_review }})</span>
                                        </li>

                                        <li><i class="fa fa-star" aria-hidden="true"></i> <i class="fa fa-star"
                                                aria-hidden="true"></i> <i class="fa fa-star" aria-hidden="true"></i> <i
                                                class="fa fa-star-o" aria-hidden="true"></i>
                                            <i class="fa fa-star-o" aria-hidden="true"></i> <span
                                                class="text-muted">({{ $three_review }})</span>
                                        </li>

                                        <li><i class="fa fa-star" aria-hidden="true"></i> <i class="fa fa-star"
                                                aria-hidden="true"></i> <i class="fa fa-star-o" aria-hidden="true"></i>
                                            <i class="fa fa-star-o" aria-hidden="true"></i>
                                            <i class="fa fa-star-o" aria-hidden="true"></i> <span
                                                class="text-muted">({{ $two_review }})</span>
                                        </li>

                                        <li><i class="fa fa-star" aria-hidden="true"></i> <i class="fa fa-star-o"
                                                aria-hidden="true"></i> <i class="fa fa-star-o" aria-hidden="true"></i>
                                            <i class="fa fa-star-o" aria-hidden="true"></i>
                                            <i class="fa fa-star-o" aria-hidden="true"></i> <span
                                                class="text-muted">({{ $one_review }})</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>


                        </form>
                    </div>
                </div>



                <div class="col-12 col-sm-7 col-md-8 col-lg-9">
                    <!-- Shop Top Sidebar -->
                    <div class="shop_top_sidebar_area d-flex flex-wrap align-items-center justify-content-between">
                        <div class="view_area d-flex">
                            <div class="grid_view">
                                <div id="grid-btn"class="active"data-toggle="tooltip" data-placement="top"
                                    title="Grid View"><i class="icofont-layout"></i></div>
                            </div>
                            <div class="list_view ml-3">
                                <div id="list-btn" data-placement="top"data-toggle="tooltip" title="List View"><i
                                        class="icofont-listine-dots"></i></div>
                            </div>
                        </div>
                        <form
                            action="{{ route('shop', ['categorySlug' => $category_slug_data, 'subcategorySlug' => $subcategory_slug_data, 'slug' => $childcategory_slug_data]) }}"
                            method="GET">
                            <select name="sort_by"class="small right" onchange="this.form.submit()">
                                <option value="default" {{ $sortOption == 'default' ? 'selected' : '' }}>Sort by: Default
                                </option>
                                <option value="price_low_to_high"
                                    {{ $sortOption == 'price_low_to_high' ? 'selected' : '' }}>Price:
                                    Low to High</option>
                                <option value="price_high_to_low"
                                    {{ $sortOption == 'price_high_to_low' ? 'selected' : '' }}>Price:
                                    High to Low</option>
                                <option value="newest" {{ $sortOption == 'newest' ? 'selected' : '' }}>
                                    Newest Arrivals
                                </option>
                                <option value="oldest" {{ $sortOption == 'oldest' ? 'selected' : '' }}>
                                    Oldest Arrivals
                                </option>
                            </select>
                        </form>
                    </div>


                    <div id="grid-view">
                        <div class="shop_grid_product_area">
                            <div class="row justify-content-center">
                                <!-- Single Product -->
                                @forelse ($products as $item)
                                    <div class="col-9 col-sm-12 col-md-6 col-lg-4">
                                        @include('frontend.partials.catalog_pro_view')
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-primary" role="alert">
                                            No products available
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div id="list-view" style="display: none;">
                        <div class="shop_list_product_area">
                            <div class="row">
                                <!-- Single Product -->
                                @forelse ($products as $item)
                                    <div class="col-12">
                                        @include('frontend.partials.catalog_pro_view', [
                                            'listView' => true,
                                        ])
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-primary" role="alert">
                                            No products available
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>


                    <div class="shop_pagination_area mt-30">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm justify-content-center">
                                {{ $products->links('pagination::bootstrap-4') }}
                            </ul>
                        </nav>
                    </div>


                </div>
            </div>

            <!-- New Arrivals Area -->
            @if ($sales_product->isNotEmpty())
                <section class="new_arrivals_area section_padding_100 clearfix">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="section_heading new_arrivals">
                                    <h5>Sale OFF</h5>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="new_arrivals_slides owl-carousel">

                                    @foreach ($sales_product as $item)
                                        @include('frontend.partials.main_pro_slider', [
                                            'badge' => 'Sale',
                                            'previous_price' => true,
                                        ])
                                    @endforeach


                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- New Arrivals Area -->
        </div>
    </section>
    @push('scripts')
        <script>
            $(document).ready(function() {
                // Show grid view and add "active" class to the grid button on page load
                $('#grid-view').show();
                $('#grid-btn').addClass('active');

                $('#grid-btn').click(function() {
                    $('#grid-view').show();
                    $('#list-view').hide();
                    $(this).addClass('active');
                    $('#list-btn').removeClass('active');
                });

                $('#list-btn').click(function() {
                    $('#list-view').show();
                    $('#grid-view').hide();
                    $(this).addClass('active');
                    $('#grid-btn').removeClass('active');
                });
            });
        </script>
        <style>
            .fa-star {
                color: rgb(255, 200, 0);
            }
        </style>
    @endpush
@endsection
