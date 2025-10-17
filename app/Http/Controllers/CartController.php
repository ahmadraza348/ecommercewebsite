<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Childcategory;
use App\Models\Subcategory;
use App\Models\Homeslider;
use App\Models\Coupon;
use App\Models\Cart;
use App\Models\Pro_attributes_options;
use App\Models\Pro_attributes;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function cart()
    {


        $user = Auth::user();
        $session_id = session()->get('session_id'); //new session id

        if (!$session_id) {

            Cart::where('user_email', $user->email)->delete(); // Delete the user's cart items
        }



        $data['cart_pro'] = Cart::where('user_email', $user->email)->with('product')->get();

        $user_cart = Cart::where('session_id', $session_id)->get();

        $data['total_price'] = $user_cart->sum('pro_price');

        return view('frontend.cart', $data);
    }

    public function add_to_cart($id, Request $request)
    {
        Session()->forget('coupon_amount');
        Session()->forget('coupon_code');


        $product_data = Product::find($id);
        $session_id = session()->get('session_id');

        if (empty($session_id)) {
            $session_id = Str::random(40);
            session()->put('session_id', $session_id);
        }
        $countProducts = Cart::where([
            'pro_id' => $product_data->id,
            'brand_id' => $product_data->brand_id,
            'session_id' => $session_id,
            'pro_size' => $request->Size,
            'pro_color' => $request->Color,
        ])->count();

        if ($countProducts > 0) {
            return redirect()->back()->with('error', 'Product already exists in the cart.');
        } else {
            $cart_data = new Cart();

            $cart_data->pro_price = $request->price * $request->quantity;
            $cart_data->pro_quantity = $request->quantity;
            $cart_data->pro_size = $request->Size;
            $cart_data->pro_color = $request->Color;
            $cart_data->attr_updated_price = $request->attr_updated_price;

            $cart_data->pro_id = $product_data->id;
            $cart_data->brand_id = $product_data->brand_id;
            $cart_data->pro_image = $product_data->front_image;
            $cart_data->pro_name = $product_data->name;
            $cart_data->pro_description = $product_data->short_description;
            $cart_data->unit_price = $product_data->current_price;

            $user = Auth::user();
            $cart_data->user_email = $user->email;

            $cart_data->session_id = $session_id;
            $cart_data->save();

            return redirect()->route('cart')->with('message', 'Product Added to Cart Table Sucessfully.');
        }
    }



    public function delete_cart_product($id)
    {
        Session()->forget('coupon_amount');
        Session()->forget('coupon_code');

        $pro = Cart::find($id);
        $pro->delete();
        return redirect()->back()->with('message', 'Product has been deleted successfully');
    }


    public function updateQuantity(Request $request, $id)
    {
        Session()->forget('coupon_amount');
        Session()->forget('coupon_code');

        $quantity = $request->input('quantity');
        if ($quantity < 1) {
            return redirect()->back()->with('error', 'Quantity must be greater than 0.');
        }
        $item = Cart::find($id);
        $item->pro_quantity = $quantity;

        //getting newTotalPrice
        $unitPrice = $item->unit_price;
        $attrUpdatedPrice = $item->attr_updated_price;
        $newTotalPrice = ($unitPrice + $attrUpdatedPrice) * $quantity;
        $item->pro_price = $newTotalPrice;

        $item->save();
        return redirect()->back()->with('success', 'Quantity updated successfully!');
    }


    public function apply_coupon(request $request)
    {
        $data = $request->all();
        $coupon_count = Coupon::where('coupon_code', $data['coupon_code'])->count();

        //Check Coupon Availability
        if ($coupon_count == 0) {
            return redirect()->back()->with('error', 'Coupon does not exists');
        } else {
            //Check either the coupon is disabled from admin panel
            $coupon_details = Coupon::where('coupon_code', $data['coupon_code'])->first();
            if ($coupon_details->status == 0) {
                return redirect()->back()->with('error', 'Coupon has been Disabled');
            }
            //Check is coupon  Expired
            $expiry_date = $coupon_details->expiry_date;
            $current_data = date("Y-m-d");

            if ($expiry_date < $current_data) {
                return redirect()->back()->with('error', 'Coupon has been expired');
            }
            // Check if coupon has already been applied
            if (session()->has('coupon_applied')) {
                return redirect()->back()->with('error', 'Only one time coupon code can be applicable.');
            }
            $session_id = session()->get('session_id');
            $user_cart = Cart::where('session_id', $session_id)->get();

            // Calculate the total price
            $total_price = $user_cart->sum('pro_price');

            // Check if coupon is in percentage or fixed
            if ($coupon_details->amount_type == 'fixed') {
                $coupon_amount = $coupon_details->amount;
            } else {
                $coupon_amount = (int)$total_price * (int)$coupon_details->amount / 100;
            }

            //store Coupon amount in session
            session()->put('coupon_amount', $coupon_amount);
            session()->put('coupon_applied', true);
            session()->put('coupon_code', $data['coupon_code']);

            return redirect()->back()->with('message', ' Coupon has been applied sucessfully! Now You are availing discount');
        }
    }
}
