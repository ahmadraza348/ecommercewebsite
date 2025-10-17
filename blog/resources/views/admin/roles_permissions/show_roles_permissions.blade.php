@extends('admin.layouts.layout')
@section('title', ' Manage Roles/Permissions')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Manage Roles and Permissions</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('add.roles.permissions') }}"class="btn btn-primary">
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
                                        <th>Role </th>
                                        <th>Assigned Permissions</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($all_roles as $item)
                                        @if ($item != null)
                                            <tr>

                                                <td class="pt-4">{{ $item->name }}</td>
                                                <td>
                                                    <div class="d-flex flex-wrap ">
                                                        @foreach ($item->permissions as $per) 
                                                            <span
                                                                class="mx-1 btn btn-danger btn-sm mr-2 mb-2">{{ $per->name }}</span>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="pt-4">
                                                    <a
                                                        href="{{ route('edit.roles.permissions', ['id' => $item->id]) }}"class="btn btn-sm btn-primary"><em
                                                            class="icon ni ni-edit"></em>
                                                    </a>
                                                    <a onclick="return confirm('Are you sure to Delete Role and permissions?')"
                                                        href="{{ route('delete.roles.permimssions', ['id' => $item->id]) }}"class="btn btn-sm btn-danger"><em
                                                            class="icon ni ni-trash"></em>
                                                    </a>

                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
