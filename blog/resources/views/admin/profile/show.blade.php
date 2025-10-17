@extends('admin.layouts.layout')
@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="row justify-center">
                        <div class="col-md-6">
                            <div class="card card-bordered">
                                <div class="card-inner">
                                    <div class="team">

                                        <div class="user-card user-card-s2">
                                            <div class="user-avatar lg bg-primary">
                                                @if ($admin->image)
                                                    <img id="imagePreview" src="{{ asset('product/' . $admin->image) }}">
                                                @else
                                                    <img id="imagePreview" src="{{ asset('frontend/img/no-profile.png') }}">
                                                @endif
                                                <div class="status dot dot-lg dot-success"></div>
                                            </div>
                                            <div class="user-info">
                                                <h2 class="lead-text">{{ $admin->name }}</h5>

                                                    <span class="sub-text">Administator</span>

                                            </div>
                                        </div>
                                        <ul class="team-info">
                                            <li><span>Join
                                                    Date</span><span>{{ date('d M Y', strtotime($admin->created_at)) }}</span>
                                            </li>
                                            @if ($admin->phone)
                                                <li><span>Phone No.</span><span>{{ $admin->phone }}</span></li>
                                            @endif
                                            <li><span>Email</span><span>{{ $admin->email }}</span></li>

                                        </ul>
                                        <div class="team-view">
                                            <a href="{{ route('admin.profile.edit') }}"
                                                class="btn btn-block btn-dim btn-primary"><span>Edit Profile</span></a>
                                        </div>
                                    </div><!-- .team -->
                                </div><!-- .card-inner -->
                            </div><!-- .card -->
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>
@endsection
