@extends('admin.layouts.layout')
@section('title', ' Edit Role and permission')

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
                                        <h5 class="card-title"> Update Role</h5>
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

                                    <form method="post"
                                        action="{{ route('update.roles.permissions', ['id' => $role->id]) }}">
                                        @csrf
                                        <div class="row g-4 ">

                                            {{-- role Select box --}}
                                            <div class="form-group mb-0">
                                                <label class="form-label">Role</label>
                                                <div class="form-control-wrap">
                                                    <h4>{{ $role->name }}</h4>

                                                </div>
                                            </div>

                                            {{-- All permission select box --}}
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="checkDefaultmain">
                                                <label class="custom-control-label" for="checkDefaultmain">All
                                                    Permissions</label>
                                            </div>

                                            <hr>

                                            {{-- permissions along permission's groups --}}
                                            @foreach ($permission_groups as $group)
                                                <div class="row">
                                                    <div class="col-3">
                                                        @php
                                                            $permission = App\Models\Admin::getPermissionByGroupName($group->group_name);
                                                        @endphp

                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox"
                                                                class="custom-control-input group-checkbox"
                                                                id="checkDefault{{ $group->group_name }}"
                                                                data-group-id="{{ $group->group_name }}"
                                                                {{ App\Models\Admin::roleHasPermissions($role, $permission) ? 'checked' : '' }}>
                                                            <label class="custom-control-label"
                                                                for="checkDefault{{ $group->group_name }}">{{ $group->group_name }}</label>

                                                            <div class="text-danger">
                                                                @error('permission.' . $group->group_name)
                                                                    {{ $message }}
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-9">
                                                        @foreach ($permission as $perm)
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" name="permission[]"
                                                                    class="custom-control-input permission-checkbox"
                                                                    id="checkDefault{{ $perm->id }}"
                                                                    value="{{ $perm->id }}"
                                                                    data-group-id="{{ $group->group_name }}"
                                                                    {{ $role->hasPermissionTo($perm->name) ? 'checked' : '' }}>

                                                                <label class="custom-control-label"
                                                                    for="checkDefault{{ $perm->id }}">{{ $perm->name }}</label>
                                                            </div>
                                                            <br><br>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach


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
