@extends('admin.layouts.layout')

@section('title', ' All Coupons')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">


                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Coupons</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('admin.coupon.add') }}"class="btn btn-primary">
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
                                        <th>Coupon Code</th>
                                        <th>Amount</th>
                                        <th>Amount Type</th>
                                        <th>Status</th>
                                        <th>Expiry Date</th>
                                        <th>Create at</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($coupon as $item)
                                        @if ($item != null)
                                            <tr>

                                                <td class="pt-4">{{ $item->coupon_code }}</td>
                                                <td class="pt-4">{{ $item->amount }}</td>
                                                <td class="pt-4">{{ ucwords($item->amount_type) }}</td>

                                                <td class="pt-4">
                                                    <div class="form-group">
                                                        @if ($item->status == 1)
                                                            <a href="{{ route('coupon.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-success">Enabled</a>
                                                        @else
                                                            <a href="{{ route('coupon.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-danger">Disabled</a>
                                                        @endif
                                                    </div>
                                                </td>

                                                <td class="pt-4">{{ date('d M Y', strtotime($item->expiry_date)) }}</td>
                                                <td class="pt-4">{{ date('d M Y', strtotime($item->created_at)) }}</td>

                                                <td class="pt-4">
                                                    <a
                                                        href="{{ route('admin.coupon.edit', ['id' => $item->id]) }}"class="btn btn-sm btn-primary"><em
                                                            class="icon ni ni-edit"></em></a>

                                                    <a href="{{ route('admin.coupon.delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure to Delete Coupon?')">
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
