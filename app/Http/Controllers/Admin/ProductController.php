<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\Childcategory;
use App\Models\Product;
use App\Models\Pro_attributes;
use App\Models\Pro_attributes_options;
use App\Models\gallery;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function show()
    {
        $data['user'] = Auth::user();
        $data['product'] = Product::latest()->get();
        return view("admin.products.show", $data);
    }
    public function add()
    {
        $data['user'] = Auth::user();
        $data['categories'] = Category::where('status', 1)->get();
        $data['subcategory'] = Subcategory::where('status', 1)->get();
        $data['childcategory'] = Childcategory::where('status', 1)->get();
        $data['brand'] = Brand::where('status', 1)->get();
        return view("admin.products.add", $data);
    }

    public function submit(request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'slug' => 'required',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'brand_id' => 'required',
            'current_price' => 'required',
            'previous_price' => 'required',
            'stock' => 'required',
            'sku' => 'required',
        ]);


        if ($request->image) {
            $validator = validateImage($request); // validateImage() is a helper function
            if ($validator !== true) {
                return redirect()->back()->withErrors($validator)->withInput($request->except('image'));
            }
        }

        $validator = validateGalleryImages($request); // validateImage() is a helper function
        if ($validator !== true) {
            return redirect()->back()->withErrors($validator)->withInput($request->except('gallery_images'));
        }

        $product = new Product();

        $count_product = DB::table('products')->where([
            'name' => $request['name'],
            'slug' => $request['slug'],
            'category_id' => $request['category_id'],
            'subcategory_id' => $request['subcategory_id'],
            'childcategory_id' => $request['childcategory_id'],
            'brand_id' => $request['brand_id'],
        ])->count();

        if ($count_product > 0) {
            return redirect()->back()->with('error', 'Product  Already Exists! ');
        }

        $product->name = $request->name;
        $product->slug = $request->slug;
        $product->sku = $request->sku;
        $product->stock = $request->stock;
        $product->current_price = $request->current_price;
        $product->previous_price = $request->previous_price;
        $product->short_description = $request->short_description;
        $product->long_description = $request->long_description;
        $product->meta_description = $request->meta_description;
        $product->meta_keywords = $request->meta_keywords;
        $product->category_id = $request->category_id;
        $product->subcategory_id = $request->subcategory_id;
        $product->childcategory_id = $request->childcategory_id;
        $product->brand_id = $request->brand_id;
        $product->product_tags = $request->product_tags;

        if ($request->hasFile('front_image')) {
            $image = $request->file('front_image');
            $imagePath = $image->store('images/products', 'public');
            $product->front_image = $imagePath;
        }
        if ($request->hasFile('back_image')) {
            $image = $request->file('back_image');
            $imagePath = $image->store('images/products', 'public');
            $product->back_image = $imagePath;
        }

        $product->save();


        if ($request->hasFile('gallery_images')) {
            $gallery = new Gallery();

            foreach ($request->file('gallery_images') as $image) {
                $imagePath = $image->store('images/products', 'public');

                $gallery->create([
                    'image' => $imagePath,
                    'product_id' => $product->id
                ]);
            }
        }


        if ($request->has('save_edit')) {
            return redirect(route('admin.products.edit', $product->id));
        }
        return redirect(route('admin.products.show'))->with('message', 'Product Created Successfully!');
    }





    public function edit($id)
    {
        $data['user'] = Auth::user();
        $data['categories'] = Category::where('status', 1)->get();
        $data['subcategory'] = Subcategory::where('status', 1)->get();
        $data['childcategory'] = Childcategory::where('status', 1)->get();
        $data['brand'] = Brand::where('status', 1)->get();
        $data['product'] = Product::where('id', $id)->first();

        // $data['product_subcategory'] = SubCategory::where('category_id', $category_id)->get();
        // dd($data['product_subcategory']);
        return view('admin.products.edit', $data);
    }

    public function update(Request $request, $id)
    {

        if ($request->image) {
            $validator = validateImage($request); // validateImage() is a helper function
            if ($validator !== true) {
                return redirect()->back()->withErrors($validator)->withInput($request->except('image'));
            }
        }

        $validator = validateGalleryImages($request); // validateImage() is a helper function
        if ($validator !== true) {
            return redirect()->back()->withErrors($validator)->withInput($request->except('gallery_images'));
        }

        $product =  Product::findOrFail($id);

        $count_product = DB::table('products')->where('id', $product)->where([

            'name' => $request['name'],
            'slug' => $request['slug'],
            'category_id' => $request['category_id'],
            'subcategory_id' => $request['subcategory_id'],
            'childcategory_id' => $request['childcategory_id'],
            'brand_id' => $request['brand_id'],
        ])->where('id', '!=', $id)->count();
        if ($count_product > 0) {
            return redirect()->back()->with('error', 'Product  Already Exists! ');
        }

        $request->validate([
            'name' => 'required',
            'slug' => 'required',
            'category_id' => 'required',
            'subcategory_id' => 'required',
            'brand_id' => 'required',
            'current_price' => 'required',
            'previous_price' => 'required',
            'stock' => 'required',
            'sku' => 'required',
        ]);

        $product->name = $request->name;
        $product->slug = $request->slug;
        $product->sku = $request->sku;
        $product->stock = $request->stock;
        $product->current_price = $request->current_price;
        $product->previous_price = $request->previous_price;
        $product->short_description = $request->short_description;
        $product->long_description = $request->long_description;
        $product->meta_description = $request->meta_description;
        $product->meta_keywords = $request->meta_keywords;
        $product->category_id = $request->category_id;
        $product->subcategory_id = $request->subcategory_id;
        $product->childcategory_id = $request->childcategory_id;
        $product->brand_id = $request->brand_id;
        $product->product_tags = $request->product_tags;

        if ($request->hasFile('front_image')) {
            $image = $request->file('front_image');
            $imagePath = $image->store('images/products', 'public');
            $product->front_image = $imagePath;
        }
        if ($request->hasFile('back_image')) {
            $image = $request->file('back_image');
            $imagePath = $image->store('images/products', 'public');
            $product->back_image = $imagePath;
        }


        $product->save();
        if ($request->hasFile('gallery_images')) {
            $gallery = new Gallery();

            foreach ($request->file('gallery_images') as $image) {
                $imagePath = $image->store('images/products', 'public');

                $gallery->create([
                    'image' => $imagePath,
                    'product_id' => $product->id
                ]);
            }
        }
        return redirect(route('admin.products.show'))->with('message', 'Product Updated Successfully!');
    }


    public function delete($id)
    {
        $product = Product::findOrFail($id);

        foreach ($product->gallery as $g) {
            $g->delete();
        }
        Pro_attributes::where('product_id', $id)->delete();
        Pro_attributes_options::where('product_id', $id)->delete();

        // Delete the product
        $product->delete();

        return redirect()->back()->with('message', 'Product Deleted Successfully!');
    }


    public function deleteMultiple(Request $request)
    {
        $ids = $request->input('ids');
        if (!empty($ids)) {
            Product::whereIn('id', $ids)->delete();
            return redirect()->back()->with('message', 'Selected Products Deleted Successfully!');
        } else {
            return redirect()->back()->with('error', 'No products selected!');
        }
    }



    public function change_status($id)
    {
        $getStatus = Product::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Product::where('id', $id)->update(['status' => $status]);
        return redirect()->back()->with('message', ' Brand Status Changes Successfully!');
    }

    public function pro_highlight($id)
    {
        $data['user'] = Auth::user();
        $data['product'] = Product::findOrFail($id);

        return view('admin.products.highlight', $data);
    }
    public function pro_highlight_submit(request $request, $id)
    {
        $data['user'] = Auth::user();
        $product = Product::findOrFail($id);
        $product->highlights = $request->highlight;
        $product->save();
        return redirect(route('admin.products.show'))->with('message', 'Product Successfully Highlighted');
    }
}
