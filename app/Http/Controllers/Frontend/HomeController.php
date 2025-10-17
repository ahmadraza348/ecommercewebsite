<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Faq;
use App\Models\Cart;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Homeslider;
use App\Models\Subscriber;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Models\ChildCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function index()
    {

        // $data['front_categories'] = Category::where('status', '1')->get();
        $data['featured_category'] = Category::where(['status' => '1', 'highlights' => 'featured-category'])->get();
        $data['popular_category'] = Category::where(['status' => '1', 'highlights' => 'popular-category'])->get();
        $data['Home_slider'] = Homeslider::where('status', '1')->get();
        $data['featured_product'] = Product::where(['status' => '1', 'highlights' => 'featured-product'])->get();
        $data['latest_product'] = Product::where(['status' => '1', 'highlights' => 'new-arrival'])->with('brands')->get();
        $data['brands'] = Brand::where(['status' => '1'])->get();

        $data['best_product'] = Product::where(['status' => '1', 'highlights' => 'best-product'])->get();
        $data['top_product'] = Product::where(['status' => '1', 'highlights' => 'top-product'])->get();
        $data['user'] = Auth::user();

        $session_id = session()->get('session_id');
        $data['user_cart'] = Cart::where('session_id', $session_id)->get();
        // $user_cart = Cart::where('session_id', $session_id)->get();
        $data['total_price'] =$data['user_cart']->sum('pro_price');

        $data['setting'] = Setting::first();

        return view('frontend.main', $data);
    }

    public function order_thanks()
    {
        return view('frontend.order-thanks');
    }

    public function contact()
    {
        return view('frontend.contact');
    }
    public function contact_us(request $request)
    {
        $contact = new Contact;
        $contact->f_name = $request->f_name;
        $contact->l_name = $request->l_name;
        $contact->email = $request->email;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();
        return redirect()->back()->with('message', 'Your Query has been saved sucessfully. We will send you Email Soon');
    }
    public function subscribe(Request $request)
    {
        $existingSubscriber = Subscriber::where('email', $request->email)->first();

        if ($existingSubscriber) {
            return redirect()->back()->with('error', 'You have already subscribed!');
        }

        $subscriber = new Subscriber;
        $subscriber->email = $request->email;
        $subscriber->save();

        return redirect()->back()->with('message', 'You have been subscribed to our Newsletter successfully!');
    }
    public function faqs(request $request)
    {
        $data['faqs'] = Faq::all();

        if ($request->search) {
            $data['faqs'] = Faq::where('question', 'LIKE', '%' . $request->search . '%')->get();
            return view('frontend.faqs', $data);
        }

        return view('frontend.faqs', $data);
    }
}
