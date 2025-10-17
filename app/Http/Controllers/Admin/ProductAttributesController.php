<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Pro_attributes;
use App\Models\Pro_attributes_options;
use Illuminate\Support\Facades\DB;

class ProductAttributesController extends Controller
{

    public function show($id)
    {
        // dd($id);
        $data['user'] = Auth::user();
        $data['product'] = Product::where('id', $id)->first();
        // dd($data['product']);
        $data['attributes'] = Pro_attributes::where('product_id', $id)->get();
        return view("admin.pro_attributes.show", $data);
    }
    public function add($id)
    {
        $data['user'] = Auth::user();
        $data['product'] = product::find($id);
        return view("admin.pro_attributes.add", $data);
    }

    public function submit(request $request)
    {
        $attr = new Pro_attributes();

        $count_attr = DB::table('pro_attributes')->where([
            'name' => $request['name'],
            'product_id' => $request['product_id'],
        ])->count();

        if ($count_attr > 0) {
            return redirect()->back()->with('error', 'Attribute  Already Exists! ');
        }
        $attr->name = $request->name;
        $attr->product_id = $request->product_id;
        $attr->save();
        return redirect(route('admin.attributes.show', ['id' => $request->product_id]))->with('message', 'Attribute Created Successfully!');
    }


    public function edit($id)
    {
        $data['user'] = Auth::user();
        $data['attribute'] = Pro_attributes::find($id);
        return view('admin.pro_attributes.edit', $data);
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());

        $attribute = Pro_attributes::findOrFail($id);

        $count_attr = DB::table('pro_attributes')->where([
            'name' => $request['name'],
            'product_id' => $request['product_id'],
        ])->where('id', '!=', $attribute->id)->count();

        if ($count_attr > 0) {
            return redirect()->back()->with('error', 'Attribute  Already Exists! ');
        }

        $attribute->name = $request->name;
        $attribute->save();

        return redirect(route('admin.attributes.show', ['id' => $attribute->product_id]))->with('message', 'Attribute Updated Successfully!');
    }

    public function delete($id)
    {
        $attribute = Pro_attributes::findOrFail($id);
        $attribute->delete();

        return redirect()->back()->with('message', 'Attribute Deleted Successfully!');
    }





















    public function options_show($id)
    {
        $data['user'] = Auth::user();
        $data['product'] = Product::where('id', $id)->first();
        $data['attributes'] = Pro_attributes_options::where('product_id', $id)->with('attribute')->get();
        // dd($data['attributes']);
        return view("admin.pro_attributes_options.show", $data);
    }


    public function options_add($id)
    {
        $data['attributes'] = Pro_attributes::where('product_id', $id)->with('attribute_options')->get();
        $data['user'] = Auth::user();
        $data['product'] = product::find($id);
        return view("admin.pro_attributes_options.add", $data);
    }

    public function options_submit(request $request)
    {
        $attr = new Pro_attributes_options();

        $count_attr = DB::table('pro_attributes_options')->where([
            'name' => $request['name'],
            'attribute_id' => $request['attribute_id'],
        ])->count();

        if ($count_attr > 0) {
            return redirect()->back()->with('error', 'Attribute Option  Already Exists! ');
        }
        $attr->name = $request->name;
        $attr->price = $request->price;
        $attr->stock = $request->stock;
        $attr->attribute_id = $request->attribute_id;
        $attr->product_id = $request->product_id;
        $attr->save();
        return redirect(route('admin.attributes-options.show', ['id' => $request->product_id]))->with('message', 'Attribute Created Successfully!');
    }


    public function options_edit($id)
    {
        $data['user'] = Auth::user();
        $data['attributes'] = Pro_attributes_options::find($id);
        $data['parent_attribute'] = Pro_attributes::all();
        $data['products'] = Product::where('id',  $data['attributes']->product_id)->first();
        $data['pro_id'] = $data['products']->id;
        return view('admin.pro_attributes_options.edit', $data);
    }

    public function options_update(Request $request, $id)
    {
        $attribute = Pro_attributes_options::findOrFail($id);

        $count_attr = DB::table('pro_attributes_options')->where([
            'name' => $request['name'],
            'price' => $request['price'],
            'stock' => $request['stock'],
            'attribute_id' => $request['attribute_id'],
        ])->where('id', '!=', $attribute->id)->count();

        if ($count_attr > 0) {
            return redirect()->back()->with('error', 'Attribute  Already Exists! ');
        }

        $attribute->name = $request->name;
        $attribute->price = $request->price;
        $attribute->stock = $request->stock;
        $attribute->attribute_id = $request->attribute_id;
        $attribute->save();

        return redirect(route('admin.attributes-options.show', ['id' => $request->pro_id]))->with('message', 'Attribute Updated Successfully!');
    }

    public function options_delete($id)
    {
        $attribute = Pro_attributes_options::findOrFail($id);
        $attribute->delete();

        return redirect()->back()->with('message', 'Attribute Deleted Successfully!');
    }
}
