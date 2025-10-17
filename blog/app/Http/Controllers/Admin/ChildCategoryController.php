<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Subcategory;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChildCategoryController extends Controller
{
    public function show()
    {
        $data['user'] = Auth::user();
        $data['category'] = Category::get();
        $data['subcategory'] = Subcategory::get();
        $data['childcategory'] = Childcategory::latest()->get();
        return view("admin.childcategory.show", $data);
    }


    public function add()
    {
        $data['user'] = Auth::user();
        $data['category_data'] = Category::where('status', 1)->get();
        $data['subcategory'] = Subcategory::where('status', 1)->get();
        return view("admin.childcategory.add", $data);
    }

    public function fetchSubcategories(Request $request)
    {
        $categoryId = $request->category_id;
        $subcategories = Subcategory::where('category_id', $categoryId)->get(['name', 'id']);
        return response()->json(['subcategories' => $subcategories]);
    }
    public function fetchchildcategories(Request $request)
    {
        $subcategoryId = $request->subcategory_id;
        $childcategories = Childcategory::where('subcategory_id', $subcategoryId)->get(['name', 'id']);
        return response()->json(['subcategories' => $childcategories]);
    }


    public function submit(request $request)
    {
        $child = new Childcategory();
        $count_category = DB::table('childcategories')->where([
            'name' => $request['name'],
            'slug' => $request['slug'],
            'category_id' => $request['category_id'],
            'subcategory_id' => $request['subcategory_id'],
        ])->count();

        if ($count_category > 0) {
            return redirect()->back()->with('error', 'ChildCategory Already Exists!');
        }
        $child->name = $request->name;
        $child->slug = $request->slug;
        $child->category_id = $request->category_id;
        $child->subcategory_id = $request->subcategory_id;
        $child->save();
        return redirect(route('admin.childcategory.show'))->with('message', 'Child Category Created Successfully!');
    }


    public function edit($id)
    {
        $data['user'] = Auth::user();
        $data['category_data'] = Category::where('status', 0)->get();
        $data['subcategory'] = Subcategory::where('status', 1)->get();
        $data['childcategory'] = Childcategory::where('id', $id)->first();

        return view('admin.childcategory.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $Childcategory = Childcategory::findOrFail($id);

        $count_category = DB::table('childcategories')->where([
            'name' => $request['name'],
            'slug' => $request['slug'],
            'category_id' => $request['category_id'],
            'subcategory_id' => $request['subcategory_id'],
        ])->where('id', '!=', $Childcategory->id)->count();

        if ($count_category > 0) {
            return redirect()->back()->with('error', 'ChildCategory Already Exists!');
        }

        $childcategoryData = [
            'name' => $request->name,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,

        ];

        $Childcategory->fill(array_filter($childcategoryData));
        // The array_filter() function is used to remove any null or empty values from the array.and the fill() method is used to update the model
        // note: if we want to use this method then we've to use the  protected $fillable = ['name', 'slug', 'category_id'; values in model


        $Childcategory->save();
        return redirect(route('admin.childcategory.show'))->with('message', 'Child Category Updated Successfully!');
    }

    public function delete($id)
    {
        $Childcategory = Childcategory::findOrFail($id);
        $Childcategory->delete();
        return redirect()->back()->with('message', 'Child category Deleted Successfully!');
    }


    public function change_status($id)
    {
        $getStatus = Childcategory::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Childcategory::where('id', $id)->update(['status' => $status]);
        return redirect()->back()->with('message', ' SubCategory Status Changes Successfully!');
    }
}
