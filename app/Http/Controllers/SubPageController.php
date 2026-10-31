<?php

namespace App\Http\Controllers;

use App\Models\MainPage;
use App\Models\SubPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubPageController extends Controller
{
    public function index()
    {
        $data = [
            'subpages' => SubPage::with('mainpage')->latest()->paginate(10),
            'mainpages' => MainPage::all(),
        ];

        return view('admin.subpage.index')->with($data);
    }

    public function store(Request $request)
    {

        // return $request->all();
        $request->validate([
            'main_page_id' => 'required',
            'name_kh' => 'required|string',
            'name_en' => 'required|string',
            'slug' => 'required|string',
            'level' => 'required|string',
        ]);
        SubPage::create([
            'main_page_id' => $request->main_page_id,
            'name_kh' => $request->name_kh,
            'name_en' => $request->name_en,
            'user_id' => Auth::user()->id,
            'slug' => $request->slug,
            'level' => $request->level,
            'status' => $request->status,
        ]);

        $notification = [
            'message' => 'Subpage created Successfully!',
            'alert-type' => 'success',
        ];

        return redirect()->route('sub.index')->with($notification);
    }

    public function update(Request $request, $id)
    {

        // return dd($request);
        $request->validate([
            'main_page_id' => 'required',
            'name_kh' => 'required|string',
            'name_en' => 'required|string',
            'slug' => 'required|string',
            'level' => 'required|string',
        ]);

        $sub = SubPage::findOrFail($id);

        $sub->update([
            'main_page_id' => $request->main_page_id,
            'name_kh' => $request->name_kh,
            'name_en' => $request->name_en,
            'user_id' => Auth::user()->id,
            'slug' => $request->slug,
            'level' => $request->level,
            'status' => $request->status,
        ]);

        $notification = [
            'message' => 'Subpage Updates Successfully!',
            'alert-type' => 'success',
        ];

        return redirect()->route('sub.index')->with($notification);
    }

    public function delete($id)
    {

        $sub = SubPage::findOrFail($id)->delete();

        $notification = [
            'message' => 'Subpage Deleted Successfully!',
            'alert-type' => 'success',
        ];

        return redirect()->route('sub.index')->with($notification);
    }
}
