<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Mail\OrderConfirmation;
use App\Models\OrderProducts;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{


    public function index($id)
    {
        $customer = Order::where('id', $id)->first();
        $order_data = OrderProducts::where('order_id', $id)->get();

        $mailData = [
            'customer_email' => $customer->user_email,
            'customer_name' => $customer->first_name,
            'grand_total' => $customer->grand_total,
            'products' => [], // Initialize an empty array to store product details
            'title' => 'Raza Ecommerce Store',
            'url' => 'https://www.google.com'
        ];

        foreach ($order_data as $item) {
            // Add each product's details to the $mailData['products'] array
            $mailData['products'][] = [
                'order_id' => $item->order_id,
                'pro_name' => $item->pro_name,
                'pro_color' => $item->pro_color,
                'pro_unit_price' => $item->pro_unit_price,
                'attr_updated_price' => $item->attr_updated_price,
                'pro_size' => $item->pro_size,
                'pro_quantity' => $item->pro_quantity,
            ];
        }

        Mail::to($customer->user_email)->send(new OrderConfirmation($mailData));

        return redirect()->back()->with('message', 'Order Email has been Sent Successfully');
    }
}
