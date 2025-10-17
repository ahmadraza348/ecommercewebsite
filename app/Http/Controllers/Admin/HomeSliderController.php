<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Homeslider;



class HomeSliderController extends Controller
{
    public function show()
    {
        $data['user'] = Auth::user();
        $data['slides'] = Homeslider::all();
        return view("admin.home_slider.show", $data);
    }
    public function add()
    {
        $data['user'] = Auth::user();
        return view("admin.home_slider.add", $data);
    }

    public function submit(request $request)
    {
        $validator = validateSlide($request); //validateSlide() is a helper function
        if ($validator !== true) {
            return redirect()->back()->withErrors($validator)->withInput($request->except('image'));
        }

        $slide = new Homeslider();

        $slide->title = $request->title;
        $slide->link = $request->link;
        $slide->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('images/sliders', 'public');
            $slide->image = $imagePath;
        }
        $slide->save();
        return redirect(route('admin.home-slider.show'))->with('message', 'Slide Created Successfully!');
    }

    public function edit($id)
    {
        $data['user'] = Auth::user();
        $data['slide'] = Homeslider::where('id', $id)->first();
        return view('admin.home_slider.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $slide = Homeslider::findOrFail($id);

        $validator = validateSlide($request); // validateImage() is a helper function
        if ($validator !== true) {
            return redirect()->back()->withErrors($validator)->withInput($request->except('image'));
        }


        $slideData = [
            'title' => $request->title,
            'link' => $request->link,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('images/sliders', 'public');
            $slideData['image'] = $imagePath;
        }

        $slide->fill(array_filter($slideData));
        // The array_filter() function is used to remove any null or empty values from the array.and the fill() method is used to update the model 
        // note: if we want to use this method then we've to use the  protected $fillable = ['name', 'slug', 'meta_keywords', 'meta_description', 'image']; values in model

        $slide->save();
        return redirect(route('admin.home-slider.show'))->with('message', 'Slider Updated Successfully!');
    }


    public function delete($id)
    {
        $slide = Homeslider::findOrFail($id);

        $slide->delete();

        return redirect()->back()->with('message', 'Slider Deleted Successfully!');
    }


    public function change_status($id)
    {
        $getStatus = Homeslider::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Homeslider::where('id', $id)->update(['status' => $status]);
        return redirect()->back()->with('message', ' Slider Status Changes Successfully!');
    }
}
