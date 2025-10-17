@extends('admin.layouts.layout')
@section('title', ' Edit Child Category')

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
                                        <h5 class="card-title"> Edit Child Category</h5>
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

                                    <form method="post"
                                        action="{{ route('admin.childcategory.update', ['id' => $childcategory->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">



                                            <div class="form-group">
                                                <label class="form-label">Change Category*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2" name="category_id"
                                                        data-search="on">
                                                        @foreach ($category_data as $item)
                                                            <option value="{{ $item->id }}"
                                                                @if ($childcategory->category_id == $item->id) selected @endif>
                                                                {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label">Change Sub Category*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2" name="subcategory_id"
                                                        data-search="on">
                                                        @foreach ($subcategory as $item)
                                                            <option value="{{ $item->id }}"
                                                                @if ($childcategory->subcategory_id == $item->id) selected @endif>
                                                                {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>





                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1">Name</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="name" class="form-control"
                                                        id="AutoCategoryName"value="{{ $childcategory->name }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="email-address-1"> Slug</label>
                                                <div class="form-control-wrap">
                                                    <input type="text"
                                                        class="form-control"value="{{ $childcategory->slug }}"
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
