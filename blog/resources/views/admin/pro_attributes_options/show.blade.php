@extends('admin.layouts.layout')
@section('title', ' Product Attributes')


@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">


                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Attributes Options</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('admin.products.show') }}"class="btn btn-primary mx-4">
                                    <em class="icon ni ni-arrow-left"></em> Back
                                </a>
                                <a
                                    href="{{ route('admin.attributes-options.add', ['id' => $product->id]) }}"class="btn btn-primary">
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
                                        <th>Option</th>
                                        <th>Attribute Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($attributes as $item)
                                        @if ($item != null)
                                            <tr>

                                                <td class="pt-4">{{ $item->name }}</td>
                                                <td class="pt-4">{{ $item->attribute->name }}</td>
                                                <td class="pt-4">{{ $item->price }}</td>
                                                <td class="pt-4">{{ $item->stock }}</td>

                                                <td class="pt-4">
                                                    <a
                                                        href="{{ route('admin.attributes-options.edit', ['id' => $item->id]) }}"class="btn btn-sm btn-primary"><em
                                                            class="icon ni ni-edit"></em></a>


                                                    <a href="{{ route('admin.attributes-options.delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm(' Are you sure to Delete Attribute Option?')">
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
