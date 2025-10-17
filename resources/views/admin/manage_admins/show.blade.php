@extends('admin.layouts.layout')

@section('title', ' Manage Admins')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">


                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Categories</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('admin.create') }}"class="btn btn-primary">
                                    <em class="icon ni ni-plus-sm"></em> Add
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="card card-bordered card-preview">
                        <div class="card-inner">



                            <table class="datatable-init-export nowrap table table-striped" data-export-title="Export">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Role</th> <!-- New column for role -->
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admins as $item)
                                        @if ($item != null)
                                            <tr>
                                                <td>
                                                    @if ($item->image)
                                                        <img id="imagePreview"
                                                            style="width:80px; border-radius:100px"src="{{ asset('product/' . $item->image) }}">
                                                    @else
                                                        <img id="imagePreview"style="width:80px; border-radius:100px"
                                                            src="{{ asset('frontend/img/no-profile.png') }}">
                                                    @endif
                                                </td>
                                                <td class="pt-4">{{ $item->name }}</td>
                                                <td class="pt-4">{{ $item->email }}</td>
                                                <td class="pt-4">{{ $item->phone }}</td>
                                                <td class="pt-4">
                                                    @if ($item->roles->count() > 0)
                                                        {{ $item->roles->first()->name }}
                                                    @else
                                                        No Role Assigned
                                                    @endif
                                                </td> <!-- Display role name -->

                                                <td class="pt-4">
                                                    <div class="form-group">
                                                        @if ($item->status == 1)
                                                            <a href="{{ route('admin.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-danger">Disabled</a>
                                                        @else
                                                            <a href="{{ route('admin.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-success">Enabled</a>
                                                        @endif
                                                    </div>
                                                </td>


                                                <td class="pt-4">
                                                    <a
                                                        href="{{ route('admin.edit', ['id' => $item->id]) }}"class="btn btn-sm btn-primary"><em
                                                            class="icon ni ni-edit"></em></a>

                                                    <a href="{{ route('admin.delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm(' Are you sure to Delete System User?')">
                                                        <em class="icon ni ni-trash"></em>
                                                    </a>


                                                </td>

                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>


                        </div>
                    </div><!-- .card-preview -->
                </div> <!-- nk-block -->

            </div>
        </div>
    </div>
    </div>
@endsection
