<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SliderController extends Controller
{
    public function index()
    {
        $data = [
            'sliders' => Slider::paginate(10),
        ];
        return view('admin.slider.index')->with($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images/sliders'), $imageName);

        Slider::create([
            'user_id' => Auth::user()->id,
            'title' => $request->title,
            'image' => $imageName,
            'description' => $request->description,
            'order' => $request->order,
            'status' => $request->status,
        ]);

        $notification = [
            'message' => 'Slider Created Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('slider.index')->with($notification);
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = $slider->image; // Keep the old image name by default
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/sliders'), $imageName);
            $slider->image = $imageName;
        }

        $slider->update([
            'user_id' => Auth::user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
            'order' => $request->order,
            'status' => $request->status,
        ]);

        $notification = [
            'message' => 'Slider Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('slider.index')->with($notification);
    }

    public function delete($id)
    {
        $slider = Slider::findOrFail($id);
        if ($slider->image && file_exists(public_path('images/sliders/' . $slider->image))) {
            unlink(public_path('images/sliders/' . $slider->image));
        }
        $slider->delete();

        $notification = [
            'message' => 'Slider Deleted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('slider.index')->with($notification);
    }
}
