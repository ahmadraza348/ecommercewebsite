<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Homeslider;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $data['category'] = Category::where('status', '1')->get();
        $data['Home_slider'] = Homeslider::where('status', '1')->get();


        return view('profile.edit', [
            'user' => $request->user(),
            'category' => Category::where('status', '1')->get(),
            'Home_slider' => Homeslider::where('status', '1')->get(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $data['category'] = Category::where('status', '1')->get();
        $data['Home_slider'] = Homeslider::where('status', '1')->get();


        $user = $request->user();
        $user->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $user->phone = $request->phone;
        $user->gender = $request->gender;

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->image;
            $imagename = time() . '.image.' . $image->getClientOriginalExtension();
            $request->image->move('product', $imagename);
            $user->image = $imagename;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('status', 'profile-updated')->with('message', 'Profile Updated Successfully');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('message', 'Your Account Deleted Successfully');
    }
}
