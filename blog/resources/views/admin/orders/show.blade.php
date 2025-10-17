@extends('admin.layouts.layout')
@section('title', ' Orders')


@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">


                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Customer Orders</h5>

                            </div>
                        </div>
                    </div>

                    <div class="card card-bordered card-preview">
                        <div class="card-inner">
                            <a href="{{ route('order-export') }}"class="btn btn-primary mb-2 "style="">
                                Export
                                Orders</a>

                            <table class="datatable-init-export nowrap table table-striped " data-export-title="Export">
                                <thead>
                                    <tr>
                                        <th>Order id</th>
                                        <th>User Email</th>
                                        <th>User Name</th>
                                        <th>Order Status</th>
                                        <th>Send Email</th>
                                        <th>Order Time</th>
                                        <th>Payment method</th>
                                        <th>Grand Total</th>
                                        <th>Phone</th>
                                        <th>Country</th>
                                        <th>City</th>
                                        <th>Address</th>
                                        <th>State</th>
                                        <th>Zip</th>
                                        <th>Order Notes</th>

                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($orders as $item)
                                        @if ($item != null)
                                            <tr>

                                                <td class="pt-4">{{ $item->id }}</td>
                                                <td class="pt-4">{{ $item->user_email }}</td>
                                                <td class="pt-4">{{ $item->first_name }}</td>



                                                <td class="nk-tb-col tb-col-md">
                                                    <div class="form-group">
                                                        @if ($item->order_status == 0)
                                                            <a href="{{ route('order.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-success">Delivered</a>
                                                        @else
                                                            <a href="{{ route('order.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-danger">Pending</a>
                                                        @endif

                                                    </div>
                                                </td>


                                                <td class="nk-tb-col tb-col-md">
                                                    <div class="form-group">
                                                        <a href="{{ route('send-order-mail', ['id' => $item->id]) }}"
                                                            class="btn btn-sm btn-primary">Send</a>
                                                    </div>
                                                </td>



                                                <td class="pt-4">{{ date('d M Y', strtotime($item->created_at)) }}</td>
                                                <td class="pt-4">{{ $item->payment_method }}</td>
                                                <td class="pt-4">{{ $item->grand_total }}</td>

                                                <td class="pt-4">{{ $item->phone }}</td>
                                                <td class="pt-4">{{ $item->country }}</td>
                                                <td class="pt-4">{{ $item->city }}</td>
                                                <td class="pt-4">{{ $item->address }}</td>
                                                <td class="pt-4">{{ $item->state }}</td>
                                                <td class="pt-4">{{ $item->zip_code }}</td>
                                                <td class="pt-4">{{ $item->order_notes }}</td>

                                                <td class="pt-4">
                                                    <a
                                                        href="{{ route('admin.order.details', ['id' => $item->id]) }}"class="btn btn-sm btn-primary"><em
                                                            class="icon ni ni-cart-fill"></em></a>


                                                    <a href="{{ route('admin.order.delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are You sure to Delete Order. Your all ordered products will also be deleted')">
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
