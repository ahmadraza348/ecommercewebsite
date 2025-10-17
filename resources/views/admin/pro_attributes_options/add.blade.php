@extends('admin.layouts.layout')
@section('title', ' Add Product Attributes Options')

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
                                        <h5 class="card-title"> Create Attribute Options</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a
                                            href="{{ route('admin.attributes-options.show', ['id' => $product->id]) }}"class="btn btn-primary">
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

                                    <form method="post" action="{{ route('admin.attributes-options.submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">
                                            <input type="hidden"value="{{ $product->id }}" name="product_id"
                                                class="form-control" required>

                                            <div class="form-group">
                                                <label class="form-label">Select Attribute*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2"name="attribute_id"
                                                        data-search="on"required>
                                                        <option value="default_option">Select One</option>


                                                        @foreach ($attributes as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Name*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="name"
                                                        class="form-control"placeholder="Small" required>

                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Stock</label>
                                                <div class="form-control-wrap">
                                                    <input type="number" name="stock"value="{{ $product->stock }}"
                                                        class="form-control"min="0">

                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label"
                                                    for="full-name-1"title="Note: Add the Current Product price for your first color and size attribute options">Price
                                                    (+ Price in Current Price)</label>
                                                <div class="form-control-wrap">
                                                    <input type="number"
                                                        name="price"title="Note: Add the Current Product price for your first color and size attribute options"
                                                        value=""min="0" class="form-control">
                                                </div>
                                            </div>




                                            <div class="form-group">
                                                <button type="submit" class="btn btn-lg btn-primary">Create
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
