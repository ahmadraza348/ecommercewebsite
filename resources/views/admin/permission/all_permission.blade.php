@extends('admin.layouts.layout')
@section('title', ' All Permissions')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Permissions</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('add.permission') }}"class="btn btn-primary">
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
                                        <th>Permission Name</th>
                                        <th>Group Name</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($permissions as $item)
                                        @if ($item != null)
                                            <tr>

                                                <td class="pt-4">{{ $item->name }}</td>
                                                <td class="pt-4">{{ $item->group_name }}</td>


                                                <td class="pt-4">
                                                    <a
                                                        href="{{ route('edit.permission', ['id' => $item->id]) }}"class="btn btn-sm btn-primary"><em
                                                            class="icon ni ni-edit"></em>
                                                    </a>

                                                    <a href="{{ route('delete.permission', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are You sure to Delete Permission?')">
                                                        <em class="icon ni ni-trash"></em>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>

    @push('scripts')
        <script>
            function confirmDelete() {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('confirm-delete').submit();
                    }
                });
            }
        </script>
    @endpush
@endsection
