<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class CategoryController extends Controller
{

    public function show()
    {
        $data['user'] = Auth::user();
        $data['category_data'] = Category::all();
        return view("admin.category.show", $data);
    }
    public function add()
    {
        $data['user'] = Auth::user();
        return view("admin.category.add", $data);
    }

    public function submit(request $request)
    {
        $validator = validateImage($request); //validateImage() is a helper function
        if ($validator !== true) {
            return redirect()->back()->withErrors($validator)->withInput($request->except('image'));
        }
        $category = new Category();
        $count_category = DB::table('categories')->where([
            'name' => $request['name'],
            'slug' => $request['slug'],
        ])->count();

        if ($count_category > 0) {
            return redirect()->back()->with('error', 'Category Already Exists!');
        }
        $category->name = $request->name;
        $category->slug = $request->slug;
        $category->meta_keywords = $request->meta_keywords;
        $category->meta_description = $request->meta_description;
        $category->highlights = $request->highlight;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('images/categories', 'public');
            $category->image = $imagePath;
        }
        $category->save();
        return redirect(route('admin.category.show'))->with('message', 'Category Created Successfully!');
    }


    public function edit($id)
    {
        $data['user'] = Auth::user();
        $data['category_data'] = Category::where('id', $id)->firstOrFail();
        return view("admin.category.edit", $data);
    }
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validator = validateImage($request); // validateImage() is a helper function
        if ($validator !== true) {
            return redirect()->back()->withErrors($validator)->withInput($request->except('image'));
        }

        $count_category = DB::table('categories')->where([
            'name' => $request['name'],
            'slug' => $request['slug'],
        ])->where('id', '!=', $category->id)->count();

        if ($count_category > 0) {
            return redirect()->back()->with('error', 'Category Already Exists!');
        }
        $categoryData = [
            'name' => $request->name,
            'slug' => $request->slug,
            'highlights' => $request->highlight,
            'meta_keywords' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('images/categories', 'public');
            $categoryData['image'] = $imagePath;
        }

        $category->fill(array_filter($categoryData));
        // The array_filter() function is used to remove any null or empty values from the array.and the fill() method is used to update the model 
        // note: if we want to use this method then we've to use the  protected $fillable = ['name', 'slug', 'meta_keywords', 'meta_description', 'image']; values in model

        $category->save();
        return redirect(route('admin.category.show'))->with('message', 'Category Updated Successfully!');
    }


    public function delete($id)
    {
        $category = Category::findOrFail($id);
        foreach ($category->subcategories as $subcategory) {
            $subcategory->delete();
        }
        foreach ($category->childcategory as $childcategory) {
            $childcategory->delete();
        }
        $category->delete();

        return redirect()->back()->with('message', 'Category Deleted Successfully!');
    }


    public function change_status($id)
    {
        $getStatus = Category::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Category::where('id', $id)->update(['status' => $status]);
        return redirect()->back()->with('message', ' Category Status Changes Successfully!');
    }
}
