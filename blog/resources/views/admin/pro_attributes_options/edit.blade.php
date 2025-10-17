@extends('admin.layouts.layout')
@section('title', ' Add Product Attributes')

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
                                        <h5 class="card-title"> Edit Attribute Option</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a
                                            href="{{ route('admin.attributes.show', ['id' => $pro_id]) }}"class="btn btn-primary">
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

                                    <form method="post"
                                        action="{{ route('admin.attributes-options.update', ['id' => $attributes->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">



                                            <div class="form-group">
                                                <label class="form-label">Select Attribute*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2"name="attribute_id"
                                                        data-search="on"required>
                                                        @foreach ($parent_attribute->unique('name') as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{ $attributes->id == $item->id ? 'selected' : '' }}>
                                                                {{ $item->name }}
                                                            </option>
                                                        @endforeach


                                                    </select>
                                                </div>
                                            </div>
                                            <input type="hidden" name="pro_id"
                                                class="form-control"value="{{ $pro_id }}">

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Name*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="name"
                                                        class="form-control"value="{{ $attributes->name }}">

                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Stock</label>
                                                <div class="form-control-wrap">
                                                    <input type="number" name="stock"
                                                        class="form-control"value="{{ $attributes->stock }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Price</label>
                                                <div class="form-control-wrap">
                                                    <input type="number" name="price"
                                                        class="form-control"value="{{ $attributes->price }}">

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
