@extends('admin.layouts.layout')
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
                                        <h5 class="card-title"> Edit Brand</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ url()->previous() }}"class="btn btn-primary">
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

                                    <form method="post" action="{{ route('admin.brand.update', ['id' => $brand->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">


                                            <div class=""style="">
                                                <label class="form-label " for="image-upload">Current Image</label> <br>
                                                <img src="{{ asset('storage/' . $brand->image) }}"
                                                    alt=""style="width: 100px;  height: 100px; object-fit: cover;">
                                            </div>

                                            <div class=""style="">
                                                <div id="front-image-preview"class="mb-3"></div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label " for="image-upload">Upload Image</label>
                                                <input type="file" class="form-control"
                                                    id="front-image-upload"name="image" accept="image/*">
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Name</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="name" class="form-control"
                                                        id="AutoCategoryName"value="{{ $brand->name }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="email-address-1"> Slug</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" class="form-control"value="{{ $brand->slug }}"
                                                        name="slug" id="AutoCategorySlug">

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
