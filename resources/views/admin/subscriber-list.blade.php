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
                                            <th>Id</th>
                                            <th>Email</th>
                                            <th>Subscribed at</th>


                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($subs as $item)
                                            @if ($item != null)
                                                <tr>

                                                    <td class="pt-4">{{ $item->id }}</td>
                                                    <td class="pt-4">{{ $item->email }}</td>
                                                    <td class="pt-4">{{ date('d M Y', strtotime($item->created_at)) }}</td>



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
