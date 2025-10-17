@extends('admin.layouts.layout')
@section('title', ' Add Product Attributes')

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
                                        <h5 class="card-title"> Edit Attribute</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a
                                            href="{{ route('admin.attributes.show', ['id' => $attribute->id]) }}"class="btn btn-primary">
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
                                        action="{{ route('admin.attributes.update', ['id' => $attribute->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">


                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Name*</label>
                                                <div class="form-control-wrap"required>
                                                    <input type="text" name="name"value="{{ $attribute->name }}"
                                                        class="form-control" id="AutoCategoryName">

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
