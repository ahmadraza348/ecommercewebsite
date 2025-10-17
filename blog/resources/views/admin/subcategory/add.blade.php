@extends('admin.layouts.layout')
@section('title', ' Create Sub Category')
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
                                        <h5 class="card-title"> Create Sub Category</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ route('admin.subcategory.show') }}"class="btn btn-primary">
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

                                    <form method="post" action="{{ route('admin.subcategory.submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">



                                            <div class="form-group">
                                                <label class="form-label">Select Category*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2"name="category_id"
                                                        data-search="on"required id="default-06">
                                                        <option value="default_option">Select </option>
                                                        @foreach ($category_data as $item)
                                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>




                                            <div class="form-group">
                                                <label class="form-label"> Name*</label>
                                                <div class="form-control-wrap"required>
                                                    <input type="text" name="name" class="form-control"
                                                        id="AutoCategoryName" required>

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label"> Slug*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" class="form-control" name="slug"
                                                        id="AutoCategorySlug" required>

                                                </div>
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
