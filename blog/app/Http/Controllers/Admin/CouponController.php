<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class CouponController extends Controller
{

    public function show()
    {
        $data['user'] = Auth::user();
        $data['coupon'] = Coupon::all();
        return view("admin.coupon.show", $data);
    }
    public function add()
    {
        $data['user'] = Auth::user();
        return view("admin.coupon.add", $data);
    }

    public function submit(request $request)
    {

        $coupon = new Coupon();
        $count_coupon = DB::table('coupons')->where([
            'coupon_code' => $request['coupon_code'],
            'amount' => $request['amount'],
            'amount_type' => $request['amount_type']
        ])->count();

        if ($count_coupon > 0) {
            return redirect()->back()->with('error', 'coupon Already Exists!');
        }
        $coupon->coupon_code = $request->coupon_code;
        $coupon->amount = $request->amount;
        $coupon->amount_type = $request->amount_type;
        $coupon->expiry_date = $request->expiry_date;

        $coupon->save();
        return redirect(route('admin.coupon.show'))->with('message', 'coupon Created Successfully!');
    }

    public function edit($id)
    {
        $data['user'] = Auth::user();
        $data['coupon'] = Coupon::where('id', $id)->first();
        return view('admin.coupon.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $count_coupon = DB::table('coupons')->where([
            'coupon_code' => $request['coupon_code'],
            'amount' => $request['amount'],
            'amount_type' => $request['amount_type'],
        ])->where('id', '!=', $coupon->id)->count();

    if ($count_coupon > 0) {
            return redirect()->back()->with('error', 'coupon Already Exists!');
        }
        $couponData = [
            'coupon_code' => $request->coupon_code,
            'amount' => $request->amount,
            'amount_type' => $request->amount_type,
            'expiry_date' => $request->expiry_date,
        ];


        $coupon->fill(array_filter($couponData));
        // The array_filter() function is used to remove any null or empty values from the array.and the fill() method is used to update the model 
        // note: if we want to use this method then we've to use the  protected $fillable = ['name', 'slug', 'meta_keywords', 'meta_description', 'image']; values in model

        $coupon->save();
        return redirect(route('admin.coupon.show'))->with('message', 'coupon Updated Successfully!');
    }


    public function delete($id)
    {
        $coupon = Coupon::findOrFail($id);

        $coupon->delete();

        return redirect()->back()->with('message', 'Coupon Deleted Successfully!');
    }


    public function change_status($id)
    {
        $getStatus = Coupon::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Coupon::where('id', $id)->update(['status' => $status]);
        return redirect()->back()->with('message', ' Coupon Status Changes Successfully!');
    }
}
