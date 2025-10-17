@extends('admin.layouts.layout')
@section('title', ' Edit Slide')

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
                                        <h5 class="card-title"> Edit Slide</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ route('admin.home-slider.show') }}"class="btn btn-primary">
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


                                    <form method="post"
                                        action="{{ route('admin.home-slider.update', ['id' => $slide->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">


                                            <div class=""style="">
                                                <label class="form-label " for="image-upload">Current Image</label> <br>
                                                <img src="{{ asset('storage/' . $slide->image) }}"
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
                                                <label class="form-label" for="full-name-1"> Title</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="title" class="form-control"
                                                        id=""value="{{ $slide->title }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="email-address-1"> Link</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" class="form-control"value="{{ $slide->link }}"
                                                        name="link" id="">

                                                </div>
                                            </div>


                                            <div class="form-group">

                                                <label class="form-label" for="pay-amount-1"> Description</label>
                                                <div class="form-control-wrap">
                                                    <textarea id="meta-description"name="description"class="form-control">{{ $slide->description }}</textarea>
                                                </div>
                                                <div id="error-message" style="color: red;"></div>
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
