@extends('admin.layouts.layout')
@section('title', 'Setting')
@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">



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



                                    <form method="post" action="{{ route('admin.setting.submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4">
                                            <div class="d-flex">
                                                <div class="" style="">
                                                    <div id="front-image-preview" class="mb-3"></div>
                                                </div>
                                            </div>
                                            @if (isset($setting->logo) && $setting->logo)
                                                <div class="form-group">
                                                    <img src="{{ asset('storage/' . $setting->logo) }}"
                                                        alt=""style="">
                                                </div>
                                            @endif

                                            <div class="form-group">
                                                <label class="form-label" for="front-image-upload">Upload Header
                                                    Logo</label>
                                                <input type="file" class="form-control" id="front-image-upload"
                                                    name="logo" accept="image/*">
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1">Address</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="address"
                                                        value="{{ $setting->address ?? '' }}" class="form-control">
                                                </div>
                                            </div>



                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Phone</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="phone"value="{{ $setting->phone ?? '' }}"
                                                        class="form-control">

                                                </div>
                                            </div>



                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Fax</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="fax"
                                                        class="form-control"value="{{ $setting->fax ?? '' }}">

                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Email</label>
                                                <div class="form-control-wrap">
                                                    <input type="email" name="email"
                                                        class="form-control"value="{{ $setting->email ?? '' }}">

                                                </div>
                                            </div>

                                            <h4>Social Login</h4>

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Facebook </label>
                                                <div class="form-control-wrap">
                                                    <input type="link" name="facebook"
                                                        class="form-control"value="{{ $setting->facebook ?? '' }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Instagram </label>
                                                <div class="form-control-wrap">
                                                    <input type="link" name="instagram"
                                                        class="form-control"value="{{ $setting->instagram ?? '' }}">

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Linked In </label>
                                                <div class="form-control-wrap">
                                                    <input type="link" name="linked_in"
                                                        class="form-control"value="{{ $setting->linked_in ?? '' }}">

                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Twitter </label>
                                                <div class="form-control-wrap">
                                                    <input type="link" name="twitter"
                                                        class="form-control"value="{{ $setting->twitter ?? '' }}">

                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" for="full-name-1"> Pintrest </label>
                                                <div class="form-control-wrap">
                                                    <input type="link" name="pintrest"
                                                        class="form-control"value="{{ $setting->pintrest ?? '' }}">

                                                </div>
                                            </div>



                                            <!-- More form fields... -->

                                            <div class="form-group">
                                                <button type="submit" class="btn btn-lg btn-primary">Save</button>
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
