    <!-- Single Product Details Area -->
    @extends('frontend.front-layouts.layout')
    @section('title', 'Product Details')
    @section('content')
        <section class="single_product_details_area section_padding_100">
            <div class="container">
                <div class="row">


                    <div class="col-12 col-lg-6">
                        <div class="single_product_thumb">


                            <div id="product_details_slider" class="carousel slide" data-ride="carousel">
                                @if ($product_data->gallery->isNotEmpty())
                                    <!-- Carousel Inner -->
                                    <div class="carousel-inner">
                                        @foreach ($product_data->gallery as $index => $item)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <a class="gallery_img" href="{{ asset('storage/' . $item->image) }}"
                                                    title="Slide {{ $index + 1 }}">
                                                    <img class="d-block w-100" src="{{ asset('storage/' . $item->image) }}"
                                                        alt="Slide {{ $index + 1 }}">
                                                </a>
                                                <!-- Product Badge -->
                                                <div class="product_badge">
                                                    <span class="badge-new">New</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Carousel Indicators -->
                                    <ol class="carousel-indicators">
                                        @foreach ($product_data->gallery as $index => $item)
                                            <li data-target="#product_details_slider" data-slide-to="{{ $index }}"
                                                class="{{ $index === 0 ? 'active' : '' }}"style="background-image: url({{ Storage::url($item->image) }});">
                                            </li>
                                        @endforeach
                                    </ol>
                                @endif
                            </div>

                        </div>
                    </div>




                    <!-- Single Product Description -->
                    <div class="col-12 col-lg-6">
                        <div class="single_product_desc">
                            <form action="{{ route('add-to-cart', ['id' => $product_data->id]) }}" method="POST">
                                @csrf

                                <h4 class="title mb-2">{{ $product_data->name }}</h4>
                                <div class="single_product_ratings mb-2">
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <i class="fa fa-star" aria-hidden="true"></i>
                                    <span class="text-muted">({{ $review_count }} Reviews)</span>
                                </div>
                                <h4 class="price mb-4 d-flex"><b>Price: &nbsp; </b>

                                    <input type="hidden" name="price" id="price"
                                        value="{{ $product_data->current_price }}">

                                    <div id="product-price"></div>
                                    &nbsp;
                                    <span> ${{ $product_data->previous_price }}</span>
                                </h4>




                                <!-- Overview -->
                                <div class="short_overview mb-4">
                                    <h6>Overview</h6>
                                    <p>{{ $product_data->short_description }}</p>
                                </div>


                                @if (!empty($product_attr))
                                    <div class="d-flex"style="justify-content:space-between">
                                        @foreach ($product_attr as $item)
                                            <div class="widget p-0 color">
                                                <h6 class="widget-title">Select {{ $item->name }}:</h6>
                                                <div class="widget-desc d-flex">

                                                    @foreach ($item->attribute_options->unique('name') as $option)
                                                        @php
                                                            $name = strtolower(str_replace(' ', '-', $option->name));
                                                        @endphp
                                                        <div class="custom-control custom-radio mx-2">
                                                            <input type="radio" id="{{ $name }}"
                                                                name="{{ $item->name }}" class="custom-control-input"
                                                                value="{{ $name }}"
                                                                data-price="{{ $option->price ?? 0 }}">

                                                            <input type="hidden" name="attr_updated_price"
                                                                value="{{ $option->price ?? 0 }}">

                                                            <label class="custom-control-label {{ $name }}"
                                                                for="{{ $name }}">{{ $option->name }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif



                                <!-- Add to Cart Form -->
                                <div class="cart clearfix my-5 d-flex flex-wrap align-items-center">
                                    <div class="quantity">
                                        <input type="number" class="qty-text form-control" id="qty2" step="1"
                                            min="1" max="{{ $product_data->stock }}" name="quantity" value="1">
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-1 mt-md-0 ml-1 ml-md-3">Add to
                                        cart</button>
                                </div>

                            </form>




                            <!-- Others Info -->
                            {{-- <div class="others_info_area mb-3 d-flex flex-wrap">
                                <a class="add_to_wishlist" href="wishlist.html"><i class="fa fa-heart"
                                        aria-hidden="true"></i> WISHLIST</a>
                                <a class="add_to_compare" href="compare.html"><i class="fa fa-th" aria-hidden="true"></i>
                                    COMPARE</a>

                            </div> --}}

                            <div class="d-flex pt-2">
                                <p class="text-dark font-weight-medium mb-0 mr-2">Share on:</p>
                                <div class="d-flex">
                                    <div class="container   ">
                                        {!! $shareComponent !!}
                                    </div>
                                </div>
                            </div>

                            <div class="d-block">
                                <label for=""class="my-4"><b>Categories: </b></label>
                                @if (!empty($product_data->category->name))
                                    {{ $product_data->category->name }}
                                @endif
                                @if (!empty($product_data->subcategory->name))
                                    / {{ $product_data->subcategory->name }}
                                @endif
                                @if (!empty($product_data->childcategory->name))
                                    /{{ $product_data->childcategory->name }}
                                @endif
                            </div>

                            <!-- Size Guide -->
                            <div class="sizeguide">
                                @if (!empty($product_data->product_tags))
                                    @php
                                        $tags = json_decode($product_data->product_tags);
                                    @endphp
                                    @if (is_array($tags))
                                        <label for=""class="mt-4"><b>Product Tags: </b></label>
                                        @foreach ($tags as $tag)
                                            <span class="px-2">{{ ucwords(str_replace('-', ' ', $tag->value)) }}</span>
                                        @endforeach
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>


                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="product_details_tab section_padding_100_0 clearfix">
                            <!-- Tabs -->
                            <ul class="nav nav-tabs" role="tablist" id="product-details-tab">
                                <li class="nav-item">
                                    <a href="#description" class="nav-link active" data-toggle="tab"
                                        role="tab">Description</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#reviews" class="nav-link" data-toggle="tab" role="tab">Reviews <span
                                            class="text-muted">({{ $review_count }})</span></a>
                                </li>
                                <li class="nav-item">
                                    <a href="#addi-info" class="nav-link" data-toggle="tab" role="tab">Additional
                                        Information</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#refund" class="nav-link" data-toggle="tab" role="tab">Return &amp;
                                        Cancellation</a>
                                </li>
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content">
                                <div role="tabpanel" class="tab-pane fade show active" id="description">
                                    <div class="description_area">
                                        <h5>Description</h5>
                                        <p>{!! $product_data->long_description !!}</p>
                                    </div>
                                </div>

                                <div role="tabpanel" class="tab-pane fade" id="reviews">
                                    <div class="reviews_area">
                                        <ul>
                                            @foreach ($review->take(5) as $item)
                                                <li>
                                                    <div class="single_user_review">
                                                        @php
                                                            $rating = $item->star_rating;
                                                            $maxRating = 5;
                                                            $fullStars = floor($rating);
                                                            $halfStar = ceil($rating) > $fullStars;
                                                        @endphp

                                                        @for ($i = 1; $i <= $maxRating; $i++)
                                                            @if ($i <= $fullStars)
                                                                <i class="fa fa-star"></i>
                                                            @elseif ($halfStar && $i == $fullStars + 1)
                                                                <i class="fa fa-star-half"></i>
                                                            @else
                                                                <i class="fa fa-star-o"></i>
                                                            @endif
                                                        @endfor
                                                    </div>

                                                    <div class="review-details">
                                                        <p>by <a href="#">{{ $item->name }}</a> on
                                                            <span>{{ date('d M Y', strtotime($item->created_at)) }}</span>
                                                        </p>
                                                    </div>
                                                </li>
                                            @endforeach



                                        </ul>



                                        <div class="submit_a_review_area mt-50">
                                            <h4>Submit A Review</h4>
                                            <form action="{{ route('review-store') }}" method="post">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product_data->id }}">

                                                <div class="form-group">
                                                    <span>Your Ratings</span>
                                                    <div class="stars">
                                                        <input type="radio" name="star_rating" value="1"
                                                            class="star-1" id="star-1">
                                                        <label class="star-1" for="star-1">1</label>
                                                        <input type="radio" name="star_rating" value="2"
                                                            class="star-2" id="star-2">
                                                        <label class="star-2" for="star-2">2</label>
                                                        <input type="radio" name="star_rating" value="3"
                                                            class="star-3" id="star-3">
                                                        <label class="star-3" for="star-3">3</label>
                                                        <input type="radio" name="star_rating" value="4"
                                                            class="star-4" id="star-4">
                                                        <label class="star-4" for="star-4">4</label>
                                                        <input type="radio" name="star_rating" value="5"
                                                            class="star-5" id="star-5">
                                                        <label class="star-5" for="star-5">5</label>
                                                        <span></span>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="name">Nickname</label>
                                                    <input type="text" class="form-control" name="name"
                                                        id="name" placeholder="Tomy">
                                                </div>

                                                <div class="form-group">
                                                    <label for="email">Email</label>
                                                    <input type="email" class="form-control" name="email"
                                                        id="email" placeholder="test@gmail.com">
                                                </div>

                                                <div class="form-group">
                                                    <label for="comments">Comments</label>
                                                    <textarea class="form-control" id="comments" name="comments" rows="5" data-max-length="150"></textarea>
                                                </div>

                                                <button type="submit" class="btn btn-primary">Submit Review</button>
                                            </form>
                                        </div>



                                    </div>
                                </div>

                                <div role="tabpanel" class="tab-pane fade" id="addi-info">
                                    <div class="additional_info_area">
                                        <h5>Additional Info</h5>
                                        <p>What should I do if I receive a damaged parcel?
                                            <br> <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                                                Reprehenderit impedit similique qui, itaque delectus labore.</span>
                                        </p>
                                    </div>
                                </div>

                                <div role="tabpanel" class="tab-pane fade" id="refund">
                                    <div class="refund_area">
                                        <h6>Return Policy</h6>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Culpa quidem, eos eius
                                            laboriosam voluptates totam mollitia repellat rem voluptate obcaecati quas fuga
                                            similique impedit cupiditate vitae repudiandae. Rem, tenetur placeat!</p>

                                        <h6>Return Criteria</h6>
                                        <ul class="mb-30 ml-30">
                                            <li><i class="icofont-check"></i> Package broken</li>
                                            <li><i class="icofont-check"></i> Physical damage in the product</li>
                                            <li><i class="icofont-check"></i> Software/hardware problem</li>
                                            <li><i class="icofont-check"></i> Accessories missing or damaged etc.</li>
                                        </ul>

                                        <h6>Q. What should I do if I receive a damaged parcel?</h6>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Reprehenderit impedit
                                            similique qui, itaque delectus labore.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            </div>
        </section>
        <!-- Single Product Details Area End -->

        <!-- Related Products Area -->
        @if (!empty($similar_pro) && asset($similar_pro) && count($similar_pro) > 0)

            <section class="you_may_like_area section_padding_0_100 clearfix">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="section_heading new_arrivals">
                                <h5>You May Also Like</h5>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="you_make_like_slider owl-carousel">


                                <!-- Single Product -->

                                @foreach ($similar_pro as $item)
                                    @include('frontend.partials.main_pro_slider', [
                                        'badge' => 'Best',
                                        'previous_price' => false,
                                    ])
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- Related Products Area -->



        @push('scripts')
            <script>
                function updateProductPrice() {
                    var basePrice = parseFloat($('#price').val());

                    $('input[type="radio"]').change(function() {
                        var totalPrice = basePrice;

                        $('input[type="radio"]:checked').each(function() {
                            var optionPrice = parseFloat($(this).data('price'));

                            if (!isNaN(optionPrice)) {
                                totalPrice += optionPrice;
                            }
                        });

                        $('#product-price').text('$' + totalPrice);
                        $('#price').val(totalPrice);
                    });
                }

                $(document).ready(function() {
                    updateProductPrice();

                    // Select the first radio option for each attribute and trigger change event
                    $('input[type="radio"]').each(function() {
                        if ($(this).is(':first-child')) {
                            $(this).prop('checked', true).trigger('change');
                        }
                    });
                });
            </script>

            <style>
                #social-links ul {
                    display: flex
                }

                #social-links ul li {
                    margin: 0 5px
                }
            </style>
        @endpush
    @endsection
