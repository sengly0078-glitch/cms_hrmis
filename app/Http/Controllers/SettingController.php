<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $data = [
            'settings' => Setting::first(),
        ];
        return view('admin.setting.index')->with($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_kh' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address_kh' => 'required|string|max:255',
            'address_en' => 'required|string|max:255',
        ]);
        $logo_path = null;

        if ($request->hasFile('logo')) {
            $request->logo;
            $logo_name = time() . "." . $request->logo->getClientOriginalExtension();
            $request->logo->move(public_path('/upload/setting'), $logo_name);
            $logo_path = 'upload/setting/' . $logo_name;
        }
        Setting::create([
            'user_id' => Auth::user()->id,
            'name_kh' => $request->name_kh,
            'name_en' => $request->name_en,
            'email' => $request->email,
            'phone' => $request->phone,
            'address_kh' => $request->address_kh,
            'address_en' => $request->address_en,
            'facebook' => $request->facebook,
            'logo' => $logo_path,
        ]);

        $notification = [
            'message' => 'Setting created successfully.',
            'alert-type' => 'success',
        ];
        return redirect()->route('setting.index')->with($notification);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name_kh' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address_kh' => 'required|string|max:255',
            'address_en' => 'required|string|max:255',
        ]);

        $setting = Setting::first();
        
        if ($request->hasFile('logo')) {
            // Delete the old logo if it exists
            if ($setting->logo && file_exists(public_path($setting->logo))) {
                unlink(public_path($setting->logo));
            }
            $logo_name = time() . "." . $request->logo->getClientOriginalExtension();
            $request->logo->move(public_path('/upload/setting'), $logo_name);
            $setting->logo = 'upload/setting/' . $logo_name; 
        }

        $setting->update([
            'user_id' => Auth::user()->id,
            'name_kh' => $request->name_kh,
            'name_en' => $request->name_en,
            'email' => $request->email,
            'phone' => $request->phone,
            'address_kh' => $request->address_kh,
            'address_en' => $request->address_en,
            'facebook' => $request->facebook,
            'logo' => $setting->logo, 
        ]);

        $notification = [
            'message' => 'Setting updated successfully.',
            'alert-type' => 'success',
        ];
        return redirect()->route('setting.index')->with($notification);
    }
}
