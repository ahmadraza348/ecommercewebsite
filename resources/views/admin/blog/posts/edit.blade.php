@extends('admin.layouts.layout')
@section('title', 'Update Post')
@section('content')
    <div class="nk-content">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="row g-gs" style="justify-content: center;">
                        <div class="col-lg-12">
                            <div class="card card-bordered mb-5">
                                <div class="card-inner d-flex justify-content-between" style="padding: 1rem">
                                    <div class="card-head" style="margin: 0">
                                        <h5 class="card-title">Update Post</h5>
                                    </div>
                                    <div class="card-head" style="margin: 0">
                                        <a href="{{ route('blog.post.show') }}" class="btn btn-primary">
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

                    <form method="post" action="{{ route('blog.post.update', ['id' => $blog_post->id]) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="col-lg-12">
                            <div class="card card-bordered h-100">
                                <div class="card-inner">
                                    <div class="form-control-wrap">
                                        <label class="form-label" for="meta_title">Meta Title*</label>
                                        <input type="text" name="meta_title" class="form-control" id="meta_title"
                                            value="{{ $blog_post->meta_title }}">
                                    </div><br>

                                    <div class="form-group">
                                        <label class="form-label">Select Category*</label>
                                        <div class="form-control-wrap">
                                            <select class="form-select js-select2" name="category_id" id="category_id"
                                                data-search="on">
                                                <option value="default_option">Select One</option>
                                                @foreach ($categories as $category)
                                                    <!-- Replace $blog_post with $categories or the variable containing categories -->
                                                    <option value="{{ $category->id }}"
                                                        {{ $category->id == $blog_post->category_id ? 'selected' : '' }}>
                                                        {{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-bordered h-100">
                                <div class="card-inner">
                                    <div class="d-flex">
                                        <div class="">
                                            <div id="front-image-preview" class="mb-3 "></div>
                                        </div>

                                        <div class="">
                                            <div id="back-image-preview" class="mb-3 "></div>
                                        </div>
                                    </div>


                                    <div class=""style="">
                                        <label class="form-label " for="image-upload">Current Image</label> <br>
                                        <img src="{{ asset('storage/' . $blog_post->featured_image) }}"
                                            alt=""style="width: 100px;  height: 100px; object-fit: cover;">
                                    </div>

                                    <div class=""style="">
                                        <div id="front-image-preview"class="mb-3"></div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label " for="image-upload">Upload Image</label>
                                        <input type="file" class="form-control"
                                            id="front-image-upload"name="featured_image" accept="image/*">
                                    </div>
                                </div>
                            </div>

                            <div class="card card-bordered h-100">
                                <div class="card-inner">
                                    <div class="form-group">
                                        <label class="form-label" for="long_description">Post</label>
                                        <textarea id="summernote" name="long_description" rows="4">{{ $blog_post->long_description }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-bordered h-100">
                                <div class="card-inner">
                                    <div class="form-group">
                                        <label class="form-label" for="keywords">Meta Keywords</label>
                                        <div class="form-control-wrap">
                                            <input type="text" class="form-control "name="meta_keywords"
                                                id="keywordInput"value="{{ $blog_post->meta_keywords }}">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label" for="meta_description">Meta Description</label>
                                        <div class="form-control-wrap">
                                            <textarea id="meta_description" name="meta_description" class="form-control">{{ $blog_post->meta_description }}</textarea>
                                            <p id="char-count">0/150 characters</p>
                                        </div>
                                        <div id="error-message" style="color: red;"></div>
                                    </div>



                                </div>
                            </div>

                            <br>

                            <div class="card-head" style="margin: 0">
                                <input type="submit" value="Save" name="save" class="btn btn-primary mx-3">
                                <input type="submit" value="Save & Edit" name="save_edit" class="btn btn-primary mx-3">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
