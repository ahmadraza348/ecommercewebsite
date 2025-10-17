@extends('admin.layouts.layout')
@section('title', ' Product Highlight')
@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="col-lg-12">
                            <div class="card card-bordered mb-5">
                                <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                                    <div class="card-head"style="margin:0">
                                        <h5 class="card-title">Highlight Product</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ route('admin.products.show') }}"class="btn btn-primary">
                                            <em class="icon ni ni-arrow-left"></em> Back
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>



                    <form method="post" action="{{ route('admin.pro-highlight.submit', ['id' => $product->id]) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="col-lg-8">


                            <div class="card card-bordered h-100">
                                <div class="card-inner">

                                    <div class="form-group">
                                        <label class="form-label">Select Type*</label>
                                        <div class="form-control-wrap">
                                            <select class="form-select js-select2"name="highlight"id="category-dd"
                                                data-search="on"required>
                                                <option value="None">Select</option>
                                                <option value="best-product"
                                                    {{ $product->highlight === 'best-product' ? 'selected' : '' }}>Best
                                                    Product</option>
                                                <option value="new-arrival"
                                                    {{ $product->highlight === 'new-arrival' ? 'selected' : '' }}>New
                                                    Arrival</option>
                                                <option value="featured-product"
                                                    {{ $product->highlight === 'featured-product' ? 'selected' : '' }}>
                                                    Featured Product</option>
                                                <option value="top-product"
                                                    {{ $product->highlight === 'top-product' ? 'selected' : '' }}>Top
                                                    Product</option>
                                                <option value="sales-off"
                                                    {{ $product->highlight === 'sales-off' ? 'selected' : '' }}>Sales Off
                                                </option>
                                            </select>
                                        </div>
                                        <input type="submit"class="btn btn-primary my-3">
                                    </div>


                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
