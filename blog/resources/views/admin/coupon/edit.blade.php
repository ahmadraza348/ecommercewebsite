@extends('admin.layouts.layout')
@section('title', ' Edit Coupon')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="col-lg-8">
                            <div class="card card-bordered mb-5">
                                <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                                    <div class="card-head"style="margin:0">
                                        <h5 class="card-title"> Edit Coupon</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ route('admin.coupon.show') }}"class="btn btn-primary">
                                            <em class="icon ni ni-arrow-left"></em> Back
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="col-lg-8">
                            <div class="card card-bordered h-100">
                                <div class="card-inner">

                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif


                                    <form method="post" action="{{ route('admin.coupon.update', ['id' => $coupon->id]) }}">
                                        @csrf
                                        <div class="row g-4 ">

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Coupon Code</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="coupon_code" class="form-control"
                                                        value="{{ $coupon->coupon_code }}">

                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" for="email-address-1"> Ammount</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" class="form-control" name="amount"
                                                        value="{{ $coupon->amount }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label">Amount Type</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select" name="amount_type">
                                                        <option value="default_option">Select</option>
                                                        <option value="fixed"
                                                            {{ $coupon->coupon_type == 'fixed' ? 'selected' : '' }}>Fixed
                                                        </option>
                                                        <option value="percentage"
                                                            {{ $coupon->coupon_type == 'percentage' ? 'selected' : '' }}>
                                                            Percentage</option>
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Expiry Date</label>
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <div class="form-icon form-icon-left">
                                                            <em class="icon ni ni-calendar"></em>
                                                        </div>
                                                        <input type="text" class="form-control date-picker"
                                                            data-date-format="yyyy-mm-dd"
                                                            name="expiry_date"value="{{ $coupon->expiry_date }}">
                                                    </div>
                                                    <div class="form-note">Date format <code>yyyy-mm-dd</code></div>
                                                </div>
                                            </div>




                                            <div class="form-group">
                                                <button type="submit" class="btn btn-lg btn-primary">Update
                                                </button>
                                            </div>

                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection
