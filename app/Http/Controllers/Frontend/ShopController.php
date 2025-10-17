<?php

namespace App\Http\Controllers\Frontend;

use Stripe\Review;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use Jorenvh\Share\Share;
use App\Models\Homeslider;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Models\Childcategory;
use App\Models\Pro_attributes;
use App\Models\Product_reviews;
use Illuminate\Support\Facades\DB;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Pro_attributes_options;

// Without scope function

// public function shop($categorySlug = null, $subcategorySlug = null, $slug = null)
// {
// $data['Home_slider'] = Homeslider::where('status', '1')->get();
// $data['category'] = Category::where('status', '1')->get();
// $data['user'] = Auth::user();


// $products = Product::query();
// if ($categorySlug) {
// $products->whereHas('category', function ($query) use ($categorySlug) {
// $query->where('slug', $categorySlug);
// });
// }
// if ($subcategorySlug) {
// $products->whereHas('subcategory', function ($query) use ($subcategorySlug) {
// $query->where('slug', $subcategorySlug);
// });
// }
// if ($slug) {
// $products->whereHas('childCategory', function ($query) use ($slug) {
// $query->where('slug', $slug);
// });
// }
// $products->with('gallery');
// $data['products'] = $products->get();
// dd($data['products']);
// return view('frontend.shop', $data);
// }


class ShopController extends Controller
{
    //with scope function
    public function shop(Request $request, $categorySlug = null, $subcategorySlug = null, $slug = null)
    {
        // dd($slug);
        // $data['Home_slider'] = Homeslider::where('status', '1')->get();
        $data['sales_product'] = Product::where(['status' => 1, 'highlights' => 'sales-off'])->get();

        // Retrieve the products based on the incoming category, subcategory, or child category
        $products = Product::query();

        if ($categorySlug) {
            $products->byCategory($categorySlug);
        }
        if ($subcategorySlug) {
            $products->bySubcategory($subcategorySlug);
        }
        if ($slug) {
            $products->byChildCategory($slug);
        }

        //  Sidebar Filters Data sending to the blade file
        $data['max_price'] = $products->max('current_price');
        $data['min_price'] = $products->min('current_price');

        $data['brand'] = Brand::where('status', 1)->get();
        $data['color'] = Pro_attributes::where('name', 'color')->with('attribute_options')->get();
        $data['size'] = Pro_attributes::where('name', 'size')->with('attribute_options')->get();
        //sending slugs bcz we want to filter products on the basis of category also
        $data['category_slug_data'] = $categorySlug;
        $data['subcategory_slug_data'] = $subcategorySlug;
        $data['childcategory_slug_data'] = $slug;
        $data['five_review'] = Product_reviews::where('star_rating', 5)->count();
        $data['four_review'] = Product_reviews::where('star_rating', 4)->count();
        $data['three_review'] = Product_reviews::where('star_rating', 3)->count();
        $data['two_review'] = Product_reviews::where('star_rating', 2)->count();
        $data['one_review'] = Product_reviews::where('star_rating', 1)->count();

        // Apply filters on the basis of incoming data from form 
        if ($request->filled('minamount') && $request->filled('maxamount')) {
            $minPrice = (int) str_replace('$', '', $request->input('minamount'));
            $maxPrice = (int) str_replace('$', '', $request->input('maxamount'));
            $products->whereBetween('current_price', [$minPrice, $maxPrice]);
        }
        // dd($request->all());

        if ($request->filled('color')) {
            $color = (array) $request->input('color');
            $pro = Pro_attributes_options::whereIn('name', $color)->get(); //get all data of incoming option rows
            $attr = $pro->pluck('name');
            $products->whereHas('attribute_options', function ($query) use ($attr) {
                $query->whereIn('name', $attr);
            });
        }
        if ($request->filled('size')) {
            $size = (array) $request->input('size');
            $pro = Pro_attributes_options::whereIn('name', $size)->get();
            $attr = $pro->pluck('name');
            $products->whereHas('attribute_options', function ($query) use ($attr) {
                $query->whereIn('name', $attr);
            });
        }

        if ($request->filled('brand')) {
            $brand = (array) $request->input('brand');
            $products->whereHas('brands', function ($query) use ($brand) {
                $query->whereIn('slug', $brand);
            });
        }

        if ($request->filled('clear')) {
            return redirect()->route('shop');
        }

        $data['sortOption'] = $request->input('sort_by', 'default');
        switch ($data['sortOption']) {
            case 'price_low_to_high':
                $products = $products->orderBy('current_price', 'asc');
                break;
            case 'price_high_to_low':
                $products = $products->orderBy('current_price', 'desc');
                break;
            case 'newest':
                $products = $products->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $products = $products->orderBy('created_at', 'asc');
                break;
            default:
                $products = $products->orderBy('id', 'asc');
        }


        if ($request->search) {
            $data['products'] = Product::where('name', 'LIKE', '%' . $request->search . '%')->latest()->paginate(12);
            return view('frontend.catalog', $data);
        }
        $data['products'] = $products->orderBy("id", "DESC")->where('status', 1)->paginate(12);
        return view('frontend.catalog', $data);
    }

    public function pro_details($id)
    {
        try {

            $data['product_data'] = Product::where('id', $id)->with('gallery')->first();
            $data['similar_pro'] = Product::where('id', '!=', $id)
                ->where(['category_id' => $data['product_data']->category_id])
                ->where(['subcategory_id' => $data['product_data']->subcategory_id])
                ->where(['childcategory_id' => $data['product_data']->childcategory_id])
                ->with('gallery')->get();


            $data['product_attr'] = Pro_attributes::where('product_id', $id)->with('attribute_options')->get();

            $data['shareComponent'] = \Share::page(
                url('product-details', $id),
                'Product Details'
            )
                ->facebook()
                ->twitter()
                ->linkedin()
                ->telegram()
                ->whatsapp()
                ->reddit();
            $data['review'] = Product_reviews::where('product_id', $id)->get();
            $data['review_count'] = Product_reviews::where('product_id', $id)->count();

            return view('frontend.product-details', $data);
        } catch (\Exception $e) {

            session()->flash('status', 'error');
            session()->flash('error', __($e->getMessage()));
            return view(404);
        }
    }




    public function reviewstore(Request $request)
    {
        $review = new Product_reviews();
        $review->product_id = $request->product_id;
        $review->name    = $request->name;
        $review->email   = $request->email;
        $review->comments = $request->comments;
        $review->star_rating = $request->star_rating;
        $review->save();
        return redirect()->back()->with('message', 'Your Review Submitted Successfully');
    }
}
