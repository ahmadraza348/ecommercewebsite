@extends('frontend.front-layouts.layout')
@section('title', 'Checkout')

@section('content')
    <!-- Checkout Step Area -->
    <div class="checkout_steps_area">
        <a class="active"><i class="icofont-check-circled"></i> Checkout</a>
    </div>

    <!-- Checkout Area -->
    <div class="checkout_area section_padding_100">
        <div class="container">
            <div class="row">

                <div class="col-12">
                    <div class="checkout_details_area clearfix">
                        <h5 class="mb-4">Checkout Details</h5>
                        <form action="{{ route('submit_checkout') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name">First Name</label>
                                    <input type="text" class="form-control" id="first_name"name="first_name"
                                        placeholder="First Name" value="" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="last_name">Last Name</label>
                                    <input type="text" class="form-control"name="last_name" id="last_name"
                                        placeholder="Last Name" value="" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email_address">Email Address</label>
                                    <input type="email" class="form-control"name="email" id="email_address"
                                        placeholder="Email Address"disabled value="{{ $user->email }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone_number">Phone Number</label>
                                    <input type="number" class="form-control"required name="phone" id="phone_number"
                                        min="0" value="">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="country">Country</label>
                                    <select class=" w-100 form-control"required name="country" id="country">
                                        <option value="usa">United States</option>
                                        <option value="uk">United Kingdom</option>
                                        <option value="pakistan">Pakistan</option>
                                        <option value="germony">Germany</option>
                                        <option value="france">France</option>
                                        <option value="india">India</option>
                                        <option value="australia">Australia</option>
                                        <option value="brazil">Brazil</option>
                                        <option value="canada">Canada</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="city">Town/City</label>
                                    <input type="text" class="form-control"required id="city"name="city"
                                        placeholder="Town/City" value="">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="street_address">Street address</label>
                                    <input type="text" class="form-control"required id="street_address"
                                        placeholder="Street Address"name="address" value="">
                                </div>


                                <div class="col-md-6 mb-3">
                                    <label for="state">State</label>
                                    <input type="text" class="form-control"name="state" id="state"
                                        placeholder="State" value="">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="postcode">Postcode/Zip</label>
                                    <input type="text" class="form-control"name="zip_code" id="postcode"
                                        placeholder="Postcode / Zip" value="">
                                </div>
                                <div class="col-md-12">
                                    <label for="order-notes">Order Notes</label>
                                    <textarea class="form-control" id="order-notes"name="order_notes" cols="30" rows="10"
                                        placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="checkout_pagination d-flex justify-content-end mt-50">
                                    <a href="{{ route('cart') }}" class="btn btn-primary mt-2 ml-2">Go Back</a>
                                    <input type="submit"class="btn btn-primary mt-2 ml-2" value="Continue">
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Checkout Area -->
@endsection
