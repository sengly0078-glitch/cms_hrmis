<?php

namespace App\Http\Controllers;

use App\Models\MainPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainPageController extends Controller
{
    public function index()
    {
        $data = [
            'main' => MainPage::paginate(10),
        ];
        return view('admin.mainpage.index')->with($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_kh' => 'required|string',
            'name_en' => 'required|string',
            'slug' => 'required|string',
            'level' => 'required|string',
        ]);

        MainPage::create([
            'name_kh' => $request->name_kh,
            'name_en' => $request->name_en,
            'user_id' => Auth::user()->id,
            'slug' => $request->slug,
            'level' => $request->level,
            'status' => $request->status,
        ]);

        $notification = [
            'message' => 'MainPage Created Successfully!',
            'alert-type' => 'success',
        ];

        return redirect()->route('main.index')->with($notification);
    }

    public function update(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'name_kh' => 'required|string',
            'name_en' => 'required|string',
            'slug' => 'required|string',
            'level' => 'required|string',
        ]);

        $main = MainPage::findOrFail($id);

        $main->update([
            'name_kh' => $request->name_kh,
            'name_en' => $request->name_en,
            'user_id' => Auth::user()->id,
            'slug' => $request->slug,
            'level' => $request->level,
            'status' => $request->status,
        ]);

        $notification = [
            'message' => 'MainPage Updated Successfully!',
            'alert-type' => 'success',
        ];

        return redirect()->route('main.index')->with($notification);
    }

    public function delete($id)
    {
        $main = MainPage::findOrFail($id);
        $main->delete();

        $notification = [
            'message' => 'MainPage Deleted Successfully!',
            'alert-type' => 'success',
        ];

        return redirect()->route('main.index')->with($notification);
    }

}
