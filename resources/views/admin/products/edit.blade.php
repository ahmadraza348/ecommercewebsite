@extends('admin.layouts.layout')
@section('title', 'Edit Product')

@section('content')
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">

                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="card card-bordered mb-5">
                            <div class="card-inner d-flex justify-content-between"style="padding:1rem">
                                <div class="card-head"style="margin:0">
                                    <h5 class="card-title"> Edit Product</h5>
                                </div>

                                <div class="card-head"style="margin:0">
                                    <a href="{{ url()->previous() }}"class="btn btn-primary">
                                        <em class="icon ni ni-arrow-left"></em> Back
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="row g-gs"style="    justify-content: center;">
                        <div class="card card-bordered h-100">
                            <div class="card-inner">


                                <form method="post" action="{{ route('blog.post.update', ['id' => $product->id]) }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="col-lg-8">
                                        <div class="card card-bordered h-100">
                                            <div class="card-inner">


                                                <div class="form-control-wrap">
                                                    <label class="form-label" for="full-name-1"> Name*</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" name="name" class="form-control"
                                                            id="AutoCategoryName" value="{{ $product->name }}">

                                                    </div>
                                                </div>

                                                <div class="form-control-wrap">
                                                    <label class="form-label" for="email-address-1"> Slug*</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" name="slug"
                                                            id="AutoCategorySlug" value="{{ $product->slug }}">

                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="card card-bordered h-100">
                                            <div class="card-inner">

                                                <div class="d-flex">
                                                    <div class=""style="">
                                                        <label class="form-label " for="image-upload">Current Featured
                                                            Image</label> <br>
                                                        <img src="{{ asset('storage/' . $product->front_image) }}"
                                                            alt=""style="width: 100px;  height: 100px; object-fit: cover;">
                                                    </div>
                                                    <div class=""style="">
                                                        <label class="form-label " for="image-upload">Current Featured
                                                            Image</label> <br>
                                                        <img src="{{ asset('storage/' . $product->back_image) }}"
                                                            alt=""style="width: 100px;  height: 100px; object-fit: cover;">
                                                    </div>
                                                </div>

                                                <div class="d-flex">
                                                    <div class=""style="">
                                                        <div id="front-image-preview"class="mb-3"></div>
                                                    </div>
                                                    <div class=""style="">
                                                        <div id="back-image-preview"class="mb-3"></div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label " for="image-upload">Upload Front Featured
                                                        Image*</label>
                                                    <input type="file" class="form-control"
                                                        id="front-image-upload"name="front_image" accept="image/*">
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label " for="image-upload">Upload Back Featured
                                                        Image*</label>
                                                    <input type="file" class="form-control"
                                                        id="back-image-upload"name="back_image" accept="image/*">
                                                </div>



                                                <div class=""style="">
                                                    <div id="gallery-preview"class="mb-3"></div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label " for="image-upload">Upload Gallery
                                                        Images*</label>
                                                    <input type="file" class="form-control"multiple
                                                        id="gallery-upload"name="gallery_images[]" accept="image/*">
                                                </div>


                                            </div>
                                        </div>





                                        <div class="form-group mt-3">
                                            <label class="form-label" for="pay-amount-1">Short Description</label>
                                            <textarea id=""name="short_description"class="form-control" cols="15"
                                                rows="10"style="height:50px">{{ $product->short_description }}</textarea>
                                        </div>




                                        <div class="form-group">
                                            <label class="form-label" for="pay-amount-1">Long Description</label>
                                            <textarea id="summernote" name="long_description">{{ $product->long_description }}</textarea>
                                        </div>





                                        <div class="card card-bordered h-100">
                                            <div class="card-inner">



                                                <div class="form-group">
                                                    <label class="form-label" for="keywords">Meta Keywords</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control "name="meta_keywords"
                                                            id="keywordInput"value="{{ $product->meta_keywords }}">
                                                    </div>
                                                </div>

                                                <div class="form-group">

                                                    <label class="form-label" for="pay-amount-1">Meta
                                                        Description</label>
                                                    <div class="form-control-wrap">
                                                        <textarea id="meta-description"name="meta_description"class="form-control">{{ $product->meta_description }}</textarea>
                                                        <p id="char-count">0/150 characters</p>
                                                    </div>
                                                    <div id="error-message" style="color: red;"></div>
                                                </div>


                                                <div class="form-group">
                                                    <label class="form-label" for="tags">Product Tags</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control "name="product_tags"
                                                            id="productTagsInput"value="{{ $product->product_tags }}">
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

                                                <div class="card-head d-flex"style="margin:0 ">



                                                    <a class="btn btn-success "
                                                        href="{{ route('admin.attributes-options.show', ['id' => $product->id]) }}">Attributes
                                                        Options</a>

                                                    <a
                                                        href="{{ route('admin.attributes.show', ['id' => $product->id]) }}"class="btn btn-success"><span>Add
                                                            Attributes</span></a>

                                                    <input type="submit" value="Save" name="save"
                                                        class="btn btn-primary mx-2 my-2">

                                                </div>


                                            </div>
                                        </div>


                                        <div class="card card-bordered h-100">
                                            <div class="card-inner">




                                                <div class="form-group">
                                                    <label class="form-label">Select Category*
                                                    </label>
                                                    <div class="form-control-wrap">
                                                        <select required class="form-select js-select2" name="category_id"
                                                            id="category-dd" data-search="on">
                                                            <option value="default_option">Select One</option>
                                                            @foreach ($categories as $item)
                                                                <option value="{{ $item->id }}"
                                                                    @if ($product->category && $item->id == $product->category->id) selected @endif>
                                                                    {{ $item->name }}
                                                                </option>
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
                                                            @foreach ($subcategory as $item)
                                                                <option value="{{ $item->id }}"
                                                                    @if ($product->subcategory && $item->id == $product->subcategory->id) selected @endif>
                                                                    {{ $item->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label">Select Child Category*</label>
                                                    <div class="form-control-wrap">
                                                        <select id="childcategory-dd" class="form-select js-select2"
                                                            name="childcategory_id" data-search="on">
                                                            <option value="default_option">Select One</option>
                                                            @foreach ($childcategory as $item)
                                                                <option value="{{ $item->id }}"
                                                                    @if ($product->childcategory && $item->id == $product->childcategory->id) selected @endif>
                                                                    {{ $item->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>





                                                <div class="form-group">
                                                    <label class="form-label">Select Brand*</label>
                                                    <div class="form-control-wrap">
                                                        <select class="form-select js-select2" name="brand_id"
                                                            data-search="on">
                                                            @foreach ($brand as $item)
                                                                <option value="{{ $item->id }}"
                                                                    data-category="{{ $item->name }}"@if ($product->brand_id == $item->id) selected @endif>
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
                                                            name="current_price"class="form-control"value="{{ $product->current_price }}">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-control-wrap">
                                                    <label for="">Previous Price</label>

                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">$</span>
                                                        </div>
                                                        <input type="number" name="previous_price"
                                                            class="form-control"value="{{ $product->previous_price }}">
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
                                                            class="form-control"value="{{ $product->stock }}">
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
                                                            class="form-control"value="{{ $product->sku }}">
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


            </div>
        </div>
    </div>
    </div>
@endsection
