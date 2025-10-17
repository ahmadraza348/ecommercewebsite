<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\Validator;

class BrandController extends Controller
{

    public function show()
    {
        $data['user'] = Auth::user();
        $data['brand'] = Brand::get();
        return view("admin.brand.show", $data);
    }
    public function add()
    {
        $data['user'] = Auth::user();
        return view("admin.brand.add", $data);
    }

    public function submit(request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'Upload image failed');
        }

        $brand = new Brand();

        $brand->name = $request->name;
        $brand->slug = $request->slug;


        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('images/brands', 'public');
            $brand->image = $imagePath;
        }
        $brand->save();
        return redirect(route('admin.brand.show'))->with('message', 'Brand Created Successfully!');
    }


    public function edit($id)
    {
        $data['user'] = Auth::user();
        $data['brand'] = Brand::where('id', $id)->first();
        return view('admin.brand.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $brandData = [
            'name' => $request->name,
            'slug' => $request->slug,

        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('images/brands', 'public');
            $brandData['image'] = $imagePath;
        }

        $brand->fill(array_filter($brandData));
        // The array_filter() function is used to remove any null or empty values from the array.and the fill() method is used to update the model 
        // note: if we want to use this method then we've to use the  protected $fillable = ['name', 'slug', 'meta_keywords', 'meta_description', 'image']; values in model


        $brand->save();
        return redirect(route('admin.brand.show'))->with('message', 'Brand Updated Successfully!');
    }

    public function delete($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        return redirect()->back()->with('message', 'Brand Deleted Successfully!');
    }


    public function change_status($id)
    {
        $getStatus = Brand::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Brand::where('id', $id)->update(['status' => $status]);
        return redirect()->back()->with('message', ' Brand Status Changes Successfully!');
    }
}
