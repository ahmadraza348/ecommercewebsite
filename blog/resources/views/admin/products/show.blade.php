@extends('admin.layouts.layout')
@section('title', 'All Products')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">


                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Products</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('admin.products.add') }}"class="btn btn-primary">
                                    <em class="icon ni ni-plus-sm"></em> Add
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="card card-bordered card-preview">
                        <div class="card-inner">
                            <form action="{{ route('admin.products.deleteMultiple') }}" method="POST"
                                id="deleteMultipleForm">
                                @csrf
                                @method('DELETE')
                                <table class="datatable-init nowrap nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                    <thead>
                                        <tr class="nk-tb-item nk-tb-head">
                                            <th class="nk-tb-col nk-tb-col-check">
                                                <div class="custom-control custom-control-sm custom-checkbox notext">
                                                    <input type="checkbox" class="custom-control-input" id="selectAll">
                                                    <label class="custom-control-label" for="selectAll"></label>
                                                </div>
                                            </th>
                                            <th class="nk-tb-col"><span class="sub-text">Image</span></th>
                                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">Name</span></th>
                                            <th class="nk-tb-col tb-col-md"><span class="sub-text">Price</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Highlight</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Status</span></th>

                                            <th class="nk-tb-col nk-tb-col-tools text-end">
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($product as $item)
                                            <tr class="nk-tb-item">
                                                <td class="nk-tb-col nk-tb-col-check">
                                                    <div class="custom-control custom-control-sm custom-checkbox notext">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="uid{{ $loop->index }}" name="ids[]"
                                                            value="{{ $item->id }}">
                                                        <label class="custom-control-label"
                                                            for="uid{{ $loop->index }}"></label>
                                                    </div>
                                                </td>
                                                <td class="nk-tb-col">

                                                    <img src="{{ asset('storage/' . $item->front_image) }}"class="img-fluid"style="width: 70px;  height: 70px; object-fit: cover;"
                                                        alt="">
                                                </td>

                                                <td class="nk-tb-col tb-col-lg"
                                                    data-order="Email Verified - Kyc Unverified">
                                                    {{ $item->name }} </td>
                                                <td class="nk-tb-col tb-col-lg">
                                                    {{ $item->current_price }}
                                                </td>
                                                <td class="nk-tb-col tb-col-lg "
                                                    data-order="Email Verified - Kyc Unverified">
                                                    <a href="{{ route('admin.pro-highlight.show', ['id' => $item->id]) }}"
                                                        class="btn btn-info btn-sm">
                                                        @if ($item->highlights)
                                                            {{ ucwords(str_replace('-', ' ', $item->highlights)) }}
                                                        @else
                                                            Undefined
                                                        @endif
                                                    </a>

                                                </td>

                                                <td class="nk-tb-col tb-col-md">
                                                    <div class="form-group">
                                                        @if ($item->status == 1)
                                                            <a href="{{ route('products.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-success">Publish</a>
                                                        @else
                                                            <a href="{{ route('products.status', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-danger">Unpublish</a>
                                                        @endif

                                                    </div>
                                                </td>




                                                <td class="nk-tb-col nk-tb-col-tools">
                                                    <ul class="nk-tb-actions gx-1">
                                                        <li class="nk-tb-action-hidden">
                                                            <a href="#" class="btn btn-trigger btn-icon"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="View Product">
                                                                <em class="icon ni ni-eye-fill"></em>
                                                            </a>
                                                        </li>
                                                        <li class="nk-tb-action-hidden">
                                                            <a href="{{ route('admin.products.edit', ['id' => $item->id]) }}"
                                                                class="btn btn-trigger btn-icon" data-bs-toggle="tooltip"
                                                                data-bs-placement="top" title="Edit Product">
                                                                <em class="icon ni ni-edit"></em>
                                                            </a>
                                                        </li>
                                                        <li class="nk-tb-action-hidden">
                                                            <a href="{{ route('admin.products.delete', ['id' => $item->id]) }}"
                                                                onclick="return confirm('Your all sub data will also be deleted. Are you sure to Delete Product?')"
                                                                class="btn btn-trigger btn-icon" data-bs-toggle="tooltip"
                                                                data-bs-placement="top" title="Delete Product">
                                                                <em class="icon ni ni-trash"></em>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <div class="drodown">
                                                                <a href="#"
                                                                    class="dropdown-toggle btn btn-icon btn-trigger"
                                                                    data-bs-toggle="dropdown"><em
                                                                        class="icon ni ni-more-h"></em></a>
                                                                <div class="dropdown-menu dropdown-menu-end">
                                                                    <ul class="link-list-opt no-bdr">
                                                                        <li><a
                                                                                href="{{ route('admin.attributes.show', ['id' => $item->id]) }}"><em
                                                                                    class="icon ni ni-chevrons-right"></em><span>Add
                                                                                    Attributes</span></a></li>
                                                                        <li><a
                                                                                href="{{ route('admin.attributes-options.show', ['id' => $item->id]) }}"><em
                                                                                    class="icon ni ni-chevrons-right"></em><span>Attributes
                                                                                    Options</span></a></li>

                                                                        <li><a
                                                                                href="{{ route('admin.pro-gallery.show', ['id' => $item->id]) }}"><em
                                                                                    class="icon ni ni-chevrons-right"></em><span>Gallery
                                                                                    Images</span></a>
                                                                        </li>
                                                                        <li><a
                                                                                href="{{ route('admin.pro-highlight.show', ['id' => $item->id]) }}"><em
                                                                                    class="icon ni ni-chevrons-right"></em><span>Highlights</span></a>
                                                                        </li>

                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                                <div class="mt-3">
                                    @if (isset($item))
                                        <button type="submit" class="btn btn-danger btn-sm" id="deleteSelectedBtn"
                                            onclick="return confirm('Your all sub data will also be deleted. Are you sure to Delete Products?')"
                                            disabled> <em class="icon ni ni-trash"></em> Bulk Delete</button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>







                </div> <!-- nk-block -->

            </div>
        </div>
    </div>
    </div>
@endsection

@push('scripts')
    {{-- check all by clcikng single checkbox --}}
    <script>
        $("#selectAll").click(function() {
            $("input[type=checkbox]").prop("checked", $(this).prop("checked"));
        });
    </script>
    {{-- check all by clcikng single checkbox --}}

    <script>
        // Enable/disable delete button based on checkbox selection
        const checkboxes = document.querySelectorAll('.custom-control-input');
        const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');

        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', () => {
                const checkedCheckboxes = document.querySelectorAll('.custom-control-input:checked');
                deleteSelectedBtn.disabled = checkedCheckboxes.length === 0;
            });
        });
    </script>
@endpush
