<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\DB;


class SubCategoryController extends Controller
{
    public function show()
    {
        $data['subcategory'] = Subcategory::get();
        return view("admin.subcategory.show", $data);
    }

    public function add()
    {
        $data['category_data'] = Category::where('status', 1)->get();
        return view("admin.subcategory.add", $data);
    }

    public function submit(request $request)
    {
        $sub = new Subcategory();
        $count_category = DB::table('subcategories')->where([
            'category_id' => $request['category_id'],
            'name' => $request['name'],
            'slug' => $request['slug'],
        ])->count();

        if ($count_category > 0) {
            return redirect()->back()->with('error', 'SubCategory Already Exists!');
        }
        $sub->name = $request->name;
        $sub->slug = $request->slug;
        $sub->category_id = $request->category_id;
        $sub->save();
        return redirect(route('admin.subcategory.show'))->with('message', 'subcategory Created Successfully!');
    }


    public function edit($id)
    {
        $data['user'] = Auth::user();
        $data['subcategory'] = Subcategory::where('id', $id)->first();
        $data['category_data'] = Category::where('status', 0)->get();

        return view('admin.subcategory.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $subcategory = Subcategory::findOrFail($id);

        $count_category = DB::table('subcategories')->where([
            'category_id' => $request['category_id'],
            'name' => $request['name'],
            'slug' => $request['slug'],
        ])->where('id', '!=', $subcategory->id)->count();

        if ($count_category > 0) {
            return redirect()->back()->with('error', 'SubCategory Already Exists!');
        }

        $subcategoryData = [
            'name' => $request->name,
            'slug' => $request->slug,
            'category_id' => $request->category_id,
        ];

        $subcategory->fill(array_filter($subcategoryData));
        // The array_filter() function is used to remove any null or empty values from the array.and the fill() method is used to update the model
        // note: if we want to use this method then we've to use the  protected $fillable = ['name', 'slug', 'category_id'; values in model


        $subcategory->save();
        return redirect(route('admin.subcategory.show'))->with('message', 'SubCategory Updated Successfully!');
    }

    public function delete($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();
        return redirect()->back()->with('message', 'SubCategory Deleted Successfully!');
    }


    public function change_status($id)
    {

        $getStatus = Subcategory::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Subcategory::where('id', $id)->update(['status' => $status]);
        return redirect()->back()->with('message', ' SubCategory Status Changes Successfully!');
    }
}
