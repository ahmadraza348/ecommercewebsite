<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\gallery;
use App\Models\Product;

class ProductgalleryController extends Controller
{
    public function show($id)
    {

        $data['user'] = Auth::user();
        $data['product_id'] = $id;
        $data['previous_imgs'] = gallery::where('product_id', $id)->get();
        return view('admin.pro_gallery.show', $data);
    }

    public function store(request $request)
    {
        // dd($request->all());
        $validator = validateGalleryImages($request); // validateImage() is a helper function
        if ($validator !== true) {
            return redirect()->back()->withErrors($validator)->withInput($request->except('gallery_images'));
        }

        if ($request->hasFile('gallery_images')) {
            $gallery = new Gallery();

            foreach ($request->file('gallery_images') as $image) {
                $imagePath = $image->store('images/products', 'public');

                $gallery->create([
                    'image' => $imagePath,
                    'product_id' => $request->product_id
                ]);
            }
        }
        return redirect()->route('admin.products.show')->with('message', 'Gallery Images Uploaded Sucessfully');
    }


    public function delete($id)
    {

        $gallery = gallery::findOrFail($id);
        $gallery->delete();
        return redirect()->back()->with('message', 'Gallery Image Deleted Successfully!');
    }
}
