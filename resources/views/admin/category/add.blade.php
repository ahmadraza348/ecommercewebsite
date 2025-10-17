@extends('admin.layouts.layout')
@section('title', ' Create Category')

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
                                        <h5 class="card-title"> Create Category</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ route('admin.category.show') }}"class="btn btn-primary">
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
                                    <form method="post" action="{{ route('admin.category.submit') }}"id="my-form"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">
                                            <div class=""style="">
                                                <div id="front-image-preview"class="mb-3"></div>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label " for="image-upload">Upload Image*</label>
                                                <input type="file" class="form-control"
                                                    id="front-image-upload"name="image" accept="image/*"required>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Name*</label>
                                                <div class="form-control-wrap"required>
                                                    <input type="text" name="name" class="form-control"
                                                        id="AutoCategoryName" required value="{{ old('name') }}">

                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" for="email-address-1"> Slug*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" class="form-control" name="slug"
                                                        id="AutoCategorySlug" required value="{{ old('slug') }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label">Highlight</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2"name="highlight"id="category-dd"
                                                        data-search="on">
                                                        <option value="None">Select</option>
                                                        <option value="best-category">
                                                            Best
                                                            Category</option>
                                                        <option value="popular-category">
                                                            Popular Category</option>
                                                        <option value="featured-category">
                                                            Featured Category</option>

                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="keywords">Meta Keywords</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" class="form-control "name="meta_keywords"
                                                        id="keywordInput"value="{{ old('meta_keywords') }}">
                                                </div>
                                            </div>


                                            <div class="form-group">

                                                <label class="form-label" for="pay-amount-1">Meta Description</label>
                                                <div class="form-control-wrap">
                                                    <textarea id="meta-description"name="meta_description"class="form-control">{{ old('meta_description') }}</textarea>
                                                    <p id="char-count">0/150 characters</p>
                                                </div>
                                                <div id="error-message" style="color: red;"></div>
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
