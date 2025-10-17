@extends('admin.layouts.layout')
@section('title', 'Create Post')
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
                                        <h5 class="card-title"> Create Post</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ route('blog.post.show') }}"class="btn btn-primary">
                                            <em class="icon ni ni-arrow-left"></em> Back
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    <form method="post" action="{{ route('blog.post.submit') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="col-lg-12">
                            <div class="card card-bordered h-100">
                                <div class="card-inner">


                                    <div class="form-control-wrap">
                                        <label class="form-label" for="full-name-1"> Meta Title*</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="meta_title" class="form-control"
                                                id="AutoCategoryName" value="{{ old('meta_title') }}">

                                        </div>
                                    </div><br>


                                    <div class="form-group">
                                        <label class="form-label">Select Category*</label>
                                        <div class="form-control-wrap">
                                            <select class="form-select js-select2"name="category_id"id="category-dd"
                                                data-search="on">
                                                <option value="default_option">Select One</option>
                                                @foreach ($blog_category as $item)
                                                    <option
                                                        value="{{ $item->id }}"{{ old('category_id') == $item->id ? 'selected' : '' }}>
                                                        {{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>



                                </div>
                            </div>




                            <div class="card card-bordered h-100">
                                <div class="card-inner">

                                    <div class="d-flex">
                                        <div class=""style="">
                                            <div id="front-image-preview"class="mb-3 "></div>
                                        </div>

                                        <div class=""style="">
                                            <div id="back-image-preview"class="mb-3 "></div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label " for="fca-image-upload">Upload Featured
                                            Image*</label>
                                        <input type="file" class="form-control"
                                            id="front-image-upload"name="featured_image" accept="image/*">
                                    </div>


                                </div>
                            </div>
                            <div class="card card-bordered h-100">
                                <div class="card-inner">


                                    <div class="form-group">
                                        <label class="form-label" for="pay-amount-1">Post</label>
                                        <textarea id="summernote" name="long_description">{{ old('long_description') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-bordered h-100">
                                <div class="card-inner">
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
                                        <label class="form-label" for="tags">Post Tags</label>
                                        <div class="form-control-wrap">
                                            <input type="text" class="form-control "name="post_tags"
                                                id="productTagsInput"value="{{ old('post_tags') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <br>

                            <div class="card-head"style="margin:0">

                                <input type="submit" value="Save" name="save" class="btn btn-primary mx-3">

                            </div>

                        </div>





                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
