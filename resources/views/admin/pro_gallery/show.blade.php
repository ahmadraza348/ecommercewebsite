@extends('admin.layouts.layout')
@section('title', 'Create Product Gallery')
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
                                        <h5 class="card-title"> Add Gallery Images</h5>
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



                            <form method="post" action="{{ route('admin.pro-gallery.store') }}"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="row">


                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label " for="image-upload">Upload Gallery Images*</label>
                                            <input type="file" class="form-control"multiple
                                                id="gallery-upload"name="gallery_images[]" accept="image/*"required>
                                        </div>
                                        <input type="submit" value="Upload" class="btn btn-primary mt-2">
                                    </div>



                                    <input type="hidden"name="product_id"value="{{ $product_id }}">


                                    <div class="col-md-12 mt-5">


                                        <div class="">
                                            <div id="gallery-preview"class="mb-3 mx-4 "
                                                style="width:150px; height:150px;display:contents ; ">
                                            </div>
                                        </div>

                                        @if ($previous_imgs)
                                            <h6 class="mt-5">Already Uploaded:</h6>
                                            <div class="gallery-style">
                                                @foreach ($previous_imgs as $item)
                                                    <a
                                                        href="{{ route('admin.pro-gallery.delete', ['id' => $item->id]) }}"class="img-delete-icon"onclick="return confirm('Are you sure to Delete Product Gallery Image?')"><em
                                                            class="icon ni ni-trash"></em></a>
                                                    <img class="gallery-img"
                                                        src="{{ asset('storage/' . $item->image) }}"style="width:150px; height:150px"
                                                        alt=""class="img-fluid mx-3">
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>



                                </div>
                            </form>

                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .gallery-style {
            position: relative;
        }

        .gallery-style .img-delete-icon {
            position: absolute;
            color: black;
            font-size: 20px;

        }
    </style>
@endpush
