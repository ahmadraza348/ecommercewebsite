@extends('frontend.front-layouts.layout')
@section('title', 'Payment ')

@section('content')

    <div class="checkout_steps_area">
        <a class="complated" href="{{ route('edit-checkout') }}"><i class="icofont-check-circled"></i> Checkout</a>
        <a class="active" href="checkout-4.html"><i class="icofont-check-circled"></i> Payment</a>
    </div>

    <!-- Checkout Area -->
    <div class="checkout_area section_padding_100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="checkout_details_area clearfix">
                        <div class="payment_method">
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">


                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif


                                <!-- Single Payment Method -->
                                <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="one">
                                        <h6 class="panel-title">
                                            <a class="collapsed" role="button" data-toggle="collapse"
                                                data-parent="#accordion" href="#collapse_one" aria-expanded="false"
                                                aria-controls="collapse_one"><i class="icofont-mastercard-alt"></i> Pay with
                                                Credit Card</a>
                                        </h6>
                                    </div>
                                    <div aria-expanded="false" id="collapse_one" class="panel-collapse collapse show"
                                        role="tabpanel" aria-labelledby="one">
                                        <div class="panel-body">
                                            <div class="pay_with_creadit_card">


                                                {{-- Card Payment method start --}}
                                                {{-- <div class="tab-pane fade" id="profile" role="tabpanel"
                                                    aria-labelledby="profile-tab">

                                                    <form action="{{ route('stripe-pay') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="grand_total"
                                                            value="{{ $total_price }}">
                                                        <input type="hidden" name="payment_method" value="card">
                                                        <script src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                                                            data-key="pk_test_51M4HRgDogeEVTjzleezuWdZqfrAJt6W8cQxfwPpWsNkC4wJm5HhN62oOFXKu4eKlBm0JBeQ4SHDmOXpNugNsE3Bu004XYPu7vu"
                                                            data-name="Pay now" data-description="All Cards are acceptable" data-amount="{{ $total_price * 100 }} "
                                                            data-currency="usd"></script>
                                                    </form>
                                                </div> --}}
                                                {{-- Card Payment method end --}}




                                                <form id='checkout-form' method='post' action="{{ route('stripe-pay') }}">
                                                    @csrf
                                                    <input type='hidden' name='stripeToken' id='stripe-token-id'>
                                                    <br>
                                                    <div id="card-element" class="form-control"></div>
                                                    <button id='pay-btn' class="btn btn-success mt-3" type="button"
                                                        style="margin-top: 20px; width: 100%;padding: 7px;"
                                                        onclick="createToken()">PAY ${{ $total_price }}
                                                    </button>
                                                    <form>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Single Payment Method -->
                                <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="two">
                                        <h6 class="panel-title">
                                            <a class="collapsed" role="button" data-toggle="collapse"
                                                data-parent="#accordion" href="#collapse_two" aria-expanded="false"
                                                aria-controls="collapse_two"><i class="icofont-paypal-alt"></i> Pay with
                                                PayPal</a>
                                        </h6>
                                    </div>
                                    <div aria-expanded="false" id="collapse_two" class="panel-collapse collapse"
                                        role="tabpanel" aria-labelledby="two">
                                        <div class="panel-body">
                                            <div class="pay_with_paypal">
                                                <form action="#" method="post">
                                                    <div class="row">
                                                        <div class="col-12 col-md-6 mb-3">
                                                            <label for="paypalemailaddress">Email Address</label>
                                                            <input type="email" class="form-control"
                                                                id="paypalemailaddress" placeholder="" value=""
                                                                required>
                                                            <small id="paypal_info" class="form-text text-muted"><i
                                                                    class="fa fa-lock" aria-hidden="true"></i> Secure
                                                                online payments at the speed of want. <a
                                                                    href="#">Learn More</a></small>
                                                        </div>
                                                        <div class="col-12 col-md-6 mb-3">
                                                            <label for="paypalpassword">Password</label>
                                                            <input type="password" class="form-control" id="paypalpassword"
                                                                value="" required>
                                                            <small id="paypal_password" class="form-text text-muted"><a
                                                                    href="#">Forget Password?</a></small>
                                                        </div>
                                                        <div class="col-12">
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Single Payment Method -->
                                <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="three">
                                        <h6 class="panel-title">
                                            <a class="collapsed" role="button" data-toggle="collapse"
                                                data-parent="#accordion" href="#collapse_three" aria-expanded="false"
                                                aria-controls="collapse_three"><i class="icofont-bank-transfer-alt"></i>
                                                Direct Bank Transfer</a>
                                        </h6>
                                    </div>
                                    <div aria-expanded="false" id="collapse_three" class="panel-collapse collapse in"
                                        role="tabpanel" aria-labelledby="three">
                                        <div class="panel-body">
                                            <p>Make your payment directly into our bank account. Please use your Order ID as
                                                the payment reference. Your order won’t be shipped until the funds have
                                                cleared in our account.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Single Payment Method -->
                                <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="four">
                                        <h6 class="panel-title">
                                            <a class="collapsed" role="button" data-toggle="collapse"
                                                data-parent="#accordion" href="#collapse_four" aria-expanded="false"
                                                aria-controls="collapse_four"><i class="icofont-file-document"></i> Cheque
                                                Payment
                                            </a>
                                        </h6>
                                    </div>
                                    <div aria-expanded="false" id="collapse_four" class="panel-collapse collapse"
                                        role="tabpanel" aria-labelledby="four">
                                        <div class="panel-body">
                                            <p>Please send your cheque to Store Name, Store Street, Store Town, Store State
                                                / County, Store Postcode.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Single Payment Method -->
                                <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="five">
                                        <h6 class="panel-title">
                                            <a class="collapsed" role="button" data-toggle="collapse"
                                                data-parent="#accordion" href="#collapse_five" aria-expanded="false"
                                                aria-controls="collapse_five"><i class="icofont-cash-on-delivery-alt"></i>
                                                Cash on Delivery
                                            </a>
                                        </h6>
                                    </div>
                                    <div aria-expanded="false" id="collapse_five" class="panel-collapse collapse"
                                        role="tabpanel" aria-labelledby="five">
                                        <div class="panel-body">
                                            <p>Please send your cheque to Store Name, Store Street, Store Town, Store State
                                                / County, Store Postcode.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="checkout_pagination d-flex justify-content-end mt-30">
                        <a href="checkout-3.html" class="btn btn-primary mt-2 ml-2">Go Back</a>
                        <a href="checkout-5.html" class="btn btn-primary mt-2 ml-2">Final Step</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Checkout Area End -->



    @push('scripts')
        <script type="text/javascript">
            var stripe = Stripe('{{ env('STRIPE_KEY') }}')
            var elements = stripe.elements();
            var cardElement = elements.create('card');
            cardElement.mount('#card-element');

            /*------------------------------------------
            --------------------------------------------
            Create Token Code
            --------------------------------------------
            --------------------------------------------*/
            function createToken() {
                document.getElementById("pay-btn").disabled = true;
                stripe.createToken(cardElement).then(function(result) {

                    if (typeof result.error != 'undefined') {
                        document.getElementById("pay-btn").disabled = false;
                        alert(result.error.message);
                    }

                    /* creating token success */
                    if (typeof result.token != 'undefined') {
                        document.getElementById("stripe-token-id").value = result.token.id;
                        document.getElementById('checkout-form').submit();
                    }
                });
            }
        </script>
    @endpush
@endsection
