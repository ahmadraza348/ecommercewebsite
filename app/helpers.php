<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

if (!function_exists('validateImage')) {
    function validateImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048|dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
        ], [
            'image.image' => 'The  featured file must be an image.',
            'image.mimes' => 'The featured  image must be a file of type: jpeg, png, jpg, gif, webp.',
            'image.max' => 'The  featured image size should not exceed 2MB.',
            'image.dimensions' => 'The featured  image dimensions should be between 100x100 and 2000x2000 pixels.',
        ]);

        if ($validator->fails()) {
            return $validator;
        }

        return true;
    }
}


if (!function_exists('validateGalleryImages')) {
    function validateGalleryImages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048|dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
        ], [
            'gallery_images.*.image' => 'Each gallery file must be an image.',
            'gallery_images.*.mimes' => 'Each gallery image must be a file of type: jpeg, png, jpg, gif, webp.',
            'gallery_images.*.max' => 'Each image size should not exceed 2MB.',
            'gallery_images.*.dimensions' => 'Each gallery image  dimensions should be between 100x100 and 2000x2000 pixels.',
        ]);

        if ($validator->fails()) {
            return $validator;
        }

        return true;
    }
}




if (!function_exists('validateSlide')) {
    function validateSlide(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048|dimensions:min_width=1000,min_height=530,max_width=2000,max_height=2000',
        ], [
            'image.image' => 'The  Slide Image file must be an image.',
            'image.mimes' => 'The Slide Image  image must be a file of type: jpeg, png, jpg, gif, webp.',
            'image.max' => 'The  Slide Image image size should not exceed 2MB.',
            'image.dimensions' => 'The  Slide image dimensions should be between 1000x530 and 2000x2000 pixels.',
        ]);

        if ($validator->fails()) {
            return $validator;
        }

        return true;
    }
}

// function used to check admin Auth
if (!function_exists('check_admin_auth')) {
    function check_admin_auth($routeName)
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('dashboard');
        }
        return view($routeName);
    }
}
