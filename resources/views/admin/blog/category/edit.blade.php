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
                                        <a href="{{ url()->previous() }}"class="btn btn-primary">
                                            <em class="icon ni ni-arrow-left"></em> Back
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-gs"style="justify-content: center;">
                        <div class="col-lg-8">
                            <div class="card card-bordered h-100">
                                <div class="card-inner">

                                    <form method="post"
                                        action="{{ route('blog.category.update', ['id' => $blog_category->id]) }}">
                                        @csrf
                                        <div class="row g-4 ">

                                            <div class="form-group mb-0">
                                                <label class="form-label"> Name*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="name" id="AutoCategoryName"
                                                        class="form-control auto_name_slug"
                                                        value="{{ $blog_category->name }}">
                                                    <div class="text-danger">
                                                        @error('name')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label"> Slug*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" id="AutoCategorySlug"
                                                        class="form-control auto_slug_name" name="slug"
                                                        value="{{ $blog_category->slug }}">
                                                    <div class="text-danger">
                                                        @error('slug')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>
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
