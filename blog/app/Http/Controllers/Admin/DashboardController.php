<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use Stripe\Review;
use App\Models\Faq;
use App\Models\User;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Homeslider;
use App\Models\Subscriber;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Models\Childcategory;
use App\Models\OrderProducts;
use App\Models\Product_reviews;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{

    public function dashboard()
    {
        $data['admin'] = Auth()->guard('admin')->user();
        // dd($data['admin']);
        $data['count_category'] = Category::where('status', 1)->count();
        $data['count_subcategory'] = Subcategory::where('status', 1)->count();
        $data['count_childcategory'] = Childcategory::where('status', 1)->count();
        $data['count_brands'] = Brand::where('status', 1)->count();
        $data['active_coupon'] = Coupon::where('status', 1)->count();
        $data['total_customer']  = Order::where(['order_status' => '1',])->distinct()->count();
        $data['count_products'] = Product::where('status', 1)->count();
        $data['count_pending_orders'] = Order::where('order_status', 1)->count();
        $data['today_Sale'] = order::where('order_status', '0')->whereDate('created_at', Carbon::today())->count();
        $data['count_delivered_orders'] = Order::where('order_status', 0)->count();
        $data['count_featured_products'] = Product::where(['status' => 1, 'highlights' => 'featured-product'])->count();
        $data['count_latest_products'] = Product::where(['status' => 1, 'highlights' => 'new-arrival'])->count();
        $data['count_best_products'] = Product::where(['status' => 1, 'highlights' => 'best-product'])->count();
        $data['count_sales_products'] = Product::where(['status' => 1, 'highlights' => 'sales-off'])->count();

        $data['total_revenue'] = Order::where('order_status', 0)
            ->join('order_products', 'orders.id', '=', 'order_products.order_id')
            ->sum('order_products.pro_price');

        $data['today_revenue'] = Order::where('order_status', 0)
            ->whereDate('orders.created_at', Carbon::today())
            ->join('order_products', 'orders.id', '=', 'order_products.order_id')
            ->sum('order_products.pro_price');

        $data['order_transaction'] =  Order::latest()->get();
        $data['new_users'] = User::latest()->take(5)->get();


        //chart.js

        $users = User::select(DB::raw("COUNT(*) as count"), DB::raw("MONTHNAME(created_at) as month_name"))
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw("Month(created_at)"))
            ->pluck('count', 'month_name');

        $data['labels'] = $users->keys();
        $data['values'] = $users->values();

        $data['ordersByCountry'] = Order::select('country', DB::raw('COUNT(*) as total_orders'))
            ->groupBy('country')
            ->get();
        return view('admin.dashboard', $data);
    }
    public function review()
    {
        $data['user'] = Auth::user();

        $data['reviews'] = Product_reviews::all();
        return view('admin.review', $data);
    }
    public function review_delete($id)
    {

        $rev = Product_reviews::find($id);
        $rev->delete();
        return redirect()->back()->with('message', 'Review Deleted Sucessfully');
    }

    public function user_contact()
    {
        $data['contact'] = Contact::all();
        $data['user'] = Auth::user();

        return view('admin.contact', $data);
    }
    public function user_contact_delete($id)
    {
        $contact = Contact::find($id);
        $contact->delete();
        return redirect()->back()->with('message', 'User Query Deleted Sucessfully');
    }
    public function customer_list()
    {
        $data['user'] = Auth::user();

        $data['customer']  = Order::where(['order_status' => '1',])->get();
        return view('admin.customer-list', $data);
    }


    public function cache_clear()
    {
        Artisan::call('cache:clear');
        return redirect()->back()->with('message', 'Cache cleared Sucessfully ');
    }

    public function subscriber_list()
    {
        $data['user'] = Auth::user();

        $data['subs'] = Subscriber::all();
        return view('admin.subscriber-list', $data);
    }
    public function show_faqs()
    {
        $data['user'] = Auth::user();
        $data['faqs'] = Faq::all();
        return view('admin.faqs', $data);
    }
    public function add_faqs()
    {
        $data['user'] = Auth::user();

        return view('admin.add-faqs', $data);
    }
    public function submit_faqs(request $request)
    {
        $faq = new Faq;

        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->save();
        return redirect()->route('admin.faqs')->with('message', 'Faq Submitted Sucessfully');
    }
    public function delete_faqs($id)
    {
        Faq::find($id)->delete();
        return redirect()->back()->with('message', 'Faq Deleted Sucessfully');
    }


    public function setting()
    {
        $setting = Setting::first(); // Change 'all()' to 'first()' to retrieve a single setting if it exists
        return view('admin.setting', compact('setting'));
    }

    public function setting_submit(Request $request)
    {
        $setting = Setting::first(); // Change 'all()' to 'first()' to retrieve a single setting if it exists

        if (!$setting) {
            // Setting doesn't exist, create a new Setting
            $setting = new Setting;
        }

        if ($request->hasFile('logo')) {
            $image = $request->file('logo');
            $imagePath = $image->store('images', 'public');
            $setting->logo = $imagePath;
        }

        $setting->address = $request->address;
        $setting->phone = $request->phone;
        $setting->fax = $request->fax;
        $setting->email = $request->email;
        $setting->facebook = $request->facebook;
        $setting->linked_in = $request->linked_in; // Fixed typo from 'linked_in' to 'linkedin'
        $setting->twitter = $request->twitter;
        $setting->pintrest = $request->pintrest;
        $setting->instagram = $request->instagram;

        $setting->save();
        return redirect()->back()->with('message', 'Setting has been saved successfully');
    }
}
