@extends('admin.layouts.layout')
@section('title', ' Edit Category')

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
                                        <h5 class="card-title"> Edit Category</h5>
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


                                    <form method="post"
                                        action="{{ route('admin.category.update', ['id' => $category_data->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">


                                            <div class=""style="">
                                                <label class="form-label " for="image-upload">Current Image</label> <br>
                                                <img src="{{ asset('storage/' . $category_data->image) }}"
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
                                                        id="AutoCategoryName"value="{{ $category_data->name }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="email-address-1"> Slug</label>
                                                <div class="form-control-wrap">
                                                    <input type="text"
                                                        class="form-control"value="{{ $category_data->slug }}"
                                                        name="slug" id="AutoCategorySlug">

                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label">Highlight</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2"name="highlight"id="category-dd"
                                                        data-search="on">
                                                        <option value="default_option">Select</option>
                                                        <option value="best-category"
                                                            {{ $category_data->highlights === 'best-category' ? 'selected' : '' }}>
                                                            Best
                                                            Category</option>
                                                        <option value="popular-category"
                                                            {{ $category_data->highlights === 'popular-category' ? 'selected' : '' }}>
                                                            Popular Category</option>
                                                        <option value="featured-category"
                                                            {{ $category_data->highlights === 'featured-category' ? 'selected' : '' }}>
                                                            Featured Category</option>

                                                    </select>
                                                </div>
                                            </div>





                                            <div class="form-group">
                                                <label class="form-label" for="keywords">Meta Keywords</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" class="form-control "name="meta_keywords"
                                                        id="keywordInput"value="{{ $category_data->meta_keywords }}">
                                                </div>
                                            </div>

                                            <div class="form-group">

                                                <label class="form-label" for="pay-amount-1">Meta Description</label>
                                                <div class="form-control-wrap">
                                                    <textarea id="meta-description"name="meta_description"class="form-control">{{ $category_data->meta_description }}</textarea>
                                                    <p id="char-count">0/150 characters</p>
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
