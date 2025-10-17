@extends('admin.layouts.layout')
@section('title', ' Blog Posts')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="card card-bordered mb-5">
                        <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                            <div class="card-head"style="margin:0">
                                <h5 class="card-title"> Blog Posts</h5>
                            </div>

                            <div class="card-head"style="margin:0">
                                <a href="{{ route('blog.post.add') }}"class="btn btn-primary">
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
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($posts as $item)
                                        @if ($item != null)
                                            <tr>

                                                <td class="pt-4">{{ $item->blog_category->name }}</td>
                                                <td class="pt-4">{{ $item->meta_title }}</td>
                                                <td class="pt-4">
                                                    <div class="form-group">
                                                        @if ($item->status == 0)
                                                            <a href="{{ route('blog.post.status', ['id' => $item->id]) }}"title="Click to make it Disable"
                                                                class="btn btn-sm btn-success">Enabled</a>
                                                        @else
                                                            <a href="{{ route('blog.post.status', ['id' => $item->id]) }}"title="Click to make it Enable"
                                                                class="btn btn-sm btn-danger">Disabled</a>
                                                        @endif
                                                    </div>
                                                </td>

                                                <td class="pt-4">
                                                    <a
                                                        href="{{ route('blog.post.edit', ['id' => $item->id]) }}"class="btn btn-sm btn-primary"><em
                                                            class="icon ni ni-edit"></em>
                                                    </a>

                                                    <em>
                                                        <form action="{{ route('blog.post.delete', ['id' => $item->id]) }}"
                                                            method="post" class="d-inline">@csrf @method('DELETE')
                                                            <button type="button"
                                                                class="icon ni ni-trash btn  btn-danger confirm-delete"><i
                                                                    class="fas fa-times"></i></button>
                                                        </form>

                                                    </em>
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
            $(document).on('click', 'button.confirm-delete', function() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $(this).parent('form').trigger('submit')
                    } else if (result.isDenied) {
                        Swal.fire('Changes are not saved', '', 'info')
                    }
                });
            });
        </script>
    @endpush
@endsection
