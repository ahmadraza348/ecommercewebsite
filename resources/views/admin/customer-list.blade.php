@extends('admin.layouts.layout')
@section('title', 'Our Customers')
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
                                    <h5 class="card-title"> Customer List</h5>
                                </div>


                            </div>
                        </div>

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                                <table class="datatable-init-export nowrap table table-striped" data-export-title="Export">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Joined from</th>
                                            <th>Country</th>
                                            <th>City</th>
                                            <th>State</th>
                                            <th>Zip</th>
                                            <th>Address</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($customer->unique('name') as $item)
                                            @if ($item != null)
                                                <tr>

                                                    <td class="pt-4">{{ $item->first_name }} {{ $item->last_name }}</td>
                                                    <td class="pt-4">{{ $item->user_email }}</td>
                                                    <td class="pt-4">{{ $item->phone }}</td>
                                                    <td class="pt-4">{{ date('d M Y', strtotime($item->created_at)) }}</td>
                                                    <td class="pt-4">{{ $item->country }}</td>
                                                    <td class="pt-4">{{ $item->city }}</td>
                                                    <td class="pt-4">{{ $item->state }}</td>
                                                    <td class="pt-4">{{ $item->zip_code }}</td>
                                                    <td class="pt-4">{{ $item->address }}</td>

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
