@extends('admin.layouts.layout')
@section('title', ' Create Permission')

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
                                        <h5 class="card-title"> Edit Permission</h5>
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

                                    <form method="post" action="{{ route('update.permission', $permission->id) }}">
                                        @csrf
                                        <div class="row g-4 ">

                                            <div class="form-group mb-0">
                                                <label class="form-label">Permission Name*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="name" class="form-control auto_name_slug"
                                                        id="" value="{{ $permission->name }}">
                                                    <div class="text-danger">
                                                        @error('name')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group mb-0">
                                                <label class="form-label">Group Name*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2"name="group_name"
                                                        data-search="on">
                                                        <option value="" disabled>Select One</option>
                                                        <option
                                                            value="inventory_category"@if ($permission->group_name == 'inventory_category') selected @endif>
                                                            Inventory Category
                                                        </option>
                                                        <option
                                                            value="brands"@if ($permission->group_name == 'brands') selected @endif>
                                                            Brands
                                                        </option>
                                                        <option
                                                            value="products"@if ($permission->group_name == 'products') selected @endif>
                                                            Products
                                                        </option>
                                                        <option
                                                            value="manage_site"@if ($permission->group_name == 'manage_site') selected @endif>
                                                            Manage Site
                                                        </option>
                                                        <option
                                                            value="manage_orders"@if ($permission->group_name == 'manage_orders') selected @endif>
                                                            Manage Orders
                                                        </option>
                                                        <option
                                                            value="system_admins"@if ($permission->group_name == 'system_admins') selected @endif>
                                                            System Admins
                                                        </option>
                                                        <option
                                                            value="blogs"@if ($permission->group_name == 'blogs') selected @endif>
                                                            Blogs
                                                        </option>
                                                        <option
                                                            value="customer_list"@if ($permission->group_name == 'customer_list') selected @endif>
                                                            Customer List
                                                        </option>
                                                        <option
                                                            value="customer_reviews"@if ($permission->group_name == 'customer_reviews') selected @endif>
                                                            Customer Reviews
                                                        </option>
                                                        <option
                                                            value="faqs"@if ($permission->group_name == 'faqs') selected @endif>
                                                            Faqs
                                                        </option>
                                                        <option
                                                            value="user_quries"@if ($permission->group_name == 'user_quries') selected @endif>
                                                            User Quries
                                                        </option>
                                                        <option
                                                            value="subscribers_list"@if ($permission->group_name == 'subscribers_list') selected @endif>
                                                            Subscribers List
                                                        </option>
                                                        <option
                                                            value="roles_permissions"@if ($permission->group_name == 'roles_permissions') selected @endif>
                                                            Roles & Permissions
                                                        </option>

                                                    </select>
                                                    <div class="text-danger">
                                                        @error('group_name')
                                                            {{ $message }}
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>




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
@endsection
