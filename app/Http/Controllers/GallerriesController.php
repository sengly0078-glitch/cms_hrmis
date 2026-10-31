<?php

namespace App\Http\Controllers;

use App\Models\Gallerries;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GallerriesController extends Controller
{
    public function index()
    {
        $data = [
            'galleries' => Gallerries::paginate(10),
        ];
        return view('admin.gallery.index')->with($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images/galleries'), $imageName);

        Gallerries::create([
            'user_id' => Auth::user()->id,
            'title' => $request->title,
            'image' => $imageName,
            'order' => $request->order,
        ]);

        $notification = [
            'message' => 'Gallery created successfully.',
            'alert-type' => 'success'
        ];
        return redirect()->route('gallery.index')->with($notification);
    }
    public function edit($id)
    {
        $galleries = Gallerries::all();
        $gallery = Gallerries::findOrFail($id);
        return view('admin.gallery.edit', compact('gallery', 'galleries'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallerries::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = $gallery->image; // Keep the old image name by default
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/galleries'), $imageName);
        }

        $gallery->update([
            'user_id' => Auth::user()->id,
            'title' => $request->title,
            'image' => $imageName,
            'order' => $request->order,
        ]);

        $notification = [
            'message' => 'Gallery updated successfully.',
            'alert-type' => 'success'
        ];
        return redirect()->route('gallery.index')->with($notification);
    }

    public function delete($id)
    {
        $gallery = Gallerries::findOrFail($id);
        $gallery->delete();

        $notification = [
            'message' => 'Gallery deleted successfully.',
            'alert-type' => 'success'
        ];
        return redirect()->route('gallery.index')->with($notification);
    }
}
