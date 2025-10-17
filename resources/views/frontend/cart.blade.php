@extends('frontend.front-layouts.layout')
@section('title', 'Cart Table')

@section('content')
    <!-- Cart Area -->
    @if ($cart_pro->isNotEmpty())
        <div class="cart_area section_padding_100_70 clearfix">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-12">
                        <div class="cart-table">
                            <div class="table-responsive">
                                <table class="table table-bordered mb-30">
                                    <thead>
                                        <tr>
                                            <th scope="col"><i class="icofont-ui-delete"></i></th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Product</th>
                                            <th scope="col">Size</th>
                                            <th scope="col">Color</th>
                                            <th scope="col">Unit Price</th>
                                            <th scope="col">Plus Price</th>
                                            <th scope="col">Quantity</th>
                                            <th scope="col">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cart_pro as $item)
                                            <tr>
                                                <th scope="row">
                                                    <a class="icofont-close"
                                                        href="{{ route('delete-cart-product', ['id' => $item->id]) }}"
                                                        onclick="return confirm('Are you sure to Delete Product from cart Table?')"></a>
                                                </th>
                                                <td>
                                                    <img src="{{ asset('storage/' . $item->pro_image) }}"
                                                        style="width:80px; height:80px" alt="">
                                                </td>
                                                <td>
                                                    <a style="text-decoration:underline"
                                                        href="{{ route('product-details', ['id' => $item->pro_id]) }}">{{ $item->pro_name }}</a>
                                                </td>
                                                <td>
                                                    {{ ucwords(str_replace('-', ' ', $item->pro_size)) }}
                                                </td>
                                                <td>

                                                    {{ ucwords(str_replace('-', ' ', $item->pro_color)) }}
                                                </td>
                                                <td>${{ $item->unit_price }}</td>
                                                <td>${{ $item->attr_updated_price }}</td>

                                                <td>
                                                    <div class="quantity">
                                                        <form action="{{ route('update-quantity', ['id' => $item->id]) }}"
                                                            method="POST">
                                                            @csrf
                                                            <input type="number" class="qty-text" name="quantity"
                                                                step="1" min="1"
                                                                max="{{ $item->product->stock }}"
                                                                value="{{ $item->pro_quantity }}">
                                                            <button
                                                                type="submit"style="border: none;
                                                                    background: none;
                                                                    text-decoration: underline;
                                                                    color: green;
                                                                    margin: 0 5px;
                                                                    }">update</button>

                                                        </form>
                                                    </div>
                                                </td>


                                                <td id="totalPrice">${{ $item->pro_price }}</td>

                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="cart-apply-coupon mb-30">
                            <h6>Have a Coupon?</h6>
                            <p>Enter your coupon code here &amp; get awesome discounts!</p>
                            <p><b>Note: </b> You will avail one time coupon discount </p>
                            <!-- Form -->
                            <div class="coupon-form">
                                <form action="{{ route('apply-coupon') }}"method="post">
                                    @csrf
                                    <input type="text"name="coupon_code" class="form-control"
                                        placeholder="Enter Your Coupon Code">
                                    <button type="submit" class="btn btn-primary">Apply Coupon</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-5">
                        <div class="cart-total-area mb-30">
                            <h5 class="mb-3">Cart Totals</h5>
                            <div class="table-responsive">
                                <table class="table mb-3">

                                    @if (!empty(Session::get('coupon_amount')))
                                        <tbody>
                                            <tr>
                                                <td>Sub Total</td>
                                                <td id="totalPrice">${{ $total_price }}</td>
                                            </tr>

                                            <tr>
                                                <td>Coupon Discount</td>
                                                <td>${{ Session::get('coupon_amount') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Grand Total</td>
                                                <td>${{ $total_price - Session::get('coupon_amount') }}</td>
                                            </tr>
                                        </tbody>
                                    @else
                                        <tbody>
                                            <tr>
                                                <td>Grand Total</td>
                                                <td id="totalPrice">${{ $total_price }}</td>
                                            </tr>
                                        </tbody>
                                    @endif
                                </table>
                            </div>
                            <a href="{{ route('checkout') }}" class="btn btn-primary d-block">Proceed To Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="cart_area section_padding_100_70 clearfix">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-12 "style="width:100%; display:flex; justify-content:center; ">
                        <h2>Your's Cart Table is Empty</h2>
                    </div>
                </div>
            </div>
        </div>

    @endif
    <!-- Cart Area End -->

@endsection
