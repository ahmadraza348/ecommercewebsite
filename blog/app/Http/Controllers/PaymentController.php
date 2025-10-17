<?php

namespace App\Http\Controllers;

use Stripe\Charge;
use Stripe\Stripe;
use App\Models\Cart;
use App\Models\User;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Checkout;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\OrderProducts;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use function PHPUnit\Framework\isEmpty;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\Validator;
use App\Notifications\NewOrderNotification;


class PaymentController extends Controller
{
    public function payment()
    {
        $user = Auth::user();
        $user_email = $user->email;

        // Check if the cart is empty
        $cartIsEmpty = Cart::where('user_email', $user_email)->count() === 0;

        // Check if checkout is empty
        $checkoutIsEmpty = Checkout::where('user_email', $user_email)->count() === 0;

        // Redirect the user based on cart and checkout status
        if ($cartIsEmpty) {
            return redirect()->route('cart');
        } elseif ($checkoutIsEmpty) {
            return redirect()->route('checkout');
        }

        return view('frontend.payment');
    }

    public function stripe_pay(Request $request): RedirectResponse
    {
        Session()->forget('coupon_amount');
        Session()->forget('coupon_code');

        $session_id = session()->get('session_id');
        $user_cart = Cart::where('session_id', $session_id)->get();
        $price = $user_cart->sum('pro_price');
        $total_price = $price - Session::get('coupon_amount');

        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $charge = Charge::create([
                "amount" => $total_price * 100,
                "currency" => "usd",
                "source" => $request->stripeToken,
                "description" => "Stripe Online Test Payment"
            ]);

            $user = Auth::user();
            $user_email = $user->email;

            // Add order data to the order table
            $checkout_data = Checkout::where('user_email', $user_email)->first();
            $order = new Order();

            $order->user_email = $checkout_data->user_email;
            $order->first_name = $checkout_data->first_name;
            $order->last_name = $checkout_data->last_name;
            $order->phone = $checkout_data->phone;
            $order->country = $checkout_data->country;
            $order->city = $checkout_data->city;
            $order->grand_total = $total_price;
            $order->address = $checkout_data->address;
            $order->state = $checkout_data->state;
            $order->zip_code = $checkout_data->zip_code;
            $order->order_notes = $checkout_data->order_notes;
            $order->payment_method = 'card';
            $order->order_status = '1';


            $order->save();

            $order_id = $order->id;
            $cart_data = Cart::where('user_email', $user_email)->get();

            foreach ($cart_data as $data) {
                $order_pro = new OrderProducts();

                $order_pro->order_id = $order_id;
                $order_pro->user_id = $user->id;
                $order_pro->brand_id = $data->brand_id;
                $order_pro->pro_id = $data->pro_id;
                $order_pro->user_email = $data->user_email;
                $order_pro->pro_name = $data->pro_name;
                $order_pro->pro_color = $data->pro_color;
                $order_pro->pro_price = $data->pro_price;
                $order_pro->pro_unit_price = $data->unit_price;
                $order_pro->attr_updated_price = $data->attr_updated_price;
                $order_pro->pro_size = $data->pro_size;
                $order_pro->pro_quantity = $data->pro_quantity;
                $order_pro->pro_image = $data->pro_image;
                $order_pro->pro_description = $data->pro_description;
                $order_pro->save();
            }

            Cart::where('session_id', $session_id)->delete();
            Checkout::where('user_email', $user_email)->delete();

            return redirect()->route('order-thanks')->with('success', 'Payment Successful!');
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            return redirect()->back()->with('error', 'Error: ' . $errorMessage);
        }
    }
}
