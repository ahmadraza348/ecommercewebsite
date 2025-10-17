<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\OrderProducts;
use App\Models\Pro_attributes;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Pro_attributes_options;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\HigherOrderWhenProxy;
use App\Exports\OrderExport;


class Ordercontroller extends Controller
{
    public function show()
    {
        $data['user'] = Auth::user();
        // $data['order_id'] = Order::where('id', $id)->first();
        $data['orders'] = Order::all();

        return view("admin.orders.show", $data);
    }
    public function order_details($id)
    {
        $data['user'] = Auth::user();

        $data['customer'] = Order::where('id', $id)->first();
        $data['order_detail'] = OrderProducts::with('brand')->where('order_id', $id)->get();
        return view("admin.orders.ordered-products", $data);
    }

    public function order_delete($id)
    {
        $orders = Order::findOrFail($id);
        $order_pro = OrderProducts::where('order_id', $id)->delete();
        $orders->delete();

        return redirect()->back()->with('message', 'Order Deleted Successfully!');
    }
    public function order_details_delete($id)
    {
        $order_pro = OrderProducts::where('id', $id)->delete();

        return redirect()->back()->with('message', 'Ordered Product Deleted Successfully!');
    }

    public function change_status($id)
    {
        $getStatus = Order::select('order_status')->where('id', $id)->first();
        if ($getStatus->order_status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Order::where('id', $id)->update(['order_status' => $status]);
        return redirect()->back()->with('message', ' Order Status Changes Successfully!');
    }



    public function export()
    {
        return Excel::download(new OrderExport, 'orders.xlsx');
    }
}
