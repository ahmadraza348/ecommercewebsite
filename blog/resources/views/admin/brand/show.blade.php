@extends('admin.layouts.layout')
@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">


                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Brands</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('admin.brand.add') }}"class="btn btn-primary">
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
                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($brand as $item)
                                        @if ($item != null)
                                            <tr>
                                                <td>
                                                    <img src="{{ asset('storage/' . $item->image) }}"
                                                        alt=""style="width: 70px;  height: 70px; object-fit: cover;">
                                                </td>
                                                <td class="pt-4">{{ $item->name }}</td>
                                                <td class="pt-4">
                                                    <div class="form-group">
                                                        @if ($item->status == 1)
                                                            <a href="{{ route('brand.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-success">Enabled</a>
                                                        @else
                                                            <a href="{{ route('brand.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-danger">Disabled</a>
                                                        @endif

                                                    </div>
                                                </td>
                                                <td class="pt-4">
                                                    <a
                                                        href="{{ route('admin.brand.edit', ['id' => $item->id]) }}"class="btn btn-sm btn-primary"><em
                                                            class="icon ni ni-edit"></em></a>
                                                    <a href="{{ route('admin.brand.delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Your all Products Related to this brand will be Deleted. Are you sure to Delete Brand?')">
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
