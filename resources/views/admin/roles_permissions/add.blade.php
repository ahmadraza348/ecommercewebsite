@extends('admin.layouts.layout')
@section('title', ' Manage Role and permission')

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
                                        <h5 class="card-title"> Select Role</h5>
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

                                    <form method="post" action="{{ route('store.roles.permissions') }}">
                                        @csrf
                                        <div class="row g-4 ">

                                            {{-- Roles select box --}}
                                            <div class="form-group mb-0">
                                                <label class="form-label">Select Role*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2"name="role_id" data-search="on">
                                                        <option value=""selected disable>Select One</option>
                                                        @foreach ($roles as $item)
                                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                        @endforeach

                                                    </select>
                                                    <div class="text-danger">
                                                        @error('role_id')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>

                                                </div>
                                            </div>

                                            {{-- all Permissions selectbox --}}
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="checkDefaultmain">
                                                <label class="custom-control-label" for="checkDefaultmain">All
                                                    Permissions</label>
                                            </div>
                                            <hr>

                                            @foreach ($permission_groups as $group)
                                                <div class="row">

                                                    {{-- permission group name --}}
                                                    <div class="col-3">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox"
                                                                class="custom-control-input group-checkbox"
                                                                id="checkDefault{{ $group->group_name }}"
                                                                data-group-id="{{ $group->group_name }}">
                                                            <label class="custom-control-label"
                                                                for="checkDefault{{ $group->group_name }}">{{ $group->group_name }}</label>

                                                            <div class="text-danger">
                                                                @error('permission.' . $group->group_name)
                                                                    {{ $message }}
                                                                @enderror
                                                            </div>
                                                        </div>

                                                    </div>

                                                    {{-- fetch all permissions according to permission's group name --}}
                                                    <div class="col-9">
                                                        @php
                                                            $permission = App\Models\Admin::getPermissionByGroupName($group->group_name);
                                                        @endphp
                                                        @foreach ($permission as $individualPermission)
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" name="permission[]"
                                                                    class="custom-control-input permission-checkbox"
                                                                    id="checkDefault{{ $individualPermission->id }}"
                                                                    value="{{ $individualPermission->id }}"
                                                                    data-group-id="{{ $group->group_name }}">

                                                                <label class="custom-control-label"
                                                                    for="checkDefault{{ $individualPermission->id }}">{{ $individualPermission->name }}</label>
                                                            </div>
                                                            <br><br>
                                                        @endforeach

                                                    </div>

                                                </div>
                                            @endforeach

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
    @push('scripts')
        <script>
            $(document).ready(function() {
                $("#checkDefaultmain").on("click", function() {
                    var isChecked = $(this).prop("checked");
                    // Select/deselect all other checkboxes based on its state
                    $(".custom-control-input").not(this).prop("checked", isChecked);
                });

                // Handle group checkboxes
                $(".group-checkbox").on("click", function() {
                    var isChecked = $(this).prop("checked");
                    var groupId = $(this).data("group-id");
                    $(".permission-checkbox[data-group-id='" + groupId + "']").prop("checked", isChecked);
                });
            });
        </script>
    @endpush
    @push('styles')
        <style>
            .custom-control-label {
                text-transform: capitalize
            }
        </style>
    @endpush
@endsection
