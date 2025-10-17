@extends('admin.layouts.layout')
@section('title', ' Create Child Category')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="col-lg-8">
                            <div class="card card-bordered mb-5">
                                <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                                    <div class="card-head"style="margin:0">
                                        <h5 class="card-title"> Create Child Category</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ url()->previous() }}"class="btn btn-primary">
                                            <em class="icon ni ni-arrow-left"></em> Back
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="col-lg-8">
                            <div class="card card-bordered h-100">
                                <div class="card-inner">

                                    <form method="post" action="{{ route('admin.childcategory.submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4 ">


                                            {{-- <div class="form-group">
                                                <label class="form-label">Select Category*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2"name="category_id"
                                                        data-search="on"required>
                                                        @foreach ($category as $item)
                                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div> --}}

                                            {{-- <div class="form-group">
                                                <label class="form-label">Select Sub Category*</label>
                                                <div class="form-control-wrap">
                                                    <select class="form-select js-select2" name="subcategory_id"
                                                        data-search="on" required>
                                                        @foreach ($subcategory as $item)
                                                            <option value="{{ $item->id }}"
                                                                data-category="{{ $item->category->name }}">
                                                                {{ $item->category->name }} > {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div> --}}



                                            <div class="form-group mb-3">
                                                <label class="form-label">Select Category*</label>
                                                <div class="form-control-wrap">
                                                    <select id="category-dd" class="form-select js-select2"
                                                        name="category_id" data-search="on" required>
                                                        <option value="default_option">Select </option>
                                                        @foreach ($category_data as $item)
                                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Select Sub Category*</label>
                                                <div class="form-control-wrap">
                                                    <select id="subcategory-dd" class="form-select js-select2"
                                                        name="subcategory_id" data-search="on" required>
                                                        <option value="default_option">Select One</option>
                                                    </select>
                                                </div>
                                            </div>




                                            <div class="form-group">
                                                <label class="form-label"> Name*</label>
                                                <div class="form-control-wrap"required>
                                                    <input type="text" name="name" class="form-control"
                                                        id="AutoCategoryName" required>

                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label"> Slug*</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" class="form-control" name="slug"
                                                        id="AutoCategorySlug" required>

                                                </div>
                                            </div>



                                            <div class="form-group">
                                                <button type="submit" class="btn btn-lg btn-primary">Create
                                                </button>
                                            </div>

                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            $('#category-dd').on('change', function() {
                var categoryId = $(this).val();
                $("#subcategory-dd").html('');
                $.ajax({
                    url: "{{ route('childcategory.fetch-subcategories') }}",
                    type: "POST",
                    data: {
                        category_id: categoryId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#subcategory-dd').html(
                            '<option value="">Select Sub Category</option>');
                        $.each(result.subcategories, function(key, value) {
                            $("#subcategory-dd").append('<option value="' + value.id +
                                '">' + value.name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endpush
