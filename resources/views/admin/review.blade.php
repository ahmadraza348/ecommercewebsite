@extends('admin.layouts.layout')
@section('title', 'Reviews')
@section('content')
    <!-- content @s
        -->
        <div class="nk-content ">
            <div class="container-fluid">
                <div class="nk-content-inner">
                    <div class="nk-content-body">


                        <div class="card card-bordered mb-5">
                            <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                                <div class="card-head"style="margin:0">
                                    <h5 class="card-title"> Product Reviews</h5>
                                </div>


                            </div>
                        </div>

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                                <table class="datatable-init-export nowrap table table-striped" data-export-title="Export">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Star Rating</th>
                                            <th>Comment</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($reviews as $item)
                                            @if ($item != null)
                                                <tr>

                                                    <td class="pt-4">{{ $item->product_id }}</td>
                                                    <td class="pt-4">{{ $item->name }}</td>
                                                    <td class="pt-4">{{ $item->email }}</td>
                                                    <td class="pt-4">{{ $item->star_rating }}</td>
                                                    <td class="pt-4">{{ $item->comments }}</td>

                                                    <td class="pt-4">


                                                        <a href="{{ route('admin.review.delete', ['id' => $item->id]) }}"
                                                            class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Are you sure to Delete Review?')">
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
        <!-- content @e -->
    @endsection
