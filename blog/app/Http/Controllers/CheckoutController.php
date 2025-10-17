<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Checkout;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\isEmpty;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $data['user'] = Auth::user();
        $user_email = $data['user']->email;

        // Check if the cart is empty
        $cartIsEmpty = Cart::where('user_email', $user_email)->count() === 0;

        if ($cartIsEmpty) {
            return redirect()->route('cart');
        }

        $user = Checkout::where('user_email', $user_email)->first();

        if ($user === null) {
            return view('frontend.checkout', $data);
        } else {
            return redirect()->route('payment');
        }
    }

    public function edit_checkout()
    {
        if (!empty(Cart::class)) {
            $data['user'] = Auth::user();
            $user_email = $data['user']->email;
            $data['user_data'] = checkout::where('user_email', '=', $user_email)->first();

            return view('frontend.edit-checkout', $data);
        } else {
            return redirect()->route('cart');
        }
    }
    public function update_checkout(request $request)
    {
        $data['user'] = Auth::user();
        $user_email = $data['user']->email;
        $user_data = checkout::where('user_email', '=', $user_email)->first();
        $user_data->first_name = $request->first_name;
        $user_data->last_name = $request->last_name;
        $user_data->phone = $request->phone;
        $user_data->user_email = $data['user']->email;
        $user_data->country = $request->country;
        $user_data->state = $request->state;
        $user_data->zip_code = $request->zip_code;
        $user_data->address = $request->address;
        $user_data->city = $request->city;
        $user_data->order_notes = $request->order_notes;
        $user_data->save();
        return redirect()->route('payment')->with('message', 'Checkout Details Updated Sucessfully');
    }
    public function submit_checkout(request $request)
    {
        $user = Auth::user();

        $checkout = new Checkout;

        $checkout->first_name = $request->first_name;
        $checkout->last_name = $request->last_name;
        $checkout->phone = $request->phone;
        $checkout->user_email = $user->email;
        $checkout->country = $request->country;
        $checkout->state = $request->state;
        $checkout->zip_code = $request->zip_code;
        $checkout->address = $request->address;
        $checkout->city = $request->city;
        $checkout->order_notes = $request->order_notes;
        $checkout->save();
        return redirect()->route('payment')->with('message', 'Checkout Details Added Sucessfully');
    }
}
