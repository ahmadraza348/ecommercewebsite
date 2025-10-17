@extends('admin.layouts.layout')
@section('title', 'Create Product')
@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="col-lg-12">
                            <div class="card card-bordered mb-5">
                                <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                                    <div class="card-head"style="margin:0">
                                        <h5 class="card-title"> Create Product</h5>
                                    </div>

                                    <div class="card-head"style="margin:0">
                                        <a href="{{ route('admin.products.show') }}"class="btn btn-primary">
                                            <em class="icon ni ni-arrow-left"></em> Back
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    <form method="post" action="{{ route('admin.products.submit') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="col-lg-8">
                            <div class="card card-bordered h-100">
                                <div class="card-inner">


                                    <div class="form-control-wrap">
                                        <label class="form-label" for="full-name-1"> Name*</label>
                                        <div class="form-control-wrap">
                                            <input type="text" name="name" class="form-control" id="AutoCategoryName"
                                                value="{{ old('name') }}">

                                        </div>
                                    </div>

                                    <div class="form-control-wrap">
                                        <label class="form-label" for=""> Slug*</label>
                                        <div class="form-control-wrap">
                                            <input type="text" class="form-control" name="slug" id="AutoCategorySlug"
                                                value="{{ old('slug') }}">

                                        </div>
                                    </div>

                                </div>
                            </div>




                            <div class="card card-bordered h-100">
                                <div class="card-inner">

                                    <div class="d-flex">
                                        <div class=""style="">
                                            <div id="front-image-preview"class="mb-3 "></div>
                                        </div>

                                        <div class=""style="">
                                            <div id="back-image-preview"class="mb-3 "></div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label " for="fca-image-upload">Upload Front Featured
                                            Image*</label>
                                        <input type="file" class="form-control" id="front-image-upload"name="front_image"
                                            accept="image/*">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label " for="back-image-upload">Upload Back Featured
                                            Image*</label>
                                        <input type="file" class="form-control" id="back-image-upload"name="back_image"
                                            accept="image/*">
                                    </div>

                                    <div class=""style="">
                                        <div id="gallery-preview"class="mb-3"></div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label " for="image-upload">Upload Gallery Images*</label>
                                        <input type="file" class="form-control"multiple
                                            id="gallery-upload"name="gallery_images[]" accept="image/*">
                                    </div>


                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <label class="form-label" for="pay-amount-1">Short Description</label>
                                <textarea id=""name="short_description"class="form-control" cols="15" rows="10"style="height:50px">{{ old('short_description') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="pay-amount-1">Long Description</label>
                                <textarea id="summernote" name="long_description">{{ old('long_description') }}</textarea>
                            </div>

                            <div class="card card-bordered h-100">
                                <div class="card-inner">
                                    <div class="form-group">
                                        <label class="form-label" for="keywords">Meta Keywords</label>
                                        <div class="form-control-wrap">
                                            <input type="text" class="form-control "name="meta_keywords"
                                                id="keywordInput"value="{{ old('meta_keywords') }}">
                                        </div>
                                    </div>
                                    <div class="form-group">

                                        <label class="form-label" for="pay-amount-1">Meta Description</label>
                                        <div class="form-control-wrap">
                                            <textarea id="meta-description"name="meta_description"class="form-control">{{ old('meta_description') }}</textarea>
                                            <p id="char-count">0/150 characters</p>
                                        </div>
                                        <div id="error-message" style="color: red;"></div>
                                    </div>


                                    <div class="form-group">
                                        <label class="form-label" for="tags">Product Tags</label>
                                        <div class="form-control-wrap">
                                            <input type="text" class="form-control "name="product_tags"
                                                id="productTagsInput"value="{{ old('product_tags') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>







                        </div>

                        <div class="col-lg-4">


                            <div class="card card-bordered mb-5">
                                <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                                    <div class="card-head"style="margin:0">

                                    </div>

                                    <div class="card-head"style="margin:0">

                                        <input type="submit" value="Save" name="save"
                                            class="btn btn-primary mx-3">
                                        <input type="submit" value="Save & Edit" name="save_edit"
                                            class="btn btn-primary mx-3">

                                    </div>


                                </div>
                            </div>


                            <div class="card card-bordered h-100">
                                <div class="card-inner">

                                    <div class="form-group">
                                        <label class="form-label">Select Category*</label>
                                        <div class="form-control-wrap">
                                            <select class="form-select js-select2"name="category_id"id="category-dd"
                                                data-search="on">
                                                <option value="default_option">Select One</option>
                                                @foreach ($categories as $item)
                                                    <option
                                                        value="{{ $item->id }}"{{ old('category_id') == $item->id ? 'selected' : '' }}>
                                                        {{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="form-label">Select Sub Category*</label>
                                        <div class="form-control-wrap">
                                            <select id="subcategory-dd" class="form-select js-select2"
                                                name="subcategory_id" data-search="on">
                                                <option value="default_option">Select One</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="form-label">Select Child Category</label>
                                        <div class="form-control-wrap">
                                            <select id="childcategory-dd" class="form-select js-select2"
                                                name="childcategory_id" data-search="on">
                                                <option value="default_option">Select One</option>
                                            </select>
                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <label class="form-label">Select Brand*</label>
                                        <div class="form-control-wrap">
                                            <select class="form-select js-select2" name="brand_id" data-search="on">
                                                <option value="default_option">Select</option>
                                                @foreach ($brand as $item)
                                                    <option value="{{ $item->id }}"
                                                        data-category="{{ $item->name }}"{{ old('brand_id') == $item->id ? 'selected' : '' }}>
                                                        {{ $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="card card-bordered h-100">
                                <div class="card-inner">

                                    <div class="form-control-wrap mb-4">
                                        <label for="">Current Price</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">$</span>
                                            </div>
                                            <input type="number"
                                                name="current_price"class="form-control"value="{{ old('current_price') }}">
                                            <div class="input-group-append">
                                                <span class="input-group-text"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-control-wrap">
                                        <label
                                            for=""title="Previous Price should greated then Current Price">Previous
                                            Price</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">$</span>
                                            </div>
                                            <input type="number" name="previous_price"
                                                class="form-control"value="{{ old('previous_price') }}">
                                            <div class="input-group-append">
                                                <span class="input-group-text"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card card-bordered h-100">
                                <div class="card-inner">
                                    <div class="form-control-wrap">
                                        <label for="">Stock</label>

                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"></span>
                                            </div>
                                            <input type="number" name="stock"
                                                class="form-control"value="{{ old('stock') }}">
                                            <div class="input-group-append">
                                                <span class="input-group-text"></span>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-control-wrap">
                                        <label for="">SKU*</label>

                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"></span>
                                            </div>
                                            <input type="text"name="sku"
                                                class="form-control"value="{{ old('sku') }}">
                                            <div class="input-group-append">
                                                <span class="input-group-text"></span>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection



@push('scripts')
    <script>
        $(document).ready(function() {
            // Disable subcategory and child category inputs initially
            $('#subcategory-dd').prop('disabled', true);
            $('#childcategory-dd').prop('disabled', true);

            $('#category-dd').on('change', function() {
                var categoryId = $(this).val(); //get value from selected category
                $("#subcategory-dd").html('');
                $('#subcategory-dd').prop('disabled', true);
                $('#childcategory-dd').html('');
                $('#childcategory-dd').prop('disabled', true);

                // This step ensures that any previous subcategory/childcategory options are removed, and the dropdowns become disabled again.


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
                        $('#subcategory-dd').prop('disabled',
                            false); // Enable subcategory input
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr.responseText);
                    }
                });
            });

            $('#subcategory-dd').on('change', function() {
                var subcategoryId = $(this).val();
                $("#childcategory-dd").html('');
                $('#childcategory-dd').prop('disabled', true);

                // This step ensures that any previous subcategory/childcategory options are removed, and the dropdown is disabled again.

                $.ajax({
                    url: "{{ route('childcategory.fetch-childcategories') }}",
                    type: "POST",
                    data: {
                        subcategory_id: subcategoryId,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#childcategory-dd').html(
                            '<option value="">Select Sub Category</option>');
                        $.each(result.subcategories, function(key, value) {
                            $("#childcategory-dd").append('<option value="' + value.id +
                                '">' + value.name + '</option>');
                        });
                        $('#childcategory-dd').prop('disabled',
                            false); // Enable child category input
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endpush
