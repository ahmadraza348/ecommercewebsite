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
                                        <h5 class="card-title"> Create Permission</h5>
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

                                    <form method="post" action="{{ route('store.permission') }}">
                                        @csrf
                                        <div class="row g-4 ">

                                            <div class="form-group mb-0">
                                                <label class="form-label">Permission Name*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="name" class="form-control auto_name_slug"
                                                        id="" value="{{ old('name') }}">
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
                                                        <option value=""selected disable>Select One</option>
                                                        <option value="inventory_category">Inventory Category</option>
                                                        <option value="brands">Brands</option>
                                                        <option value="blogs">Blogs</option>
                                                        <option value="system_admins">System Admins</option>
                                                        <option value="products">Products</option>
                                                        <option value="manage_site">Manage Site</option>
                                                        <option value="manage_orders">Manage Orders</option>
                                                        <option value="customer_list">Customer List</option>
                                                        <option value="customer_reviews">Customer Reviews</option>
                                                        <option value="faqs">Faqs</option>
                                                        <option value="user_quries">User Quries</option>
                                                        <option value="subscribers_list">Subscribers List</option>
                                                        <option value="roles_permissions">Roles & Permissions</option>

                                                    </select>
                                                    <div class="text-danger">
                                                        @error('group_name')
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
