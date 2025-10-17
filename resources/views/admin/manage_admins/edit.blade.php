@extends('admin.layouts.layout')
@section('title', ' Edit Admins')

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
                                        <h5 class="card-title"> Edit Admin</h5>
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

                                    <form method="post" action="{{ route('admin.update', ['id' => $admin_data->id]) }}">
                                        @csrf
                                        <div class="row g-4 ">

                                            <div class="form-group mb-0">
                                                <label class="form-label"> Name*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="name" class="form-control auto_name_slug"
                                                        id="" value="{{ $admin_data->name }}">
                                                    <div class="text-danger">
                                                        @error('name')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label"> Email*</label>
                                                <div class="form-control-wrap">
                                                    <input type="email" class="form-control " name="email"
                                                        value="{{ $admin_data->email }}">
                                                    <div class="text-danger">
                                                        @error('email')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group mb-0">
                                                <label class="form-label"> Password*</label>
                                                <div class="form-control-wrap">
                                                    <input type="password" name="password" class="form-control "
                                                        id="" value="{{ $admin_data->password }}">
                                                    <div class="text-danger">
                                                        @error('password')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group mb-0">
                                                <label class="form-label"> Role*</label>
                                                <div class="form-control-wrap">
                                                    <div class="form-group">
                                                        <select class="form-control" name="role" id="">
                                                            <option value="">Select</option>
                                                            @foreach ($roles as $item)
                                                                <option value="{{ $item->id }}"
                                                                    @if ($admin_data->roles->first() && $item->id == $admin_data->roles->first()->id) selected @endif>
                                                                    {{ $item->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                    </div>
                                                    <div class="text-danger">
                                                        @error('role')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>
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
