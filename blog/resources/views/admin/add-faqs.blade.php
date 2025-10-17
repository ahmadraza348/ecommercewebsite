@extends('admin.layouts.layout')
@section('title', ' Create Faq')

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
                                        <h5 class="card-title"> Create Faq</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ route('admin.faqs') }}"class="btn btn-primary">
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
                                    <form method="post" action="{{ route('admin.faqs.submit') }}"id="my-form"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">
                                            <div class=""style="">
                                                <div id="image-preview"class="mb-3"></div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Question*</label>
                                                <div class="form-control-wrap"required>
                                                    <input type="text" name="question" class="form-control"
                                                        id="AutoCategoryName" required value="{{ old('question') }}">

                                                </div>
                                            </div>



                                            <div class="form-group">

                                                <label class="form-label" for="pay-amount-1">Answer*</label>
                                                <div class="form-control-wrap">
                                                    <textarea name="answer"class="form-control">{{ old('answer') }}</textarea>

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
