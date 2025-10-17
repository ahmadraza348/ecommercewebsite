@extends('admin.layouts.layout')
@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="col-lg-6">
                            <div class="card card-bordered h-100">
                                <div class="card-inner">
                                    <div class="card-head">
                                        <h5 class="card-title">Edit Profile </h5>
                                    </div>

                                    <form method="post"
                                        action="{{ route('admin.profile.submit') }}"enctype="multipart/form-data">
                                        @csrf


                                        <div class="form-group">
                                            <label class="form-label" for="full-name">Profile Photo</label>
                                            <div class="form-control-wrap">

                                                <div class="avatar-upload">
                                                    <div class="avatar-edit">
                                                        <input type='file' id="imageUpload" name="image"
                                                            accept=".png, .jpg, .jpeg" onchange="previewFile()" />
                                                        <label for="imageUpload"></label>
                                                    </div>
                                                    @if ($admin->image)
                                                        <div class="avatar-preview">
                                                            <img id="imagePreview"
                                                                src="{{ asset('product/' . $admin->image) }}">
                                                        </div>
                                                    @else
                                                        <div class="avatar-preview">
                                                            <img id="imagePreview"
                                                                src="{{ asset('frontend/img/no-profile.png') }}">
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>



                                        <div class="form-group">
                                            <label class="form-label" for="full-name">Full Name</label>
                                            <div class="form-control-wrap">
                                                <input type="text" class="form-control" value="{{ $admin->name }}"
                                                    id="full-name"name="name">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="email-address">Email address</label>
                                            <div class="form-control-wrap">
                                                <input type="email"name="email" class="form-control"
                                                    id="email-address"value="{{ $admin->email }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" for="phone-no">Phone No</label>
                                            <div class="form-control-wrap">
                                                <input type="number"name="phone" class="form-control"
                                                    id="phone-no"value="{{ $admin->phone }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Gender</label>
                                            <ul class="custom-control-group g-3 align-center">
                                                <li>
                                                    <div class="form-check">
                                                        <label class="form-check-label">
                                                            <input type="radio" class="form-check-input" name="gender"
                                                                id="male" value="male"
                                                                @if ($admin->gender === 'male') checked @endif>
                                                            Male
                                                        </label>
                                                    </div>
                                                </li>

                                                <li>
                                                    <div class="form-check">
                                                        <label class="form-check-label">
                                                            <input type="radio" class="form-check-input" name="gender"
                                                                id="female" value="female"
                                                                @if ($admin->gender === 'female') checked @endif>
                                                            Female
                                                        </label>
                                                    </div>
                                                </li>

                                                <li>
                                                    <div class="form-check">
                                                        <label class="form-check-label">
                                                            <input type="radio" class="form-check-input" name="gender"
                                                                id="rather" value="rather"
                                                                @if ($admin->gender === 'rather') checked @endif>
                                                            Rather not to say
                                                        </label>
                                                    </div>
                                                </li>

                                            </ul>
                                        </div>


                                        <div class="form-group">
                                            <button type="submit" class="btn btn-lg btn-primary">Save
                                                Informations</button>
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
