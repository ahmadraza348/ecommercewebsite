@extends('admin.layouts.layout')
@section('title', $customer->first_name . ' Products')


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
                                        <h5 class="card-title"> {{ $customer->first_name }}'s ordered Products</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a
                                            href="{{ route('admin.order.show', ['id' => $customer->id]) }}"class="btn btn-primary">
                                            <em class="icon ni ni-arrow-left"></em> Back
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="card card-bordered card-preview">
                        <div class="card-inner">
                            <table class="datatable-init-export nowrap table table-striped " data-export-title="Export">
                                <thead>
                                    <tr>
                                        <th>Brand</th>
                                        <th>User Email</th>
                                        <th>Image</th>
                                        <th>Product Name</th>
                                        <th>Color</th>
                                        <th>Price</th>
                                        <th>Unit Price</th>
                                        <th>Plus Price</th>
                                        <th>Size</th>
                                        <th>Quantity</th>
                                        <th>Description</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($order_detail as $item)
                                        @if ($item != null)
                                            <tr>

                                                <td class="pt-4">{{ $item->brand->name }}</td>
                                                <td class="pt-4">{{ $item->user_email }}</td>
                                                <td class="pt-4"><img style="width:100px; height:100px"
                                                        src="{{ asset('storage/' . $item->pro_image) }}" alt="">
                                                </td>
                                                <td class="pt-4">{{ $item->pro_name }}</td>
                                                <td class="pt-4">{{ $item->pro_color }}</td>

                                                <td class="pt-4">{{ $item->pro_price }}</td>
                                                <td class="pt-4">{{ $item->pro_unit_price }}</td>
                                                <td class="pt-4">{{ $item->attr_updated_price }}</td>
                                                <td class="pt-4">{{ $item->pro_size }}</td>
                                                <td class="pt-4">{{ $item->pro_quantity }}</td>
                                                <td class="pt-4">{{ $item->pro_description }}</td>

                                                <td class="pt-4">

                                                    <a href="{{ route('admin.order.details.delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure to delete ordered Product?')">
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


                </div>
            </div>
        </div>
    </div>
@endsection
