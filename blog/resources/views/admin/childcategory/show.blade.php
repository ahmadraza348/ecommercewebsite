@extends('admin.layouts.layout')
@section('title', ' All Child Categories')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">


                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title">Child Categories</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('admin.childcategory.add') }}"class="btn btn-primary">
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
                                        <th>Category</th>
                                        <th>Sub Category</th>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($childcategory as $item)
                                        @if (!empty($item) && !empty($item->subcategory))
                                            <tr>
                                                <td class="pt-4">{{ $item->category->name }}</td>
                                                <td class="pt-4">{{ $item->subcategory->name }}</td>
                                                <td class="pt-4">{{ $item->name }}</td>
                                                <td class="pt-4">
                                                    <div class="form-group">
                                                        @if ($item->status == 1)
                                                            <a href="{{ route('childcategory.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-success">Enabled</a>
                                                        @else
                                                            <a href="{{ route('childcategory.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-danger">Disabled</a>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="pt-4">
                                                    <a href="{{ route('admin.childcategory.edit', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-primary"><em class="icon ni ni-edit"></em></a>
                                                    <a href="{{ route('admin.childcategory.delete', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('You are going to delete this childcategory. All contents related with this category will be lost. Do you want to delete it?')">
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
